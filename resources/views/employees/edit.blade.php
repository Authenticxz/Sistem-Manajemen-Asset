@extends('layouts.app')
@section('title', 'Edit Karyawan')

@section('content')
    <h3 class="mb-3">Edit Karyawan</h3>

    <form action="{{ route('employees.update', $employee) }}" method="POST" class="card p-4">
        @csrf
        @method('PUT')
        @include('employees._form', ['employee' => $employee])
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
