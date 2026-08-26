@extends('layouts.app')
@section('title', 'Edit Karyawan')
@section('breadcrumb', 'Halaman / Karyawan / Edit')

@section('content')
    <form action="{{ route('employees.update', $employee) }}" method="POST" class="card" style="max-width: 640px;">
        @csrf
        @method('PUT')
        @include('employees._form', ['employee' => $employee])
        <div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
@endsection
