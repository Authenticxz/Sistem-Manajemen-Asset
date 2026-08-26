@extends('layouts.app')
@section('title', 'Dashboard Monitoring')
@section('breadcrumb', 'Halaman / Dashboard')

@section('topbar-actions')
    <form action="{{ route('assets.index') }}" method="GET" class="search-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" name="search" placeholder="Cari kode aset, nama, atau serial...">
    </form>
@endsection

@section('content')
    <!-- Stat cards -->
    <div class="grid grid-6" style="margin-bottom: 20px;">
        <div class="card stat-card">
            <div class="stat-icon bg-purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            </div>
            <div>
                <div class="stat-label">Total Aset</div>
                <div class="stat-value">{{ $totalAssets }}</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-cyan">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 19c1-3.5 3.7-5.5 6.5-5.5s5.5 2 6.5 5.5"/></svg>
            </div>
            <div>
                <div class="stat-label">Total Karyawan</div>
                <div class="stat-value">{{ $totalEmployees }}</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m20 6-11 11-5-5"/></svg>
            </div>
            <div>
                <div class="stat-label">Good Condition</div>
                <div class="stat-value">{{ $goodCondition }}</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4m0 4h.01M10.3 3.9 1.9 18a2 2 0 0 0 1.7 3h16.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
            </div>
            <div>
                <div class="stat-label">Need Upgrade</div>
                <div class="stat-value">{{ $needUpgrade }}</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="m15 9-6 6m0-6 6 6"/></svg>
            </div>
            <div>
                <div class="stat-label">Break Down</div>
                <div class="stat-value">{{ $breakDown }}</div>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Z"/><path d="M10 17h4M10 13h1"/></svg>
            </div>
            <div>
                <div class="stat-label">Tanpa Dokumen BA</div>
                <div class="stat-value">{{ $noDocument }}</div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-3" style="margin-bottom: 20px;">
        <div class="card">
            <div class="section-title">Aset per Departemen</div>
            <div class="section-sub">Jumlah aset yang sedang dipegang, dikelompokkan per departemen</div>
            <canvas id="deptChart" height="90"></canvas>
        </div>
        <div class="card">
            <div class="section-title">Distribusi Status</div>
            <div class="section-sub">Kondisi seluruh aset saat ini</div>
            <canvas id="statusChart" height="180"></canvas>
            <div style="margin-top: 18px;">
                <div class="legend-row"><span class="legend-dot" style="background:var(--success)"></span> Good Condition <b>{{ $goodCondition }}</b></div>
                <div class="legend-row"><span class="legend-dot" style="background:var(--warning)"></span> Need Upgrade <b>{{ $needUpgrade }}</b></div>
                <div class="legend-row"><span class="legend-dot" style="background:var(--danger)"></span> Break Down <b>{{ $breakDown }}</b></div>
            </div>
        </div>
    </div>

    <!-- Latest assets table -->
    <div class="card">
        <div class="section-title">Aset Terbaru</div>
        <div class="section-sub">6 aset terakhir yang didaftarkan ke sistem</div>
        <table>
            <thead>
                <tr>
                    <th>Kode Aset</th>
                    <th>Nama</th>
                    <th>Dipegang Oleh</th>
                    <th>Status</th>
                    <th>Ditambahkan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestAssets as $asset)
                    <tr>
                        <td><a href="{{ route('assets.show', $asset) }}" class="table-link">{{ $asset->asset_code }}</a></td>
                        <td>{{ $asset->nama }}</td>
                        <td>{{ $asset->employee?->nama ?? '-' }}</td>
                        <td>
                            @php
                                $badgeClass = match($asset->status) {
                                    'Good Condition' => 'badge-good',
                                    'Need Upgrade' => 'badge-upgrade',
                                    'Break Down' => 'badge-break',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $asset->status }}</span>
                        </td>
                        <td>{{ $asset->created_at->translatedFormat('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-row">Belum ada aset yang didaftarkan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        const textMuted = '#a3aed0';
        Chart.defaults.color = textMuted;
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

        new Chart(document.getElementById('deptChart'), {
            type: 'bar',
            data: {
                labels: @json($assetsByDepartment->keys()),
                datasets: [{
                    data: @json($assetsByDepartment->values()),
                    backgroundColor: '#7551FF',
                    borderRadius: 8,
                    maxBarThickness: 34,
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: textMuted } },
                    y: { grid: { color: '#262f5c' }, ticks: { color: textMuted, precision: 0 }, beginAtZero: true }
                }
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Good Condition', 'Need Upgrade', 'Break Down'],
                datasets: [{
                    data: [{{ $goodCondition }}, {{ $needUpgrade }}, {{ $breakDown }}],
                    backgroundColor: ['#05CD99', '#FFB547', '#EE5D50'],
                    borderWidth: 0,
                    cutout: '72%',
                }]
            },
            options: { plugins: { legend: { display: false } } }
        });
    </script>
@endsection
