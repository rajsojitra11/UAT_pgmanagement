<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Complaint\Models\Complaint;
use Modules\Email\Models\EmailConfig;
use Modules\FoodMenu\Models\FoodMenu;
use Modules\Maintenance\Models\Maintenance;
use Modules\Noticeboard\Models\Noticeboard;
use Modules\Payment\Models\Payment;
use Modules\PgManagement\Models\PgManagement;
use Modules\Room\Models\Room;
use Modules\Room\Models\RoomCategory;
use Modules\Service\Models\Service;
use Modules\Service\Models\ServiceCategory;
use Modules\Tenant\Models\Tenant;
use Modules\User\Models\User;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->createRoleWithPermissions('Pg_Admin', [
        'complaint-list', 'complaint-create', 'complaint-show', 'complaint-edit', 'complaint-delete',
        'maintenance-list', 'maintenance-create', 'maintenance-show', 'maintenance-edit', 'maintenance-delete',
        'room-list', 'room-create', 'room-show', 'room-edit', 'room-delete',
        'room-category-list', 'room-category-create', 'room-category-show', 'room-category-edit', 'room-category-delete',
        'tenant-list', 'tenant-create', 'tenant-show', 'tenant-edit', 'tenant-delete',
        'noticeboard-list', 'noticeboard-create', 'noticeboard-show', 'noticeboard-edit', 'noticeboard-delete',
        'foodmenu-list', 'foodmenu-create', 'foodmenu-show', 'foodmenu-edit', 'foodmenu-delete',
        'email-list', 'email-create', 'email-edit', 'email-delete',
        'users-list', 'users-create', 'users-edit', 'users-delete',
    ], $this->user);
    $this->actingAs($this->user);

    $this->otherUser = User::factory()->create();
    $this->ownedPg = PgManagement::factory()->create(['owner_id' => $this->user->id]);
    $this->otherPg = PgManagement::factory()->create(['owner_id' => $this->otherUser->id]);

    $this->ownedCategory = RoomCategory::factory()->create(['pg_id' => $this->ownedPg->id]);
    $this->otherCategory = RoomCategory::factory()->create(['pg_id' => $this->otherPg->id]);
    $this->ownedRoom = Room::factory()->create(['pg_id' => $this->ownedPg->id, 'category_id' => $this->ownedCategory->id]);
    $this->otherRoom = Room::factory()->create(['pg_id' => $this->otherPg->id, 'category_id' => $this->otherCategory->id]);

    $this->serviceCategory = ServiceCategory::factory()->create();
    $this->service = Service::factory()->create(['service_category_id' => $this->serviceCategory->id]);
});

afterEach(function () {
    $this->user->roles()->detach();
    $this->user->delete();
    $this->otherUser->delete();
});

it('rejects complaint creation and update for another pg', function () {
    $this->postJson(route('complaint.store'), [
        'pg_id' => $this->otherPg->id,
        'room_id' => $this->otherRoom->id,
        'service_category_id' => $this->serviceCategory->id,
        'service_id' => $this->service->id,
        'complaint_date' => '2026-01-10',
        'note' => 'Cross-pg complaint',
    ])->assertUnprocessable()->assertJsonValidationErrors('pg_id');

    $complaint = Complaint::create([
        'complaint_no' => 'CMP-SCOPE-0001',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $this->ownedRoom->id,
        'service_category_id' => $this->serviceCategory->id,
        'service_id' => $this->service->id,
        'complaint_date' => '2026-01-10',
        'note' => 'Owned complaint',
        'status' => 'pending',
        'created_by' => $this->user->id,
    ]);

    $this->putJson(route('complaint.update', $complaint->public_id), [
        'pg_id' => $this->otherPg->id,
        'room_id' => $this->otherRoom->id,
        'service_category_id' => $this->serviceCategory->id,
        'service_id' => $this->service->id,
        'complaint_date' => '2026-01-10',
        'note' => 'Moved to another pg',
    ])->assertUnprocessable()->assertJsonValidationErrors('pg_id');
});

it('rejects maintenance creation for another pg complaint', function () {
    $complaint = Complaint::factory()->create([
        'complaint_no' => 'CMP-SCOPE-0002',
        'pg_id' => $this->otherPg->id,
        'room_id' => $this->otherRoom->id,
        'service_category_id' => $this->serviceCategory->id,
        'service_id' => $this->service->id,
        'created_by' => $this->otherUser->id,
    ]);

    $this->postJson(route('maintenance.store'), [
        'complaint_id' => $complaint->id,
        'cost' => 500,
        'description' => 'Cross-pg maintenance',
        'maintenance_date' => '2026-01-10',
        'status' => 'pending',
    ])->assertUnprocessable()->assertJsonValidationErrors('complaint_id');
});

