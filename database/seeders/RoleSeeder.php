<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Basic Permissions examples
        $p1 = Permission::create(['name' => 'manage tenants', 'guard_name' => 'web']);
        $p2 = Permission::create(['name' => 'manage users', 'guard_name' => 'web']);
        $p3 = Permission::create(['name' => 'upload documents', 'guard_name' => 'web']);
        $p4 = Permission::create(['name' => 'delete documents', 'guard_name' => 'web']);
        $p5 = Permission::create(['name' => 'validate documents', 'guard_name' => 'web']);

        // SaaS Roles
        Role::create(['name' => 'Super-admin SaaS', 'guard_name' => 'web']);

        // Tenant Roles
        $adminRole = Role::create(['name' => 'Admin tenant', 'guard_name' => 'web']);
        Role::create(['name' => 'Gestionnaire', 'guard_name' => 'web']);
        Role::create(['name' => 'Contributeur', 'guard_name' => 'web']);
        Role::create(['name' => 'Lecteur', 'guard_name' => 'web']);
        Role::create(['name' => 'Lecteur externe', 'guard_name' => 'web']);

        $adminRole->givePermissionTo([$p2, $p3, $p4, $p5]);
    }
}
