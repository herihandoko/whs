<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class WorkflowTestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create roles
        $supervisorRole = Role::firstOrCreate(['name' => 'supervisor']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Create test users
        $users = [
            [
                'name' => 'John Requester',
                'email' => 'requester@test.com',
                'password' => Hash::make('password123'),
                'id_lokasi' => 13, // Using available location ID
                'role' => 'supervisor'
            ],
            [
                'name' => 'Sarah Acknowledger',
                'email' => 'acknowledger@test.com',
                'password' => Hash::make('password123'),
                'id_lokasi' => 13, // Using available location ID
                'role' => 'supervisor'
            ],
            [
                'name' => 'Mike Approver',
                'email' => 'approver@test.com',
                'password' => Hash::make('password123'),
                'id_lokasi' => 13, // Using available location ID
                'role' => 'manager'
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@test.com',
                'password' => Hash::make('password123'),
                'id_lokasi' => 13, // Using available location ID
                'role' => 'admin'
            ]
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);
            
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
            
            // Assign role
            if ($role === 'supervisor') {
                $user->assignRole($supervisorRole);
            } elseif ($role === 'manager') {
                $user->assignRole($managerRole);
            } elseif ($role === 'admin') {
                $user->assignRole($adminRole);
            }
        }

        $this->command->info('Workflow test users created successfully!');
        $this->command->info('Test users:');
        $this->command->info('- requester@test.com (password: password123) - Role: Supervisor');
        $this->command->info('- acknowledger@test.com (password: password123) - Role: Supervisor');
        $this->command->info('- approver@test.com (password: password123) - Role: Manager');
        $this->command->info('- admin@test.com (password: password123) - Role: Admin');
    }
}
