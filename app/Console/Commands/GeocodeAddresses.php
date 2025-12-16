<?php

namespace App\Console\Commands;

use App\Models\ClientBranches;
use App\Repositories\ClientBranchesRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GeocodeAddresses extends Command
{
    protected $signature = 'geo:addresses';
    protected $description = 'Geocode multiple addresses using Google Maps API';
    protected string $apiKey = '';

    /**
     * @return int|void
     */
    public function handle()
    {
        $this->apiKey = env('GOOGLE_API_KEY');

        if (empty($this->apiKey)) {
            $this->error('API key is not set. Please set it in the .env file.');

            return;
        }

        $branchRepository = app(ClientBranchesRepository::class);

        $this->info('Geocoding branches...');

        /** @var ClientBranches[] $branches */
        $branches = $branchRepository->all();

        $results = [];

        foreach ($branches as $branch) {
            if (!empty($branch->getLatitude()) && !empty($branch->getLongitude()) || $branch->client?->getName() !== 'Lidl') {
                continue;
            }

            $this->line("Geocoding {$branch->getId()} for {$branch->getName()}...");

            $response = Http::get('https://maps.googleapis.com/maps/api/place/textsearch/json', [
                'query' => $branch->client->getName() . ', ' . $branch->getAddress() . ', ' . $branch->getZip() . ', ' . $branch->getCity(),
                'key' => $this->apiKey
            ]);

            if ($response->ok() && $response['status'] === 'OK') {
                $place = $response['results'][0];
                $lat = $place['geometry']['location']['lat'];
                $lng = $place['geometry']['location']['lng'];
                $name = $place['name'];

                $branch->setLatitude($lat);
                $branch->setLongitude($lng);
                $branch->save();

                $this->info("✔ {$name}: {$lat}, {$lng}");
            } else {
                $this->error("✘ Nothing found");
            }

            usleep(200000); // задержка 200 мс, чтобы избежать троттлинга
        }

        // Сохраняем в CSV
        $filename = 'coordinates.csv';
        $path = storage_path("app/{$filename}");
        $file = fopen($path, 'w');
        fputcsv($file, ['id', 'address', 'lat', 'lng']);
        foreach ($results as $row) {
            fputcsv($file, $row);
        }
        fclose($file);

        $this->info("📝 Results saved to storage/app/{$filename}");

        return Command::SUCCESS;
    }
}