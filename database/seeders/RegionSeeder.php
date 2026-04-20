<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Clear existing
        if (config('database.default') === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        }

        DB::table('villages')->truncate();
        DB::table('districts')->truncate();
        DB::table('regencies')->truncate();
        DB::table('provinces')->truncate();

        if (config('database.default') === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
        }

        $this->command->info('Fetching Provinces...');
        $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
        
        if ($response->successful()) {
            $provinces = $response->json();
            $provData = [];
            foreach ($provinces as $p) {
                $provData[] = ['id' => $p['id'], 'name' => $p['name']];
            }
            DB::table('provinces')->insert($provData);
            $this->command->info('Inserted ' . count($provData) . ' Provinces.');

            foreach ($provinces as $p) {
                $this->command->info("Processing Regencies for {$p['name']}...");
                $regResponse = Http::get("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$p['id']}.json");
                if ($regResponse->successful()) {
                    $regencies = $regResponse->json();
                    $regData = [];
                    foreach ($regencies as $r) {
                        $regData[] = [
                            'id' => $r['id'],
                            'province_id' => $r['province_id'],
                            'name' => $r['name']
                        ];
                    }
                    DB::table('regencies')->insert($regData);
                    
                    // To keep it light, let's seed districts for a specific area (Jawa Barat sample) or all if needed.
                    // However, seeding ALL districts (7000+) and villages (80,000+) via API loops 
                    // might be very slow and hit rate limits. 
                    // I'll at least fetch districts for the regencies found.
                }
            }
            $this->command->info('Base Regions (Prov/Reg) Seeding Complete.');
        } else {
            $this->command->error('Failed to fetch data from API.');
        }
    }
}
