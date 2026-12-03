<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory Operations | Blood Bank</title>
    <style>
        :root {
            --bg: #f5f1f6;
            --panel: #fff;
            --primary: #8a3d78;
            --primary-dark: #6e2859;
            --text: #2e2033;
            --muted: #73657b;
            --line: rgba(95, 62, 87, 0.16);
            --success: #166534;
            --danger: #9f1239;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 32px 18px 56px;
            background: linear-gradient(180deg, #f7f1f5 0%, #f1edf2 100%);
            color: var(--text);
            font-family: "Segoe UI", Tahoma, sans-serif;
        }

        .operations-shell {
            display: grid;
            gap: 20px;
            width: min(1180px, 100%);
            margin: 0 auto;
        }

        .page-header, .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        h1, h2, p { margin-top: 0; }
        h1 { margin-bottom: 5px; font-size: clamp(1.7rem, 4vw, 2.4rem); }
        h2 { margin-bottom: 0; font-size: 1.15rem; }
        .page-header p, .muted, .empty-state { color: var(--muted); }
        .page-header p, .empty-state { margin-bottom: 0; }

        .back-link, .submit-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 15px;
            border: 0;
            border-radius: 10px;
            background: var(--primary-dark);
            color: #fff;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .panel {
            display: grid;
            gap: 18px;
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: var(--panel);
            box-shadow: 0 12px 28px rgba(40, 18, 33, 0.05);
        }

        .workflow-grid, .records-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            align-items: start;
        }

        .operation-form {
            display: grid;
            gap: 13px;
        }

        .operation-form label {
            display: grid;
            gap: 6px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .operation-form input, .operation-form select {
            width: 100%;
            min-height: 43px;
            padding: 9px 11px;
            border: 1px solid var(--line);
            border-radius: 9px;
            background: #fbf8fb;
            color: var(--text);
            font: inherit;
        }

        .operation-form input:focus, .operation-form select:focus {
            outline: 3px solid rgba(138, 61, 120, 0.18);
            border-color: var(--primary);
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .flash-message, .form-errors {
            padding: 13px 15px;
            border-radius: 10px;
            background: #dcfce7;
            color: var(--success);
        }

        .form-errors {
            display: grid;
            gap: 5px;
            background: #ffe4e6;
            color: var(--danger);
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 11px 9px; border-bottom: 1px solid var(--line); white-space: nowrap; }
        th { color: var(--muted); font-size: 0.78rem; letter-spacing: 0.06em; text-transform: uppercase; }
        td { font-size: 0.92rem; }

        @media (max-width: 760px) {
            body { padding: 22px 12px 36px; }
            .workflow-grid, .records-grid { grid-template-columns: 1fr; }
            .page-header { align-items: flex-start; }
            .panel { padding: 17px; }
        }

        @media (max-width: 440px) {
            .page-header { flex-direction: column-reverse; }
            .field-grid { grid-template-columns: 1fr; }
            th, td { padding: 9px 7px; }
        }
    </style>
</head>
<body>
    <main class="operations-shell">
        <header class="page-header">
            <div>
                <h1>Inventory &amp; Distribution</h1>
                <p>Register blood donors, record stock and hospital requests, then distribute compatible units.</p>
            </div>
            <a class="back-link" href="{{ route('dashboard') }}">Back to dashboard</a>
        </header>

        @if (session('status'))
            <div class="flash-message" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="form-errors" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="workflow-grid" aria-label="Blood bank workflows">
            <article class="panel">
                <div class="panel-header"><h2>Register donor</h2></div>
                <form class="operation-form" method="POST" action="{{ route('operations.donors.store') }}">
                    @csrf
                    <label>
                        Donor ID
                        <input name="donor_national_id" value="{{ old('donor_national_id') }}" maxlength="50" required>
                    </label>
                    <label>
                        Donor name
                        <input name="donor_name" value="{{ old('donor_name') }}" maxlength="150" required>
                    </label>
                    <div class="field-grid">
                        <label>
                            Blood type
                            <select name="blood_type" required>
                                <option value="">Select type</option>
                                @foreach (['A', 'B', 'AB', 'O'] as $bloodType)
                                    <option value="{{ $bloodType }}" @selected(old('blood_type') === $bloodType)>{{ $bloodType }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            RH factor
                            <select name="rh_factor" required>
                                <option value="">Select RH</option>
                                <option value="+" @selected(old('rh_factor') === '+')>Positive (+)</option>
                                <option value="-" @selected(old('rh_factor') === '-')>Negative (-)</option>
                            </select>
                        </label>
                    </div>
                    <button class="submit-button" type="submit">Save donor</button>
                </form>
            </article>

            <article class="panel">
                <div class="panel-header"><h2>Register hospital</h2></div>
                <form class="operation-form" method="POST" action="{{ route('operations.hospitals.store') }}">
                    @csrf
                    <label>
                        Hospital name
                        <input name="hospital_name" value="{{ old('hospital_name') }}" maxlength="150" required>
                    </label>
                    <button class="submit-button" type="submit">Save hospital</button>
                </form>
            </article>

            <article class="panel">
                <div class="panel-header"><h2>Add blood stock</h2></div>
                @if ($donors->isEmpty())
                    <p class="empty-state">Register a donor before adding a blood bag.</p>
                @else
                    <form class="operation-form" method="POST" action="{{ route('operations.blood-bags.store') }}">
                        @csrf
                        <label>
                            Donor
                            <select name="donor_id" required>
                                <option value="">Select donor</option>
                                @foreach ($donors as $donor)
                                    <option value="{{ $donor->id }}" @selected((string) old('donor_id') === (string) $donor->id)>
                                        {{ $donor->donor_name }} — {{ $donor->blood_type }}{{ $donor->rh_factor }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <div class="field-grid">
                            <label>
                                Blood bag code
                                <input name="blood_bag_code" value="{{ old('blood_bag_code') }}" maxlength="80" required>
                            </label>
                            <label>
                                Donation date
                                <input type="date" name="donation_date" value="{{ old('donation_date', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required>
                            </label>
                        </div>
                        <button class="submit-button" type="submit">Add to stock</button>
                    </form>
                @endif
            </article>

            <article class="panel">
                <div class="panel-header"><h2>New hospital request</h2></div>
                @if ($hospitals->isEmpty())
                    <p class="empty-state">Register a hospital before recording its request.</p>
                @else
                    <form class="operation-form" method="POST" action="{{ route('operations.hospital-requests.store') }}">
                        @csrf
                        <label>
                            Hospital
                            <select name="hospital_id" required>
                                <option value="">Select hospital</option>
                                @foreach ($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}" @selected((string) old('hospital_id') === (string) $hospital->id)>
                                        {{ $hospital->hospital_name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <div class="field-grid">
                            <label>
                                Request date
                                <input type="date" name="request_date" value="{{ old('request_date', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required>
                            </label>
                            <label>
                                Units requested
                                <input type="number" name="units_requested" value="{{ old('units_requested', 1) }}" min="1" max="1000" required>
                            </label>
                        </div>
                        <div class="field-grid">
                            <label>
                                Blood type
                                <select name="blood_type" required>
                                    <option value="">Select type</option>
                                    @foreach (['A', 'B', 'AB', 'O'] as $bloodType)
                                        <option value="{{ $bloodType }}" @selected(old('blood_type') === $bloodType)>{{ $bloodType }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label>
                                RH factor
                                <select name="rh_factor" required>
                                    <option value="">Select RH</option>
                                    <option value="+" @selected(old('rh_factor') === '+')>Positive (+)</option>
                                    <option value="-" @selected(old('rh_factor') === '-')>Negative (-)</option>
                                </select>
                            </label>
                        </div>
                        <button class="submit-button" type="submit">Record request</button>
                    </form>
                @endif
            </article>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2>Hospital requests awaiting approval</h2>
                <span class="muted">{{ $pendingApprovalRequests->count() }} request(s)</span>
            </div>
            @if ($pendingApprovalRequests->isEmpty())
                <p class="empty-state">No hospital requests are waiting for approval.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Hospital</th><th>Request date</th><th>Blood group</th><th>Units</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingApprovalRequests as $hospitalRequest)
                                <tr>
                                    <td>{{ $hospitalRequest->hospital->hospital_name }}</td>
                                    <td>{{ $hospitalRequest->request_date->format('d M Y') }}</td>
                                    <td>{{ $hospitalRequest->blood_type }}{{ $hospitalRequest->rh_factor }}</td>
                                    <td>{{ $hospitalRequest->units_requested }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('operations.hospital-requests.approve', $hospitalRequest) }}">
                                            @csrf
                                            <button class="submit-button" type="submit">Approve request</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="panel">
            <div class="panel-header"><h2>Distribute blood unit</h2></div>
            @if ($availableBags->isEmpty() || $openRequests->isEmpty())
                <p class="empty-state">Distribution needs at least one available blood bag and one open hospital request.</p>
            @else
                <form class="operation-form" method="POST" action="{{ route('operations.distributions.store') }}">
                    @csrf
                    <div class="field-grid">
                        <label>
                            Available blood bag
                            <select name="blood_bag_id" required>
                                <option value="">Select a unit</option>
                                @foreach ($availableBags as $bag)
                                    <option value="{{ $bag->id }}" @selected((string) old('blood_bag_id') === (string) $bag->id)>
                                        {{ $bag->blood_bag_code }} — {{ $bag->donor->donor_name }} ({{ $bag->donor->blood_type }}{{ $bag->donor->rh_factor }})
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            Open hospital request
                            <select name="hospital_request_id" required>
                                <option value="">Select a request</option>
                                @foreach ($openRequests as $hospitalRequest)
                                    <option value="{{ $hospitalRequest->id }}" @selected((string) old('hospital_request_id') === (string) $hospitalRequest->id)>
                                        {{ $hospitalRequest->hospital->hospital_name }} — {{ $hospitalRequest->blood_type }}{{ $hospitalRequest->rh_factor }}, {{ $hospitalRequest->units_requested }} unit(s), {{ $hospitalRequest->status }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <label>
                        Processing fee
                        <input type="number" name="processing_fee" value="{{ old('processing_fee', '0.00') }}" min="0" max="99999999.99" step="0.01" required>
                    </label>
                    <button class="submit-button" type="submit">Distribute one unit</button>
                </form>
            @endif
        </section>

        <section class="records-grid" aria-label="Inventory and requests">
            <article class="panel">
                <div class="panel-header">
                    <h2>Available stock</h2>
                    <span class="muted">{{ $availableBags->count() }} unit(s)</span>
                </div>
                @if ($availableBags->isEmpty())
                    <p class="empty-state">No available blood bags yet.</p>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Bag</th><th>Donor</th><th>Group</th></tr></thead>
                            <tbody>
                                @foreach ($availableBags as $bag)
                                    <tr>
                                        <td>{{ $bag->blood_bag_code }}</td>
                                        <td>{{ $bag->donor->donor_name }}</td>
                                        <td>{{ $bag->donor->blood_type }}{{ $bag->donor->rh_factor }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>

            <article class="panel">
                <div class="panel-header">
                    <h2>Open hospital requests</h2>
                    <span class="muted">{{ $openRequests->count() }} request(s)</span>
                </div>
                @if ($openRequests->isEmpty())
                    <p class="empty-state">No open hospital requests.</p>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Hospital</th><th>Blood group</th><th>Units</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach ($openRequests as $hospitalRequest)
                                    <tr>
                                        <td>{{ $hospitalRequest->hospital->hospital_name }}</td>
                                        <td>{{ $hospitalRequest->blood_type }}{{ $hospitalRequest->rh_factor }}</td>
                                        <td>{{ $hospitalRequest->units_requested }}</td>
                                        <td>{{ $hospitalRequest->status }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>
        </section>

        <section class="panel">
            <div class="panel-header"><h2>Recent distribution activity</h2></div>
            @if ($recentDistributions->isEmpty())
                <p class="empty-state">No distribution records yet.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Bag</th><th>Donor</th><th>Hospital</th><th>Units</th><th>Fee</th><th>Date</th></tr></thead>
                        <tbody>
                            @foreach ($recentDistributions as $distribution)
                                <tr>
                                    <td>{{ $distribution->bloodBag->blood_bag_code }}</td>
                                    <td>{{ $distribution->bloodBag->donor->donor_name }}</td>
                                    <td>{{ $distribution->hospitalRequest->hospital->hospital_name }}</td>
                                    <td>{{ $distribution->units_issued }}</td>
                                    <td>{{ number_format((float) $distribution->processing_fee, 2) }}</td>
                                    <td>{{ $distribution->issued_at->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>
</body>
</html>