it('rejects room and room category creation for another pg', function () {
    $this->postJson(route('room-category.store'), [
        'pg_id' => $this->otherPg->id,
        'category_name' => 'Cross Pg Category',
    ])->assertUnprocessable()->assertJsonValidationErrors('pg_id');

    $this->postJson(route('room.store'), [
        'pg_id' => $this->otherPg->id,
        'category_id' => $this->otherCategory->id,
        'room_no' => 'SCOPE-101',
        'bed_capacity' => 2,
        'rent_amount' => 5000,
    ])->assertUnprocessable()->assertJsonValidationErrors('pg_id');
});

it('rejects tenant creation for another pg', function () {
    $this->postJson(route('tenant.store'), [
        'firstname' => 'Cross',
        'lastname' => 'Tenant',
        'email' => 'cross-pg-tenant@example.test',
        'mobile' => '9000000001',
        'pg_id' => $this->otherPg->id,
        'room_id' => $this->otherRoom->id,
        'bed_no' => 'B1',
        'security_deposit' => 0,
        'id_proof_type' => 'Aadhaar',
        'id_proof_number' => '123412341234',
        'emergency_contact_name' => 'Emergency Contact',
        'emergency_relation' => 'Brother',
        'emergency_contact_number' => '9000000002',
        'status' => 'active',
    ])->assertUnprocessable()->assertJsonValidationErrors('pg_id');
});

it('rejects noticeboard food menu and email config creation for another pg', function () {
    $this->postJson(route('noticeboard.store'), [
        'pg_id' => $this->otherPg->id,
        'title' => 'Cross Pg Notice',
        'notice_type' => 'image',
    ])->assertUnprocessable()->assertJsonValidationErrors('pg_id');

    $this->postJson(route('foodmenu.store'), [
        'pg_id' => $this->otherPg->id,
        'menu_type' => 'weekly',
        'title' => 'Cross Pg Menu',
        'week_start_date' => '2026-01-11',
    ])->assertUnprocessable()->assertJsonValidationErrors('pg_id');

    $this->postJson(route('email.config.store'), [
        'pg_id' => $this->otherPg->id,
        'sender_email' => 'cross-pg@example.test',
        'status' => 'active',
    ])->assertUnprocessable()->assertJsonValidationErrors('pg_id');
});

it('does not expose another pg complaint notice food menu or email config', function () {
    $complaint = Complaint::factory()->create([
        'complaint_no' => 'CMP-SCOPE-0003',
        'pg_id' => $this->otherPg->id,
        'room_id' => $this->otherRoom->id,
        'service_category_id' => $this->serviceCategory->id,
        'service_id' => $this->service->id,
        'created_by' => $this->otherUser->id,
    ]);
    $notice = Noticeboard::factory()->create([
        'pg_id' => $this->otherPg->id,
        'user_id' => $this->otherUser->id,
    ]);
    $menu = FoodMenu::factory()->create([
        'pg_id' => $this->otherPg->id,
        'user_id' => $this->otherUser->id,
    ]);
    $emailConfig = EmailConfig::factory()->create(['pg_id' => $this->otherPg->id]);

    $this->getJson(route('complaint.show', $complaint->public_id))
        ->assertOk()->assertJsonPath('status_code', 404);
    $this->getJson(route('noticeboard.show', $notice->public_id))
        ->assertOk()->assertJsonPath('status_code', 404);
    $this->getJson(route('foodmenu.show', $menu->public_id))
        ->assertOk()->assertJsonPath('status_code', 404);
    $this->getJson(route('email.config.edit', $emailConfig->id))
        ->assertOk()->assertJsonPath('status_code', 404);
});

it('does not expose another pg tenant or its user', function () {
    $targetUser = User::factory()->create();
    $tenant = Tenant::create([
        'user_id' => $targetUser->id,
        'name' => $targetUser->name,
        'email' => $targetUser->email,
        'phone' => '9000000003',
        'pg_id' => $this->otherPg->id,
        'room_id' => $this->otherRoom->id,
        'status' => 'active',
        'created_by' => $this->otherUser->id,
    ]);

    $this->get(route('tenant.show', $tenant->public_id))->assertNotFound();
    $this->get(route('tenant.payment-history', $tenant->public_id))->assertNotFound();
    $this->getJson(route('tenant.payment-history.data', $tenant->public_id))->assertNotFound();
    $this->get(route('users.show', $targetUser->public_id))
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('error', 'User not found');
});

