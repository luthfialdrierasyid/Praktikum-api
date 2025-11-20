@extends('layout.app')

@section('title', 'Profile')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Profil Pengguna</h1>

    {{-- Alert Sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Alert Error --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-6">

            <!-- Profile Update Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Update Informasi Akun</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="text-center mb-3">
    <img src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : asset('storage/img/undraw_profile_1.svg') }}"
        class="rounded-circle" width="120" height="120" alt="Foto Profil">
</div>

                        <div class="form-group mb-3">
                            <label for="photo">Ubah Foto Profil</label>
                            <input type="file" name="photo" id="photo" class="form-control-file">
                            <small class="text-muted">Format: JPG/PNG, Maks: 2MB</small>
                        </div>

                        <div class="form-group mb-3">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name', Auth::user()->name) }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Alamat Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                value="{{ old('email', Auth::user()->email) }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">

            <!-- Password Update Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-warning text-dark">
                    <h6 class="m-0 font-weight-bold">Ubah Kata Sandi</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.updatePassword') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="current_password">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" id="current_password"
                                class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="password">Kata Sandi Baru</label>
                            <input type="password" name="password" id="password"
                                class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-warning w-100">Perbarui Kata Sandi</button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <div class="text-center mb-5">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary px-4">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
