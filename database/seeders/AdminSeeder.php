<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(['id'=>1],[
            'name' => 'empowerment',
            'email' => 'empowerment@empowerment.com',
            'password' => 'empowerment@#123',
        ]);

        $admin->assignRole('superadmin');
    }
}
