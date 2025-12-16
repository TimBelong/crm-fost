<?php

namespace App\Console\Commands;

use App\Models\Materials;
use App\Repositories\MaterialsRepository;
use Illuminate\Console\Command;

class ExportMaterials extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:export-materials';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected function clearPrice(mixed $price)
    {
        $packagePrice = str_replace(' ', '', $price);
        $packagePrice = str_replace('€', '', $packagePrice);
        $packagePrice = str_replace('Kč', '', $packagePrice);

        return $packagePrice;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        /** @var MaterialsRepository $repository */
        $repository = app(MaterialsRepository::class);
        $this->info('Exporting materials...');

        $filename = storage_path('data/materials.csv');
        $file = fopen($filename, 'r');

        $index = 0;
        while (($row = fgetcsv($file, 5000, ';')) !== false) {
            if ($index > 0) {
                $materialName = $row[0];
                $packageSize = !empty($row[3]) ? $row[3] : '1';
                $packagePrice = !empty($row[2]) ? $this->clearPrice($row[2]) : '0';
                $packageAbsolutSize = !empty($row[4]) ? $row[4] : $packageSize;
                $packageAbsolutPrice = !empty($row[5]) ? $this->clearPrice($row[5]) : $packagePrice;

                $material = $repository->findByName(trim($materialName));

                $params = [
                    'package_size' => $packageSize,
                    'package_price' => $packagePrice,
                    'package_absolut_size' => $packageAbsolutSize,
                    'package_absolut_price' => $packageAbsolutPrice,
                ];

                if ($material instanceof Materials) {
                    $material->update($params);
                } else {
                    $repository->create($params);
                }
            }

            $index++;
        }
        fclose($file);

        $this->info('Materials exported successfully.');
    }
}
