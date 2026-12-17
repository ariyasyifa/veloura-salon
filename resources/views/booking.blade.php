<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body style="background:#fff8fa">

<div class="container py-5">
    <h2 class="text-center mb-4" style="color:#c05279">
        Form Booking Salon
    </h2>

    <div class="card p-4 mx-auto shadow-sm"
         style="max-width:600px;border:0;border-radius:15px">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($layanan->isEmpty() || $pegawai->isEmpty())
            <div class="alert alert-warning">
                @if($layanan->isEmpty())
                    Data layanan masih kosong.
                @endif
                @if($pegawai->isEmpty())
                    Data pegawai aktif masih kosong.
                @endif
                Isi data tersebut di database sebelum melakukan booking.
            </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST">
            @csrf

            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama" class="form-control mb-3"
                   placeholder="Masukkan nama"
                   value="{{ old('nama') }}" maxlength="100" required>

            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3"
                   placeholder="Masukkan email aktif"
                   value="{{ old('email') }}" maxlength="100" required>

            <label class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" class="form-control mb-3"
                   placeholder="Masukkan nomor HP"
                   value="{{ old('no_hp') }}" maxlength="20">

            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control mb-3"
                      placeholder="Masukkan alamat">{{ old('alamat') }}</textarea>

            <label class="form-label">Pilih Layanan</label>
            <select name="layanan_id" class="form-select mb-3" required>
                <option value="">-- Pilih Layanan --</option>
                @foreach($layanan as $item)
                    <option value="{{ $item->layanan_id }}"
                        @selected(old('layanan_id') == $item->layanan_id)>
                        {{ $item->nama_layanan }} -
                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>

            <label class="form-label">Pilih Pegawai</label>
            <select name="pegawai_id" class="form-select mb-3" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach($pegawai as $item)
                    <option value="{{ $item->pegawai_id }}"
                        @selected(old('pegawai_id') == $item->pegawai_id)>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>

            <label class="form-label">Tanggal Booking</label>
            <input type="date" name="tanggal_booking"
                   class="form-control mb-3"
                   min="{{ date('Y-m-d') }}"
                   value="{{ old('tanggal_booking') }}" required>

            <label class="form-label">Jam Booking</label>
            <input type="time" name="jam_booking"
                   class="form-control mb-3"
                   value="{{ old('jam_booking') }}" required>

            <label class="form-label">Catatan (opsional)</label>
            <textarea name="catatan" class="form-control mb-4"
                      placeholder="Catatan tambahan">{{ old('catatan') }}</textarea>

            <button type="submit" class="btn w-100 text-white"
                    style="background:#c05279"
                    @disabled($layanan->isEmpty() || $pegawai->isEmpty())>
                Kirim Booking
            </button>

            <a href="{{ route('home') }}"
               class="btn btn-outline-secondary w-100 mt-2">
                Kembali ke Beranda
            </a>
        </form>
    </div>
</div>

</body>
</html>
