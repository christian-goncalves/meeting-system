<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MeetingActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('meeting_actions')->insert([
            [
                'id_meeting' => 1,
                'id_user' => 1,
                'title' => 'Plano de acao inicial',
                'description' => 'Definir plano de acao inicial.',
                'due_date' => now(),
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
        ]);
    }
}
