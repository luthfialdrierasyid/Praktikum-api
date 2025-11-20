@extends('layout.app')

@section('content')
<div class="container">
    <h2>Profile</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form untuk mengubah username -->
    <form action="{{ route('prodi.prodiupdate', $prodi->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_prodi" class="form-label">Nama prodi</label>
            <input type="text" class="form-control" id="nama_prodi" name="nama_prodi" value="{{ $prodis->nama_prodi }}" required>
            @error('nama_prodi')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Ganti nama prodi</button>
    </form>
    <hr>
    
<form action="{{ route('prodi.kaprodiupdate') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_kaprodi" class="form-label">Nama kaprodi</label>
            <input type="text" class="form-control" id="nama_kaprodi" name="nama_kaprodi" value="{{ $prodis->nama_kaprodi }}" required>
            @error('nama_kaprodi')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Ganti nama kaprodi</button>
    </form>
    <hr>

</div>
@endsection
