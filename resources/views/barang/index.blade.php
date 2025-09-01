@extends('layout.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Daftar Barang</h3>
    <a href="{{ route('barang.create') }}" class="btn btn-primary">Tambah Barang</a>
</div>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($barangs as $b)
        <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->stok }}</td>
            <td>
                <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
