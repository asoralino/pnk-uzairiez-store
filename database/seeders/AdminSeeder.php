<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Admin::create([
            'name' => 'ShinoAdmin',
            'email' => 'ShinoAmin@pnk-uzairiez.com',
            'password' => Hash::make('092421606'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
    }
}
