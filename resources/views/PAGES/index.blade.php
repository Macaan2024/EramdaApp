<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Iligan City Emergency Response Application — Find emergency agency hotlines fast.">
    @vite('resources/css/app.css')

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <title>Emergency Response Application — Iligan City Hotlines</title>

    <style>
        :root {
            --bg-base: #03060f;
            --bg-card: #0d1117;
            --bg-card-2: #111827;
            --border: rgba(255,255,255,0.07);
            --border-hover: rgba(59,130,246,0.5);
            --accent: #3b82f6;
            --accent-glow: rgba(59,130,246,0.25);
            --accent-red: #ef4444;
            --accent-green: #10b981;
            --accent-yellow: #f59e0b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #475569;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            background-color: var(--bg-base);
            font-family: 'Inter', sans-serif;
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ========== ANIMATED BACKGROUND ========== */
        .bg-grid {
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image:
                linear-gradient(rgba(59,130,246,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59,130,246,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }

        .bg-glow-1 {
            position: fixed;
            top: -200px;
            left: -200px;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,130,246,0.08) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
            animation: floatGlow 8s ease-in-out infinite;
        }

        .bg-glow-2 {
            position: fixed;
            bottom: -200px;
            right: -200px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(239,68,68,0.06) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
            animation: floatGlow 10s ease-in-out infinite reverse;
        }

        @keyframes floatGlow {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, 20px) scale(1.05); }
        }

        /* ========== NAVBAR ========== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 0 1.5rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(3, 6, 15, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            background: rgba(3, 6, 15, 0.97);
            box-shadow: 0 4px 30px rgba(0,0,0,0.4);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .navbar-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 20px rgba(239,68,68,0.3);
            flex-shrink: 0;
        }

        .navbar-title {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.3;
        }

        .navbar-title span {
            display: block;
            font-size: 10px;
            font-weight: 400;
            color: var(--text-secondary);
            letter-spacing: 0.05em;
        }

        .btn-login {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 10px;
            background: var(--accent);
            color: white;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 0 20px rgba(59,130,246,0.2);
        }

        .btn-login:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 0 30px rgba(59,130,246,0.4);
        }

        /* ========== HERO ========== */
        .hero {
            position: relative;
            z-index: 1;
            padding: 110px 1.5rem 48px;
            text-align: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 100px;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            color: #fca5a5;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 20px;
            animation: fadeUp 0.6s ease both;
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ef4444;
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.75); }
        }

        .hero h1 {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(28px, 5vw, 48px);
            font-weight: 800;
            line-height: 1.15;
            color: var(--text-primary);
            margin-bottom: 16px;
            animation: fadeUp 0.6s 0.1s ease both;
        }

        .hero h1 .gradient-text {
            background: linear-gradient(135deg, #60a5fa, #ef4444);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            color: var(--text-secondary);
            font-size: 15px;
            max-width: 520px;
            margin: 0 auto 36px;
            line-height: 1.7;
            animation: fadeUp 0.6s 0.2s ease both;
        }

        /* ========== STATS ROW ========== */
        .stats-row {
            display: flex;
            justify-content: center;
            gap: 32px;
            margin-bottom: 48px;
            flex-wrap: wrap;
            animation: fadeUp 0.6s 0.3s ease both;
        }

        .stat-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 100px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            font-size: 13px;
            color: var(--text-secondary);
        }

        .stat-pill .num {
            font-weight: 700;
            color: var(--text-primary);
        }

        /* ========== SEARCH & FILTER ========== */
        .controls-section {
            position: relative;
            z-index: 1;
            max-width: 860px;
            margin: 0 auto 40px;
            padding: 0 1.5rem;
            animation: fadeUp 0.6s 0.4s ease both;
        }

        .controls-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        @media (min-width: 640px) {
            .controls-card {
                flex-direction: row;
                align-items: flex-end;
            }
        }

        .control-group {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .control-group label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        .control-input, .control-select {
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
            color: var(--text-primary);
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            width: 100%;
            transition: all 0.2s ease;
            outline: none;
        }

        .control-input::placeholder {
            color: var(--text-muted);
        }

        .control-input:focus, .control-select:focus {
            border-color: var(--accent);
            background: rgba(59,130,246,0.06);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
        }

        .control-select option {
            background: #1e293b;
            color: var(--text-primary);
        }

        /* ========== CARDS GRID ========== */
        .cards-section {
            position: relative;
            z-index: 1;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem 80px;
        }

        .section-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .section-label h2 {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .results-count {
            font-size: 12px;
            color: var(--text-muted);
            background: var(--bg-card);
            border: 1px solid var(--border);
            padding: 4px 12px;
            border-radius: 100px;
        }

        .agencies-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 16px;
        }

        @media (min-width: 640px) {
            .agencies-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (min-width: 1024px) {
            .agencies-grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (min-width: 1280px) {
            .agencies-grid { grid-template-columns: repeat(4, 1fr); }
        }

        /* ========== AGENCY CARD ========== */
        .agency-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeUp 0.5s ease both;
            position: relative;
            overflow: hidden;
        }

        .agency-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(59,130,246,0.04), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .agency-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.4), 0 0 0 1px rgba(59,130,246,0.15);
        }

        .agency-card:hover::before {
            opacity: 1;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .agency-logo {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            object-fit: contain;
            border: 1px solid var(--border);
            background: var(--bg-card-2);
            flex-shrink: 0;
            padding: 4px;
        }

        .agency-logo-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--bg-card-2);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--text-muted);
        }

        .agency-name {
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .agency-type-badge {
            display: inline-flex;
            align-items: center;
            margin-top: 4px;
            padding: 2px 8px;
            border-radius: 100px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .badge-hospital { background: rgba(16,185,129,0.12); color: #34d399; border: 1px solid rgba(16,185,129,0.2); }
        .badge-bfp      { background: rgba(239,68,68,0.12);  color: #f87171; border: 1px solid rgba(239,68,68,0.2); }
        .badge-cdrrmo   { background: rgba(59,130,246,0.12); color: #60a5fa; border: 1px solid rgba(59,130,246,0.2); }
        .badge-bdrrmc   { background: rgba(245,158,11,0.12); color: #fbbf24; border: 1px solid rgba(245,158,11,0.2); }
        .badge-default  { background: rgba(148,163,184,0.1); color: #94a3b8; border: 1px solid rgba(148,163,184,0.15); }

        .card-body {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .contact-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .contact-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .icon-green  { background: rgba(16,185,129,0.12); color: #34d399; }
        .icon-orange { background: rgba(245,158,11,0.12); color: #fbbf24; }
        .icon-blue   { background: rgba(59,130,246,0.12); color: #60a5fa; }
        .icon-red    { background: rgba(239,68,68,0.12);  color: #f87171; }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20;
            font-size: 16px !important;
        }

        .contact-info {
            flex: 1;
            min-width: 0;
        }

        .contact-label {
            font-size: 9px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 1px;
        }

        .contact-value {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-primary);
            text-decoration: none;
            transition: color 0.15s ease;
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .contact-value:hover { color: #60a5fa; }

        .divider { height: 1px; background: var(--border); margin: 2px 0; }

        /* ========== EMPTY STATE ========== */
        #noResultsMessage {
            grid-column: 1 / -1;
            text-align: center;
            padding: 80px 20px;
        }

        .empty-icon {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
        }

        /* ========== ANIMATIONS ========== */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .stagger-1 { animation-delay: 0.05s; }
        .stagger-2 { animation-delay: 0.1s; }
        .stagger-3 { animation-delay: 0.15s; }
        .stagger-4 { animation-delay: 0.2s; }
        .stagger-5 { animation-delay: 0.25s; }
        .stagger-6 { animation-delay: 0.3s; }
        .stagger-7 { animation-delay: 0.35s; }
        .stagger-8 { animation-delay: 0.4s; }

        .card-hidden {
            display: none !important;
        }
    </style>
</head>

<body>

    {{-- Animated background --}}
    <div class="bg-grid"></div>
    <div class="bg-glow-1"></div>
    <div class="bg-glow-2"></div>

    {{-- ============================================ --}}
    {{-- NAVBAR --}}
    {{-- ============================================ --}}
    <nav class="navbar" id="mainNavbar">
        <a href="{{ url('/') }}" class="navbar-brand">
            <div class="navbar-logo">🚨</div>
            <div class="navbar-title">
                Emergency Response Application
                <span>Iligan City</span>
            </div>
        </a>
        <a href="{{ route('login') }}" class="btn-login" id="login-btn">
            <span class="material-symbols-outlined" style="font-size:15px!important">login</span>
            Login
        </a>
    </nav>

    {{-- ============================================ --}}
    {{-- HERO SECTION --}}
    {{-- ============================================ --}}
    <section class="hero">
        <div class="hero-badge">
            <div class="pulse-dot"></div>
            Live Emergency Directory
        </div>

        <h1>
            Find Emergency <span class="gradient-text">Hotlines</span><br>
            in Iligan City
        </h1>
        <p>
            Instantly locate the contact numbers for hospitals, fire departments, disaster response units, and other emergency agencies in your area.
        </p>

        <div class="stats-row">
            <div class="stat-pill">
                <span class="material-symbols-outlined" style="font-size:14px!important;color:#60a5fa;">apartment</span>
                <span class="num" id="totalAgenciesCount">{{ count($agencies) }}</span> Agencies
            </div>
            <div class="stat-pill">
                <span class="material-symbols-outlined" style="font-size:14px!important;color:#34d399;">call</span>
                24/7 Available
            </div>
            <div class="stat-pill">
                <span class="material-symbols-outlined" style="font-size:14px!important;color:#fbbf24;">verified</span>
                Verified Contacts
            </div>
        </div>
    </section>

    {{-- ============================================ --}}
    {{-- SEARCH & FILTER --}}
    {{-- ============================================ --}}
    <div class="controls-section">
        <div class="controls-card">
            <div class="control-group" style="flex:0.8">
                <label for="agencyFilter">
                    <span class="material-symbols-outlined" style="font-size:11px!important;vertical-align:middle;">filter_list</span>
                    Filter by Type
                </label>
                <select name="agencyFilter" id="agencyFilter" class="control-select">
                    <option value="ALL">All Agencies</option>
                    <option value="HOSPITAL">Hospital</option>
                    <option value="CDRRMO">CDRRMO</option>
                    <option value="BFP">Bureau of Fire Protection (BFP)</option>
                    <option value="BDRRMC">Barangay DRRMC</option>
                </select>
            </div>
            <div class="control-group" style="flex:1.2">
                <label for="agencySearch">
                    <span class="material-symbols-outlined" style="font-size:11px!important;vertical-align:middle;">search</span>
                    Search by Name or Address
                </label>
                <input type="text" id="agencySearch" placeholder="e.g. Mercy Hospital or Tubod..." class="control-input">
            </div>
        </div>
    </div>

    {{-- ============================================ --}}
    {{-- AGENCIES LIST --}}
    {{-- ============================================ --}}
    <section class="cards-section">
        <div class="section-label">
            <h2>
                <span class="material-symbols-outlined" style="font-size:13px!important;vertical-align:middle;margin-right:4px;">groups</span>
                Emergency Agencies
            </h2>
            <div class="results-count" id="resultsCount">Showing all</div>
        </div>

        <div class="agencies-grid" id="agenciesList">

            @forelse ($agencies as $index => $agency)
                @php
                    $type = strtoupper($agency->agencyTypes);
                    $badgeClass = match(true) {
                        str_contains($type, 'HOSPITAL') => 'badge-hospital',
                        str_contains($type, 'BFP')      => 'badge-bfp',
                        str_contains($type, 'CDRRMO')   => 'badge-cdrrmo',
                        str_contains($type, 'BDRRMC')   => 'badge-bdrrmc',
                        default                          => 'badge-default',
                    };
                    $stagger = 'stagger-' . min($index + 1, 8);
                @endphp

                <div class="agency-card {{ $stagger }}"
                     data-type="{{ $agency->agencyTypes }}"
                     data-name="{{ strtolower($agency->agencyNames) }}"
                     data-address="{{ strtolower($agency->address) }}">

                    {{-- Card Header --}}
                    <div class="card-header">
                        @if ($agency->logo)
                            <img src="{{ asset('storage/' . $agency->logo) }}"
                                 alt="{{ $agency->agencyNames }}"
                                 class="agency-logo">
                        @else
                            <div class="agency-logo-placeholder">
                                <span class="material-symbols-outlined">apartment</span>
                            </div>
                        @endif

                        <div style="min-width:0;flex:1">
                            <div class="agency-name">{{ $agency->agencyNames }}</div>
                            <div class="agency-type-badge {{ $badgeClass }}">{{ $agency->agencyTypes }}</div>
                        </div>
                    </div>

                    {{-- Card Body --}}
                    <div class="card-body">

                        {{-- Contact Number --}}
                        <div class="contact-row">
                            <div class="contact-icon icon-green">
                                <span class="material-symbols-outlined">call</span>
                            </div>
                            <div class="contact-info">
                                <div class="contact-label">Contact No.</div>
                                <a href="tel:{{ $agency->contact_number }}" class="contact-value">
                                    {{ $agency->contact_number }}
                                </a>
                            </div>
                        </div>

                        {{-- Telephone (optional) --}}
                        @if ($agency->telephone_number)
                        <div class="contact-row">
                            <div class="contact-icon icon-orange">
                                <span class="material-symbols-outlined">settings_phone</span>
                            </div>
                            <div class="contact-info">
                                <div class="contact-label">Telephone No.</div>
                                <a href="tel:{{ $agency->telephone_number }}" class="contact-value">
                                    {{ $agency->telephone_number }}
                                </a>
                            </div>
                        </div>
                        @endif

                        {{-- Email --}}
                        <div class="contact-row">
                            <div class="contact-icon icon-blue">
                                <span class="material-symbols-outlined">mail</span>
                            </div>
                            <div class="contact-info">
                                <div class="contact-label">Email</div>
                                <a href="mailto:{{ $agency->email }}" class="contact-value">
                                    {{ $agency->email }}
                                </a>
                            </div>
                        </div>

                        <div class="divider"></div>

                        {{-- Address --}}
                        <div class="contact-row">
                            <div class="contact-icon icon-red">
                                <span class="material-symbols-outlined">location_on</span>
                            </div>
                            <div class="contact-info">
                                <div class="contact-label">Address</div>
                                <span class="contact-value" style="white-space:normal;overflow:visible">
                                    {{ $agency->address }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

            @empty
                <div style="grid-column:1/-1;text-align:center;padding:80px 20px;">
                    <div class="empty-icon">📭</div>
                    <p style="color:var(--text-secondary);font-size:15px;font-weight:500;">No agencies found in the database.</p>
                </div>
            @endforelse

            {{-- No Results (JS controlled) --}}
            <div id="noResultsMessage" class="card-hidden">
                <div class="empty-icon">🔍</div>
                <p style="color:var(--text-secondary);font-size:16px;font-weight:600;margin-bottom:8px;">No results found</p>
                <p style="color:var(--text-muted);font-size:13px;">Try adjusting your search or filter.</p>
            </div>

        </div>
    </section>

    {{-- ============================================ --}}
    {{-- SCRIPTS --}}
    {{-- ============================================ --}}
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- Navbar scroll effect ---
            const navbar = document.getElementById('mainNavbar');
            window.addEventListener('scroll', () => {
                navbar.classList.toggle('scrolled', window.scrollY > 20);
            });

            // --- Filter & Search logic ---
            const filterSelect    = document.getElementById('agencyFilter');
            const searchInput     = document.getElementById('agencySearch');
            const agencyCards     = document.querySelectorAll('.agency-card');
            const noResultsMsg    = document.getElementById('noResultsMessage');
            const resultsCount    = document.getElementById('resultsCount');

            function applyFilters() {
                const selectedType = filterSelect.value;
                const searchTerm   = searchInput.value.toLowerCase().trim();
                let visible = 0;

                agencyCards.forEach(card => {
                    const cardType    = card.getAttribute('data-type');
                    const cardName    = card.getAttribute('data-name');
                    const cardAddress = card.getAttribute('data-address');

                    const typeMatch   = selectedType === 'ALL' || cardType === selectedType;
                    const searchMatch = !searchTerm || cardName.includes(searchTerm) || cardAddress.includes(searchTerm);

                    if (typeMatch && searchMatch) {
                        card.classList.remove('card-hidden');
                        visible++;
                    } else {
                        card.classList.add('card-hidden');
                    }
                });

                // No results
                if (visible === 0) {
                    noResultsMsg.classList.remove('card-hidden');
                } else {
                    noResultsMsg.classList.add('card-hidden');
                }

                // Update count pill
                const total = agencyCards.length;
                resultsCount.textContent = visible === total
                    ? `Showing all ${total}`
                    : `Showing ${visible} of ${total}`;
            }

            filterSelect.addEventListener('change', applyFilters);
            searchInput.addEventListener('input', applyFilters);
            applyFilters();

            // --- Staggered card entrance (Intersection Observer) ---
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animationPlayState = 'running';
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            agencyCards.forEach(card => {
                card.style.animationPlayState = 'paused';
                observer.observe(card);
            });
        });
    </script>

</body>
</html>