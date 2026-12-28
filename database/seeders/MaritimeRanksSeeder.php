<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Approved maritime rank catalogue, not demo candidates. Idempotent and non-destructive. */
class MaritimeRanksSeeder extends Seeder
{
    public function run(): void
    {
        $ranks = [
            'Master / Captain','Chief Officer','Second Officer','Third Officer','Junior Officer',
            'Deck Cadet','Bosun','Able Seafarer Deck (AB)','Ordinary Seaman (OS)','Trainee OS','Deck Fitter',
            'Chief Engineer','Second Engineer','Third Engineer','Fourth Engineer','Fifth Engineer','Junior Engineer',
            'Engine Cadet','Engine Foreman','Motorman','Oiler','Able Seafarer Engine (ASE)','Wiper','Engine Fitter',
            'Welder','Pumpman','Electro-Technical Officer (ETO)','Electrical Engineer','Electrician',
            'Electro-Technical Rating (ETR)','Electrical Cadet','Chief Cook','Second Cook','Assistant Cook',
            'Messman','Steward','Chief Steward','Galley Utility','Cargo Engineer','Gas Engineer','Cargo Officer',
            'Cargo Technician','Tankerman','Tug Master','Tug Chief Officer','Tug Engineer','Offshore Crane Operator',
            'Dynamic Positioning Operator (DPO)','Senior DPO','Rigger','Roustabout',
        ];
        foreach ($ranks as $name) {
            DB::table('ranks')->updateOrInsert(['name'=>$name],['updated_at'=>now()]);
        }
    }
}
