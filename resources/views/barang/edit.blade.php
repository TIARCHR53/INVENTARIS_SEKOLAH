@extends('layout.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">✏️ Edit Barang</h4>
            </div>
            <div class="card-body">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Kode Barang</label>
        <input type="text" name="kode" class="form-control" value="{{ $barang->kode }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama" class="form-control" value="{{ $barang->nama }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" value="{{ $barang->stok }}">
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">⬅ Kembali</a>
        <button type="submit" class="btn btn-success">💾 Simpan</button>
    </div>
</form>

            </div>
        </div>
    </div>
</div>
@endsection
