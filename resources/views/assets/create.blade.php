@extends('layouts.app')
@section('title', 'Tambah Aset')

@section('content')
    <h3 class="mb-3">Tambah Aset</h3>

    <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf
        @include('assets._form')
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
