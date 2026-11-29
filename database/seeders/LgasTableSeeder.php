<?php
namespace Database\Seeders;

use App\Models\Lga;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class LgasTableSeeder extends Seeder
{

    public function run()
    {
        DB::table('lgas')->delete();

        // Indian districts (demo set) keyed by state name.
        // State IDs are resolved by name so the list stays correct
        // regardless of the order states were seeded in.
        $districts = [
            'Madhya Pradesh' => ['Balaghat', 'Seoni', 'Mandla', 'Chhindwara', 'Jabalpur', 'Bhopal', 'Indore', 'Gwalior', 'Ujjain', 'Sagar'],
            'Maharashtra' => ['Nagpur', 'Gondia', 'Bhandara', 'Wardha', 'Chandrapur'],
            'Chhattisgarh' => ['Raipur', 'Durg', 'Bilaspur', 'Rajnandgaon'],
            'Uttar Pradesh' => ['Lucknow', 'Kanpur Nagar'],
            'Delhi' => ['New Delhi'],
        ];

        foreach ($districts as $stateName => $names) {
            $state = State::where('name', $stateName)->first();

            if (!$state) {
                continue;
            }

            foreach ($names as $name) {
                Lga::create(['state_id' => $state->id, 'name' => $name]);
            }
        }
    }

}
