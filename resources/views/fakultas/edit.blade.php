@extends('layout.app')

@section('content')
<div class="container">
    <h2>Fakultas</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form edit nama fakultas dan kode fakultas -->
    <form action="{{ route('fakultas.update', $fakultas->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama_fakultas" class="form-label">Nama fakultas</label>
            <input type="text" class="form-control" id="nama_fakultas" name="nama_fakultas" value="{{ $fakultas->nama_fakultas }}" required>
            @error('nama_fakultas')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="kode_fakultas" class="form-label">Kode Fakultas</label>
            <input type="text" class="form-control" id="kode_fakultas" name="kode_fakultas" value="{{ $fakultas->kode_fakultas }}" required>
            @error('kode_fakultas')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Fakultas</button>
    </form>
</div>
@endsection
