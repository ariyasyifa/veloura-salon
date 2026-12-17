<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} - Veloura</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#faf6f0;color:#392c29">

<nav class="navbar navbar-dark" style="background:#392c29">
    <div class="container">
        <a class="navbar-brand" href="/admin">VELOURA ADMIN</a>
        <a href="/" class="btn btn-light btn-sm">Beranda</a>
    </div>
</nav>

<div class="container py-5">

    <h2 style="color:#bd7887">{{ $judul }}</h2>

    <a href="/admin" class="btn btn-secondary btn-sm mb-3">
        Kembali ke Dashboard
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive bg-white p-3 rounded shadow-sm">

        <table class="table table-bordered table-striped align-middle">

            <thead>
                <tr>
                    @foreach($kolom as $namaKolom)
                        <th>{{ ucfirst(str_replace('_', ' ', $namaKolom)) }}</th>
                    @endforeach

                    @if($judul == 'Data Booking')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($data as $baris)

                    <tr>
                        @foreach($kolom as $namaKolom)
                            <td>{{ $baris->$namaKolom ?? '-' }}</td>
                        @endforeach

                        @if($judul == 'Data Booking')
                            <td style="min-width:150px">

                                @if($baris->status == 'menunggu')

                                    <form action="{{ route('admin.booking.status', $baris->booking_id) }}"
                                          method="POST">
                                        @csrf

                                        <input type="hidden" name="status" value="selesai">

                                        <button type="submit"
                                                class="btn btn-success btn-sm">
                                            Tandai Selesai
                                        </button>
                                    </form>

                                @elseif($baris->status == 'selesai')

                                    @if($baris->ulasan_id_terkait)
                                        <span class="badge bg-success">
                                            ★ Sudah Diulas
                                        </span>
                                    @else
                                        <a href="{{ route('ulasan.form', $baris->booking_id) }}"
                                           class="btn btn-warning btn-sm">
                                            Form Ulasan
                                        </a>
                                    @endif

                                @endif

                            </td>
                        @endif
                    </tr>

                @empty
                    <tr>
                        <td colspan="{{ count($kolom) + ($judul == 'Data Booking' ? 1 : 0) }}"
                            class="text-center">
                            Belum ada data.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>
</div>

</body>
</html>