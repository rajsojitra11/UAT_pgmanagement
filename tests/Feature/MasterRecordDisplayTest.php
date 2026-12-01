<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\City\Models\City;
use Modules\Country\Models\Country;
use Modules\PgManagement\Models\PgManagement;
use Modules\Room\Models\RoomCategory;
use Modules\State\Models\State;
use Modules\User\Models\User;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->createRoleWithPermissions('Master_Display_Test', ['pgmanagement-show', 'room-category-show'], $this->user);
    $this->actingAs($this->user);

    $country = Country::factory()->create();
    $state = State::factory()->create(['country_id' => $country->id]);
    $city = City::factory()->create(['state_id' => $state->id, 'country_id' => $country->id]);

    $this->pg = PgManagement::factory()->create([
        'owner_id' => $this->user->id,
        'country_id' => $country->id,
        'state_id' => $state->id,
        'city_id' => $city->id,
    ]);
});

afterEach(function () {
    $this->user->roles()->detach();
    $this->user->delete();
});

it('returns country state and city names for the pg show response', function () {
    $this->getJson(route('pgmanagement.show', $this->pg->public_id))
        ->assertOk()
        ->assertJsonPath('result.country.name', $this->pg->country->name)
        ->assertJsonPath('result.state.name', $this->pg->state->name)
        ->assertJsonPath('result.city.name', $this->pg->city->name);
});

it('returns the pg name instead of the pg id for the room category show response', function () {
    $category = RoomCategory::factory()->create(['pg_id' => $this->pg->id]);

    $this->getJson(route('room-category.show', $category->public_id))
        ->assertOk()
        ->assertJsonPath('result.pg.pg_name', $this->pg->pg_name);
});
