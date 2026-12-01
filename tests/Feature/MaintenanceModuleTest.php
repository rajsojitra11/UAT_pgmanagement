<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Complaint\Models\Complaint;
use Modules\Maintenance\Models\Maintenance;
use Modules\PgManagement\Models\PgManagement;
use Modules\Room\Models\Room;
use Modules\Room\Models\RoomCategory;
use Modules\Service\Models\Service;
use Modules\Service\Models\ServiceCategory;
use Modules\User\Models\User;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->createRoleWithPermissions('Maintenance_Test', ['maintenance-list', 'maintenance-show'], $this->user);
    $this->actingAs($this->user);
});

afterEach(function () {
    $this->user->roles()->detach();
    $this->user->delete();
});

it('returns a display formatted maintenance date in the show response', function () {
    $roomCategory = RoomCategory::factory()->create();
    $pg = PgManagement::factory()->create();
    $room = Room::factory()->create(['pg_id' => $pg->id, 'category_id' => $roomCategory->id]);
    $serviceCategory = ServiceCategory::factory()->create();
    $service = Service::factory()->create(['service_category_id' => $serviceCategory->id]);

    $complaint = Complaint::create([
        'complaint_no' => 'CMP-MNT-0001',
        'pg_id' => $pg->id,
        'room_id' => $room->id,
        'service_category_id' => $serviceCategory->id,
        'service_id' => $service->id,
        'complaint_date' => '2025-01-05',
        'note' => 'AC not working',
        'status' => 'resolved',
        'created_by' => $this->user->id,
    ]);

    $maintenance = Maintenance::create([
        'maintenance_no' => 'MNT-TEST-0001',
        'complaint_id' => $complaint->id,
        'cost' => 1500,
        'description' => 'Compressor replaced',
        'maintenance_date' => '2025-01-10',
        'status' => 'completed',
        'created_by' => $this->user->id,
    ]);

    $this->getJson(route('maintenance.show', $maintenance->public_id))
        ->assertOk()
        ->assertJsonPath('result.maintenance_date_formatted', '10-01-2025')
        ->assertJsonPath('result.status', 'completed')
        ->assertJsonPath('result.description', 'Compressor replaced');
});
