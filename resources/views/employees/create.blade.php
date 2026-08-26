@extends('layouts.app')
@section('title', 'Tambah Karyawan')
@section('breadcrumb', 'Halaman / Karyawan / Tambah')

@section('content')
    <form action="{{ route('employees.store') }}" method="POST" class="card" style="max-width: 640px;">
        @csrf
        @include('employees._form')
        <div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
@endsection
