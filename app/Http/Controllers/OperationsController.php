<?php

namespace App\Http\Controllers;

use App\Models\BloodBag;
use App\Models\DistributionLog;
use App\Models\Donor;
use App\Models\Hospital;
use App\Models\HospitalRequest;
use Illuminate\View\View;

class OperationsController extends Controller
{
    public function index(): View
    {
        $donors = Donor::query()->orderBy('donor_name')->get();
        $hospitals = Hospital::query()
            ->where('visible_to_admin', true)
            ->orderBy('hospital_name')
            ->get();
        $availableBags = BloodBag::query()
            ->where('status', 'Available')
            ->with('donor')
            ->orderBy('donation_date')
            ->get();
        $pendingApprovalRequests = HospitalRequest::query()
            ->where('approval_status', 'Pending')
            ->with('hospital')
            ->orderBy('request_date')
            ->get();
        $openRequests = HospitalRequest::query()
            ->where('approval_status', 'Approved')
            ->whereIn('status', ['Pending', 'Partial'])
            ->with('hospital')
            ->orderBy('request_date')
            ->get();
        $recentDistributions = DistributionLog::query()
            ->with(['bloodBag.donor', 'hospitalRequest.hospital'])
            ->latest('issued_at')
            ->take(10)
            ->get();

        return view('operations', compact(
            'donors',
            'hospitals',
            'availableBags',
            'pendingApprovalRequests',
            'openRequests',
            'recentDistributions',
        ));
    }
}
