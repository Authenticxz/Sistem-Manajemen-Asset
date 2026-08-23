@extends('layouts.app')
@section('title', 'Tambah Karyawan')

@section('content')
    <h3 class="mb-3">Tambah Karyawan</h3>

    <form action="{{ route('employees.store') }}" method="POST" class="card p-4">
        @csrf
        @include('employees._form')
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
