@extends('layouts.app')
@section('title', 'Daftar Karyawan')
@section('breadcrumb', 'Halaman / Karyawan')

@section('topbar-actions')
    <form method="GET" class="search-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari NIK, nama, atau departemen...">
    </form>
    <a href="{{ asset('templates/template-karyawan.xlsx') }}" class="btn btn-outline btn-sm" style="align-self:center;">📄 Template</a>
    <a href="{{ route('employees.export') }}" class="btn btn-outline">⬇️ Export Excel</a>
    <form action="{{ route('employees.import') }}" method="POST" enctype="multipart/form-data" style="display:inline">
        @csrf
        <input type="file" name="file" id="importEmployeesFile" accept=".xlsx,.xls,.csv" hidden onchange="this.form.submit()">
        <label for="importEmployeesFile" class="btn btn-outline" style="cursor:pointer;">⬆️ Import Excel</label>
    </form>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Tambah Karyawan</a>
@endsection

@section('content')
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Karyawan</th>
                    <th>NIK</th>
                    <th>Jabatan</th>
                    <th>Departemen</th>
                    <th>Nomor HP</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>
                            <a href="{{ route('employees.show', $employee) }}" class="row-flex table-link">
                                <span class="avatar">{{ strtoupper(substr($employee->nama, 0, 2)) }}</span>
                                {{ $employee->nama }}
                            </a>
                        </td>
                        <td>{{ $employee->nik }}</td>
                        <td>{{ $employee->jabatan ?? '-' }}</td>
                        <td>{{ $employee->departement ?? '-' }}</td>
                        <td>{{ $employee->nomor_hp ?? '-' }}</td>
                        <td style="text-align:right">
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus karyawan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">Belum ada data karyawan.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $employees->links('pagination.dark') }}
    </div>
@endsection
