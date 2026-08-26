@extends('layouts.app')
@section('title', $employee->nama)
@section('breadcrumb', 'Halaman / Karyawan / Detail')

@section('topbar-actions')
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline">Edit</a>
@endsection

@section('content')
    <div class="grid grid-2" style="align-items: start;">
        <div class="card">
            <div class="row-flex" style="margin-bottom: 18px;">
                <span class="avatar" style="width:44px;height:44px;font-size:15px;">{{ strtoupper(substr($employee->nama, 0, 2)) }}</span>
                <div>
                    <div style="font-weight:700; font-size: 16px;">{{ $employee->nama }}</div>
                    <div class="section-sub" style="margin:0;">{{ $employee->jabatan ?? '-' }}</div>
                </div>
            </div>
            <dl class="dl">
                <div class="dl-row"><dt>NIK</dt><dd>{{ $employee->nik }}</dd></div>
                <div class="dl-row"><dt>Departemen</dt><dd>{{ $employee->departement ?? '-' }}</dd></div>
                <div class="dl-row"><dt>Nomor HP</dt><dd>{{ $employee->nomor_hp ?? '-' }}</dd></div>
            </dl>
        </div>

        <div class="card">
            <div class="section-title">Aset yang Dipegang</div>
            <div class="section-sub">{{ $employee->assets->count() }} aset</div>
            <table>
                <thead><tr><th>Kode Aset</th><th>Nama</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($employee->assets as $asset)
                        <tr>
                            <td><a href="{{ route('assets.show', $asset) }}" class="table-link">{{ $asset->asset_code }}</a></td>
                            <td>{{ $asset->nama }}</td>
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
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty-row">Belum memegang aset apa pun.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
