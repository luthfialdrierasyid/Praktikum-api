@extends('layout.app')
@section('content')




<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Daftar Prodi</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Prodi</h6>
    </div>
    <div class="card-body">
       <form action="{{route('prodi.post')}}" method='post'>
       @csrf
  <div class="form-group">
    <label for="exampleFormControlInput1">Nama Prodi</label>
    <input type="text" class="form-control" id="nama_prodi" name="nama_prodi" placeholder="nama prodi anda">

    @error('nama_prodi')
    <small class='text-danger'>{{$message}}</small>
    @enderror

    
  </div>

  <div class="form-group">
    <label for="exampleFormControlInput1">Nama Kaprodi</label>
    <input type="text" class="form-control" id="nama_kaprodi" name="nama_kaprodi" placeholder="Nama kaprodi anda">

    @error('nama_kaprodi')
    <small class='text-danger'>{{$message}}</small>
    @enderror

  </div>

  <div class="form-group">
    <button type='submit' class='btn btn-primary'>Tambah</button>
  </div>
    </div>
</div>



@endsection