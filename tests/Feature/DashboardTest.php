<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Donor;
use App\Models\Hospital;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_page_loads(): void
    {
        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/dashboard');

        $response->assertOk();
        $response->assertSeeText('Blood Bank Dashboard');
        $response->assertDontSeeText('Book an appointment');
        $response->assertSeeText('Admin');
        $response->assertDontSee('Verify your mobile number');
        $response->assertSee('Dashboard navigation', false);
        $response->assertSee(route('operations.index'));
        $response->assertSee('href="#dashboard"', false);
        $response->assertSee('href="#appointments"', false);
        $response->assertSee('href="#health-indicators"', false);
        $response->assertSee('href="#distribution-activity"', false);
        $response->assertSee('href="#blood-stock"', false);
        $response->assertSee('rel="stylesheet"', false);
        $response->assertSee('type="module"', false);
    }

    public function test_patient_dashboard_shows_read_only_reports_but_hides_inventory_management(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $anotherPatient = User::factory()->create(['role' => 'patient']);
        Appointment::factory()->for($patient)->create([
            'service' => 'Patient own appointment',
        ]);
        Appointment::factory()->for($anotherPatient)->create([
            'service' => 'Other patient appointment',
        ]);

        $response = $this->actingAs($patient)
            ->get(route('dashboard'));

        $response->assertOk()
            ->assertSeeText('Book an appointment')
            ->assertSeeText('My appointments')
            ->assertDontSeeText('Clear all appointments')
            ->assertDontSeeText('Admin')
            ->assertSeeText('Patient own appointment')
            ->assertDontSeeText('Other patient appointment')
            ->assertDontSeeText($anotherPatient->email)
            ->assertDontSeeText('Manage inventory')
            ->assertSee('href="#health-indicators"', false)
            ->assertSee('href="#distribution-activity"', false)
            ->assertSee('href="#blood-stock"', false)
            ->assertSeeText('Available stock')
            ->assertSeeText('Recent distribution activity')
            ->assertSeeText('Open hospital requests')
            ->assertDontSeeText('Revenue')
            ->assertDontSeeText('Registered user accounts');
    }

    public function test_patient_hospital_choices_are_separate_from_the_admin_hospital_list(): void
    {
        $adminHospital = Hospital::create([
            'hospital_name' => 'Admin Inventory Hospital',
            'province' => 'Negros Occidental',
            'visible_to_patients' => false,
            'visible_to_admin' => true,
        ]);
        $patient = User::factory()->create(['role' => 'patient']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($patient)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('Corazon Locsin Montelibano Memorial Regional Hospital')
            ->assertSeeText('Bacolod Adventist Medical Center')
            ->assertSeeText('Riverside Medical Center, Inc.')
            ->assertDontSeeText($adminHospital->hospital_name);

        $this->actingAs($admin)
            ->get(route('operations.index'))
            ->assertOk()
            ->assertSeeText($adminHospital->hospital_name)
            ->assertDontSeeText('Corazon Locsin Montelibano Memorial Regional Hospital')
            ->assertDontSeeText('Bacolod Adventist Medical Center')
            ->assertDontSeeText('Riverside Medical Center, Inc.');
    }

    public function test_patient_distribution_report_does_not_expose_donor_names_or_admin_controls(): void
    {
        $this->seed(DatabaseSeeder::class);
        $donorName = (string) Donor::query()->value('donor_name');
        $patient = User::factory()->create(['role' => 'patient']);

        $this->assertNotSame('', $donorName);

        $this->actingAs($patient)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('Recent distribution activity')
            ->assertSeeText('Available stock')
            ->assertSeeText('Community General Hospital')
            ->assertDontSeeText($donorName)
            ->assertDontSee(route('operations.index'), false)
            ->assertDontSee(route('operations.blood-bags.store'), false);
    }

    public function test_admin_sees_all_appointments_and_requester_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $firstPatient = User::factory()->create([
            'name' => 'First Appointment Patient',
            'email' => 'first-patient@example.com',
        ]);
        $secondPatient = User::factory()->create([
            'name' => 'Second Appointment Patient',
            'email' => 'second-patient@example.com',
        ]);

        $firstAppointment = Appointment::factory()->for($firstPatient)->create([
            'service' => 'First patient appointment',
        ]);
        $secondAppointment = Appointment::factory()->for($secondPatient)->create([
            'service' => 'Second patient appointment',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('All appointments')
            ->assertSeeText('Clear all appointments')
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSeeText('First Appointment Patient')
            ->assertSeeText('first-patient@example.com')
            ->assertSeeText('First patient appointment')
            ->assertSee(route('appointments.accept', $firstAppointment), false)
            ->assertSeeText('Second Appointment Patient')
            ->assertSeeText('second-patient@example.com')
            ->assertSeeText('Second patient appointment')
            ->assertSee(route('appointments.accept', $secondAppointment), false);
    }

    public function test_dashboard_account_count_uses_users_instead_of_donor_records(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        User::factory()->create();

        foreach (range(1, 4) as $number) {
            Donor::create([
                'donor_national_id' => 'DONOR-'.$number,
                'donor_name' => 'Donor '.$number,
                'blood_type' => 'O',
                'rh_factor' => '+',
            ]);
        }

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSeeText('Registered user accounts')
            ->assertSee('<span>Accounts</span>', false)
            ->assertSee('<p class="stat-value">2</p>', false);
    }

    public function test_pending_appointments_show_admin_approval_waiting_and_cancel_actions(): void
    {
        $user = User::factory()->create();
        $pendingAppointment = Appointment::factory()->for($user)->create();
        $cancelledAppointment = Appointment::factory()->for($user)->create([
            'status' => 'Cancelled',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertDontSeeText('Pay now');
        $response->assertSee(route('appointments.cancel', $pendingAppointment), false);
        $response->assertDontSee(route('appointments.cancel', $cancelledAppointment), false);
        $response->assertSeeText('Cancel');
        $response->assertSeeText('Awaiting admin approval');
    }

    public function test_database_seeder_populates_dashboard_inventory_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseMissing('hospitals', [
            'hospital_name' => 'St. Luke Medical Center',
        ]);

        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('dashboard'));

        $response->assertOk()
            ->assertSeeText('Bags ready for issue')
            ->assertSeeText('Open hospital requests')
            ->assertSeeText('Recent distribution activity')
            ->assertSeeText('775.50');
    }
}
