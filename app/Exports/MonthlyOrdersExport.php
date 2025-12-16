<?php

declare(strict_types=1);

namespace App\Exports;

use App\Enums\RunTypes;
use App\Models\Orders;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MonthlyOrdersExport implements FromView, WithEvents
{
    private int $month;
    private int $year;
    private string $period;
    
    public function __construct(int $month = 9, int $year = 2025)
    {
        $this->month = $month;
        $this->year = $year;
        
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();
        
        $this->period = $startDate->format('d.m.Y') . ' - ' . $endDate->format('d.m.Y');
    }
    
    /**
     * Generate the view with data
     */
    public function view(): View
    {
        $orders = $this->getOrdersForMonth();
        
        return view('exports.monthly-orders', [
            'orders' => $orders,
            'period' => $this->period,
        ]);
    }
    
    /**
     * Get all orders for the specified month by following the chain:
     * shift -> visits_schedule -> orders
     * Orders are grouped by visit and sorted by visit date
     */
    private function getOrdersForMonth(): Collection
    {
        $startDate = Carbon::create($this->year, $this->month, 1)->startOfMonth();
        $endDate = Carbon::create($this->year, $this->month, 1)->endOfMonth();
        
        // Get all shifts for the month with eager loading to avoid N+1 queries
        $shifts = Shift::whereBetween('date', [$startDate, $endDate])
            ->with([
                'visits.orders.branch',
                'visits.orders.company',
                'visits.clientBranch.transportation',
            ])
            ->orderBy('date')
            ->get();
        
        // Collect orders grouped by visit
        $ordersCollection = collect();
        $processedOrders = []; // Track which orders we've already processed
        
        foreach ($shifts as $shift) {
            foreach ($shift->visits as $visit) {
                foreach ($visit->orders as $order) {
                    // Skip if we've already processed this order
                    if (in_array($order->id, $processedOrders)) {
                        continue;
                    }
                    
                    // Mark as processed
                    $processedOrders[] = $order->id;
                    
                    // Enrich order with branch information (like in OrdersExportFilters)
                    if ($order->branch) {
                        $city = $order->branch->getCity() ?? '';
                        $address = $order->branch->getAddress() ?? '';
                        $order->branch_name = $city . ($city && $address ? ', ' : '') . $address;
                        $order->branch_number = $order->branch->getNumber() ?? '';
                    } else {
                        $order->branch_name = '';
                        $order->branch_number = '';
                    }
                    
                    // Set Oblast/RÚN (run) from visit's clientBranch
                    if ($visit->clientBranch) {
                        $order->run = $visit->clientBranch->getRun() ?? '';
                    }
                    
                    // Set realization date from visit date
                    $order->realization = $visit->date;
                    
                    // Add visit information for grouping
                    $order->visit_date = $visit->date;
                    $order->visit_id = $visit->id;
                    
                    $ordersCollection->push($order);
                }
            }
        }
        
        // Sort by visit date, then by order created_at
        return $ordersCollection->sortBy([
            ['visit_date', 'asc'],
            ['created_at', 'asc'],
        ]);
    }
    
    /**
     * Register the events for styling the Excel sheet
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                
                // Set auto filter on header row
                $sheet->setAutoFilter('A3:X3');
                
                // Freeze the first 3 rows (title + headers)
                $sheet->freezePane('A4');
                
                // Auto-size columns
                $this->autoSizeColumns($sheet);
                
                // Set row heights
                $this->setHeaderRowHeight($sheet, 1, 25);
                $this->setHeaderRowHeight($sheet, 2, 25);
                $this->setHeaderRowHeight($sheet, 3, 40);
                
                // Set header colors and styling
                $this->setHeaderRowColor($sheet, 'FFFFFFFF', 15, 'A1:X1');
                $this->setHeaderRowColor($sheet, 'FFD9D9D9', 12, 'A2:X2');
                $this->setHeaderRowColor($sheet, 'FFD9D9D9', 12, 'A3:X3');
                
                // Set all borders
                $this->setAllBorders($sheet);
                
                // Apply background color to the "Total" column (column X)
                $event->sheet->getStyle('X3:X' . $highestRow)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'argb' => 'FFB4C6E7',
                        ],
                    ],
                ]);
                
                // Style fault columns with gray color
                $event->sheet->getStyle('M3:O3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => [
                            'argb' => 'FF808080',
                        ],
                    ],
                ]);
                
                // Apply alternating background colors for visit groups
                $this->applyVisitGrouping($sheet);
            },
        ];
    }
    
    /**
     * Apply alternating background colors to group orders by visit
     */
    private function applyVisitGrouping(Worksheet $sheet): void
    {
        $orders = $this->view()->getData()['orders'];
        
        if ($orders->isEmpty()) {
            return;
        }
        
        $currentVisitId = null;
        $useAlternateColor = false;
        $rowNumber = 4; // Data starts at row 4 (after 3 header rows)
        
        foreach ($orders as $order) {
            // Check if we're starting a new visit group
            if ($currentVisitId !== $order->visit_id) {
                $currentVisitId = $order->visit_id;
                $useAlternateColor = !$useAlternateColor; // Toggle color for each visit group
            }
            
            // Apply light background color to alternate visit groups
            if ($useAlternateColor) {
                $sheet->getStyle("A{$rowNumber}:X{$rowNumber}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'argb' => 'FFF5F5F5', // Light gray for grouping
                        ],
                    ],
                ]);
            }
            
            $rowNumber++;
        }
    }
    
    /**
     * Set the background color of the header row
     */
    private function setHeaderRowColor(Worksheet $sheet, string $color, int $fontSize, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => $color,
                ],
            ],
            'font' => [
                'bold' => true,
                'size' => $fontSize,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);
    }
    
    /**
     * Set black borders for all cells
     */
    private function setAllBorders(Worksheet $sheet): void
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => Color::COLOR_BLACK],
                ],
            ],
        ]);
    }
    
    /**
     * Set the height of the header row
     */
    private function setHeaderRowHeight(Worksheet $sheet, int $row, int $height): void
    {
        $sheet->getRowDimension($row)->setRowHeight($height);
    }
    
    /**
     * Set minimal column widths for compact display
     */
    private function autoSizeColumns(Worksheet $sheet): void
    {
        // Set minimal widths for each column (in Excel units)
        $columnWidths = [
            'A' => 12,  // Order created at
            'B' => 20,  // Branch
            'C' => 10,  // Branch number
            'D' => 10,  // Oblast/RÚN
            'E' => 12,  // Order number
            'F' => 10,  // Datum do
            'G' => 8,   // HMG/EXT
            'H' => 10,  // Realization
            'I' => 8,   // DPH 1/PDP 2
            'J' => 25,  // Order note
            'K' => 10,  // Order
            'L' => 12,  // Invoice Number
            'M' => 12,  // Fault of others
            'N' => 12,  // Fault of branch
            'O' => 10,  // Workers Quantity
            'P' => 10,  // Working Hours
            'Q' => 10,  // Price per Hour
            'R' => 10,  // Total Price
            'S' => 10,  // Warehouse
            'T' => 10,  // Material
            'U' => 10,  // 1. nájezd
            'V' => 10,  // 2. nájezd
            'W' => 10,  // Delivery - 25%
            'X' => 10,  // Total
        ];
        
        foreach ($columnWidths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }
    }
}