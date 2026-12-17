@extends('layouts.admin')

@section('title', 'Data Layanan | Veloura')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Data Layanan Salon</h2>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- FORM TAMBAH LAYANAN --}}
<div class="card shadow-sm p-4 mb-4">
    <h5 class="fw-bold mb-3">Tambah Layanan Baru</h5>

    <form action="{{ route('admin.layanan.tambah') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control"
                       value="{{ old('nama_layanan') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control"
                       min="0" value="{{ old('harga') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Durasi (menit)</label>
                <input type="number" name="durasi" class="form-control"
                       min="1" value="{{ old('durasi') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi') }}</textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            + Tambah Layanan
        </button>
    </form>
</div>

{{-- TABEL DAFTAR LAYANAN --}}
<div class="card shadow-sm p-3">
    <h5 class="fw-bold mb-3">Daftar Layanan</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Layanan</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Durasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data as $layanan)
                    <tr>
                        <td>{{ $layanan->layanan_id }}</td>
                        <td>{{ $layanan->nama_layanan }}</td>
                        <td>{{ $layanan->deskripsi }}</td>
                        <td>Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                        <td>{{ $layanan->durasi }} menit</td>
                        <td>
                            <form action="{{ route('admin.layanan.hapus', $layanan->layanan_id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            Belum ada layanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection