<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('settings')->delete();

        $data = [
            ['type' => 'current_session', 'description' => '2026-2027'],
            ['type' => 'system_title', 'description' => 'BPS'],
            ['type' => 'system_name', 'description' => 'Bagde Public School'],
            ['type' => 'term_ends', 'description' => '31/3/2027'],
            ['type' => 'term_begins', 'description' => '1/4/2026'],
            ['type' => 'phone', 'description' => '9876543210'],
            ['type' => 'address', 'description' => 'Waraseoni, Dist. Balaghat, Madhya Pradesh, India'],
            ['type' => 'system_email', 'description' => 'demo@bagdeenterprises.in'],
            ['type' => 'alt_email', 'description' => ''],
            ['type' => 'email_host', 'description' => ''],
            ['type' => 'email_pass', 'description' => ''],
            ['type' => 'lock_exam', 'description' => 0],
            ['type' => 'logo', 'description' => '/images/bagde_public_school_logo_round.png'],
            ['type' => 'next_term_fees_j', 'description' => '20000'],
            ['type' => 'next_term_fees_pn', 'description' => '25000'],
            ['type' => 'next_term_fees_p', 'description' => '25000'],
            ['type' => 'next_term_fees_n', 'description' => '25600'],
            ['type' => 'next_term_fees_s', 'description' => '15600'],
            ['type' => 'next_term_fees_c', 'description' => '1600'],
        ];

        DB::table('settings')->insert($data);

    }
}
