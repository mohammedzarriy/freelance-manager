<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage clients',
            'manage projects',
            'manage tasks',
            'manage invoices',
            'manage expenses',
            'manage time entries',
            'view reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Admin Role with all permissions
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Create Freelancer Role with limited permissions
        $freelancerRole = Role::firstOrCreate(['name' => 'Freelancer']);
        $freelancerRole->givePermissionTo([
            'manage projects',
            'manage tasks',
            'manage time entries',
            'manage expenses',
            'view reports',
        ]);

        // Create default admin user
        $admin = User::factory()->create([
            'name'  => 'Admin',
            'email' => 'admin@freelance.com',
        ]);
        $admin->assignRole('Admin');

        // Create a demo freelancer user
        $freelancer = User::factory()->create([
            'name'  => 'Demo Freelancer',
            'email' => 'freelancer@freelance.com',
        ]);
        $freelancer->assignRole('Freelancer');
    }
}
