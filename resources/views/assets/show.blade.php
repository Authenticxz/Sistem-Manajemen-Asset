@extends('layouts.app')
@section('title', $asset->asset_code)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0"><code>{{ $asset->asset_code }}</code> - {{ $asset->nama }}</h3>
        <a href="{{ route('assets.edit', $asset) }}" class="btn btn-outline-secondary">Edit</a>
    </div>

    <div class="card p-3 mb-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">Serial Number</dt><dd class="col-sm-9">{{ $asset->serial_number ?? '-' }}</dd>
            <dt class="col-sm-3">Brand / Tipe</dt><dd class="col-sm-9">{{ $asset->brand }} {{ $asset->tipe }}</dd>
            <dt class="col-sm-3">Spesifikasi</dt><dd class="col-sm-9">{{ $asset->spek ?? '-' }}</dd>
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $asset->status }}</dd>
            <dt class="col-sm-3">Dipegang Oleh</dt>
            <dd class="col-sm-9">
                @if ($asset->employee)
                    <a href="{{ route('employees.show', $asset->employee) }}">{{ $asset->employee->nama }}</a>
                @else
                    -
                @endif
            </dd>
            <dt class="col-sm-3">Dokumen BA</dt>
            <dd class="col-sm-9">
                @if ($asset->dokumen)
                    <a href="{{ Storage::url($asset->dokumen) }}" target="_blank">Lihat Dokumen</a>
                @else
                    Belum ada dokumen
                @endif
            </dd>
            <dt class="col-sm-3">QR Token</dt>
            <dd class="col-sm-9"><code>{{ $asset->qr_code_token }}</code></dd>
        </dl>
    </div>
@endsection
