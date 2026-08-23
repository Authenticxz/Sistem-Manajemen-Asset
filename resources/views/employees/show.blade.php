@extends('layouts.app')
@section('title', $employee->nama)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">{{ $employee->nama }}</h3>
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline-secondary">Edit</a>
    </div>

    <div class="card p-3 mb-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">NIK</dt><dd class="col-sm-9">{{ $employee->nik }}</dd>
            <dt class="col-sm-3">Jabatan</dt><dd class="col-sm-9">{{ $employee->jabatan }}</dd>
            <dt class="col-sm-3">Departemen</dt><dd class="col-sm-9">{{ $employee->departement }}</dd>
            <dt class="col-sm-3">Nomor HP</dt><dd class="col-sm-9">{{ $employee->nomor_hp }}</dd>
        </dl>
    </div>

    <h5>Aset yang dipegang</h5>
    <div class="card">
        <table class="table mb-0">
            <thead class="table-light">
                <tr><th>Kode Aset</th><th>Nama</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($employee->assets as $asset)
                    <tr>
                        <td><a href="{{ route('assets.show', $asset) }}">{{ $asset->asset_code }}</a></td>
                        <td>{{ $asset->nama }}</td>
                        <td>{{ $asset->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">Belum memegang aset apa pun.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
