<?php

declare(strict_types=1);

namespace App\Exports;

use App\Filters\OrdersExportFilters;
use App\Models\Orders;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements WithMapping, WithHeadings, WithEvents, FromView
{
    public function __construct(
        private readonly OrdersExportFilters $filters,
        private readonly Request $request,
        private readonly ?string $orderType = 'all'
    ) {
    }

    /**
     * @param Orders $row
     */
    public function map(mixed $row): array
    {
        $banchNumber = preg_replace('/[^0-9]/', '', $row->branch_number);
        $banchNumber = ltrim($banchNumber, '0');

        if (!empty($row->getRealization())) {
            $realization = Carbon::parse($row->getRealization())?->tz('Europe/Prague')->format('d.m.Y');
        } else {
            $realization = '-';
        }

        return [
            $row->created_at?->format('d.m.Y H:i'),
            $row->branch_name,
            $banchNumber,
            $row->run,
            $row->order_number,
            $row->until_date?->format('d.m.Y'),
            $row->hmg,
            $realization,
            $row->dph,
            $row->note,
            $row->invoice_number,
            $row->fault_of_others,
            $row->fault_of_branch,
            $row->workers_quantity,
            $row->working_hours,
            $row->price_per_hour,
            $row->price_total,
            $row->warehouse,
            $row->material,
            $row->delivery,
            $row->delivery_25,
            $row->total,
        ];
    }

    /**
     * Register the events.
     *
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $event->sheet->getDelegate()->getHighestRow();

                // Apply background color to the specific column (e.g., column B)
                $event->sheet->getStyle('X3:X' . $highestRow)->applyFromArray(
                    [
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => [
                                'argb' => 'FFB4C6E7',
                            ],
                        ],
                    ]
                );

                $sheet->setAutoFilter('A3:X3');
                $this->autoSizeColumns($sheet);
                $this->setHeaderRowHeight($sheet, 1, 25);
                $this->setHeaderRowHeight($sheet, 2, 25);
                $this->setHeaderRowHeight($sheet, 3, 40);
                $this->setHeaderRowColor($sheet, 'FFFFFFFF', 15, 'A1:X1');
                $this->setHeaderRowColor($sheet, 'FFD9D9D9', 12, 'A2:X2');
                $this->setHeaderRowColor($sheet, 'FFD9D9D9', 12, 'A3:X3');
                $this->setAllBorders($sheet);

                $event->sheet->getStyle('M3:O3')->applyFromArray(
                    [
                        'font' => [
                            'bold' => true,
                            'color' => [
                                'argb' => 'FF808080',
                            ],
                        ],
                    ]
                );
            },
        ];
    }

    public function view(): View
    {
        $query = Orders::query();

        if ($this->orderType !== 'all') {
            $this->request->merge(['order_type' => $this->orderType]);
        }

        if (!empty($this->request->get('created_at_date_range'))) {
            $periods = explode(' - ', $this->request->get('created_at_date_range'));
            $periodFrom = Carbon::parse($periods[0])->tz('Europe/Prague')->format('d.m.Y');
            $periodTo = Carbon::parse($periods[1])->tz('Europe/Prague')->format('d.m.Y');
            $period = $periodFrom . ' - ' . $periodTo;
        } else {
            $period = 'XXXXXXX';
        }

        return view('exports.orders', [
            'orders' => Orders::filter($query, $this->filters)->get(),
            'period' => $period,
        ]);
    }

    /**
     * Set the background color of the header row.
     *
     * @param Worksheet $sheet
     * @param string    $range
     *
     */
    private function setHeaderRowColor(Worksheet $sheet, string $color, int $fontSize, string $range)
    {
        $sheet->getStyle($range)->applyFromArray(
            [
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
            ]
        );
    }

    /**
     * Set black borders for all cells.
     *
     * @param Worksheet $sheet
     */
    private function setAllBorders(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray(
            [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => Color::COLOR_BLACK],
                    ],
                ],
            ]
        );
    }

    /**
     * Set the height of the header row.
     *
     * @param Worksheet $sheet
     * @param int       $height
     */
    private function setHeaderRowHeight(Worksheet $sheet, int $row, int $height)
    {
        $sheet->getRowDimension($row)->setRowHeight($height);
    }

    /**
     * Auto size columns based on the content.
     *
     * @param Worksheet $sheet
     */
    private function autoSizeColumns(Worksheet $sheet)
    {
        foreach (range('A', $sheet->getHighestColumn()) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
    }

    public function headings(): array
    {
        return [
            __('Order created at'),
            __('Branch'),
            __('Branch number'),
            __('Oblast/RÚN'),
            __('Order number'),
            __('Date Until'),
            __('HMG/EXT'),
            __('Realization'),
            __('DPH1/PDP2'),
            __('Note'),
            __('Invoice Number'),
            __('Fault of others'),
            __('Fault of branch'),
            __('Workers Quantity'),
            __('Working Hours'),
            __('Price per Hour'),
            __('Total Price'),
            __('Warehouse'),
            __('Material'),
            __('Delivery'),
            __('Delivery 25'),
            __('Total'),
        ];
    }
}
