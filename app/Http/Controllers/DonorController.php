<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Services\BloodBankService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function store(Request $request, BloodBankService $bloodBankService): RedirectResponse
    {
        $donorNationalId = $request->input('donor_national_id');

        if (is_string($donorNationalId)) {
            $request->merge([
                'donor_national_id' => $bloodBankService->formatDonorId($donorNationalId),
            ]);
        }

        $validated = $request->validate([
            'donor_national_id' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9]+$/', 'unique:donors,donor_national_id'],
            'donor_name' => ['required', 'string', 'max:150'],
            'blood_type' => ['required', 'in:A,B,AB,O'],
            'rh_factor' => ['required', 'in:+,-'],
        ]);

        Donor::create($validated);

        return redirect()
            ->route('operations.index')
            ->with('status', 'Donor registered.');
    }
}
