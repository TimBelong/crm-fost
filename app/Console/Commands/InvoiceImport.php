<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class InvoiceImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:invoice-import';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    private function makeHeadersUnique(array $headers): array
    {
        $counts = [];
        foreach ($headers as &$header) {
            if (isset($counts[$header])) {
                $counts[$header]++;
                $header .= '_' . $counts[$header]; // Make header unique
            } else {
                $counts[$header] = 0;
            }
        }

        return $headers;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $csvPath = storage_path('data/zakazky_2.csv');
        $file = fopen($csvPath, 'r');
        $index = 0;

        $data = [];
        while (($row = fgetcsv($file, 50000, ';')) !== false) {
            try {
                if ($index > 2) {
                    $createDate = Carbon::parse($row[0]);

                    if (!empty($row[7]) && $createDate->isAfter(Carbon::parse('2024-01-01'))) {
                        $branchNumber = $row[2];
                        $orderNumber = $row[4];
                        $wageRate = $row[8];
                        $workTotal = $row[17];
                        $total = $row[23];
                        $invoiceNumber = $row[11];
                        $stock = $row[18];
                        $workersQuantity = $row[14];
                        $workedHours = $row[15];
                        $material = $row[19];

                        if (empty($data[$createDate->format('d.m.Y')])) {
                            $data[$createDate->format('d.m.Y')] = [
                                $branchNumber => [
                                    'orders' => [
                                        $orderNumber => [
                                            'wageRate' => $wageRate,
                                            'workTotal' => $workTotal,
                                            'total' => $total,
                                            'invoiceNumber' => $invoiceNumber,
                                            'stock' => $stock,
                                            'workersQuantity' => $workersQuantity,
                                            'workedHours' => $workedHours,
                                            'material' => $material,
                                        ],
                                    ],
                                    'invoiceNumber' => $invoiceNumber,
                                ],
                            ];
                        } else {
                            if (empty($data[$createDate->format('d.m.Y')][$branchNumber])) {
                                $data[$createDate->format('d.m.Y')][$branchNumber] = [
                                    'orders' => [
                                        $orderNumber => [
                                            'wageRate' => $wageRate,
                                            'workTotal' => $workTotal,
                                            'total' => $total,
                                            'invoiceNumber' => $invoiceNumber,
                                            'stock' => $stock,
                                            'workersQuantity' => $workersQuantity,
                                            'workedHours' => $workedHours,
                                            'material' => $material,
                                        ],
                                    ],
                                    'invoiceNumber' => $invoiceNumber,
                                ];
                            } else {
                                $data[$createDate->format('d.m.Y')][$branchNumber]['orders'][$orderNumber] = [
                                    'wageRate' => $wageRate,
                                    'workTotal' => $workTotal,
                                    'total' => $total,
                                    'invoiceNumber' => $invoiceNumber,
                                    'stock' => $stock,
                                    'workersQuantity' => $workersQuantity,
                                    'workedHours' => $workedHours,
                                    'material' => $material,
                                ];
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                echo $e->getMessage();
            }
            $index++;
        }

        $aaa = 1;
        fclose($file);
    }
}
