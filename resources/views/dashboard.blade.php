<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blood Bank Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --bg: #f5f1f6;
            --panel: #ffffff;
            --panel-alt: #f9f5f7;
            --primary: #8a3d78;
            --primary-dark: #6e2859;
            --primary-soft: #ead6eb;
            --text: #2e2033;
            --muted: #73657b;
            --line: rgba(95, 62, 87, 0.12);
            --success: #166534;
            --success-soft: #dcfce7;
            --warning: #9a6700;
            --warning-soft: #fef3c7;
            --danger: #9f1239;
            --danger-soft: #ffe4e6;
            --shadow: 0 16px 40px rgba(90, 51, 79, 0.12);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(180deg, #f7f1f5 0%, #f1edf2 100%);
            color: var(--text);
        }

        .app-layout {
            display: grid;
            grid-template-columns: 238px minmax(0, 1fr);
            min-height: 100vh;
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 24px 14px;
            background: #252936;
            color: #f8fafc;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
            color: inherit;
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.35;
            text-decoration: none;
        }

        .sidebar-mark {
            display: grid;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), #b25995);
            color: #fff;
            font-size: 1.5rem;
        }

        .sidebar-nav {
            display: grid;
            gap: 6px;
            margin-top: 36px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 10px;
            color: #cbd0dc;
            font-size: 0.92rem;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-link:hover,
        .sidebar-link:focus-visible {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            outline: none;
        }

        .sidebar-icon {
            width: 20px;
            flex: 0 0 20px;
            color: #d7a4cd;
            text-align: center;
        }

        .page-shell {
            min-width: 0;
            padding: 36px clamp(16px, 3vw, 40px) 56px;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.15rem;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), #b25995);
            color: #fff;
            box-shadow: var(--shadow);
        }

        .account-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(138, 61, 120, 0.08);
            color: var(--primary-dark);
            font-weight: 600;
        }

        .role-badge {
            padding: 3px 8px;
            border-radius: 999px;
            background: var(--primary-dark);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .account-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logout-button {
            border: 0;
            border-radius: 10px;
            padding: 10px 14px;
            background: var(--primary-dark);
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .hero {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            border-radius: 28px;
            padding: 28px 30px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            gap: 18px;
            align-items: center;
            margin-bottom: 26px;
        }

        .hero h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.8rem);
            letter-spacing: -0.04em;
        }

        .hero p {
            margin: 8px 0 0;
            color: rgba(255, 255, 255, 0.78);
            max-width: 620px;
        }

        .hero-badge {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.24);
            padding: 12px 18px;
            border-radius: 16px;
            font-weight: 700;
            white-space: nowrap;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(180px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stats-grid--patient {
            grid-template-columns: repeat(3, minmax(180px, 1fr));
        }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 18px 18px 16px;
            box-shadow: 0 12px 26px rgba(41, 22, 35, 0.04);
        }

        .stat-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--muted);
            font-size: 0.83rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 14px;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 1.1rem;
            background: var(--primary-soft);
        }

        .stat-value {
            font-size: clamp(1.5rem, 2vw, 2.2rem);
            font-weight: 800;
            letter-spacing: -0.04em;
            margin: 0;
        }

        .stat-delta {
            margin-top: 8px;
            color: var(--success);
            font-size: 0.84rem;
            font-weight: 600;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            gap: 22px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: 0 12px 28px rgba(40, 18, 33, 0.04);
        }

        .panel-header {
            padding: 20px 22px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-header--appointments {
            flex-wrap: wrap;
        }

        .panel-header h2 {
            margin: 0;
            font-size: 1.1rem;
        }

        .panel-tag {
            font-size: 0.72rem;
            color: var(--primary);
            background: rgba(138,61,120,0.08);
            border-radius: 999px;
            padding: 7px 10px;
            font-weight: 700;
        }

        .booking-panel {
            overflow: hidden;
        }

        .booking-body {
            padding: 20px 22px 22px;
        }

        .booking-notice,
        .flash-message {
            margin: 18px 22px 0;
            padding: 12px 14px;
            border-radius: 12px;
            color: var(--primary-dark);
            background: rgba(138, 61, 120, 0.08);
            font-size: 0.9rem;
        }

        .form-errors {
            margin: 18px 22px 0;
            padding: 12px 14px;
            border-radius: 12px;
            background: var(--danger-soft);
            color: var(--danger);
            font-size: 0.9rem;
        }

        .flash-message {
            margin: 0 0 22px;
            background: var(--success-soft);
            color: var(--success);
        }

        .flash-message.error {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .appointment-form {
            display: block;
        }

        .booking-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .booking-grid label {
            display: grid;
            gap: 8px;
            font-weight: 600;
            color: var(--text);
        }

        .booking-grid input,
        .booking-grid select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            min-height: 46px;
            padding: 0.8rem 0.9rem;
            background: var(--panel-alt);
            color: var(--text);
            font: inherit;
        }

        .fee-box {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 6px;
            border: 1px solid rgba(138, 61, 120, 0.18);
            background: rgba(138, 61, 120, 0.06);
            border-radius: 16px;
            padding: 16px;
            min-height: 46px;
        }

        .fee-box span {
            font-size: 0.76rem;
            color: var(--muted);
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .fee-box strong {
            font-size: 1.6rem;
            letter-spacing: -0.04em;
            color: var(--primary-dark);
        }

        .booking-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .booking-actions button {
            border: none;
            border-radius: 12px;
            padding: 0.9rem 1.4rem;
            background: linear-gradient(135deg, var(--primary), #b25995);
            color: white;
            font-weight: 700;
            cursor: pointer;
        }

        .cancel-button,
        .clear-appointments-button {
            border: 1px solid var(--danger);
            border-radius: 8px;
            padding: 8px 12px;
            background: var(--danger-soft);
            color: var(--danger);
            font: inherit;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 640px) {
            .booking-grid {
                grid-template-columns: 1fr;
            }

            .account-actions {
                flex-wrap: wrap;
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .appointments-table {
            min-width: 760px;
        }

        .appointments-table--admin {
            min-width: 1050px;
            table-layout: fixed;
        }

        .appointments-table--admin th,
        .appointments-table--admin td {
            padding: 14px 12px;
            vertical-align: middle;
        }

        .appointments-table--admin th:nth-child(1) { width: 26%; }
        .appointments-table--admin th:nth-child(2) { width: 18%; }
        .appointments-table--admin th:nth-child(3) { width: 12%; }
        .appointments-table--admin th:nth-child(4) { width: 11%; }
        .appointments-table--admin th:nth-child(5) { width: 15%; }
        .appointments-table--admin th:nth-child(6) { width: 9%; }
        .appointments-table--admin th:nth-child(7) { width: 9%; }

        .appointments-table--admin td:nth-child(n+3):nth-child(-n+7) {
            white-space: nowrap;
        }

        .appointments-table--admin td:first-child .muted {
            display: block;
            overflow-wrap: anywhere;
        }

        .appointments-table--admin .booking-actions {
            margin-top: 0;
        }

        th, td {
            text-align: left;
            padding: 16px 22px;
            border-bottom: 1px solid var(--line);
        }

        th {
            color: var(--muted);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.72rem;
            letter-spacing: 0.08em;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        td strong {
            display: block;
            color: var(--text);
        }

        .muted {
            color: var(--muted);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .status-completed {
            background: var(--success-soft);
            color: var(--success);
        }

        .stock-list {
            padding: 14px 22px 22px;
        }

        .stock-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--line);
        }

        .stock-item:last-child {
            border-bottom: none;
        }

        .stock-meta {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .blood-badge {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-weight: 800;
            background: var(--primary-soft);
            color: var(--primary-dark);
        }

        .stock-count {
            font-weight: 800;
            font-size: 1.1rem;
        }

        @media (max-width: 980px) {
            .app-layout {
                grid-template-columns: 210px minmax(0, 1fr);
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(180px, 1fr));
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .app-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .sidebar {
                z-index: 10;
                height: auto;
                padding: 14px 16px;
            }

            .sidebar-brand {
                padding: 0;
            }

            .sidebar-nav {
                display: flex;
                gap: 6px;
                overflow-x: auto;
                margin-top: 12px;
                padding-bottom: 2px;
            }

            .sidebar-link {
                flex: 0 0 auto;
                padding: 10px;
                white-space: nowrap;
            }

            .page-shell {
                padding: 20px 14px 36px;
            }

            .topbar, .hero {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar {
                align-items: stretch;
            }

            .account-actions {
                justify-content: space-between;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar">
            <a class="sidebar-brand" href="#dashboard">
                <span class="sidebar-mark" aria-hidden="true">+</span>
                <span>BSIS-3B<br>Blood Bank</span>
            </a>

            <nav class="sidebar-nav" aria-label="Dashboard navigation">
                <a class="sidebar-link" href="#dashboard">
                    <span class="sidebar-icon" aria-hidden="true">⌂</span>
                    <span>Home</span>
                </a>
                <a class="sidebar-link" href="#appointments">
                    <span class="sidebar-icon" aria-hidden="true">◷</span>
                    <span>Appointments</span>
                </a>
                <a class="sidebar-link" href="#health-indicators">
                    <span class="sidebar-icon" aria-hidden="true">▦</span>
                    <span>Overview</span>
                </a>
                <a class="sidebar-link" href="#distribution-activity">
                    <span class="sidebar-icon" aria-hidden="true">⇄</span>
                    <span>Distribution activity</span>
                </a>
                <a class="sidebar-link" href="#blood-stock">
                    <span class="sidebar-icon" aria-hidden="true">◈</span>
                    <span>Blood stock</span>
                </a>
                @if (auth()->user()->isAdmin())
                    <a class="sidebar-link" href="{{ route('operations.index') }}">
                        <span class="sidebar-icon" aria-hidden="true">＋</span>
                        <span>Manage inventory</span>
                    </a>
                @endif
                <a class="sidebar-link" href="{{ route('settings.edit') }}">
                    <span class="sidebar-icon" aria-hidden="true">⚙</span>
                    <span>Settings</span>
                </a>
            </nav>
        </aside>

        <main class="page-shell">
        <div class="topbar">
            <div class="account-actions">
                <div class="account-pill">
                    {{ auth()->user()->name }}
                    @if (auth()->user()->isAdmin())
                        <span class="role-badge">Admin</span>
                    @endif
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Log out</button>
                </form>
            </div>
        </div>

        <header class="hero" id="dashboard">
            <div>
                <h1>Blood Bank Dashboard</h1>
                <p>Track donor inventory, open hospital requests, and distribution activity across the network.</p>
            </div>
            <div class="hero-badge">{{ now()->format('d M Y') }}</div>
        </header>

        @if (session('status'))
            <div class="flash-message" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="flash-message error" role="alert">{{ session('error') }}</div>
        @endif
        @unless (auth()->user()->isAdmin())
        <section class="booking-panel panel" style="margin-bottom: 24px;">
            <div class="panel-header">
                <h2>Book an appointment</h2>
                <span class="panel-tag">Appointment only</span>
            </div>

            @if ($errors->any())
                <div class="form-errors" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="booking-body">
                <form method="POST" action="{{ route('appointments.store') }}" class="appointment-form">
                    @csrf
                    <div class="booking-grid">
                        <label>
                            <span>Hospital in Negros Occidental</span>
                            <select name="hospital_id" required>
                                <option value="">Select hospital</option>
                                @foreach ($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}" @selected((string) old('hospital_id') === (string) $hospital->id)>
                                        {{ $hospital->hospital_name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label>
                            <span>Clinic service</span>
                            <select name="service" id="service">
                                @foreach ($appointmentServices as $serviceKey => $service)
                                    <option value="{{ $serviceKey }}" data-fee="{{ $service['fee'] }}">{{ $service['name'] }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label>
                            <span>Preferred date</span>
                            <input type="date" name="appointment_date" min="{{ now()->toDateString() }}" value="{{ now()->addDay()->format('Y-m-d') }}" required />
                        </label>

                        <div class="fee-box">
                            <span>Estimated fee</span>
                            <strong id="fee-display">₱{{ number_format(array_values($appointmentServices)[0]['fee'], 2) }}</strong>
                        </div>
                    </div>

                    <div class="booking-actions">
                        <button type="submit">Submit appointment</button>
                    </div>
                </form>
            </div>
            <p class="booking-notice">Submit your appointment request first. An administrator must approve it before the appointment is confirmed. This is not a payment for donating blood.</p>
        </section>
        @endunless

        <section class="panel" id="appointments" style="margin-bottom: 28px;">
            <div class="panel-header panel-header--appointments">
                <h2>{{ auth()->user()->isAdmin() ? 'All appointments' : 'My appointments' }}</h2>
                <span class="panel-tag">{{ $appointments->count() }} total</span>
                @if (auth()->user()->isAdmin() && $appointments->isNotEmpty())
                    <form method="POST" action="{{ route('appointments.clear') }}" onsubmit="return confirm('Permanently delete all appointment records? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button class="clear-appointments-button" type="submit">Clear all appointments</button>
                    </form>
                @endif
            </div>

            <div style="overflow-x: auto;">
                <table class="appointments-table {{ auth()->user()->isAdmin() ? 'appointments-table--admin' : '' }}">
                    <thead>
                        <tr>
                            @if (auth()->user()->isAdmin())
                                <th>Requested by</th>
                            @endif
                            <th>Hospital</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Fee</th>
                            <th>Status</th>
                            <th>{{ auth()->user()->isAdmin() ? 'Review' : 'Action' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($appointments as $appointment)
                            <tr>
                                @if (auth()->user()->isAdmin())
                                    <td>
                                        <strong>{{ $appointment->user->name }}</strong>
                                        <span class="muted">{{ $appointment->user->email }}</span>
                                    </td>
                                @endif
                                <td><strong>{{ $appointment->hospital?->hospital_name ?? 'Not specified' }}</strong></td>
                                <td><strong>{{ $appointment->service }}</strong></td>
                                <td>{{ $appointment->appointment_date->format('d M Y') }}</td>
                                <td>₱{{ number_format((float) $appointment->fee, 2) }}</td>
                                <td>{{ $appointment->status }}</td>
                                <td>
                                    @if (auth()->user()->isAdmin() && $appointment->status === 'Pending')
                                        <form method="POST" action="{{ route('appointments.accept', $appointment) }}">
                                            @csrf
                                            <div class="booking-actions">
                                                <button type="submit">Approve</button>
                                            </div>
                                        </form>
                                    @elseif ($appointment->status === 'Pending' && $appointment->user_id === auth()->id())
                                        <div class="booking-actions">
                                            <span class="muted">Awaiting admin approval</span>
                                            <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" onsubmit="return confirm('Cancel this appointment?')">
                                                @csrf
                                                <button class="cancel-button" type="submit">Cancel</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="muted" style="padding: 24px 22px;">No appointments yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="stats-grid {{ auth()->user()->isAdmin() ? '' : 'stats-grid--patient' }}" id="health-indicators" aria-label="Key health indicators">
            @if (auth()->user()->isAdmin())
            <article class="stat-card">
                <div class="stat-title">
                    <span>Accounts</span>
                    <span class="stat-icon">👥</span>
                </div>
                <p class="stat-value">{{ $stats['users'] }}</p>
                <div class="stat-delta">Registered user accounts</div>
            </article>
            @endif

            <article class="stat-card">
                <div class="stat-title">
                    <span>Available</span>
                    <span class="stat-icon">🩸</span>
                </div>
                <p class="stat-value">{{ $stats['available_bags'] }}</p>
                <div class="stat-delta">Bags ready for issue</div>
            </article>

            <article class="stat-card">
                <div class="stat-title">
                    <span>Requests</span>
                    <span class="stat-icon">📋</span>
                </div>
                <p class="stat-value">{{ $stats['pending_requests'] }}</p>
                <div class="stat-delta">Open hospital requests</div>
            </article>

            <article class="stat-card">
                <div class="stat-title">
                    <span>Units issued</span>
                    <span class="stat-icon">✅</span>
                </div>
                <p class="stat-value">{{ $stats['issued_units'] }}</p>
                <div class="stat-delta">Cross-matched units</div>
            </article>

            @if (auth()->user()->isAdmin())
            <article class="stat-card">
                <div class="stat-title">
                    <span>Revenue</span>
                    <span class="stat-icon">₦</span>
                </div>
                <p class="stat-value">{{ number_format($stats['collection_total'], 2) }}</p>
                <div class="stat-delta">Processing fee total</div>
            </article>
            @endif
        </section>

        <section class="content-grid">
            <article class="panel" id="distribution-activity">
                <div class="panel-header">
                    <h2>Recent distribution activity</h2>
                    <span class="panel-tag">Live log</span>
                </div>

                <table>
                    <thead>
                        <tr>
                            @if (auth()->user()->isAdmin())
                                <th>Bag</th>
                                <th>Donor</th>
                            @else
                                <th>Date</th>
                            @endif
                            <th>Hospital</th>
                            <th>Units</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentDistributions as $distribution)
                            <tr>
                                <td>
                                    @if (auth()->user()->isAdmin())
                                        <strong>{{ $distribution->bloodBag?->blood_bag_code ?? '—' }}</strong>
                                        <span class="muted">{{ $distribution->issued_at?->format('d M Y') }}</span>
                                    @else
                                        <strong>{{ $distribution->issued_at?->format('d M Y') ?? '—' }}</strong>
                                        <span class="muted">Distribution date</span>
                                    @endif
                                </td>
                                @if (auth()->user()->isAdmin())
                                <td>
                                    <strong>{{ $distribution->bloodBag?->donor?->donor_name ?? '—' }}</strong>
                                    <span class="muted">{{ $distribution->bloodBag?->donor?->blood_type ?? '—' }}{{ $distribution->bloodBag?->donor?->rh_factor ?? '' }}</span>
                                </td>
                                @endif
                                <td>
                                    <strong>{{ $distribution->hospitalRequest?->hospital?->hospital_name ?? '—' }}</strong>
                                    <span class="muted">{{ $distribution->hospitalRequest?->blood_type ?? '—' }}{{ $distribution->hospitalRequest?->rh_factor ?? '' }}</span>
                                </td>
                                <td>{{ $distribution->units_issued }}</td>
                                <td>
                                    <span class="status-pill status-completed">{{ $distribution->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" class="muted" style="padding: 24px 22px;">No distribution records yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </article>

            <aside class="panel" id="blood-stock">
                <div class="panel-header">
                    <h2>Available stock</h2>
                    <span class="panel-tag">By group</span>
                </div>

                <div class="stock-list">
                    @forelse ($stockByGroup as $group)
                        <div class="stock-item">
                            <div class="stock-meta">
                                <div class="blood-badge">{{ $group->blood_group }}</div>
                                <div>
                                    <div style="font-weight: 700;">{{ $group->blood_group }}</div>
                                    <div class="muted">Ready to issue</div>
                                </div>
                            </div>
                            <div class="stock-count">{{ $group->total }}</div>
                        </div>
                    @empty
                        <div class="muted" style="padding-top: 12px;">No available bags in the inventory.</div>
                    @endforelse
                </div>
            </aside>
        </section>
        </main>
    </div>

    <script>
        const serviceSelect = document.getElementById('service');
        const feeDisplay = document.getElementById('fee-display');

        if (serviceSelect && feeDisplay) {
            const updateFee = () => {
                const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
                const amount = selectedOption ? selectedOption.dataset.fee : 0;
                feeDisplay.textContent = '₱' + Number(amount).toLocaleString('en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
            };

            serviceSelect.addEventListener('change', updateFee);
            updateFee();
        }
    </script>
</body>
</html>
