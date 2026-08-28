<div class="form-row">
    <div class="form-group">
        <label class="form-label">Nama Aset</label>
        <input type="text" name="nama" value="{{ old('nama', $asset->nama ?? '') }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label class="form-label">Serial Number</label>
        <input type="text" name="serial_number" value="{{ old('serial_number', $asset->serial_number ?? '') }}" class="form-control">
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label class="form-label">Brand</label>
        <input type="text" name="brand" value="{{ old('brand', $asset->brand ?? '') }}" class="form-control" placeholder="Dell, HP, Lenovo, dll">
    </div>
    <div class="form-group">
        <label class="form-label">Tipe</label>
        <input type="text" name="tipe" value="{{ old('tipe', $asset->tipe ?? '') }}" class="form-control">
    </div>
</div>
<div class="form-group">
    <label class="form-label">Spesifikasi</label>
    <textarea name="spek" class="form-control" rows="3">{{ old('spek', $asset->spek ?? '') }}</textarea>
</div>
<div class="form-row">
    <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach (['Good Condition', 'Need Upgrade', 'Break Down'] as $status)
                <option value="{{ $status }}" @selected(old('status', $asset->status ?? 'Good Condition') === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">Dipegang Oleh</label>
        <select name="employee_id" class="form-select">
            <option value="">-- Tidak ada / di gudang --</option>
            @foreach ($employees as $emp)
                <option value="{{ $emp->id }}" @selected(old('employee_id', $asset->employee_id ?? '') == $emp->id)>{{ $emp->nama }} ({{ $emp->nik }})</option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-group">
    <label class="form-label">Dokumen BA Serah Terima</label>
    <div class="row-flex" style="gap:10px;">
        <label for="dokumenInput" class="btn btn-outline btn-sm" style="cursor:pointer; margin:0; white-space:nowrap;">📁 Pilih File</label>
        <span id="dokumenFileName" style="font-size:13px; color: var(--muted);">
            @if (isset($asset) && $asset->dokumen)
                <a href="{{ Storage::url($asset->dokumen) }}" target="_blank" class="table-link">📄 {{ basename($asset->dokumen) }}</a>
            @else
                Belum ada file dipilih
            @endif
        </span>
    </div>
    <input type="file" name="dokumen" id="dokumenInput" accept=".pdf,.jpg,.jpeg,.png" hidden>
    @isset($asset)
        @if ($asset->dokumen)
            <div class="form-hint">Pilih file baru untuk mengganti dokumen ini (nama file asli akan tetap dipertahankan).</div>
        @endif
    @endisset
</div>

<script>
    document.getElementById('dokumenInput')?.addEventListener('change', function () {
        const label = document.getElementById('dokumenFileName');
        if (this.files[0]) {
            label.innerHTML = '📄 ' + this.files[0].name + ' <span style="color:var(--warning)">(belum disimpan)</span>';
        }
    });
</script>
