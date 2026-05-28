<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        User::where('role', User::ROLE_SUPER_ADMIN)->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Create default super admin
        User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@scholink.local',
            'login_id' => 'superadmin',
            'password' => bcrypt('SuperAdmin@2024'),
            'role' => User::ROLE_SUPER_ADMIN,
            'super_admin_id' => 1, // Mark as super admin
            'school_id' => null, // No school for super admin
            'is_active' => true,
        ]);

        $this->command->info('✅ Super Admin created successfully!');
        $this->command->info('   Login ID: superadmin');
        $this->command->info('   Email: superadmin@scholink.local');
        $this->command->info('   Password: SuperAdmin@2024 (Please change on first login!)');
    }
}
