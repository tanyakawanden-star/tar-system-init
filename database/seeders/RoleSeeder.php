<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder{
    public function run(){
        Role::firstOrCreate(['name'=>'employee']);
        Role::firstOrCreate(['name'=>'supervisor']);
        Role::firstOrCreate(['name'=>'md']);
        Role::firstOrCreate(['name'=>'finance']);
        Role::firstOrCreate(['name'=>'admin']);
    }
}
