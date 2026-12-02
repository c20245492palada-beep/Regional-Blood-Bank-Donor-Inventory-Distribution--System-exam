<?php

namespace Database\Seeders;

use App\Models\BloodBag;
use App\Models\DistributionLog;
use App\Models\Donor;
use App\Models\Hospital;
use App\Models\HospitalRequest;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $donors = collect([
                ['DEMO001', 'Maria Santos', 'O', '+'],
                ['DEMO002', 'Juan Dela Cruz', 'A', '-'],
                ['DEMO003', 'Ana Reyes', 'B', '-'],
                ['DEMO004', 'Luis Garcia', 'AB', '-'],
            ])->mapWithKeys(function (array $donor): array {
                $record = Donor::query()->updateOrCreate(
                    ['donor_national_id' => $donor[0]],
                    [
                        'donor_name' => $donor[1],
                        'blood_type' => $donor[2],
                        'rh_factor' => $donor[3],
                    ]
                );

                return [$donor[0] => $record];
            });

            $hospitals = collect([
                'Corazon Locsin Montelibano Memorial Regional Hospital',
                'Community General Hospital',
            ])->mapWithKeys(function (string $hospitalName): array {
                $hospital = Hospital::query()->updateOrCreate([
                    'hospital_name' => $hospitalName,
                ], [
                    'province' => 'Negros Occidental',
                ]);

                return [$hospitalName => $hospital];
            });

            $bagRecords = [
                ['BAG-DEMO-001', 'DEMO001', today()->subDays(2)],
                ['BAG-DEMO-002', 'DEMO002', today()->subDays(3)],
                ['BAG-DEMO-003', 'DEMO003', today()->subDays(4)],
                ['BAG-DEMO-004', 'DEMO001', today()->subDays(5)],
                ['BAG-DEMO-005', 'DEMO004', today()->subDays(6)],
            ];

            $bags = collect($bagRecords)->mapWithKeys(function (array $bag, string $index) use ($donors): array {
                $record = BloodBag::query()->updateOrCreate(
                    ['blood_bag_code' => $bag[0]],
                    [
                        'donor_id' => $donors[$bag[1]]->id,
                        'donation_date' => $bag[2],
                        'status' => in_array($bag[0], ['BAG-DEMO-003', 'BAG-DEMO-005'], true)
                            ? 'Issued'
                            : 'Available',
                    ]
                );

                return [$bag[0] => $record];
            });

            $pendingRequest = HospitalRequest::query()->updateOrCreate([
                'hospital_id' => $hospitals['Corazon Locsin Montelibano Memorial Regional Hospital']->id,
                'request_date' => today(),
                'blood_type' => 'O',
                'rh_factor' => '+',
            ], [
                'units_requested' => 3,
                'status' => 'Pending',
            ]);

            $partialRequest = HospitalRequest::query()->updateOrCreate([
                'hospital_id' => $hospitals['Community General Hospital']->id,
                'request_date' => today()->subDay(),
                'blood_type' => 'AB',
                'rh_factor' => '-',
            ], [
                'units_requested' => 2,
                'status' => 'Partial',
            ]);

            DistributionLog::query()->updateOrCreate(
                ['blood_bag_id' => $bags['BAG-DEMO-003']->id],
                [
                    'hospital_request_id' => $partialRequest->id,
                    'units_issued' => 1,
                    'processing_fee' => '350.00',
                    'status' => 'Completed',
                    'issued_at' => now()->subHours(2),
                ]
            );

            DistributionLog::query()->updateOrCreate(
                ['blood_bag_id' => $bags['BAG-DEMO-005']->id],
                [
                    'hospital_request_id' => $partialRequest->id,
                    'units_issued' => 1,
                    'processing_fee' => '425.50',
                    'status' => 'Completed',
                    'issued_at' => now()->subHours(1),
                ]
            );
        });
    }
}
