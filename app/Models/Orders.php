<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FileTypes;
use App\Enums\OrderPolicy;
use App\Enums\PhotoStatuses;
use App\Filters\Filterable;
use App\Services\WageCalculator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasRelationships;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 * @property int                         $id
 * @property int                         $company_id
 * @property int|null                    $supplier_id
 * @property int|null                    $client_branch_id
 * @property string|null                 $run
 * @property string|null                 $type
 * @property string|null                 $status
 * @property string|null                 $work_status
 * @property string|null                 $order_number
 * @property string|null                 $internal_number
 * @property int|null                    $has_invoice
 * @property Carbon|null                 $until_date
 * @property string|null                 $hmg
 * @property string|null                 $realization
 * @property string|null                 $dph
 * @property string|null                 $note
 * @property string|null                 $delayed_form
 * @property string|null                 $order
 * @property string|null                 $invoice_number
 * @property string|null                 $fault_of_others
 * @property string|null                 $fault_of_branch
 * @property string|null                 $invoice_date
 * @property int|null                    $workers_quantity
 * @property string|null                 $working_hours
 * @property Carbon|null                 $work_start_time
 * @property Carbon|null                 $work_end_time
 * @property string|null                 $price_per_hour
 * @property string|null                 $price_total
 * @property string|null                 $client_notification_mail
 * @property string|null                 $warehouse
 * @property string|null                 $material
 * @property string|null                 $delivery
 * @property string|null                 $delivery_25
 * @property string|null                 $total
 * @property Carbon|null                 $created_at
 * @property Carbon|null                 $updated_at
 *
 * @property Clients                     $client
 * @property ClientBranches              $branch
 * @property Companies                   $company
 * @property Files                       $file
 * @property Files[]|Collection          $reports
 * @property Files                       $cancelFile
 * @property Files[]|Collection          $attachments
 * @property Files[]|Collection          $visitFilesBefore
 * @property Files[]|Collection          $visitFilesAfter
 * @property Materials[]|Collection      $materials
 * @property VisitsSchedule[]|Collection $visits
 * @property Invoices[]|Collection       $invoices
 * @property Collection|AuditLogs[]      $auditLogs
 */
