@extends('layout.app')
@section('content')

<h1 class="h3 mb-2 text-gray-800">Daftar Fakultas & Prodi</h1>
<a href="{{ route('fakultas.create') }}" class="btn btn-primary mb-3">Tambah Data</a>


<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Fakultas</th>
                        <th>Kode Fakultas</th>
                        <th>Program Studi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($fakultas as $f)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $f->nama_fakultas }}</td>
                            <td>{{ $f->kode_fakultas }}</td>
                            <td>
                                @if ($f->prodis->isEmpty())
                                    <span class="text-muted">Belum ada prodi</span>
                                @else
                                    <ul class="mb-0">
                                        @foreach ($f->prodis as $p)
                                            <li>{{ $p->nama_prodi }} ({{ $p->nama_kaprodi }})</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('fakultas.edit', $f->id) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <form action="{{ route('fakultas.destroy', $f->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
