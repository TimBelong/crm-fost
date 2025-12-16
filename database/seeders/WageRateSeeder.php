<?php

namespace Database\Seeders;

use App\Models\CalendarHoliday;
use App\Models\WageRateRule;
use App\Models\WageRates;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WageRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample wage rates
        $rates = [
            [
                'name' => 'Den (6-22 hod)',
                'amount' => 300.0,
            ],
            [
                'name' => 'Noc/sobota/neděle',
                'amount' => 330.0,
            ],
            [
                'name' => 'Havárie (6-22 hod)',
                'amount' => 350.0,
            ],
            [
                'name' => 'Havárie+noc/sobota/neděle',
                'amount' => 380.0,
            ],
            [
                'name' => 'havárie+noc+sobota/neděle',
                'amount' => 410.0,
            ],
            [
                'name' => 'Státní svátek',
                'amount' => 600.0,
            ],
            [
                'name' => 'Státní svátek+noc',
                'amount' => 630.0,
            ],
            [
                'name' => 'Státní svátek+havárie',
                'amount' => 650.0,
            ],
            [
                'name' => 'Státní svátek+havárie+noc',
                'amount' => 680.0,
            ],
        ];

        foreach ($rates as $rateData) {
            $rate = WageRates::create($rateData);
            
            // Create rules for each rate based on the name
            $this->createRulesForRate($rate);
        }

        // Create sample holidays for 2025
        $this->createSampleHolidays();
    }

    private function createRulesForRate(WageRates $rate): void
    {
        $rateName = $rate->name;
        
        if ($rateName === 'Den (6-22 hod)') {
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'time_start' => '06:00:00',
                'time_end' => '22:00:00',
                'priority' => 10,
            ]);
        }
        
        if ($rateName === 'Noc/sobota/neděle') {
            // Night time (22:00-06:00)
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'time_start' => '22:00:00',
                'time_end' => '06:00:00',
                'priority' => 20,
            ]);
            
            // Weekend days
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'days_mask' => 96, // Saturday (32) + Sunday (64)
                'priority' => 20,
            ]);
        }
        
        if ($rateName === 'Havárie (6-22 hod)') {
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'time_start' => '06:00:00',
                'time_end' => '22:00:00',
                'requires_emergency' => true,
                'priority' => 30,
            ]);
        }
        
        if ($rateName === 'Havárie+noc/sobota/neděle') {
            // Emergency + night
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'time_start' => '22:00:00',
                'time_end' => '06:00:00',
                'requires_emergency' => true,
                'priority' => 40,
            ]);
            
            // Emergency + weekend
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'days_mask' => 96, // Saturday (32) + Sunday (64)
                'requires_emergency' => true,
                'priority' => 40,
            ]);
        }
        
        if ($rateName === 'Státní svátek') {
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'applies_on_holiday' => true,
                'priority' => 50,
            ]);
        }
        
        if ($rateName === 'Státní svátek+noc') {
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'time_start' => '22:00:00',
                'time_end' => '06:00:00',
                'applies_on_holiday' => true,
                'priority' => 60,
            ]);
        }
        
        if ($rateName === 'Státní svátek+havárie') {
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'applies_on_holiday' => true,
                'requires_emergency' => true,
                'priority' => 70,
            ]);
        }
        
        if ($rateName === 'Státní svátek+havárie+noc') {
            WageRateRule::create([
                'wage_rate_id' => $rate->id,
                'time_start' => '22:00:00',
                'time_end' => '06:00:00',
                'applies_on_holiday' => true,
                'requires_emergency' => true,
                'priority' => 80,
            ]);
        }
    }

    private function createSampleHolidays(): void
    {
        $holidays = [
            ['holiday_date' => '2025-01-01', 'name' => 'Nový rok'],
            ['holiday_date' => '2025-04-18', 'name' => 'Velký pátek'],
            ['holiday_date' => '2025-04-21', 'name' => 'Velikonoční pondělí'],
            ['holiday_date' => '2025-05-01', 'name' => 'Svátek práce'],
            ['holiday_date' => '2025-05-08', 'name' => 'Den vítězství'],
            ['holiday_date' => '2025-07-05', 'name' => 'Den slovanských věrozvěstů Cyrila a Metoděje'],
            ['holiday_date' => '2025-07-06', 'name' => 'Den upálení mistra Jana Husa'],
            ['holiday_date' => '2025-09-28', 'name' => 'Den české státnosti'],
            ['holiday_date' => '2025-10-28', 'name' => 'Den vzniku samostatného československého státu'],
            ['holiday_date' => '2025-11-17', 'name' => 'Den boje za svobodu a demokracii'],
            ['holiday_date' => '2025-12-24', 'name' => 'Štědrý den'],
            ['holiday_date' => '2025-12-25', 'name' => '1. svátek vánoční'],
            ['holiday_date' => '2025-12-26', 'name' => '2. svátek vánoční'],
        ];

        foreach ($holidays as $holiday) {
            CalendarHoliday::create($holiday);
        }
    }
}