class Orders extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;
    use SoftDeletes;
    use HasRelationships;

    protected $table = 'orders';
    protected $fillable
        = [
            'company_id',
            'supplier_id',
            'client_branch_id',
            'run',
            'type',
            'status',
            'work_status',
            'order_number',
            'internal_number',
            'has_invoice',
            'until_date',
            'hmg',
            'realization',
            'dph',
            'note',
            'delayed_fault',
            'order',
            'invoice_number',
            'fault_of_others',
            'fault_of_branch',
            'invoice_date',
            'workers_quantity',
            'working_hours',
            'work_start_time',
            'work_end_time',
            'price_per_hour',
            'price_total',
            'warehouse',
            'material',
            'delivery',
            'delivery_25',
            'total',
            'created_at',
            'updated_at',
            'client_notification_mail',
        ];
    protected $casts
        = [
            'until_date' => 'datetime:d.m.Y',
            'work_start_time' => 'datetime',
            'work_end_time' => 'datetime',
        ];

    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Materials::class,
            table:           'order_has_materials',
            foreignPivotKey: 'order_id',
            relatedPivotKey: 'material_id'
        )->withPivot(['id', 'qty', 'size', 'note']);
    }

    public function visits(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         VisitsSchedule::class,
            table:           'order_has_visits',
            foreignPivotKey: 'order_id',
            relatedPivotKey: 'visit_id'
        );
    }

    public function invoices(): BelongsToMany
    {
        return $this->belongsToMany(
            related:         Invoices::class,
            table:           'invoice_orders',
            foreignPivotKey: 'order_id',
            relatedPivotKey: 'invoice_id'
        );
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(ClientBranches::class, 'client_branch_id', 'id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Companies::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Suppliers::class);
    }

    public function client(): HasOneThrough
    {
        return $this->hasOneThrough(
            Clients::class,
            ClientBranches::class,
            'id',
            'id',
            'client_branch_id',
            'client_id'
        );
    }

    public function file(): MorphOne
    {
        return $this->morphOne(Files::class, 'relation')
            ->where(['type' => FileTypes::ORDER])
            ->orderBy('created_at', 'desc');
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['type' => FileTypes::ORDER_REPORT])
            ->orderBy('created_at', 'desc');
    }

    public function cancelFile(): MorphOne
    {
        return $this->morphOne(Files::class, 'relation')
            ->where(['type' => FileTypes::ORDER_CANCEL])
            ->orderBy('created_at', 'desc');
    }

    public function files(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation');
    }

    public function getVisitFileUrls(string $status): array
    {
        return $this->relationLoaded('files')
            ? $this->files
                ->where('type', FileTypes::ORDER_VISIT)
                ->where('order_status', $status)
                ->map(fn(Files $file) => $file->getFullUrl())
                ->values()
                ->toArray()
            : [];
    }

    public function getReportsFileUrls(string $status): array
    {
        return $this->relationLoaded('reports')
            ? $this->reports
                ->where('type', FileTypes::ORDER_REPORT)
                ->where('order_status', $status)
                ->map(fn(Files $file) => $file->getFullUrl())
                ->values()
                ->toArray()
            : [];
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['type' => FileTypes::ORDER_ATTACHMENT]);
    }

    public function visitFilesBefore(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['type' => FileTypes::ORDER_VISIT])
            ->where(['order_status' => PhotoStatuses::BEFORE]);
    }

    public function visitFilesBeforeUrls(): array
    {
        if ($this->relationLoaded('files')) {
            return $this->files
                ->where('order_status', PhotoStatuses::BEFORE)
                ->pluck('full_url')->toArray();
        }

        // fallback (если не загружено — делает запрос, но ты не хочешь это)
        return $this->visitFilesBefore()->get()
            ->map(fn(Files $file) => $file->getFullUrl())
            ->toArray();
    }

    public function reportsUrls(): array
    {
        if ($this->relationLoaded('reports')) {
            return $this->reports
                ->where('order_status', PhotoStatuses::ORDER_REPORT)
                ->pluck('full_url')->toArray();
        }

        // fallback (если не загружено — делает запрос, но ты не хочешь это)
        return $this->reports()->get()
            ->map(fn(Files $file) => $file->getFullUrl())
            ->toArray();
    }

    public function visitFilesAfter(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['type' => FileTypes::ORDER_VISIT])
            ->where(['order_status' => PhotoStatuses::AFTER]);
    }

    public function visitFilesAfterUrls(): array
    {
        if ($this->relationLoaded('files')) {
            return $this->files
                ->where('order_status', PhotoStatuses::AFTER)
                ->pluck('full_url')->toArray();
        }

        return $this->visitFilesAfter()->get()
            ->map(fn(Files $file) => $file->getFullUrl())
            ->toArray();
    }

    public function visitVideos(): MorphMany
    {
        return $this->morphMany(Files::class, 'relation')
            ->where(['type' => FileTypes::ORDER_VISIT])
            ->whereIn('extension', ['mp4', 'MP4']);
    }

    public function visitVideosUrls(): array
    {
        return $this->visitVideos()->get()->map(function (Files $file) {
            return $file->getFullUrl();
        })->toArray();
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLogs::class, 'model');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): Orders
    {
        $this->id = $id;

        return $this;
    }

    public function getCompanyId(): int
    {
        return $this->company_id;
    }

    public function setCompanyId(int $company_id): Orders
    {
        $this->company_id = $company_id;

        return $this;
    }

    public function getSupplierId(): ?int
    {
        return $this->supplier_id;
    }

    public function setSupplierId(?int $supplier_id): Orders
    {
        $this->supplier_id = $supplier_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getClientNotificationMail(): ?string
    {
        return $this->client_notification_mail;
    }

    /**
     * @param string|null $client_notification_mail
     *
     * @return Orders
     */
    public function setClientNotificationMail(?string $client_notification_mail): Orders
    {
        $this->client_notification_mail = $client_notification_mail;

        return $this;
    }

    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function setClientBranchId(?int $client_branch_id): Orders
    {
        $this->client_branch_id = $client_branch_id;

        return $this;
    }

    public function getRun(): ?string
    {
        return $this->run;
    }

    public function setRun(?string $run): Orders
    {
        $this->run = $run;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): Orders
    {
        $this->type = $type;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): Orders
    {
        $this->status = $status;

        return $this;
    }

    public function isStatusChanged(string $newStatus): bool
    {
        return $this->getStatus() !== $newStatus;
    }

    public function isWorkStatusChanged(?string $newStatus = null): bool
    {
        return $this->getWorkStatus() !== $newStatus;
    }

    public function isTypeChanged(string $newType): bool
    {
        return $this->getType() !== $newType;
    }

    public function getWorkStatus(): ?string
    {
        return $this->work_status;
    }

    public function setWorkStatus(?string $work_status): Orders
    {
        $this->work_status = $work_status;

        return $this;
    }

    public function getOrderNumber(): ?string
    {
        return $this->order_number;
    }

    public function setOrderNumber(?string $order_number): Orders
    {
        $this->order_number = $order_number;

        return $this;
    }

    public function getInternalNumber(): ?string
    {
        return $this->internal_number;
    }

    public function setInternalNumber(?string $internal_number): Orders
    {
        $this->internal_number = $internal_number;

        return $this;
    }

    public function getHasInvoice(): ?int
    {
        return $this->has_invoice;
    }

    public function setHasInvoice(?int $has_invoice): Orders
    {
        $this->has_invoice = $has_invoice;

        return $this;
    }

    public function getUntilDate(): ?Carbon
    {
        return $this->until_date;
    }

    public function setUntilDate(?string $until_date): Orders
    {
        $this->until_date = $until_date;

        return $this;
    }

    public function getVisitDate(): ?string
    {
        return $this->visit_date;
    }

    public function setVisitDate(?string $visit_date): Orders
    {
        $this->visit_date = $visit_date;

        return $this;
    }

    public function getHmg(): ?string
    {
        return $this->hmg;
    }

    public function setHmg(?string $hmg): Orders
    {
        $this->hmg = $hmg;

        return $this;
    }

    public function getRealization(): ?string
    {
        return $this->realization;
    }

    public function setRealization(?string $realization): Orders
    {
        $this->realization = $realization;

        return $this;
    }

    public function getDph(): ?string
    {
        return $this->dph;
    }

    public function getExportDph(): ?int
    {
        if (!empty($this->dph)) {
            return match ($this->dph) {
                OrderPolicy::DPH => 1,
                OrderPolicy::PDP => 2,
                default => null,
            };
        }

        return null;
    }

    public function setDph(?string $dph): Orders
    {
        $this->dph = $dph;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): Orders
    {
        $this->note = $note;

        return $this;
    }

    public function getDelayedFault(): ?string
    {
        return $this->delayed_fault;
    }

    public function setDelayedFault(?string $delayed_fault): Orders
    {
        $this->delayed_fault = $delayed_fault;

        return $this;
    }

    public function getOrder(): ?string
    {
        return $this->order;
    }

    public function setOrder(?string $order): Orders
    {
        $this->order = $order;

        return $this;
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->invoice_number;
    }

    public function setInvoiceNumber(?string $invoice_number): Orders
    {
        $this->invoice_number = $invoice_number;

        return $this;
    }

    public function getFaultOfOthers(): ?string
    {
        return $this->fault_of_others;
    }

    public function setFaultOfOthers(?string $fault_of_others): Orders
    {
        $this->fault_of_others = $fault_of_others;

        return $this;
    }

    public function getFaultOfBranch(): ?string
    {
        return $this->fault_of_branch;
    }

    public function setFaultOfBranch(?string $fault_of_branch): Orders
    {
        $this->fault_of_branch = $fault_of_branch;

        return $this;
    }

    public function getInvoiceDate(): ?string
    {
        return $this->invoice_date;
    }

    public function setInvoiceDate(?string $invoice_date): Orders
    {
        $this->invoice_date = $invoice_date;

        return $this;
    }

    public function getWorkersQuantity(): ?int
    {
        return (int)$this->workers_quantity;
    }

    public function setWorkersQuantity(?int $workers_quantity): Orders
    {
        $this->workers_quantity = $workers_quantity;

        return $this;
    }

    public function getWorkingHours(): ?string
    {
        return $this->working_hours;
    }

    public function setWorkingHours(?string $working_hours): Orders
    {
        $this->working_hours = $working_hours;

        return $this;
    }

    public function getWorkStartTime(): ?Carbon
    {
        return $this->work_start_time;
    }

    public function setWorkStartTime(?Carbon $work_start_time): Orders
    {
        $this->work_start_time = $work_start_time;

        return $this;
    }

    public function getWorkEndTime(): ?Carbon
    {
        return $this->work_end_time;
    }

    public function setWorkEndTime(?Carbon $work_end_time): Orders
    {
        $this->work_end_time = $work_end_time;

        return $this;
    }

    public function getPricePerHour(): ?string
    {
        return $this->price_per_hour;
    }

    public function setPricePerHour(?string $price_per_hour): Orders
    {
        $this->price_per_hour = $price_per_hour;

        return $this;
    }

    public function getPriceTotal(): ?string
    {
        return $this->price_total;
    }

    public function setPriceTotal(?string $price_total): Orders
    {
        $this->price_total = $price_total;

        return $this;
    }

    public function getWarehouse(): ?string
    {
        return $this->warehouse;
    }

    public function setWarehouse(?string $warehouse): Orders
    {
        $this->warehouse = $warehouse;

        return $this;
    }

    public function getMaterial(): ?string
    {
        return $this->material;
    }

    public function setMaterial(?string $material): Orders
    {
        $this->material = $material;

        return $this;
    }

    public function getDelivery(): ?string
    {
        return $this->delivery;
    }

    public function setDelivery(?string $delivery): Orders
    {
        $this->delivery = $delivery;

        return $this;
    }

    public function getDelivery25(): ?string
    {
        return $this->delivery_25;
    }

    public function setDelivery25(?string $delivery_25): Orders
    {
        $this->delivery_25 = $delivery_25;

        return $this;
    }

    public function getTotal(): ?string
    {
        return $this->total;
    }

    public function setTotal(?string $total): Orders
    {
        $this->total = $total;

        return $this;
    }

    public function getClient(): Clients
    {
        return $this->client;
    }

    public function setClient(Clients $client): Orders
    {
        $this->client = $client;

        return $this;
    }

    public function getCompany(): Companies
    {
        return $this->company;
    }

    public function setCompany(Companies $company): Orders
    {
        $this->company = $company;

        return $this;
    }

    public function getBranchNumber(): string
    {
        $banchNumber = preg_replace('/[^0-9]/', '', $this->branch_number);
        $banchNumber = ltrim($banchNumber, '0');

        return $banchNumber;
    }

    public function hasReports(): bool
    {
        return $this->reports->isNotEmpty();
    }

    public function calculateWorkAmount(): float|int
    {
        if (empty($this->getWorkStartTime()) || empty($this->getWorkEndTime())) {
            return 0;
        }

        $workStart = $this->getWorkStartTime();
        $workEnd = $this->getWorkEndTime();
        $workersQty = $this->workers_quantity ?? 1;
        
        // Use the WageCalculator service to get the appropriate rate
        $wageCalculator = app(WageCalculator::class);
        $calculation = $wageCalculator->calculate($workStart, $workEnd);
        
        // Multiply the total wage by the number of workers
        $totalAmount = $calculation['total_wage'] * $workersQty;
        
        return $totalAmount;
    }

    /**
     * Get detailed wage calculation breakdown
     * 
     * @param bool $isEmergency Whether this is an emergency order
     * @return array Detailed calculation results
     */
    public function getDetailedWageCalculation(bool $isEmergency = false): array
    {
        if (empty($this->getWorkStartTime()) || empty($this->getWorkEndTime())) {
            return [
                'total_amount' => 0,
                'workers_qty' => 0,
                'calculation_details' => [],
                'error' => 'Missing work start or end time'
            ];
        }

        $workStart = $this->getWorkStartTime();
        $workEnd = $this->getWorkEndTime();
        $workersQty = $this->workers_quantity ?? 1;
        
        // Use the WageCalculator service to get detailed calculation
        $wageCalculator = app(WageCalculator::class);
        $calculation = $wageCalculator->calculate($workStart, $workEnd, $isEmergency);
        
        // Multiply by workers quantity
        $calculation['total_wage'] *= $workersQty;
        $calculation['workers_qty'] = $workersQty;
        
        // Update segment subtotals to include workers quantity
        foreach ($calculation['segments'] as &$segment) {
            $segment['subtotal'] *= $workersQty;
        }
        
        return $calculation;
    }
}
