<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleHasPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
     public function run()
     {
         $permissions = [
             'read',
             'write',
             'delete',
         ];
         $role = Role::findByName('system');
         $role->givePermissionTo($permissions);

         $permissions = [
             'read',
             'write',
             'delete',
         ];
         $role = Role::findByName('officer');
         $role->givePermissionTo($permissions);

         $permissions = [
             'read',
             'write',
             'delete',
         ];
         $role = Role::findByName('manager');
         $role->givePermissionTo($permissions);

         $permissions = [
             'read',
             'write',
         ];
         $role = Role::findByName('user1');
         $role->givePermissionTo($permissions);

         $permissions = [
             'read',
         ];
         $role = Role::findByName('user2');
         $role->givePermissionTo($permissions);

         $permissions = [
         ];
         $role = Role::findByName('guest');
         $role->givePermissionTo($permissions);

     }
}
