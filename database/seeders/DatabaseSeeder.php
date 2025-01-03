<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\User;
use App\Models\UserIdentify;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
  
    public function run(): void
    {   
      

        $role2 = ['admin','skm'];
        foreach($role2 as $name_role){
            $role = Role::create(['name' => $name_role]);
        }
        $name = 'test';
        $role = ['admin','skm'];
        $permission = Permission::create(['name' => $name,'guard_name' => 'web']);
        foreach($role as $name_role){
            $user = User::factory()->create([
                'name' =>  $name_role,
                'email' => str($name_role)->replace(' ','').'@'.str(str($name)->replace(' ',''))->lower().'.com',
                'password' => 'password'
            ]);
            $user->assignRole($name_role);
            $user->givePermissionTo($permission->name);
        }
    }
}
