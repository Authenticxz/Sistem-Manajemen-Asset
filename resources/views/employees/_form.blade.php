@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">NIK Karyawan</label>
    <input type="text" name="nik" value="{{ old('nik', $employee->nik ?? '') }}" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" value="{{ old('nama', $employee->nama ?? '') }}" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Jabatan</label>
    <input type="text" name="jabatan" value="{{ old('jabatan', $employee->jabatan ?? '') }}" class="form-control">
</div>
<div class="mb-3">
    <label class="form-label">Departemen</label>
    <input type="text" name="departement" value="{{ old('departement', $employee->departement ?? '') }}" class="form-control">
</div>
<div class="mb-3">
    <label class="form-label">Nomor HP</label>
    <input type="text" name="nomor_hp" value="{{ old('nomor_hp', $employee->nomor_hp ?? '') }}" class="form-control">
</div>
