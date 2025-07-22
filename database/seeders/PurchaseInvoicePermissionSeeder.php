<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class PurchaseInvoicePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Purchase Invoice permissions
        $permissions = [
            'purchase-invoice-list',
            'purchase-invoice-create',
            'purchase-invoice-edit',
            'purchase-invoice-delete',
            'purchase-invoice-submit',
            'purchase-invoice-acknowledge',
            'purchase-invoice-approve',
            'purchase-invoice-pay',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Get roles
        $superAdmin = Role::where('name', 'super-admin')->first();
        $admin = Role::where('name', 'admin')->first();
        $manager = Role::where('name', 'manager')->first();
        $supervisor = Role::where('name', 'supervisor')->first();
        $approver = Role::where('name', 'approver')->first();
        $acknowledger = Role::where('name', 'acknowledger')->first();
        $requester = Role::where('name', 'requester')->first();
        $staffRequest = Role::where('name', 'staff-request')->first();

        // Assign permissions to roles
        if ($superAdmin) {
            $superAdmin->givePermissionTo($permissions);
        }

        if ($admin) {
            $admin->givePermissionTo($permissions);
        }

        if ($manager) {
            $manager->givePermissionTo([
                'purchase-invoice-list',
                'purchase-invoice-create',
                'purchase-invoice-edit',
                'purchase-invoice-submit',
                'purchase-invoice-acknowledge',
                'purchase-invoice-approve',
                'purchase-invoice-pay',
            ]);
        }

        if ($supervisor) {
            $supervisor->givePermissionTo([
                'purchase-invoice-list',
                'purchase-invoice-create',
                'purchase-invoice-edit',
                'purchase-invoice-submit',
                'purchase-invoice-acknowledge',
            ]);
        }

        if ($approver) {
            $approver->givePermissionTo([
                'purchase-invoice-list',
                'purchase-invoice-approve',
                'purchase-invoice-pay',
            ]);
        }

        if ($acknowledger) {
            $acknowledger->givePermissionTo([
                'purchase-invoice-list',
                'purchase-invoice-acknowledge',
            ]);
        }

        if ($requester) {
            $requester->givePermissionTo([
                'purchase-invoice-list',
                'purchase-invoice-create',
            ]);
        }

        if ($staffRequest) {
            $staffRequest->givePermissionTo([
                'purchase-invoice-list',
                'purchase-invoice-create',
            ]);
        }

        $this->command->info('Purchase Invoice permissions seeded successfully!');
    }
}
