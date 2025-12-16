<?php

use App\Enums\VisitTypes;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create visit_types table
        Schema::create('visit_types', function (Blueprint $table) {
            $table->id();
            $table->string('number', 255)->unique();
            $table->string('title', 255);
            $table->string('type', 255)->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('number');
            $table->index('type');
            $table->index('is_active');
        });

        // Insert initial visit types data
        $visitTypes = [
            ['number' => '25/310/001', 'title' => VisitTypes::getLabel(VisitTypes::MOP_CLEANING), 'type' => VisitTypes::MOP_CLEANING, 'is_active' => 1], 
            ['number' => '25/310/002', 'title' => VisitTypes::getLabel(VisitTypes::CUMULATIVE), 'type' => VisitTypes::CUMULATIVE, 'is_active' => 1], 
            ['number' => '25/310/003', 'title' => VisitTypes::getLabel(VisitTypes::PENNY_HOTLINE), 'type' => VisitTypes::PENNY_HOTLINE, 'is_active' => 1],
            ['number' => '25/310/004', 'title' => VisitTypes::getLabel(VisitTypes::PENNY_PRESTAVBY), 'type' => VisitTypes::PENNY_PRESTAVBY, 'is_active' => 1],
            ['number' => '25/310/005', 'title' => VisitTypes::getLabel(VisitTypes::CLEANING_FREEZERS), 'type' => VisitTypes::CLEANING_FREEZERS, 'is_active' => 1], 
            ['number' => '25/310/002', 'title' => VisitTypes::getLabel(VisitTypes::REGULAR), 'type' => VisitTypes::REGULAR, 'is_active' => 1], 
            ['number' => '25/310/007', 'title' => VisitTypes::getLabel(VisitTypes::PRESTAVBY_MALE_AKCE), 'type' => VisitTypes::PRESTAVBY_MALE_AKCE, 'is_active' => 1],
            ['number' => '25/310/007', 'title' => VisitTypes::getLabel(VisitTypes::LIDL_GU), 'type' => VisitTypes::LIDL_GU, 'is_active' => 1],
            ['number' => '25/310/008', 'title' => VisitTypes::getLabel(VisitTypes::MALE_ZAKAZKY), 'type' => VisitTypes::MALE_ZAKAZKY, 'is_active' => 1],
            ['number' => '25/310/009', 'title' => VisitTypes::getLabel(VisitTypes::VOZOVY_PARK), 'type' => VisitTypes::VOZOVY_PARK, 'is_active' => 1],
            ['number' => '25/310/010', 'title' => VisitTypes::getLabel(VisitTypes::RETAIL_REZIE), 'type' => VisitTypes::RETAIL_REZIE, 'is_active' => 1],
            ['number' => '25/310/011', 'title' => VisitTypes::getLabel(VisitTypes::CESKA_POSTA), 'type' => VisitTypes::CESKA_POSTA, 'is_active' => 1],
            ['number' => '25/310/012', 'title' => VisitTypes::getLabel(VisitTypes::LIDL_UKLID_STRECH), 'type' => VisitTypes::LIDL_UKLID_STRECH, 'is_active' => 1],
            ['number' => '25/310/013', 'title' => VisitTypes::getLabel(VisitTypes::CESTY_AG), 'type' => VisitTypes::CESTY_AG, 'is_active' => 1],
            ['number' => '25/310/015', 'title' => VisitTypes::getLabel(VisitTypes::KAUFLAND), 'type' => VisitTypes::KAUFLAND, 'is_active' => 1],
            ['number' => '25/310/016', 'title' => VisitTypes::getLabel(VisitTypes::GLOBUS_MONTAZNI), 'type' => VisitTypes::GLOBUS_MONTAZNI, 'is_active' => 1],
            ['number' => '25/310/017', 'title' => VisitTypes::getLabel(VisitTypes::RETAIL_120), 'type' => VisitTypes::RETAIL_120, 'is_active' => 1],
            ['number' => '25/310/018', 'title' => VisitTypes::getLabel(VisitTypes::RETAIL_130), 'type' => VisitTypes::RETAIL_130, 'is_active' => 1],
            ['number' => '25/310/019', 'title' => VisitTypes::getLabel(VisitTypes::RETAIL_140), 'type' => VisitTypes::RETAIL_140, 'is_active' => 1],
            ['number' => '25/310/020', 'title' => VisitTypes::getLabel(VisitTypes::GLOBUS_VYBALOVANI), 'type' => VisitTypes::GLOBUS_VYBALOVANI, 'is_active' => 1],
            ['number' => '25/310/021', 'title' => VisitTypes::getLabel(VisitTypes::PENNY_LETNI_UDRZBA), 'type' => VisitTypes::PENNY_LETNI_UDRZBA, 'is_active' => 1],
            ['number' => '25/310/022', 'title' => VisitTypes::getLabel(VisitTypes::ARK_MOVE), 'type' => VisitTypes::ARK_MOVE, 'is_active' => 1],
            ['number' => '25/310/023', 'title' => VisitTypes::getLabel(VisitTypes::RETAIL_150), 'type' => VisitTypes::RETAIL_150, 'is_active' => 1],
            ['number' => '25/310/002', 'title' => VisitTypes::getLabel(VisitTypes::ACCIDENT), 'type' => VisitTypes::ACCIDENT, 'is_active' => 1],
            ['number' => '25/320/034', 'title' => VisitTypes::getLabel(VisitTypes::HOSPITALITY_REZIE), 'type' => VisitTypes::HOSPITALITY_REZIE, 'is_active' => 1],
            ['number' => '25/330/001', 'title' => VisitTypes::getLabel(VisitTypes::LIDL_SEMILY), 'type' => VisitTypes::LIDL_SEMILY, 'is_active' => 1],
            ['number' => '25/330/006', 'title' => VisitTypes::getLabel(VisitTypes::REZIE_STAVBA), 'type' => VisitTypes::REZIE_STAVBA, 'is_active' => 1],
            ['number' => '25/330/009', 'title' => VisitTypes::getLabel(VisitTypes::STAVBA_AUTA), 'type' => VisitTypes::STAVBA_AUTA, 'is_active' => 1],
            ['number' => '25/330/010', 'title' => VisitTypes::getLabel(VisitTypes::VILLA_BREVNOV), 'type' => VisitTypes::VILLA_BREVNOV, 'is_active' => 1],
            ['number' => '25/330/011', 'title' => VisitTypes::getLabel(VisitTypes::LIDL_OLBRACHTOVA), 'type' => VisitTypes::LIDL_OLBRACHTOVA, 'is_active' => 1],
            ['number' => '25/340/003', 'title' => VisitTypes::getLabel(VisitTypes::REZIE_AUTA), 'type' => VisitTypes::REZIE_AUTA, 'is_active' => 1],
            ['number' => '25/340/004', 'title' => VisitTypes::getLabel(VisitTypes::REINOLD), 'type' => VisitTypes::REINOLD, 'is_active' => 1],
            ['number' => '25/340/005', 'title' => VisitTypes::getLabel(VisitTypes::PLASTKO), 'type' => VisitTypes::PLASTKO, 'is_active' => 1],
        ];

        $timestamp = now();
        foreach ($visitTypes as &$visitType) {
            $visitType['created_at'] = $timestamp;
            $visitType['updated_at'] = $timestamp;
        }

        DB::table('visit_types')->insert($visitTypes);

        // 2. Drop old attendance_wage_rates table and create new structure
        Schema::dropIfExists('attendance_wage_rates');

        Schema::create('attendance_wage_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('visit_type_id');
            $table->string('type', 255)->nullable();
            $table->float('amount')->nullable(false);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('visit_type_id')->references('id')->on('visit_types')->onDelete('cascade');
        });

        // 3. Create employee_wage_rates table
        Schema::create('employee_wage_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_type_id')->constrained('visit_types')->onDelete('cascade');
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->float('amount');
            $table->timestamps();
            $table->softDeletes();
        });

        // 4. Add fixed price fields to visits_schedule table
        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->boolean('is_fixed_price')->default(false)->after('type');
            $table->float('fixed_price_amount')->nullable()->after('is_fixed_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove fixed price fields from visits_schedule
        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->dropColumn(['is_fixed_price', 'fixed_price_amount']);
        });

        // Drop tables in reverse order
        Schema::dropIfExists('employee_wage_rates');
        Schema::dropIfExists('attendance_wage_rates');
        
        // Recreate old attendance_wage_rates structure
        Schema::create('attendance_wage_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('attendance_id')->nullable();
            $table->unsignedBigInteger('wage_rate_id')->nullable();
            $table->foreign('attendance_id')->references('id')->on('shift_attendance');
            $table->foreign('wage_rate_id')->references('id')->on('wage_rates');
            $table->timestamps();
        });

        Schema::dropIfExists('visit_types');
    }
};

