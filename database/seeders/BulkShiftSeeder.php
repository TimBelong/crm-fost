<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\OrderTypes;
use App\Enums\VisitStatuses;
use App\Enums\VisitTypes;
use App\Models\Employees;
use App\Models\Orders;
use App\Models\OrderHasVisits;
use App\Models\Shift;
use App\Models\ShiftAttendance;
use App\Models\ShiftVisit;
use App\Models\VisitsSchedule;
use App\Services\WageCalculator;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * BulkShiftSeeder
 * 
 * Generates ~100 realistic shifts and all related data by cloning the structure 
 * of the first existing shift in the database.
 * 
 * Run with:
 * docker compose exec app php artisan db:seed --class=BulkShiftSeeder
 */
class BulkShiftSeeder extends Seeder
{
    private const SHIFTS_TO_CREATE = 100;
    private const CHUNK_SIZE = 25;
    
    private const MIN_VISITS_PER_SHIFT = 3;
    private const MAX_VISITS_PER_SHIFT = 5;
    
    private const MIN_ORDERS_PER_VISIT = 1;
    private const MAX_ORDERS_PER_VISIT = 3;
    
    private const MIN_ATTENDANCE_PER_SHIFT = 2;
    private const MAX_ATTENDANCE_PER_SHIFT = 4;
    
    private const MIN_MATERIALS_PER_ORDER = 1;
    private const MAX_MATERIALS_PER_ORDER = 4;
    
    private array $employeeIds = [];
    private array $carIds = [];
    private array $clientBranchIds = [];
    private array $orderIds = [];
    private array $materialIds = [];
    
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info("Starting BulkShiftSeeder...");
        
        // Load template shift - use the first available shift as template
        $templateShift = Shift::with(['shiftVisits.visit', 'shiftAttendance'])->first();
        
        if (!$templateShift) {
            $this->command->error("No shifts found in database to use as template!");
            $this->command->info("Please create at least one shift manually first.");
            return;
        }
        
        $this->command->info("Template shift loaded: ID {$templateShift->id}");
        
        // Load available foreign key values
        $this->loadAvailableIds();
        
        // Process shifts in chunks to avoid memory issues
        $totalShifts = self::SHIFTS_TO_CREATE;
        $chunks = ceil($totalShifts / self::CHUNK_SIZE);
        
        for ($chunkIndex = 0; $chunkIndex < $chunks; $chunkIndex++) {
            $shiftsInChunk = min(self::CHUNK_SIZE, $totalShifts - ($chunkIndex * self::CHUNK_SIZE));
            
            $this->command->info("Processing chunk " . ($chunkIndex + 1) . "/{$chunks} ({$shiftsInChunk} shifts)...");
            
            DB::transaction(function () use ($templateShift, $chunkIndex, $shiftsInChunk) {
                for ($i = 0; $i < $shiftsInChunk; $i++) {
                    $shiftIndex = ($chunkIndex * self::CHUNK_SIZE) + $i;
                    $this->createShiftWithRelations($templateShift, $shiftIndex);
                }
            });
            
            $this->command->info("Chunk " . ($chunkIndex + 1) . "/{$chunks} completed.");
        }
        
