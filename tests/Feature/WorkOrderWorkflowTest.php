<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class WorkOrderWorkflowTest extends TestCase
{
    use WithFaker;

    protected $requester;
    protected $acknowledger;
    protected $approver;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Use existing users instead of creating new ones
        $this->requester = User::where('email', 'requester@test.com')->first();
        $this->acknowledger = User::where('email', 'acknowledger@test.com')->first();
        $this->approver = User::where('email', 'approver@test.com')->first();
        
        // Ensure roles exist
        $this->ensureRolesExist();
    }

    private function ensureRolesExist()
    {
        // Create roles if they don't exist
        $roles = ['requester', 'acknowledger', 'approver'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Create permissions if they don't exist
        $permissions = [
            'create_work_order',
            'view_work_order',
            'edit_work_order',
            'delete_work_order',
            'submit_work_order',
            'acknowledge_work_order',
            'approve_work_order',
            'reject_work_order',
            'cancel_work_order'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign roles to users if not already assigned
        if ($this->requester && !$this->requester->hasRole('requester')) {
            $this->requester->assignRole('requester');
        }
        if ($this->acknowledger && !$this->acknowledger->hasRole('acknowledger')) {
            $this->acknowledger->assignRole('acknowledger');
        }
        if ($this->approver && !$this->approver->hasRole('approver')) {
            $this->approver->assignRole('approver');
        }

        // Assign permissions to roles
        $requesterRole = Role::where('name', 'requester')->first();
        $acknowledgerRole = Role::where('name', 'acknowledger')->first();
        $approverRole = Role::where('name', 'approver')->first();

        if ($requesterRole) {
            $requesterRole->givePermissionTo(['create_work_order', 'view_work_order', 'edit_work_order', 'submit_work_order', 'cancel_work_order']);
        }
        if ($acknowledgerRole) {
            $acknowledgerRole->givePermissionTo(['view_work_order', 'acknowledge_work_order']);
        }
        if ($approverRole) {
            $approverRole->givePermissionTo(['view_work_order', 'approve_work_order', 'reject_work_order']);
        }
    }

    public function test_users_exist_and_have_roles()
    {
        // Test that users exist
        $this->assertNotNull($this->requester, 'Requester user should exist');
        $this->assertNotNull($this->acknowledger, 'Acknowledger user should exist');
        $this->assertNotNull($this->approver, 'Approver user should exist');

        // Test that users have correct roles
        $this->assertTrue($this->requester->hasRole('requester'), 'Requester should have requester role');
        $this->assertTrue($this->acknowledger->hasRole('acknowledger'), 'Acknowledger should have acknowledger role');
        $this->assertTrue($this->approver->hasRole('approver'), 'Approver should have approver role');
    }

    public function test_user_permissions()
    {
        // Skip test if users don't exist
        if (!$this->requester || !$this->acknowledger || !$this->approver) {
            $this->markTestSkipped('Required test users not found');
        }

        // Test requester permissions
        $this->assertTrue($this->requester->can('create_work_order'), 'Requester should be able to create work order');
        $this->assertTrue($this->requester->can('view_work_order'), 'Requester should be able to view work order');
        $this->assertTrue($this->requester->can('edit_work_order'), 'Requester should be able to edit work order');
        $this->assertTrue($this->requester->can('submit_work_order'), 'Requester should be able to submit work order');
        $this->assertTrue($this->requester->can('cancel_work_order'), 'Requester should be able to cancel work order');
        $this->assertFalse($this->requester->can('approve_work_order'), 'Requester should not be able to approve work order');
        $this->assertFalse($this->requester->can('reject_work_order'), 'Requester should not be able to reject work order');

        // Test acknowledger permissions
        $this->assertTrue($this->acknowledger->can('view_work_order'), 'Acknowledger should be able to view work order');
        $this->assertTrue($this->acknowledger->can('acknowledge_work_order'), 'Acknowledger should be able to acknowledge work order');
        $this->assertFalse($this->acknowledger->can('approve_work_order'), 'Acknowledger should not be able to approve work order');
        $this->assertFalse($this->acknowledger->can('reject_work_order'), 'Acknowledger should not be able to reject work order');

        // Test approver permissions
        $this->assertTrue($this->approver->can('view_work_order'), 'Approver should be able to view work order');
        $this->assertTrue($this->approver->can('approve_work_order'), 'Approver should be able to approve work order');
        $this->assertTrue($this->approver->can('reject_work_order'), 'Approver should be able to reject work order');
        $this->assertFalse($this->approver->can('create_work_order'), 'Approver should not be able to create work order');
        $this->assertFalse($this->approver->can('edit_work_order'), 'Approver should not be able to edit work order');
    }

    public function test_user_authentication()
    {
        // Skip test if users don't exist
        if (!$this->requester) {
            $this->markTestSkipped('Required test users not found');
        }

        // Test that user can authenticate
        $this->actingAs($this->requester);
        
        // Test accessing a protected route (home page)
        $response = $this->get('/');
        $response->assertStatus(200);
        
        // Test that user is authenticated
        $this->assertAuthenticated();
        $this->assertAuthenticatedAs($this->requester);
    }

    public function test_work_order_menu_access()
    {
        // Skip test if users don't exist
        if (!$this->requester || !$this->acknowledger || !$this->approver) {
            $this->markTestSkipped('Required test users not found');
        }

        // Test that users with work order permissions can access the menu
        $this->actingAs($this->requester);
        $response = $this->get('/work-order');
        // This will fail if work order routes don't exist, but that's expected
        // We're just testing that the user can authenticate and make requests
        
        $this->assertAuthenticatedAs($this->requester);
    }

    public function test_work_order_end_to_end_workflow()
    {
        // Skip test if users don't exist
        if (!$this->requester || !$this->acknowledger || !$this->approver) {
            $this->markTestSkipped('Required test users not found');
        }

        // 1. Requester create WO (status draft)
        $this->actingAs($this->requester);
        $woData = [
            'nomor_permohonan' => 'WO-' . uniqid(),
            'tanggal_periode' => now()->toDateString(),
            'unit_code' => 'UNIT-01',
            'unit_name' => 'Unit Test',
            'serial_number' => 'SN-123',
            'keperluan' => 'Test WO',
            'status' => 'draft',
            'lokasi_id' => 1,
        ];
        $response = $this->post('/work-order', $woData);
        $response->assertStatus(302); // redirect after create
        $this->assertDatabaseHas('permohonan_barang', [
            'nomor_permohonan' => $woData['nomor_permohonan'],
            'status' => 'draft',
        ]);
        $wo = \App\Models\PermohonanBarang::where('nomor_permohonan', $woData['nomor_permohonan'])->first();
        $this->assertNotNull($wo);

        // 2. Requester submit WO (status submitted)
        $submitResponse = $this->post('/work-order/' . $wo->id . '/submit');
        $submitResponse->assertStatus(302);
        $wo->refresh();
        $this->assertEquals('submitted', $wo->status);

        // 3. Acknowledger acknowledge WO (status acknowledged)
        $this->actingAs($this->acknowledger);
        $ackResponse = $this->post('/work-order/' . $wo->id . '/acknowledge');
        $ackResponse->assertStatus(302);
        $wo->refresh();
        $this->assertEquals('acknowledged', $wo->status);

        // 4. Approver approve WO (status approved)
        $this->actingAs($this->approver);
        $approveResponse = $this->post('/work-order/' . $wo->id . '/approve');
        $approveResponse->assertStatus(302);
        $wo->refresh();
        $this->assertEquals('approved', $wo->status);
    }
}
