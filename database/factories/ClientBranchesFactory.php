<?php

namespace Database\Factories;

use App\Models\ClientBranches;
use App\Models\Clients;
use App\Models\Companies;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientBranchesFactory extends Factory
{
    protected $model = ClientBranches::class;

    public function definition(): array
    {
        return [
            'client_id' => Clients::factory(),
            'company_id' => Companies::factory(),
        ];
    }
}