it('renders the tenant detail page with the owned pg assignment', function () {
    $tenant = Tenant::create([
        'user_id' => $this->user->id,
        'name' => 'Owned Tenant Profile',
        'email' => 'owned-tenant-profile@example.test',
        'phone' => '9000000005',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $this->ownedRoom->id,
        'bed_no' => 'B2',
        'checkin_date' => '2026-01-05',
        'monthly_rent' => 7500,
        'security_deposit' => 15000,
        'status' => 'active',
        'created_by' => $this->user->id,
    ]);

    $this->get(route('tenant.show', $tenant->public_id))
        ->assertOk()
        ->assertSee('Owned Tenant Profile')
        ->assertSee('owned-tenant-profile@example.test')
        ->assertSee('9000000005')
        ->assertSee($this->ownedPg->pg_name)
        ->assertSee($this->ownedRoom->room_no)
        ->assertSee('B2')
        ->assertSee('7,500.00')
        ->assertSee('15,000.00')
        ->assertSee('05-01-2026')
        ->assertSee(route('tenant.payment-history', $tenant->public_id), false);
});

it('shows paginated tenant payment history with receipt downloads for verified payments', function () {
    $this->createPermissions(['payment-show']);
    $this->user->givePermissionTo('payment-show');

    $tenant = Tenant::create([
        'user_id' => $this->user->id,
        'name' => 'Payment History Tenant',
        'email' => 'payment-history@example.test',
        'phone' => '9000000006',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $this->ownedRoom->id,
        'status' => 'active',
        'created_by' => $this->user->id,
    ]);

    $verified = Payment::create([
        'tenant_id' => $tenant->id,
        'pg_id' => $this->ownedPg->id,
        'room_id' => $this->ownedRoom->id,
        'payment_date' => '2026-02-10',
        'amount' => 7500,
        'payment_method' => 'UPI',
        'reference_no' => 'RECEIPT-VERIFIED-001',
        'verified' => 'verified',
        'created_by' => $this->user->id,
    ]);

    $pending = Payment::create([
        'tenant_id' => $tenant->id,
        'pg_id' => $this->ownedPg->id,
        'room_id' => $this->ownedRoom->id,
        'payment_date' => '2026-02-09',
        'amount' => 2500,
        'payment_method' => 'Cash',
        'reference_no' => 'PENDING-001',
        'verified' => 'pending',
        'created_by' => $this->user->id,
    ]);

    for ($i = 1; $i <= 9; $i++) {
        Payment::create([
            'tenant_id' => $tenant->id,
            'pg_id' => $this->ownedPg->id,
            'room_id' => $this->ownedRoom->id,
            'payment_date' => '2025-01-0'.$i,
            'amount' => 1000 + $i,
            'payment_method' => 'Cash',
            'reference_no' => 'BULK-'.$i,
            'verified' => 'pending',
            'created_by' => $this->user->id,
        ]);
    }

    $this->get(route('tenant.payment-history', $tenant->public_id))
        ->assertOk()
        ->assertSee('Payment History Tenant')
        ->assertSee('id="table"', false)
        ->assertSee(route('tenant.payment-history.data', $tenant->public_id), false);

    $headers = ['X-Requested-With' => 'XMLHttpRequest'];

    $this->getJson(route('tenant.payment-history.data', [
        'tenant' => $tenant->public_id,
        'draw' => 1,
        'start' => 0,
        'length' => 5,
    ]), $headers)
        ->assertOk()
        ->assertJsonPath('recordsTotal', 11)
        ->assertJsonPath('recordsFiltered', 11)
        ->assertJsonCount(5, 'data');

    $this->getJson(route('tenant.payment-history.data', [
        'tenant' => $tenant->public_id,
        'draw' => 2,
        'start' => 10,
        'length' => 5,
    ]), $headers)
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $verifiedResponse = $this->getJson(route('tenant.payment-history.data', [
        'tenant' => $tenant->public_id,
        'filter_verified' => 'verified',
    ]), $headers)
        ->assertOk()
        ->assertJsonPath('recordsFiltered', 1)
        ->assertSee('RECEIPT-VERIFIED-001');

    $this->assertStringContainsString(route('payment.pdf', $verified->public_id), $verifiedResponse->json('data.0.receipt'));

    $pendingResponse = $this->getJson(route('tenant.payment-history.data', [
        'tenant' => $tenant->public_id,
        'filter_verified' => 'pending',
    ]), $headers)
        ->assertOk()
        ->assertJsonPath('recordsFiltered', 10)
        ->assertSee('PENDING-001');

    $this->assertStringNotContainsString(route('payment.pdf', $pending->public_id), $pendingResponse->json('data.0.receipt'));
    $this->assertStringNotContainsString(route('payment.pdf', $verified->public_id), json_encode($pendingResponse->json('data')));

    $this->get(route('payment.pdf', $verified->public_id))
        ->assertOk()
        ->assertDownload('payment-'.$verified->public_id.'.pdf');

    $this->get(route('payment.pdf', $pending->public_id))->assertForbidden();
});

