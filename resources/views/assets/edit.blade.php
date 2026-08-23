@extends('layouts.app')
@section('title', 'Edit Aset')

@section('content')
    <h3 class="mb-3">Edit Aset - {{ $asset->asset_code }}</h3>

    <form action="{{ route('assets.update', $asset) }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf
        @method('PUT')
        @include('assets._form', ['asset' => $asset])
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
