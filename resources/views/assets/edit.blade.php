@extends('layouts.app')
@section('title', 'Edit Aset')
@section('breadcrumb', 'Halaman / Aset / Edit')

@section('content')
    <form action="{{ route('assets.update', $asset) }}" method="POST" enctype="multipart/form-data" class="card" style="max-width: 720px;">
        @csrf
        @method('PUT')
        @include('assets._form', ['asset' => $asset])
        <div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('assets.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
@endsection