it('limits tenant edit pg options to pgs owned by the pg admin', function () {
    $tenant = Tenant::create([
        'user_id' => $this->user->id,
        'name' => 'Owned Tenant',
        'email' => 'owned-tenant@example.test',
        'phone' => '9000000004',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $this->ownedRoom->id,
        'status' => 'active',
        'created_by' => $this->user->id,
    ]);

    $this->get(route('tenant.edit', $tenant->public_id))
        ->assertOk()
        ->assertSee($this->ownedPg->pg_name)
        ->assertDontSee($this->otherPg->pg_name);
});

it('filters the room list by the selected owned pg', function () {
    $secondPg = PgManagement::factory()->create(['owner_id' => $this->user->id]);
    $secondCategory = RoomCategory::factory()->create(['pg_id' => $secondPg->id]);
    $secondRoom = Room::factory()->create([
        'pg_id' => $secondPg->id,
        'category_id' => $secondCategory->id,
        'room_no' => 'SCOPE-ROOM-2',
    ]);

    $this->get(route('room.index'))
        ->assertOk()
        ->assertSee($this->ownedPg->pg_name)
        ->assertDontSee($this->otherPg->pg_name);

    $this->getJson(route('room.index', ['filter_pg' => $this->ownedPg->id]), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertJsonFragment(['room_no' => $this->ownedRoom->room_no])
        ->assertJsonMissing(['room_no' => $secondRoom->room_no]);

    $this->getJson(route('room.index', ['filter_pg' => $secondPg->id]), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertJsonFragment(['room_no' => $secondRoom->room_no])
        ->assertJsonMissing(['room_no' => $this->ownedRoom->room_no]);
});

it('limits dropdown lookups to pgs owned by the pg admin', function () {
    $ownedTenantUser = User::factory()->create(['status' => 'Active']);
    $otherTenantUser = User::factory()->create(['status' => 'Active']);

    $ownedTenant = Tenant::create([
        'user_id' => $ownedTenantUser->id,
        'name' => $ownedTenantUser->name,
        'email' => $ownedTenantUser->email,
        'phone' => '9000000011',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $this->ownedRoom->id,
        'status' => 'active',
        'created_by' => $this->user->id,
    ]);
    $otherTenant = Tenant::create([
        'user_id' => $otherTenantUser->id,
        'name' => $otherTenantUser->name,
        'email' => $otherTenantUser->email,
        'phone' => '9000000012',
        'pg_id' => $this->otherPg->id,
        'room_id' => $this->otherRoom->id,
        'status' => 'active',
        'created_by' => $this->otherUser->id,
    ]);

    $ownedComplaint = Complaint::factory()->create([
        'complaint_no' => 'CMP-SCOPE-DROP-0001',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $this->ownedRoom->id,
        'service_category_id' => $this->serviceCategory->id,
        'service_id' => $this->service->id,
        'created_by' => $this->user->id,
    ]);
    $otherComplaint = Complaint::factory()->create([
        'complaint_no' => 'CMP-SCOPE-DROP-0002',
        'pg_id' => $this->otherPg->id,
        'room_id' => $this->otherRoom->id,
        'service_category_id' => $this->serviceCategory->id,
        'service_id' => $this->service->id,
        'created_by' => $this->otherUser->id,
    ]);

    $this->getJson(route('lookup.pg-list'))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $this->ownedPg->id])
        ->assertJsonMissing(['value' => (string) $this->otherPg->id]);

    $this->getJson(route('lookup.rooms-by-pg', ['pg_id' => $this->ownedPg->id]))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $this->ownedRoom->id]);
    $this->getJson(route('lookup.rooms-by-pg', ['pg_id' => $this->otherPg->id]))
        ->assertOk()
        ->assertExactJson([]);

    $this->getJson(route('lookup.tenant-list'))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $ownedTenant->id])
        ->assertJsonMissing(['value' => (string) $otherTenant->id]);

    $this->getJson(route('lookup.complaints-by-pg', ['pg_id' => $this->ownedPg->id]))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $ownedComplaint->id]);
    $this->getJson(route('lookup.complaints-by-pg', ['pg_id' => $this->otherPg->id]))
        ->assertOk()
        ->assertExactJson([]);

    $this->getJson(route('lookup.active-users'))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $ownedTenantUser->id])
        ->assertJsonMissing(['value' => (string) $otherTenantUser->id]);

    $this->getJson(route('room.categories-by-pg', ['pg_id' => $this->ownedPg->id]))
        ->assertOk()
        ->assertJsonFragment(['value' => $this->ownedCategory->id]);
    $this->getJson(route('room.categories-by-pg', ['pg_id' => $this->otherPg->id]))
        ->assertOk()
        ->assertExactJson([]);
});

