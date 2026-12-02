<?php

namespace App\Http\Controllers;

use App\Models\HospitalRequest as HospitalRequestModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HospitalRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hospital_id' => ['required', 'integer', 'exists:hospitals,id'],
            'request_date' => ['required', 'date', 'before_or_equal:today'],
            'blood_type' => ['required', 'in:A,B,AB,O'],
            'rh_factor' => ['required', 'in:+,-'],
            'units_requested' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        HospitalRequestModel::create($validated);

        return redirect()
            ->route('operations.index')
            ->with('status', 'Hospital request recorded.');
    }
}
