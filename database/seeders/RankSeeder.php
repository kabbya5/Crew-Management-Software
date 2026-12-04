<?php

namespace Database\Seeders;

use App\Models\Rank;
use Illuminate\Database\Seeder;

class RankSeeder extends Seeder
{
    public function run(): void
    {
        $ranks = [
            'Master / Captain',
            'Chief Officer',
            'Second Officer',
            'Third Officer',
            'Junior Officer',
            'Deck Cadet',
            'Chief Engineer',
            'Second Engineer',
            'Third Engineer',
            'Fourth Engineer',
            'Fifth Engineer',
            'Junior Engineer',
            'Engine Cadet',
            'Electro-Technical Officer (ETO)',
            'Able Seafarer Deck (AB)',
            'Able Seafarer Engine (ASE)',
            'Oiler',
            'Motorman',
            'Bosun',
            'Chief Cook',
            'Messman',
            'Other',
        ];

        foreach ($ranks as $rank) {
            Rank::firstOrCreate(['name' => $rank]);
        }
    }
}