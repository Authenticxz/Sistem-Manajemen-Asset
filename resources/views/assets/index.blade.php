@extends('layouts.app')
@section('title', 'Daftar Aset')
@section('breadcrumb', 'Halaman / Aset')

@section('topbar-actions')
    <form method="GET" class="search-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, brand, serial...">
    </form>
    <div class="search-box" style="min-width: 170px;">
        <form method="GET" style="width:100%;" onchange="this.submit()">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <select name="status" class="form-select" style="background:transparent;border:none;padding:0;">
                <option value="">Semua Status</option>
                @foreach (['Good Condition', 'Need Upgrade', 'Break Down'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <a href="{{ route('assets.print-qr-bulk') }}" target="_blank" class="btn btn-success">🖨️ Cetak Semua QR</a>
    <a href="{{ asset('templates/template-aset.xlsx') }}" class="btn btn-outline btn-sm" style="align-self:center;">📄 Template</a>
    <a href="{{ route('assets.export') }}" class="btn btn-outline">⬇️ Export Excel</a>
    <form action="{{ route('assets.import') }}" method="POST" enctype="multipart/form-data" style="display:inline">
        @csrf
        <input type="file" name="file" id="importAssetsFile" accept=".xlsx,.xls,.csv" hidden onchange="this.form.submit()">
        <label for="importAssetsFile" class="btn btn-outline" style="cursor:pointer;">⬆️ Import Excel</label>
    </form>
    <a href="{{ route('assets.create') }}" class="btn btn-primary">+ Tambah Aset</a>
@endsection

@section('content')
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Kode Aset</th>
                    <th>Nama</th>
                    <th>Brand / Tipe</th>
                    <th>Status</th>
                    <th>Dipegang Oleh</th>
                    <th>Dokumen</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($assets as $asset)
                    <tr>
                        <td><a href="{{ route('assets.show', $asset) }}" class="table-link">{{ $asset->asset_code }}</a></td>
                        <td>{{ $asset->nama }}</td>
                        <td>{{ $asset->brand }} {{ $asset->tipe }}</td>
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
                        <td>{{ $asset->employee?->nama ?? '-' }}</td>
                        <td>
                            @if ($asset->dokumen)
                                <a href="{{ Storage::url($asset->dokumen) }}" target="_blank" class="table-link" title="{{ basename($asset->dokumen) }}">📄 Lihat</a>
                            @else
                                <span style="color: var(--muted);">-</span>
                            @endif
                        </td>
                        <td style="text-align:right">
                            <a href="{{ route('assets.edit', $asset) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form action="{{ route('assets.destroy', $asset) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus aset ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-row">Belum ada data aset.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $assets->links('pagination.dark') }}
    </div>
@endsection
