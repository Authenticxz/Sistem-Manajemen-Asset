@extends('layouts.app')
@section('title', $asset->asset_code)
@section('breadcrumb', 'Halaman / Aset / Detail')

@section('topbar-actions')
    <a href="{{ route('assets.print-qr', $asset) }}" target="_blank" class="btn btn-success">🖨️ Cetak QR</a>
    <a href="{{ route('assets.edit', $asset) }}" class="btn btn-outline">Edit</a>
@endsection

@section('content')
    <div class="grid grid-2" style="align-items: start;">
        <div class="card">
            <div style="margin-bottom: 18px;">
                <div style="font-weight:700; font-size: 17px;"><code>{{ $asset->asset_code }}</code></div>
                <div class="section-sub" style="margin:2px 0 0;">{{ $asset->nama }}</div>
            </div>
            <dl class="dl">
                <div class="dl-row"><dt>Serial Number</dt><dd>{{ $asset->serial_number ?? '-' }}</dd></div>
                <div class="dl-row"><dt>Brand / Tipe</dt><dd>{{ $asset->brand }} {{ $asset->tipe }}</dd></div>
                <div class="dl-row"><dt>Spesifikasi</dt><dd>{{ $asset->spek ?? '-' }}</dd></div>
                <div class="dl-row">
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
                <div class="dl-row">
                    <dt>Dipegang Oleh</dt>
                    <dd>
                        @if ($asset->employee)
                            <a href="{{ route('employees.show', $asset->employee) }}" class="table-link">{{ $asset->employee->nama }}</a>
                        @else
                            -
                        @endif
                    </dd>
                </div>
                <div class="dl-row">
                    <dt>Dokumen BA</dt>
                    <dd>
                        @if ($asset->dokumen)
                            <a href="{{ Storage::url($asset->dokumen) }}" target="_blank" class="table-link">Lihat Dokumen</a>
                        @else
                            Belum ada dokumen
                        @endif
                    </dd>
                </div>
                <div class="dl-row">
                    <dt>QR Token</dt>
                    <dd><code>{{ $asset->qr_code_token }}</code> &mdash; <a href="{{ $asset->qr_url }}" target="_blank" class="table-link">buka halaman publik</a></dd>
                </div>
            </dl>
        </div>

        <div class="card" style="text-align:center;">
            <div class="section-title" style="text-align:left;">QR Code Aset</div>
            <div class="section-sub" style="text-align:left;">Scan untuk membuka halaman verifikasi publik</div>
            <div style="background:#fff; display:inline-block; padding:16px; border-radius:14px; margin: 8px 0 16px;">
                {!! QrCode::size(160)->generate($asset->qr_url) !!}
            </div>
            <div>
                <a href="{{ route('assets.print-qr', $asset) }}" target="_blank" class="btn btn-primary btn-sm">🖨️ Cetak Label</a>
            </div>
        </div>
    </div>
@endsection
