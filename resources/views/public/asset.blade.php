<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $asset->asset_code }} - Verifikasi Aset</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0b1437; --panel: #111c44; --border: #262f5c;
            --accent: #7551FF; --accent-2: #4318FF;
            --text: #fff; --muted: #a3aed0;
            --success: #05CD99; --warning: #FFB547; --danger: #EE5D50;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: radial-gradient(circle at top, #16205a 0%, var(--bg) 60%);
            font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text); padding: 24px;
        }
        .card {
            width: 100%; max-width: 420px; background: var(--panel);
            border: 1px solid var(--border); border-radius: 20px; padding: 30px;
        }
        .status-pill {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(5,205,153,.15); color: var(--success);
            font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 20px;
        }
        .head { text-align: center; margin-bottom: 20px; }
        .head code { font-size: 20px; font-weight: 800; display: block; margin-top: 10px; }
        .head .name { color: var(--muted); font-size: 13.5px; margin-top: 2px; }
        dl { margin: 0; }
        .row { display: flex; justify-content: space-between; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--border); font-size: 13.5px; }
        .row:last-child { border-bottom: none; }
        .row dt { color: var(--muted); font-weight: 600; }
        .row dd { margin: 0; text-align: right; }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
        .badge-good { background: rgba(5,205,153,.15); color: var(--success); }
        .badge-upgrade { background: rgba(255,181,71,.15); color: var(--warning); }
        .badge-break { background: rgba(238,93,80,.15); color: var(--danger); }
        a { color: #39B8FF; text-decoration: none; font-weight: 600; }
        .footnote { text-align: center; color: var(--muted); font-size: 12px; margin-top: 18px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="head">
            <span class="status-pill">✓ Aset Terdaftar</span>
            <code>{{ $asset->asset_code }}</code>
            <div class="name">{{ $asset->nama }}</div>
        </div>

        <dl>
            <div class="row"><dt>Brand / Tipe</dt><dd>{{ $asset->brand }} {{ $asset->tipe }}</dd></div>
            <div class="row"><dt>Serial Number</dt><dd>{{ $asset->serial_number ?? '-' }}</dd></div>
            <div class="row">
                <dt>Status</dt>
                <dd>
                    @php
                        $badgeClass = match($asset->status) {
                            'Good Condition' => 'badge-good',
                            'Need Upgrade' => 'badge-upgrade',
                            'Break Down' => 'badge-break',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $asset->status }}</span>
                </dd>
            </div>
            <div class="row"><dt>Dipegang Oleh</dt><dd>{{ $asset->employee?->nama ?? '-' }}</dd></div>
            @if ($asset->employee)
                <div class="row"><dt>Departemen</dt><dd>{{ $asset->employee->departement ?? '-' }}</dd></div>
            @endif
            <div class="row">
                <dt>Dokumen BA</dt>
                <dd>
                    @if ($asset->dokumen)
                        <a href="{{ Storage::url($asset->dokumen) }}" target="_blank">Lihat Dokumen</a>
                    @else
                        Belum ada
                    @endif
                </dd>
            </div>
        </dl>
    </div>
    <p class="footnote">Halaman ini otomatis terbuka saat QR code aset discan.</p>
</body>
</html>
