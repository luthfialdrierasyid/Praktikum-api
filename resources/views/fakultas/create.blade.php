@extends('layout.app')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Daftar Fakultas</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Fakultas</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('fakultas.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_fakultas">Nama Fakultas</label>
                <input type="text" class="form-control" id="nama_fakultas" name="nama_fakultas" placeholder="Masukkan nama fakultas">
                @error('nama_fakultas')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="kode_fakultas">Kode Fakultas</label>
                <input type="text" class="form-control" id="kode_fakultas" name="kode_fakultas" placeholder="Masukkan kode fakultas">
                @error('kode_fakultas')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama_prodi">Nama Prodi</label>
                <select class="form-control" id="nama_prodi" name="nama_prodi">
                    <option value="">-- Pilih Prodi --</option>
                    @foreach ($prodis as $prodi)
                        <option value="{{ $prodi->id }}" data-kaprodi="{{ $prodi->nama_kaprodi }}">
                            {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
                @error('nama_prodi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama_kaprodi">Nama Kaprodi</label>
                <input type="text" class="form-control" id="nama_kaprodi" name="nama_kaprodi" placeholder="Nama Kaprodi akan terisi otomatis" readonly>
                @error('nama_kaprodi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Tambah</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const prodiSelect = document.getElementById('nama_prodi');
        const kaprodiInput = document.getElementById('nama_kaprodi');

        prodiSelect.addEventListener('change', function () {
            const selectedOption = prodiSelect.options[prodiSelect.selectedIndex];
            const kaprodiName = selectedOption.getAttribute('data-kaprodi') || '';
            kaprodiInput.value = kaprodiName;
        });
    });
</script>
@endsection
