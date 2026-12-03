<?php

namespace Database\Seeders;

use App\Models\Queue;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'admin@rs.com',
            'password' => bcrypt('password'),
        ]);

        $statuses = [
            1 => 'done',
            2 => 'done',
            3 => 'done',
            4 => 'called',   
            5 => 'waiting',
            6 => 'waiting',
            7 => 'waiting',
            8 => 'waiting',
            9 => 'waiting',
            10 => 'waiting',
        ];

        foreach ($statuses as $number => $status) {
            Queue::create([
                'queue_number' => $number,
                'status'       => $status,
                
                'called_by'    => in_array($status, ['done', 'called']) ? $admin->id : null,
            ]);
        }
    }
}