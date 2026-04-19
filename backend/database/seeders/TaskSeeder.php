<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::create([
            'title' => 'First Task',
            'description' => 'Seeded task',
            'status' => 'todo',
            'album_number' => '79049'
        ]);

        Task::create([
            'title' => 'Second Task',
            'description' => 'Another seeded task',
            'status' => 'done',
            'album_number' => '79049'
        ]);
    }
}
