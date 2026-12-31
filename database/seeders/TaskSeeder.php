<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::create([
            'title' => 'Complete Laravel Assignment',
            'details' => 'Finish Week 8 Laravel database task.',
            'done' => false,
        ]);

        Task::create([
            'title' => 'Learn PHP',
            'details' => 'Practice PHP functions and arrays.',
            'done' => true,
        ]);

        Task::create([
            'title' => 'Study Database',
            'details' => 'Understand database migrations.',
            'done' => false,
        ]);

        Task::create([
            'title' => 'Practice Eloquent',
            'details' => 'Learn CRUD operations in Laravel.',
            'done' => false,
        ]);

        Task::create([
            'title' => 'Prepare Project',
            'details' => 'Organize Campus Hub project files.',
            'done' => true,
        ]);
    }
}
