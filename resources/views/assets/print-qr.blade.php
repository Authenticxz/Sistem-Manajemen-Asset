<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak QR - {{ $asset->asset_code }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            text-align: center; padding: 40px; background: #f4f6fb;
        }
        .label {
            display: inline-block; background: #fff;
            border: 1px dashed #c7cbe0; padding: 18px 22px; border-radius: 10px;
        }
        .asset-code { font-size: 18px; font-weight: 800; margin-top: 8px; color: #1b1f3b; }
        .asset-name { font-size: 13px; color: #6b7290; margin-top: 2px; }
        .no-print { margin-top: 24px; }
        .btn { display: inline-block; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; text-decoration: none; border: none; cursor: pointer; font-family: inherit; }
        .btn-primary { background: linear-gradient(90deg, #4318FF, #7551FF); color: #fff; }
        .btn-outline { background: #fff; color: #1b1f3b; border: 1px solid #d7dae8; margin-left: 8px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; background: #fff; }
        }
    </style>
</head>
<body>
    <div class="label">
        {!! QrCode::size(220)->margin(1)->generate($asset->qr_url) !!}
        <div class="asset-code">{{ $asset->asset_code }}</div>
        <div class="asset-name">{{ $asset->nama }}</div>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak</button>
        <a href="{{ route('assets.show', $asset) }}" class="btn btn-outline">Kembali</a>
    </div>
</body>
</html>
