@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Aset</label>
        <input type="text" name="nama" value="{{ old('nama', $asset->nama ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Serial Number</label>
        <input type="text" name="serial_number" value="{{ old('serial_number', $asset->serial_number ?? '') }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Brand</label>
        <input type="text" name="brand" value="{{ old('brand', $asset->brand ?? '') }}" class="form-control" placeholder="Dell, HP, Lenovo, dll">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tipe</label>
        <input type="text" name="tipe" value="{{ old('tipe', $asset->tipe ?? '') }}" class="form-control">
    </div>
    <div class="col-12 mb-3">
        <label class="form-label">Spesifikasi</label>
        <textarea name="spek" class="form-control" rows="3">{{ old('spek', $asset->spek ?? '') }}</textarea>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach (['Good Condition', 'Need Upgrade', 'Break Down'] as $status)
                <option value="{{ $status }}" @selected(old('status', $asset->status ?? 'Good Condition') === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Dipegang Oleh</label>
        <select name="employee_id" class="form-select">
            <option value="">-- Tidak ada / di gudang --</option>
            @foreach ($employees as $emp)
                <option value="{{ $emp->id }}" @selected(old('employee_id', $asset->employee_id ?? '') == $emp->id)>{{ $emp->nama }} ({{ $emp->nik }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 mb-3">
        <label class="form-label">Dokumen BA Serah Terima</label>
        <input type="file" name="dokumen" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
        @isset($asset)
            @if ($asset->dokumen)
                <div class="form-text">
                    Dokumen saat ini:
                    <a href="{{ Storage::url($asset->dokumen) }}" target="_blank">lihat file</a>
                    (upload file baru untuk mengganti)
                </div>
            @endif
        @endisset
    </div>
</div>