        $this->command->info("BulkShiftSeeder completed successfully! Created {$totalShifts} shifts with all related data.");
    }
    
    /**
     * Load available IDs for foreign keys
     */
    private function loadAvailableIds(): void
    {
        // Only load non-deleted (active) employees and orders (tables with soft deletes)
        $this->employeeIds = DB::table('employees')->whereNull('deleted_at')->pluck('id')->toArray();
        $this->carIds = DB::table('cars')->pluck('id')->toArray();
        // Only load branches with transportation_id set
        $this->clientBranchIds = DB::table('client_branches')->whereNotNull('transportation_id')->pluck('id')->toArray();
        $this->orderIds = DB::table('orders')->whereNull('deleted_at')->pluck('id')->toArray();
        $this->materialIds = DB::table('materials')->pluck('id')->toArray();
        
        if (empty($this->employeeIds)) {
            throw new \RuntimeException("No active employees found in database. Cannot proceed.");
        }
        
        if (empty($this->clientBranchIds)) {
            throw new \RuntimeException("No client branches with transportation_id found in database. Cannot proceed.");
        }
        
        $this->command->info("Loaded " . count($this->employeeIds) . " active employees, " . 
                           count($this->carIds) . " cars, " . 
                           count($this->clientBranchIds) . " client branches (with transportation), " . 
                           count($this->orderIds) . " active orders, " . 
                           count($this->materialIds) . " materials.");
    }
    
    /**
     * Create a single shift with all related data
     */
    private function createShiftWithRelations(Shift $templateShift, int $index): void
    {
        // Generate unique code for idempotency
        $uniqueCode = 'BULK_SHIFT_' . str_pad((string)$index, 5, '0', STR_PAD_LEFT);
        
        // Check if shift already exists (idempotency check)
        $existingShift = DB::table('shifts')
            ->where('meeting_point', 'LIKE', "%{$uniqueCode}%")
            ->first();
        
        if ($existingShift) {
            return; // Skip if already exists
        }
        
        // Calculate date offset (past shifts: -180 to -1 days from today)
        $dateOffset = rand(-180, -1);
        $shiftDate = Carbon::now()->addDays($dateOffset);
        
        // Create shift payload from template - all past shifts are confirmed
        // 30% chance of having transportation discount
        $hasDiscount = rand(1, 10) <= 3;
        
        $shiftData = [
            'date' => $shiftDate->format('Y-m-d H:i:s'),
            'supervisor_id' => $this->getValidSupervisorId($templateShift->supervisor_id),
            'visit_time' => $templateShift->visit_time,
            'work_start_time' => $templateShift->work_start_time,
            'meeting_point' => ($templateShift->meeting_point ?? 'Meeting Point') . " [{$uniqueCode}]",
            'has_discount' => $hasDiscount,
            'confirmed_at' => $shiftDate->copy()->subDays(rand(1, 7)), // Confirmed before shift date
            'created_at' => $shiftDate->copy()->subDays(rand(10, 20)),
            'updated_at' => $shiftDate->copy()->subDays(rand(1, 5)),
        ];
        
        // Insert shift
        $shiftId = DB::table('shifts')->insertGetId($shiftData);
        
        // Create shift visits and related data with consecutive time blocks
        $visitsCount = rand(self::MIN_VISITS_PER_SHIFT, self::MAX_VISITS_PER_SHIFT);
        
        // Calculate consecutive time blocks for visits
        $dayStartHour = rand(7, 9);
        $currentHour = $dayStartHour;
        
        $createdOrderIds = []; // Track orders created for this shift
        
        for ($v = 0; $v < $visitsCount; $v++) {
            $visitDuration = rand(3, 5); // 3-5 hours per visit
            $visitStartTime = sprintf('%02d:00:00', $currentHour);
            $visitEndTime = sprintf('%02d:00:00', $currentHour + $visitDuration);
            
            $orderIds = $this->createShiftVisitWithRelations($shiftId, $shiftDate, $templateShift, $index, $v, $visitStartTime, $visitEndTime);
            $createdOrderIds = array_merge($createdOrderIds, $orderIds);
            
            $currentHour += $visitDuration;
            
            // Don't go past 20:00 (8 PM)
            if ($currentHour >= 20) {
                break;
            }
        }
        
        // Mark one random order as warehouse and calculate warehouse cost
        if (!empty($createdOrderIds)) {
            $this->markOrderAsWarehouse($createdOrderIds, $shiftDate, $hasDiscount);
        }
        
        // Create shift attendance
        $attendanceCount = rand(self::MIN_ATTENDANCE_PER_SHIFT, self::MAX_ATTENDANCE_PER_SHIFT);
        for ($a = 0; $a < $attendanceCount; $a++) {
            $this->createShiftAttendance($shiftId, $shiftDate, $templateShift, $index, $a);
        }
    }
    
    /**
     * Create shift_visit with associated visits_schedule and order_has_visits
     * Returns array of order IDs created for this visit
     */
    private function createShiftVisitWithRelations(
        int $shiftId,
        Carbon $shiftDate,
        Shift $templateShift,
        int $shiftIndex,
        int $visitIndex,
        string $visitStartTime,
        string $visitEndTime
    ): array {
        // Create visits_schedule first with specified time range
        $visitScheduleId = $this->createVisitsSchedule(
            $shiftDate, 
            $templateShift, 
            $shiftIndex, 
            $visitIndex,
            $visitStartTime,
            $visitEndTime
        );
        
        if (!$visitScheduleId) {
            return []; // Skip if visit schedule creation failed
        }
        
        // Create shift_visit (pivot table)
        $uniqueKey = "SHIFT_{$shiftId}_VISIT_{$visitScheduleId}";
        
        $existing = DB::table('shift_visits')
            ->where('shift_id', $shiftId)
            ->where('visit_id', $visitScheduleId)
            ->exists();
        
        if (!$existing) {
            DB::table('shift_visits')->insert([
                'shift_id' => $shiftId,
                'visit_id' => $visitScheduleId,
            ]);
        }
        
        // Create order_has_visits with consecutive time blocks and return created order IDs
        $ordersCount = rand(self::MIN_ORDERS_PER_VISIT, self::MAX_ORDERS_PER_VISIT);
        return $this->createOrdersForVisit($visitScheduleId, $shiftDate, $visitStartTime, $visitEndTime, $ordersCount);
    }
    
    /**
     * Create visits_schedule record with specified time range
     */
    private function createVisitsSchedule(
        Carbon $shiftDate,
        Shift $templateShift,
        int $shiftIndex,
        int $visitIndex,
        string $visitStartTime,
        string $visitEndTime
    ): ?int {
        // Get a template visit if available
        $templateVisit = $templateShift->shiftVisits->first()?->visit;
        
        // Generate unique identifier
        $uniqueCode = "BULK_VISIT_S{$shiftIndex}_V{$visitIndex}";
        
        // Check if already exists
        $existing = DB::table('visits_schedule')
            ->where('date', $shiftDate->format('Y-m-d'))
            ->whereRaw("CONCAT(COALESCE(scheduled_start_time, ''), COALESCE(scheduled_end_time, '')) LIKE ?", ["%{$uniqueCode}%"])
            ->first();
        
        if ($existing) {
            return $existing->id;
        }
        
        // Use the same date as shift
        $visitDate = clone $shiftDate;
        
        $visitData = [
            'parent_visit_id' => null,
            'client_branch_id' => $this->getRandomClientBranchId(),
            'car_id' => $this->getRandomCarId(),
            'type' => $templateVisit?->type ?? $this->getRandomVisitType(),
            'employee_id' => $templateShift->supervisor_id,
            'date' => $visitDate->format('Y-m-d'),
            'status' => $this->getPastVisitStatus(), // Past visits should be completed/approved
            'manager_approved' => 1,
            'client_approved' => rand(0, 10) > 2 ? 1 : null, // 80% client approved
            'scheduled_start_time' => $visitStartTime,
            'scheduled_end_time' => $visitEndTime,
            'work_start_datetime' => $visitDate->format('Y-m-d') . ' ' . $visitStartTime,
            'work_end_datetime' => $visitDate->format('Y-m-d') . ' ' . $visitEndTime,
            'created_at' => $visitDate->copy()->subDays(rand(5, 10)),
            'updated_at' => $visitDate->copy()->addDays(rand(0, 2)),
        ];
        
        return DB::table('visits_schedule')->insertGetId($visitData);
    }
    
    /**
     * Create multiple orders for a visit with consecutive time blocks
     * Returns array of order IDs that were processed
     */
    private function createOrdersForVisit(
        int $visitScheduleId,
        Carbon $visitDate,
        string $visitStartTime,
        string $visitEndTime,
        int $ordersCount
    ): array {
        if (empty($this->orderIds)) {
            return []; // No orders available
        }
        
        // Parse start and end times
        $startHour = (int)substr($visitStartTime, 0, 2);
        $endHour = (int)substr($visitEndTime, 0, 2);
        $totalHours = $endHour - $startHour;
        
        if ($totalHours <= 0 || $ordersCount <= 0) {
            return [];
        }
        
        $processedOrderIds = [];
        
        // Distribute hours among orders (with some variance)
        $hoursPerOrder = [];
        $remainingHours = $totalHours;
        
        for ($i = 0; $i < $ordersCount; $i++) {
            if ($i == $ordersCount - 1) {
                // Last order gets remaining hours
                $hoursPerOrder[] = $remainingHours;
            } else {
                // Random hours between 1 and remaining/2
                $maxHours = (int)max(1, floor($remainingHours / ($ordersCount - $i)));
                $hours = rand(1, min(4, $maxHours));
                $hoursPerOrder[] = $hours;
                $remainingHours -= $hours;
            }
        }
        
        // Create orders with consecutive time blocks
        $currentHour = $startHour;
        
        for ($i = 0; $i < $ordersCount; $i++) {
            $orderId = $this->orderIds[array_rand($this->orderIds)];
            $processedOrderIds[] = $orderId;
            
            $orderStartTime = sprintf('%02d:00:00', $currentHour);
            $currentHour += $hoursPerOrder[$i];
            $orderEndTime = sprintf('%02d:00:00', $currentHour);
            
            // Check if relationship already exists
            $existing = DB::table('order_has_visits')
                ->where('order_id', $orderId)
                ->where('visit_id', $visitScheduleId)
                ->exists();
            
            if (!$existing) {
                // Insert the relationship
                DB::table('order_has_visits')->insert([
                    'order_id' => $orderId,
                    'visit_id' => $visitScheduleId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                
                // Calculate working hours from time difference
                $workingHours = $hoursPerOrder[$i];
                
                // Random workers quantity (1-4 workers per order)
                $workersQuantity = rand(1, 4);
                
                // Calculate prices using WageCalculator
                $workStartDateTime = Carbon::parse($visitDate->format('Y-m-d') . ' ' . $orderStartTime);
                $workEndDateTime = Carbon::parse($visitDate->format('Y-m-d') . ' ' . $orderEndTime);
                
                $wageCalculator = app(WageCalculator::class);
                $wageResult = $wageCalculator->calculate($workStartDateTime, $workEndDateTime, false);
                
                // Calculate price per hour (average from wage calculator)
                $pricePerHour = $workingHours > 0 ? round($wageResult['total_wage'] / $workingHours, 2) : 0;
                $priceTotal = round($wageResult['total_wage'], 2);
                
                // Add materials to this order and get total material cost
                $materialTotal = $this->createOrderMaterials($orderId);
                
                // Get transportation amount from visit's clientBranch
                $delivery = null;
                $delivery25 = null;
                $visitData = DB::table('visits_schedule')->find($visitScheduleId);
                if ($visitData && $visitData->client_branch_id) {
                    $clientBranch = DB::table('client_branches')->find($visitData->client_branch_id);
                    if ($clientBranch && $clientBranch->transportation_id) {
                        $transportation = DB::table('transportation')->find($clientBranch->transportation_id);
                        if ($transportation) {
                            $delivery = $transportation->amount; // Full transportation amount
                            $delivery25 = round($transportation->amount * 0.75, 2); // 75% of amount
                        }
                    }
                }
                
                // Calculate total: Total Price + Warehouse + Material + 1. nájezd
                // Note: warehouse will be added later for warehouse orders
                $orderTotal = $priceTotal + $materialTotal + ($delivery ?? 0);
                
                // Update the order with consecutive time blocks and calculated values
                DB::table('orders')
                    ->where('id', $orderId)
                    ->update([
                        'work_start_time' => $workStartDateTime->format('Y-m-d H:i:s'),
                        'work_end_time' => $workEndDateTime->format('Y-m-d H:i:s'),
                        'working_hours' => $workingHours,
                        'workers_quantity' => $workersQuantity,
                        'price_per_hour' => $pricePerHour,
                        'price_total' => $priceTotal,
                        'material' => $materialTotal,
                        'delivery' => $delivery,
                        'delivery_25' => $delivery25,
                        'total' => $orderTotal,
                        'updated_at' => Carbon::now(),
                    ]);
            }
        }
        
        return $processedOrderIds;
    }
    
    /**
     * Create shift_attendance record
     */
    private function createShiftAttendance(
        int $shiftId,
        Carbon $shiftDate,
        Shift $templateShift,
        int $shiftIndex,
        int $attendanceIndex
    ): void {
        $employeeId = $this->getRandomEmployeeId();
        
        // Check if attendance already exists for this employee and shift
        $existing = DB::table('shift_attendance')
            ->where('shift_id', $shiftId)
            ->where('employee_id', $employeeId)
            ->exists();
        
        if ($existing) {
            return; // Skip duplicate
        }
        
        // Get template attendance if available
        $templateAttendance = $templateShift->shiftAttendance->first();
        
        // Generate realistic work hours
        $startHour = rand(6, 10);
        $workHours = rand(6, 10);
        $endHour = $startHour + $workHours;
        
        $from = sprintf('%02d:00:00', $startHour);
        $to = sprintf('%02d:00:00', $endHour);
        
        // Calculate total based on hours and a base rate
        $hourlyRate = rand(250, 400);
        $total = $workHours * $hourlyRate;
        
        $attendanceData = [
            'shift_id' => $shiftId,
            'employee_id' => $employeeId,
            'absence' => rand(0, 10) > 8 ? 1 : 0, // 20% chance of absence
            'from' => $from,
            'to' => $to,
            'hours' => $workHours,
            'total' => $total,
            'paid' => rand(0, 1) ? $shiftDate->copy()->addDays(rand(7, 21))->format('Y-m-d') : null,
            'note' => rand(0, 5) > 3 ? 'Auto-generated note ' . $attendanceIndex : null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
        
        DB::table('shift_attendance')->insert($attendanceData);
    }
    
    /**
     * Get valid supervisor ID
     */
    private function getValidSupervisorId(int $templateSupervisorId): int
    {
        // Try to use template supervisor if exists and is active (not soft-deleted)
        if (in_array($templateSupervisorId, $this->employeeIds)) {
            // 70% chance to use template supervisor, 30% random
            if (rand(1, 10) <= 7) {
                return $templateSupervisorId;
            }
        }
        
        // Return random active employee
        return $this->getRandomEmployeeId();
    }
    
    /**
     * Get random employee ID
     */
    private function getRandomEmployeeId(): int
    {
        return $this->employeeIds[array_rand($this->employeeIds)];
    }
    
    /**
     * Get random car ID or null
     */
    private function getRandomCarId(): ?int
    {
        if (empty($this->carIds)) {
            return null;
        }
        
        return $this->carIds[array_rand($this->carIds)];
    }
    
    /**
     * Get random client branch ID or null
     */
    private function getRandomClientBranchId(): ?int
    {
        if (empty($this->clientBranchIds)) {
            return null;
        }
        
        return $this->clientBranchIds[array_rand($this->clientBranchIds)];
    }
    
    /**
     * Get random visit status (for past visits, should be completed)
     */
    private function getPastVisitStatus(): string
    {
        $statuses = [
            VisitStatuses::WORK_FINISHED,
            VisitStatuses::WORK_APPROVED,
        ];
        // 70% approved, 30% just finished
        return rand(1, 10) <= 7 ? VisitStatuses::WORK_APPROVED : VisitStatuses::WORK_FINISHED;
    }
    
    /**
     * Create order_has_materials records and calculate total material cost
     * Returns the total cost of all materials for this order
     */
    private function createOrderMaterials(int $orderId): float
    {
        if (empty($this->materialIds)) {
            return 0.0; // No materials available
        }
        
        $materialsCount = rand(self::MIN_MATERIALS_PER_ORDER, self::MAX_MATERIALS_PER_ORDER);
        
        // Get random unique materials
        $selectedMaterials = [];
        $availableMaterials = $this->materialIds;
        
        for ($i = 0; $i < $materialsCount && !empty($availableMaterials); $i++) {
            $key = array_rand($availableMaterials);
            $materialId = $availableMaterials[$key];
            $selectedMaterials[] = $materialId;
            unset($availableMaterials[$key]); // Avoid duplicates in same order
        }
        
        $totalMaterialCost = 0.0;
        
        // Insert materials for this order
        foreach ($selectedMaterials as $materialId) {
            // Check if already exists
            $existing = DB::table('order_has_materials')
                ->where('order_id', $orderId)
                ->where('material_id', $materialId)
                ->exists();
            
            if (!$existing) {
                // Get material details to calculate price
                $material = DB::table('materials')->find($materialId);
                
                if ($material) {
                    // Generate realistic quantity
                    $qty = rand(1, 10) / 2; // 0.5, 1.0, 1.5, 2.0, etc.
                    $size = rand(1, 5);
                    
                    // Calculate material cost
                    // Use package_price if available, otherwise package_absolut_price
                    $unitPrice = !empty($material->package_price) 
                        ? (float)$material->package_price 
                        : (!empty($material->package_absolut_price) ? (float)$material->package_absolut_price : 100);
                    
                    $materialCost = $qty * $unitPrice;
                    $totalMaterialCost += $materialCost;
                    
                    DB::table('order_has_materials')->insert([
                        'order_id' => $orderId,
                        'material_id' => $materialId,
                        'qty' => $qty,
                        'size' => $size,
                        'note' => rand(0, 5) > 3 ? 'Auto-generated material' : null,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }
            }
        }
        
        return round($totalMaterialCost, 2);
    }
    
    /**
     * Get random visit type
     */
    private function getRandomVisitType(): string
    {
        $types = [
            VisitTypes::REGULAR,
            VisitTypes::CUMULATIVE,
            VisitTypes::ACCIDENT,
            VisitTypes::CLEANING_FREEZERS,
            VisitTypes::MOP_CLEANING,
        ];
        return $types[array_rand($types)];
    }
    
    /**
     * Mark one random order as warehouse and calculate costs
     */
    private function markOrderAsWarehouse(array $orderIds, Carbon $shiftDate, bool $hasDiscount): void
    {
        if (empty($orderIds)) {
            return;
        }
        
        // Pick one random order to mark as warehouse
        $warehouseOrderId = $orderIds[array_rand($orderIds)];
        
        // Generate warehouse time: 1-3 hours, early morning (6-8 AM start)
        $warehouseStartHour = rand(6, 8);
        $warehouseDuration = rand(1, 3); // 1-3 hours as specified
        
        $warehouseStartTime = Carbon::parse($shiftDate->format('Y-m-d') . ' ' . sprintf('%02d:00:00', $warehouseStartHour));
        $warehouseEndTime = $warehouseStartTime->copy()->addHours($warehouseDuration);
        
        // Calculate warehouse cost using WageCalculator
        $wageCalculator = app(WageCalculator::class);
        $wageResult = $wageCalculator->calculate($warehouseStartTime, $warehouseEndTime, false);
        $warehouseCost = round($wageResult['total_wage'], 2);
        
        // Get current order data to recalculate total with warehouse
        $orderData = DB::table('orders')->where('id', $warehouseOrderId)->first();
        if ($orderData) {
            $priceTotal = (float)($orderData->price_total ?? 0);
            $materialTotal = (float)($orderData->material ?? 0);
            $delivery = (float)($orderData->delivery ?? 0);
            
            // Recalculate total: Total Price + Warehouse + Material + 1. nájezd
            $newTotal = $priceTotal + $warehouseCost + $materialTotal + $delivery;
            
            // Update the warehouse order
            DB::table('orders')
                ->where('id', $warehouseOrderId)
                ->update([
                    'type' => OrderTypes::WAREHOUSE,
                    'warehouse' => $warehouseCost,
                    'total' => round($newTotal, 2),
                    'updated_at' => Carbon::now(),
                ]);
        }
    }
}
