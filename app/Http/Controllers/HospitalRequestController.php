<?php

namespace App\Http\Controllers;

use App\Models\HospitalRequest as HospitalRequestModel;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HospitalRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hospital_id' => [
                'required',
                'integer',
                Rule::exists('hospitals', 'id')->where(
                    fn ($query) => $query->where('visible_to_admin', true)
                ),
            ],
            'request_date' => ['required', 'date', 'before_or_equal:today'],
            'blood_type' => ['required', 'in:A,B,AB,O'],
            'rh_factor' => ['required', 'in:+,-'],
            'units_requested' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $hospitalRequest = new HospitalRequestModel($validated);
        $hospitalRequest->approval_status = 'Pending';
        $hospitalRequest->save();

        return redirect()
            ->route('operations.index')
            ->with('status', 'Hospital request submitted for admin approval.');
    }

    public function approve(Request $request, HospitalRequestModel $hospitalRequest): RedirectResponse
    {
        abort_unless($request->user() instanceof User && $request->user()->isAdmin(), 403);

        if ($hospitalRequest->approval_status !== 'Pending') {
            return redirect()
                ->route('operations.index')
                ->with('error', 'Only pending hospital requests can be approved.');
        }

        $hospitalRequest->approval_status = 'Approved';
        $hospitalRequest->save();

        return redirect()
            ->route('operations.index')
            ->with('status', 'Hospital request approved.');
    }
}
