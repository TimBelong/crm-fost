<?php

namespace App\Console\Commands;

use App\Clients\Fractal\Client;
use Illuminate\Console\Command;

class FractalFileTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fractal-file-test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $file1 = storage_path('data/file1.pdf');
        $file2 = storage_path('data/file2.pdf');

        $this->info('File 1: ' . $file1);

        $client = app(Client::class);
        /** @var Client $client */
        $response = $client->extractOrder($file1, 'file1.pdf');

        $this->info('File 2: ' . $file2);

        $client = app(Client::class);
        $response = $client->extractOrder($file2, 'file2.pdf');

        $this->info('Done');
    }
}
