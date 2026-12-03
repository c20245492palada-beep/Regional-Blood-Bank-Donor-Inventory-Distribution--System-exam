<?php

namespace Tests\Feature;

use App\Models\BloodBag;
use App\Models\Donor;
use App\Models\Hospital;
use App\Models\HospitalRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BloodBankOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_cannot_open_inventory_operations(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);

        $this->actingAs($patient)
            ->get(route('operations.index'))
            ->assertForbidden();

        $this->actingAs($patient)
            ->post(route('operations.donors.store'), [])
            ->assertForbidden();

        $this->actingAs($patient)
            ->getJson('/api/blood-bags')
            ->assertForbidden();

        $this->actingAs($patient)
            ->postJson('/api/distribution-logs', [])
            ->assertForbidden();
    }

    public function test_admin_can_open_inventory_operations(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('operations.index'))
            ->assertOk()
            ->assertSeeText('Inventory & Distribution');

        $this->getJson('/api/blood-bags')->assertOk();
    }

    public function test_admin_cannot_record_a_request_for_a_patient_only_hospital(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hospital = Hospital::query()
            ->where('hospital_name', 'Bacolod Adventist Medical Center')
            ->sole();

        $this->actingAs($admin)
            ->post(route('operations.hospital-requests.store'), [
                'hospital_id' => $hospital->id,
                'request_date' => today()->toDateString(),
                'blood_type' => 'O',
                'rh_factor' => '+',
                'units_requested' => 1,
            ])
            ->assertSessionHasErrors('hospital_id');

        $this->assertDatabaseCount('hospital_requests', 0);
    }

    public function test_guest_cannot_open_or_change_inventory_operations(): void
    {
        $this->get(route('operations.index'))
            ->assertRedirect(route('login'));

        $this->post(route('operations.donors.store'), [])
            ->assertRedirect(route('login'));

        $this->getJson('/api/blood-bags')->assertUnauthorized();
        $this->postJson('/api/distribution-logs', [])->assertUnauthorized();

        $this->assertDatabaseCount('donors', 0);
    }

    public function test_authenticated_user_can_register_and_distribute_blood_units(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('operations.index'))
            ->assertOk()
            ->assertSee('Register donor')
            ->assertSee('New hospital request');

        $this->post(route('operations.donors.store'), [
            'donor_national_id' => ' donor-001 ',
            'donor_name' => 'Jordan Rivera',
            'blood_type' => 'O',
            'rh_factor' => '+',
        ])->assertRedirect(route('operations.index'))
            ->assertSessionHas('status', 'Donor registered.');

        $this->assertDatabaseHas('donors', [
            'donor_national_id' => 'DONOR001',
            'donor_name' => 'Jordan Rivera',
            'blood_type' => 'O',
            'rh_factor' => '+',
        ]);

        $donor = Donor::query()->sole();

        $this->post(route('operations.hospitals.store'), [
            'hospital_name' => 'Central Hospital',
        ])->assertRedirect(route('operations.index'))
            ->assertSessionHas('status', 'Hospital registered.');

        $hospital = Hospital::query()
            ->where('hospital_name', 'Central Hospital')
            ->sole();

        $this->post(route('operations.hospital-requests.store'), [
            'hospital_id' => $hospital->id,
            'request_date' => today()->toDateString(),
            'blood_type' => 'O',
            'rh_factor' => '+',
            'units_requested' => 2,
        ])->assertRedirect(route('operations.index'))
            ->assertSessionHas('status', 'Hospital request submitted for admin approval.');

        $hospitalRequest = HospitalRequest::query()->sole();
        $this->assertDatabaseHas('hospital_requests', [
            'id' => $hospitalRequest->id,
            'approval_status' => 'Pending',
        ]);
        $this->get(route('operations.index'))
            ->assertSeeText('Hospital requests awaiting approval')
            ->assertSee(route('operations.hospital-requests.approve', $hospitalRequest), false);

        $this->post(route('operations.blood-bags.store'), [
            'donor_id' => $donor->id,
            'blood_bag_code' => 'BAG-001',
            'donation_date' => today()->toDateString(),
        ])->assertRedirect(route('operations.index'))
            ->assertSessionHas('status', 'Blood bag added to available stock.');

        $firstBag = BloodBag::query()->sole();

        $this->from(route('operations.index'))
            ->post(route('operations.distributions.store'), [
                'blood_bag_id' => $firstBag->id,
                'hospital_request_id' => $hospitalRequest->id,
                'processing_fee' => '10.00',
            ])
            ->assertRedirect(route('operations.index'))
            ->assertSessionHasErrors('hospital_request_id');

        $this->assertDatabaseCount('distribution_logs', 0);
        $this->assertDatabaseHas('blood_bags', [
            'id' => $firstBag->id,
            'status' => 'Available',
        ]);

        $this->post(route('operations.hospital-requests.approve', $hospitalRequest))
            ->assertRedirect(route('operations.index'))
            ->assertSessionHas('status', 'Hospital request approved.');

        $this->assertDatabaseHas('hospital_requests', [
            'id' => $hospitalRequest->id,
            'approval_status' => 'Approved',
        ]);

        $this->post(route('operations.distributions.store'), [
            'blood_bag_id' => $firstBag->id,
            'hospital_request_id' => $hospitalRequest->id,
            'processing_fee' => '10.00',
        ])->assertRedirect(route('operations.index'))
            ->assertSessionHas('status', 'Blood unit distributed and inventory updated.');

        $this->assertDatabaseHas('blood_bags', [
            'id' => $firstBag->id,
            'status' => 'Issued',
        ]);
        $this->assertDatabaseHas('hospital_requests', [
            'id' => $hospitalRequest->id,
            'status' => 'Partial',
        ]);

        $this->post(route('operations.blood-bags.store'), [
            'donor_id' => $donor->id,
            'blood_bag_code' => 'BAG-002',
            'donation_date' => today()->toDateString(),
        ])->assertRedirect(route('operations.index'));

        $secondBag = BloodBag::query()->where('blood_bag_code', 'BAG-002')->sole();

        $this->post(route('operations.distributions.store'), [
            'blood_bag_id' => $secondBag->id,
            'hospital_request_id' => $hospitalRequest->id,
            'processing_fee' => '12.50',
        ])->assertRedirect(route('operations.index'));

        $this->assertDatabaseHas('hospital_requests', [
            'id' => $hospitalRequest->id,
            'status' => 'Fulfilled',
        ]);
        $this->assertDatabaseCount('distribution_logs', 2);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<p class="stat-value">2</p>', false)
            ->assertSee('22.50');
    }

    public function test_incompatible_blood_unit_is_not_distributed(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $donor = Donor::create([
            'donor_national_id' => 'DONOR002',
            'donor_name' => 'Casey Lee',
            'blood_type' => 'B',
            'rh_factor' => '+',
        ]);
        $hospital = Hospital::create(['hospital_name' => 'North Hospital']);
        $bag = BloodBag::create([
            'donor_id' => $donor->id,
            'blood_bag_code' => 'BAG-003',
            'donation_date' => today(),
        ]);
        $hospitalRequest = HospitalRequest::create([
            'hospital_id' => $hospital->id,
            'request_date' => today(),
            'blood_type' => 'A',
            'rh_factor' => '+',
            'units_requested' => 1,
        ]);

        $this->actingAs($user)
            ->from(route('operations.index'))
            ->post(route('operations.distributions.store'), [
                'blood_bag_id' => $bag->id,
                'hospital_request_id' => $hospitalRequest->id,
                'processing_fee' => '10.00',
            ])
            ->assertRedirect(route('operations.index'))
            ->assertSessionHasErrors('blood_bag_id');

        $this->assertDatabaseCount('distribution_logs', 0);
        $this->assertDatabaseHas('blood_bags', [
            'id' => $bag->id,
            'status' => 'Available',
        ]);
        $this->assertDatabaseHas('hospital_requests', [
            'id' => $hospitalRequest->id,
            'status' => 'Pending',
        ]);
    }

    public function test_dashboard_counts_partially_filled_requests_as_open(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        User::factory()->create();
        $hospital = Hospital::create(['hospital_name' => 'West Hospital']);
        HospitalRequest::create([
            'hospital_id' => $hospital->id,
            'request_date' => today(),
            'blood_type' => 'AB',
            'rh_factor' => '-',
            'units_requested' => 2,
            'status' => 'Partial',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<p class="stat-value">1</p>', false);
    }

    public function test_operations_page_escapes_donor_names(): void
    {
        $dangerousName = '<script>alert("xss")</script>';
        Donor::create([
            'donor_national_id' => 'DONOR003',
            'donor_name' => $dangerousName,
            'blood_type' => 'A',
            'rh_factor' => '-',
        ]);

        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('operations.index'));

        $response->assertOk()
            ->assertSee(e($dangerousName), false)
            ->assertDontSee($dangerousName, false);
    }

    public function test_patient_cannot_approve_a_hospital_request(): void
    {
        $hospital = Hospital::create(['hospital_name' => 'Approval Test Hospital']);
        $hospitalRequest = HospitalRequest::create([
            'hospital_id' => $hospital->id,
            'request_date' => today(),
            'blood_type' => 'O',
            'rh_factor' => '+',
            'units_requested' => 1,
        ]);
        $hospitalRequest->approval_status = 'Pending';
        $hospitalRequest->save();

        $this->actingAs(User::factory()->create(['role' => 'patient']))
            ->post(route('operations.hospital-requests.approve', $hospitalRequest))
            ->assertForbidden();

        $this->assertDatabaseHas('hospital_requests', [
            'id' => $hospitalRequest->id,
            'approval_status' => 'Pending',
        ]);
    }

    public function test_admin_cannot_reapprove_an_already_approved_hospital_request(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hospital = Hospital::create(['hospital_name' => 'Approved Request Hospital']);
        $hospitalRequest = HospitalRequest::create([
            'hospital_id' => $hospital->id,
            'request_date' => today(),
            'blood_type' => 'A',
            'rh_factor' => '-',
            'units_requested' => 1,
        ]);

        $this->actingAs($admin)
            ->from(route('operations.index'))
            ->post(route('operations.hospital-requests.approve', $hospitalRequest))
            ->assertRedirect(route('operations.index'))
            ->assertSessionHas('error', 'Only pending hospital requests can be approved.');

        $this->assertDatabaseHas('hospital_requests', [
            'id' => $hospitalRequest->id,
            'approval_status' => 'Approved',
        ]);
    }

    public function test_invalid_donor_blood_group_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post(route('operations.donors.store'), [
                'donor_national_id' => 'DONOR004',
                'donor_name' => 'Morgan Cruz',
                'blood_type' => 'X',
                'rh_factor' => '+',
            ])
            ->assertSessionHasErrors('blood_type');

        $this->assertDatabaseCount('donors', 0);
    }
}
