<?php

namespace Tests\Feature;

use App\Models\FuelLog;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleFuelLogTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->admin()->create([
            'name' => 'Alan Thomas',
            'username' => 'Alan@marwadi',
            'email' => 'alan@fuellog.local',
            'password' => 'Alan@7331',
        ]);
    }

    public function test_only_admin_can_login_and_access_admin_panel(): void
    {
        $admin = $this->createAdmin();
        $regularUser = User::factory()->create([
            'username' => 'guestuser',
            'email' => 'guest@fuellog.local',
            'password' => 'Secret@123',
            'is_admin' => false,
        ]);

        // Non-admin cannot log in
        $this->post(route('login.submit'), [
            'login' => 'guestuser',
            'password' => 'Secret@123',
        ])->assertSessionHasErrors('login');
        $this->assertGuest();

        // Non-admin session is rejected by admin middleware
        $this->actingAs($regularUser)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        // Admin can log in using Admin ID (username)
        $this->post(route('login.submit'), [
            'login' => 'Alan@marwadi',
            'password' => 'Alan@7331',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Welcome back, Alan Thomas');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_change_id_and_password_and_login_with_new_credentials(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Change Admin ID');

        // Change Admin ID & Email
        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Alan Thomas Admin',
                'username' => 'Alan@fleet',
                'email' => 'alan.fleet@fuellog.local',
                'current_password' => 'Alan@7331',
            ])
            ->assertRedirect(route('admin.settings'));

        // Change Password
        $this->actingAs($admin)
            ->put(route('admin.password.update'), [
                'current_password' => 'Alan@7331',
                'password' => 'NewPass@999',
                'password_confirmation' => 'NewPass@999',
            ])
            ->assertRedirect(route('admin.settings'));

        $this->post(route('logout'));

        // Old password fails
        $this->post(route('login.submit'), [
            'login' => 'Alan@fleet',
            'password' => 'Alan@7331',
        ])->assertSessionHasErrors('login');

        // New Admin ID + new password succeeds
        $this->post(route('login.submit'), [
            'login' => 'Alan@fleet',
            'password' => 'NewPass@999',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin->fresh());
    }

    public function test_can_create_view_edit_and_delete_vehicle(): void
    {
        $this->actingAs($this->createAdmin());

        $this->get(route('vehicles.create'))->assertOk();

        $response = $this->post(route('vehicles.store'), [
            'registration_number' => 'gj-07-xy-1234',
            'make' => 'Maruti',
            'model' => 'Baleno',
            'year' => 2024,
            'vehicle_type' => 'Hatchback',
            'fuel_type' => 'Petrol',
            'tank_capacity' => 37.00,
            'status' => 'Active',
            'notes' => 'Test car',
        ]);

        $vehicle = Vehicle::firstOrFail();
        $this->assertSame('GJ-07-XY-1234', $vehicle->registration_number);
        $response->assertRedirect(route('vehicles.show', $vehicle));

        $this->get(route('vehicles.index'))
            ->assertOk()
            ->assertSee('GJ-07-XY-1234');

        $this->get(route('vehicles.edit', $vehicle))
            ->assertOk()
            ->assertSee('Baleno');

        $this->put(route('vehicles.update', $vehicle), [
            'registration_number' => 'GJ-07-XY-1234',
            'make' => 'Maruti',
            'model' => 'Baleno Alpha',
            'year' => 2024,
            'vehicle_type' => 'Hatchback',
            'fuel_type' => 'Petrol',
            'tank_capacity' => 37.00,
            'status' => 'Maintenance',
            'notes' => 'Updated notes',
        ])->assertRedirect(route('vehicles.show', $vehicle));

        $this->assertDatabaseHas('vehicles', [
            'id' => $vehicle->id,
            'model' => 'Baleno Alpha',
            'status' => 'Maintenance',
        ]);

        $this->delete(route('vehicles.destroy', $vehicle))
            ->assertRedirect(route('vehicles.index'));

        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);
    }

    public function test_can_create_view_edit_and_delete_fuel_log_with_auto_calculations(): void
    {
        $this->actingAs($this->createAdmin());

        $vehicle = Vehicle::create([
            'registration_number' => 'GJ-01-AA-1111',
            'make' => 'Honda',
            'model' => 'City',
            'year' => 2023,
            'vehicle_type' => 'Sedan',
            'fuel_type' => 'Petrol',
            'status' => 'Active',
        ]);

        FuelLog::create([
            'vehicle_id' => $vehicle->id,
            'log_date' => '2026-10-01',
            'previous_odometer' => 10000,
            'odometer_reading' => 10400,
            'fuel_quantity' => 25.00,
            'price_per_unit' => 105.00,
            'total_cost' => 2625.00,
            'fuel_type' => 'Petrol',
            'is_full_tank' => true,
        ]);

        $this->get(route('fuel-logs.create'))->assertOk();

        $response = $this->post(route('fuel-logs.store'), [
            'vehicle_id' => $vehicle->id,
            'log_date' => '2026-10-15',
            'previous_odometer' => '',
            'odometer_reading' => 10850,
            'fuel_quantity' => 30.00,
            'price_per_unit' => 106.00,
            'total_cost' => '',
            'fuel_type' => 'Petrol',
            'fuel_station' => 'IndianOil Highway',
            'is_full_tank' => '1',
            'driver_name' => 'Alan Thomas',
            'receipt_number' => 'REC-101',
        ]);

        $response->assertRedirect(route('fuel-logs.index'));

        $created = FuelLog::where('odometer_reading', 10850)->firstOrFail();
        $this->assertSame(10400, $created->previous_odometer);
        $this->assertSame('3180.00', $created->total_cost);
        $this->assertSame(450, $created->distance_traveled);
        $this->assertSame(15.0, $created->fuel_efficiency);

        $this->get(route('fuel-logs.show', $created))
            ->assertOk()
            ->assertSee('IndianOil Highway')
            ->assertSee('15.00 km/L');

        $this->get(route('fuel-logs.edit', $created))
            ->assertOk()
            ->assertSee('REC-101');

        $this->put(route('fuel-logs.update', $created), [
            'vehicle_id' => $vehicle->id,
            'log_date' => '2026-10-15',
            'previous_odometer' => 10400,
            'odometer_reading' => 10900,
            'fuel_quantity' => 25.00,
            'price_per_unit' => 106.00,
            'total_cost' => 2650.00,
            'fuel_type' => 'Petrol',
            'fuel_station' => 'Shell Station',
            'is_full_tank' => '1',
            'driver_name' => 'Alan Thomas',
            'receipt_number' => 'REC-101-B',
        ])->assertRedirect(route('fuel-logs.show', $created));

        $this->assertDatabaseHas('fuel_logs', [
            'id' => $created->id,
            'odometer_reading' => 10900,
            'fuel_station' => 'Shell Station',
        ]);

        $this->delete(route('fuel-logs.destroy', $created))
            ->assertRedirect(route('fuel-logs.index'));

        $this->assertDatabaseMissing('fuel_logs', ['id' => $created->id]);
    }

    public function test_odometer_cannot_be_lower_than_previous_odometer(): void
    {
        $this->actingAs($this->createAdmin());

        $vehicle = Vehicle::create([
            'registration_number' => 'GJ-02-BB-2222',
            'make' => 'Toyota',
            'model' => 'Innova',
            'vehicle_type' => 'SUV',
            'fuel_type' => 'Diesel',
            'status' => 'Active',
        ]);

        $response = $this->post(route('fuel-logs.store'), [
            'vehicle_id' => $vehicle->id,
            'log_date' => '2026-11-01',
            'previous_odometer' => 50000,
            'odometer_reading' => 49500,
            'fuel_quantity' => 20.00,
            'price_per_unit' => 95.00,
            'fuel_type' => 'Diesel',
        ]);

        $response->assertSessionHasErrors('odometer_reading');
    }

    public function test_can_purge_obsolete_fuel_logs_by_age_and_selection(): void
    {
        $this->actingAs($this->createAdmin());

        $vehicle = Vehicle::create([
            'registration_number' => 'GJ-03-CC-3333',
            'make' => 'Tata',
            'model' => 'Nexon',
            'vehicle_type' => 'SUV',
            'fuel_type' => 'Diesel',
            'status' => 'Active',
        ]);

        $oldLog = FuelLog::create([
            'vehicle_id' => $vehicle->id,
            'log_date' => Carbon::today()->subDays(120)->format('Y-m-d'),
            'odometer_reading' => 12000,
            'fuel_quantity' => 20,
            'price_per_unit' => 95,
            'total_cost' => 1900,
            'fuel_type' => 'Diesel',
        ]);

        $recentLog = FuelLog::create([
            'vehicle_id' => $vehicle->id,
            'log_date' => Carbon::today()->subDays(5)->format('Y-m-d'),
            'odometer_reading' => 12400,
            'fuel_quantity' => 22,
            'price_per_unit' => 95,
            'total_cost' => 2090,
            'fuel_type' => 'Diesel',
        ]);

        $this->delete(route('fuel-logs.purge'), [
            'older_than_days' => 90,
        ])->assertRedirect(route('fuel-logs.index'));

        $this->assertDatabaseMissing('fuel_logs', ['id' => $oldLog->id]);
        $this->assertDatabaseHas('fuel_logs', ['id' => $recentLog->id]);

        $this->delete(route('fuel-logs.purge'), [
            'selected_ids' => [$recentLog->id],
        ])->assertRedirect(route('fuel-logs.index'));

        $this->assertDatabaseMissing('fuel_logs', ['id' => $recentLog->id]);
    }
}
