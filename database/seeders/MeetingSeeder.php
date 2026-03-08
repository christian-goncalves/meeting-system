<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MeetingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('meetings')->insert([
            [
                'id_organization' => 1,
                'title' => 'Reuniao Inicial',
                'description' => 'Reuniao de alinhamento inicial.',
                'meeting_date' => now(),
                'location' => 'Sala Principal',
                'status' => 'scheduled',
                'id_created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
        ]);
    }
}
