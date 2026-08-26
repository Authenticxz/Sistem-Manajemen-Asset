@extends('layouts.app')
@section('title', 'Tambah Aset')
@section('breadcrumb', 'Halaman / Aset / Tambah')

@section('content')
    <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data" class="card" style="max-width: 720px;">
        @csrf
        @include('assets._form')
        <div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('assets.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
@endsection