it('scopes and filters the room dropdown on tenant complaint and maintenance lists', function () {
    $roomA = Room::factory()->create([
        'pg_id' => $this->ownedPg->id,
        'category_id' => $this->ownedCategory->id,
        'room_no' => 'FILTER-ROOM-A',
    ]);
    $roomB = Room::factory()->create([
        'pg_id' => $this->ownedPg->id,
        'category_id' => $this->ownedCategory->id,
        'room_no' => 'FILTER-ROOM-B',
    ]);
    Room::factory()->create([
        'pg_id' => $this->otherPg->id,
        'category_id' => $this->otherCategory->id,
        'room_no' => 'FILTER-ROOM-FOREIGN',
    ]);

    foreach ([route('tenant.index'), route('complaint.index'), route('maintenance.index')] as $url) {
        $this->get($url)
            ->assertOk()
            ->assertSee('id="filterRoom"', false)
            ->assertSee('FILTER-ROOM-A')
            ->assertSee('FILTER-ROOM-B')
            ->assertDontSee('FILTER-ROOM-FOREIGN');
    }

    $this->get(route('tenant.index'))
        ->assertOk()
        ->assertSee('id="view_avatar"', false)
        ->assertSee('formatMoney', false)
        ->assertSee('id="view_status"', false);

    $tenantUserA = User::factory()->create(['status' => 'Active']);
    $tenantUserB = User::factory()->create(['status' => 'Active']);

    Tenant::create([
        'user_id' => $tenantUserA->id,
        'name' => $tenantUserA->name,
        'email' => $tenantUserA->email,
        'phone' => '9110000001',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $roomA->id,
        'status' => 'active',
        'created_by' => $this->user->id,
    ]);
    Tenant::create([
        'user_id' => $tenantUserB->id,
        'name' => $tenantUserB->name,
        'email' => $tenantUserB->email,
        'phone' => '9110000002',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $roomB->id,
        'status' => 'active',
        'created_by' => $this->user->id,
    ]);

    $complaintA = Complaint::factory()->create([
        'complaint_no' => 'CMP-FILTER-A',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $roomA->id,
        'service_category_id' => $this->serviceCategory->id,
        'service_id' => $this->service->id,
        'created_by' => $this->user->id,
    ]);
    $complaintB = Complaint::factory()->create([
        'complaint_no' => 'CMP-FILTER-B',
        'pg_id' => $this->ownedPg->id,
        'room_id' => $roomB->id,
        'service_category_id' => $this->serviceCategory->id,
        'service_id' => $this->service->id,
        'created_by' => $this->user->id,
    ]);

    Maintenance::create([
        'maintenance_no' => 'MNT-FILTER-A',
        'complaint_id' => $complaintA->id,
        'cost' => 100,
        'description' => 'Room A maintenance',
        'maintenance_date' => '2026-01-20',
        'status' => 'pending',
    ]);
    Maintenance::create([
        'maintenance_no' => 'MNT-FILTER-B',
        'complaint_id' => $complaintB->id,
        'cost' => 200,
        'description' => 'Room B maintenance',
        'maintenance_date' => '2026-01-21',
        'status' => 'pending',
    ]);

    $headers = ['X-Requested-With' => 'XMLHttpRequest'];

    $this->getJson(route('tenant.index', ['filter_room' => $roomA->id]), $headers)
        ->assertOk()
        ->assertJsonFragment(['phone' => '9110000001'])
        ->assertJsonMissing(['phone' => '9110000002'])
        ->assertSee('/payment-history', false);

    $this->getJson(route('complaint.index', ['filter_room' => $roomA->id]), $headers)
        ->assertOk()
        ->assertJsonFragment(['complaint_no' => 'CMP-FILTER-A'])
        ->assertJsonMissing(['complaint_no' => 'CMP-FILTER-B']);

    $this->getJson(route('maintenance.index', ['filter_room' => $roomA->id]), $headers)
        ->assertOk()
        ->assertJsonFragment(['maintenance_no' => 'MNT-FILTER-A'])
        ->assertJsonMissing(['maintenance_no' => 'MNT-FILTER-B']);
});
