<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $hospitalName = $request->input('hospital_name');

        if (is_string($hospitalName)) {
            $request->merge(['hospital_name' => trim($hospitalName)]);
        }

        $validated = $request->validate([
            'hospital_name' => ['required', 'string', 'max:150', 'unique:hospitals,hospital_name'],
        ]);

        Hospital::create([
            ...$validated,
            'province' => 'Negros Occidental',
        ]);

        return redirect()
            ->route('operations.index')
            ->with('status', 'Hospital registered.');
    }
}
