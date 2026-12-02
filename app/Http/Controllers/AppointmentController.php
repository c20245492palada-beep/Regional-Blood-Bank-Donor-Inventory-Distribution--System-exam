<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validated();
        $service = config('appointments.services')[$validated['service']];

        $appointment = Appointment::create([
            'user_id' => $user->getAuthIdentifier(),
            'hospital_id' => $validated['hospital_id'],
            'service' => $service['name'],
            'appointment_date' => $validated['appointment_date'],
            'fee' => $service['fee'],
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Appointment submitted. Please wait for administrator approval.');
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $appointment = $request->user()->appointments()
            ->whereKey($appointment->getKey())
            ->firstOrFail();

        if ($appointment->status !== 'Pending') {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Only pending appointments can be cancelled.');
        }

        $appointment->update(['status' => 'Cancelled']);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Appointment cancelled.');
    }

    public function accept(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless($request->user() instanceof User && $request->user()->isAdmin(), 403);

        if ($appointment->status !== 'Pending') {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Only pending appointment requests can be accepted.');
        }

        $appointment->update(['status' => 'Approved']);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Appointment request accepted.');
    }

    public function clear(Request $request): RedirectResponse
    {
        abort_unless($request->user() instanceof User && $request->user()->isAdmin(), 403);

        $deletedCount = Appointment::query()->delete();
        $recordLabel = $deletedCount === 1 ? 'appointment record' : 'appointment records';

        return redirect()
            ->route('dashboard')
            ->with('status', "{$deletedCount} {$recordLabel} cleared.");
    }
}
