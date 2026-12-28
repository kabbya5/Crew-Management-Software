<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Operational master data only. No demo crew/users or production passwords. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MaritimeRanksSeeder::class);
    }
}
