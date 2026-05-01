<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Hash;

class AdminsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('1234567');
        $admin = new Admin;
        $admin->name = 'Amit Shah';
        $admin->role = 'superadmin';
        $admin->mobile = '6380126973';
        $admin->email = 'admin@nodemart.in';
        
        $admin->password = $password;
        $admin->image="jioihdsdhhio";
        $admin->status= 1;
        $admin->save();

        // $password = Hash::make('2345678');
        // $admin = new Admin;
        // $admin->name = 'Amit Gupta';
        // $admin->role = 'subadmin';
        // $admin->mobile = '9700000000';
        // $admin->email = 'amit@admin.com';
        // $admin->password = $password;
        // $admin->status = 1;
        // $admin->save();

        // $password = Hash::make('3456789');
        // $admin = new Admin;
        // $admin->name = 'John';
        // $admin->role = 'subadmin';
        // $admin->mobile = '9600000000';
        // $admin->email = 'john@admin.com';
        // $admin->password = $password;
        // $admin->status = 1;
        // $admin->save();
    }
}
