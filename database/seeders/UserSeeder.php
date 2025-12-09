<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder{
    public function run(){
        $a = User::firstOrCreate(['email'=>'admin@example.com'],['name'=>'Admin','password'=>bcrypt('password')]); $a->assignRole('admin');
        $md = User::firstOrCreate(['email'=>'md@example.com'],['name'=>'Managing Director','password'=>bcrypt('password')]); $md->assignRole('md');
        $sup = User::firstOrCreate(['email'=>'supervisor@example.com'],['name'=>'Supervisor','password'=>bcrypt('password')]); $sup->assignRole('supervisor');
        $emp = User::firstOrCreate(['email'=>'employee@example.com'],['name'=>'Employee','password'=>bcrypt('password')]); $emp->assignRole('employee');
    }
}
