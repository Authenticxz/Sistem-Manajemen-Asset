@extends('layouts.app')
@section('title', 'Daftar Aset')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Daftar Aset</h3>
        <a href="{{ route('assets.create') }}" class="btn btn-primary">+ Tambah Aset</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-8">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kode aset, nama, brand, atau serial number...">
        </div>
        <div class="col-sm-3">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach (['Good Condition', 'Need Upgrade', 'Break Down'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-1">
            <button type="submit" class="btn btn-outline-secondary w-100">Cari</button>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Aset</th>
                        <th>Nama</th>
                        <th>Brand / Tipe</th>
                        <th>Status</th>
                        <th>Pemegang</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assets as $asset)
                        <tr>
                            <td><a href="{{ route('assets.show', $asset) }}"><code>{{ $asset->asset_code }}</code></a></td>
                            <td>{{ $asset->nama }}</td>
                            <td>{{ $asset->brand }} {{ $asset->tipe }}</td>
                            <td>
                                @php
                                    $badge = match($asset->status) {
                                        'Good Condition' => 'success',
                                        'Need Upgrade' => 'warning',
                                        'Break Down' => 'danger',
                                    };
                                @endphp
                                <span class="badge text-bg-{{ $badge }}">{{ $asset->status }}</span>
                            </td>
                            <td>{{ $asset->employee?->nama ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('assets.edit', $asset) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('assets.destroy', $asset) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus aset ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data aset.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $assets->links() }}</div>
@endsection
