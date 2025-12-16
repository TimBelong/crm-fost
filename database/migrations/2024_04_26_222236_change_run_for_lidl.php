<?php

use App\Models\ClientBranches;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $branches = ClientBranches::query()
            ->select('client_branches.*')
            ->leftJoin('clients', 'clients.id', '=', 'client_branches.client_id')
            ->where('clients.name', 'Lidl')
            ->get();

        /** @var ClientBranches $branch */
        foreach ($branches as $branch) {
            $branch->setRun(substr($branch->getRun(), -3));
            $branch->setLc(substr($branch->getLc(), -3));
            $branch->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
