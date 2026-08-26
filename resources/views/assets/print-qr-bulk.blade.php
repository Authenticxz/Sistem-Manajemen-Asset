<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak QR - Semua Aset</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif; padding: 24px; background: #f4f6fb; color: #1b1f3b; }
        .sheet { display: flex; flex-wrap: wrap; gap: 12px; }
        .label {
            width: 180px; background: #fff; border: 1px dashed #c7cbe0; border-radius: 10px;
            padding: 10px; text-align: center; page-break-inside: avoid;
        }
        .label svg { width: 130px; height: 130px; }
        .asset-code { font-size: 13px; font-weight: 800; margin-top: 6px; }
        .asset-name { font-size: 11px; color: #6b7290; }
        .no-print { margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; text-decoration: none; border: none; cursor: pointer; font-family: inherit; }
        .btn-primary { background: linear-gradient(90deg, #4318FF, #7551FF); color: #fff; }
        .btn-outline { background: #fff; color: #1b1f3b; border: 1px solid #d7dae8; margin-left: 8px; }
        .hint { color: #6b7290; font-size: 13px; margin-top: 10px; }
        .warn { color: #b45309; background: #fff7ed; border: 1px solid #fed7aa; padding: 10px 14px; border-radius: 8px; font-size: 12.5px; margin-top: 12px; }
        .pager { display: flex; align-items: center; gap: 8px; margin-top: 16px; flex-wrap: wrap; }
        .pager a, .pager span {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 32px; height: 32px; padding: 0 10px; border-radius: 8px;
            font-size: 12.5px; font-weight: 600; text-decoration: none;
            border: 1px solid #d7dae8; background: #fff; color: #1b1f3b;
        }
        .pager .active span { background: #4318FF; color: #fff; border-color: transparent; }
        .pager .disabled span { opacity: .4; }
        @media print { .no-print { display: none; } body { background: #fff; padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Halaman Ini</button>
        <a href="{{ route('assets.index') }}" class="btn btn-outline">Kembali</a>

        @if ($paginated)
            <p class="hint">
                Menampilkan {{ $assets->firstItem() ?? 0 }}–{{ $assets->lastItem() ?? 0 }} dari {{ $assets->total() }} aset
                (halaman {{ $assets->currentPage() }}/{{ $assets->lastPage() }}).
                Dibatasi per halaman supaya browser tidak berat saat mencetak.
            </p>
            @if ($assets->total() > 60)
                <p class="warn">
                    ⚠️ Ada {{ $assets->total() }} aset. Untuk hasil terbaik, cetak per halaman satu-satu (jangan buka semua halaman sekaligus),
                    atau gunakan <code>?ids=1,2,3</code> di URL untuk memilih aset tertentu saja.
                </p>
            @endif

            <div class="pager">
                @if ($assets->onFirstPage())
                    <span class="disabled"><span>&laquo; Sebelumnya</span></span>
                @else
                    <a href="{{ $assets->previousPageUrl() }}">&laquo; Sebelumnya</a>
                @endif

                @foreach ($assets->getUrlRange(max(1, $assets->currentPage() - 2), min($assets->lastPage(), $assets->currentPage() + 2)) as $page => $url)
                    @if ($page == $assets->currentPage())
                        <span class="active"><span>{{ $page }}</span></span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($assets->hasMorePages())
                    <a href="{{ $assets->nextPageUrl() }}">Berikutnya &raquo;</a>
                @else
                    <span class="disabled"><span>Berikutnya &raquo;</span></span>
                @endif
            </div>
        @else
            <p class="hint">Menampilkan {{ $assets->count() }} aset terpilih.</p>
        @endif
    </div>

    <div class="sheet">
        @forelse ($assets as $asset)
            <div class="label">
                {!! QrCode::size(130)->generate($asset->qr_url) !!}
                <div class="asset-code">{{ $asset->asset_code }}</div>
                <div class="asset-name">{{ $asset->nama }}</div>
            </div>
        @empty
            <p>Belum ada aset untuk dicetak.</p>
        @endforelse
    </div>
</body>
</html>
