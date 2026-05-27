<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::factory()->count(5)->create();

        Task::factory()->create([
            'title' => 'Helyszín lefoglalása',
            'description' => 'Foglalás a konferenciateremhez',
            'status' => 'pending',
        ]);

        Task::factory()->create([
            'title' => 'Ügyfél egyeztetés',
            'description' => 'Telefonos meeting',
            'status' => 'in_progress',
        ]);

        Task::factory()->create([
            'title' => 'Eszközbeszerzés',
            'description' => 'Hangfal rendelés',
            'status' => 'completed',
        ]);
    }
}
