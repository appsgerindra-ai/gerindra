<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\LandingLeader;

class LandingLeaderSeeder extends Seeder
{
    public function run()
    {
        // Clear existing to avoid duplicates if re-run (optional, or just use create)
        // LandingLeader::truncate(); 

        $leaders = [
            // DPD
            [
                'name' => 'Danang Wicaksana Sulistya',
                'position' => 'Ketua DPD',
                'type' => 'dpd',
                'region_id' => null,
                'gender' => 'L',
                'order' => 1,
            ],
            [
                'name' => 'M. Lisman Pujakusuma',
                'position' => 'Ketua Fraksi DPRD DIY',
                'type' => 'dpd',
                'region_id' => null,
                'gender' => 'L',
                'order' => 2,
            ],
            [
                'name' => 'Anton Prabu Semendawai',
                'position' => 'Wakil Ketua DPRD DIY',
                'type' => 'dpd',
                'region_id' => null,
                'gender' => 'L',
                'order' => 3,
            ],
            [
                'name' => 'Nur Subiyantoro',
                'position' => 'Sekretaris Fraksi',
                'type' => 'dpd',
                'region_id' => null,
                'gender' => 'L',
                'order' => 4,
            ],

            // DPC Sleman
            [
                'name' => 'Joko Widodo',
                'position' => 'Ketua DPC',
                'type' => 'dpc',
                'region_id' => 'sleman',
                'gender' => 'L',
                'order' => 1,
            ],

            // DPC Kota Yogyakarta
            [
                'name' => 'RM. Sinarbiyat Nujanat',
                'position' => 'Ketua DPC',
                'type' => 'dpc',
                'region_id' => 'kota',
                'gender' => 'L',
                'order' => 1,
            ],

            // DPC Bantul
            [
                'name' => 'Datin Wisnu Pranyoto',
                'position' => 'Ketua DPC',
                'type' => 'dpc',
                'region_id' => 'bantul',
                'gender' => 'L',
                'order' => 1,
            ],

            // DPC Kulon Progo
            [
                'name' => 'Lajiyo Yok Mulyono',
                'position' => 'Ketua DPC',
                'type' => 'dpc',
                'region_id' => 'kulonprogo',
                'gender' => 'L',
                'order' => 1,
            ],

            // DPC Gunungkidul
            [
                'name' => 'Purwanto, ST',
                'position' => 'Ketua DPC',
                'type' => 'dpc',
                'region_id' => 'gunungkidul',
                'gender' => 'L',
                'order' => 1,
            ],
        ];

        foreach ($leaders as $leader) {
            LandingLeader::updateOrCreate(
                [
                    'name' => $leader['name'],
                    'type' => $leader['type'],
                    'region_id' => $leader['region_id']
                ], 
                $leader
            );
        }
    }
}
