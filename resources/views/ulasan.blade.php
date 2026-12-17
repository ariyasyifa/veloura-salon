<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ulasan Pelanggan | Veloura</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff8fa;
            color: #633b4c;
        }

        .card-ulasan {
            max-width: 700px;
            margin: 50px auto;
            padding: 35px;
            border: 1px solid #f0e3e7;
            border-radius: 18px;
            background: white;
            box-shadow: 0 8px 25px rgba(99,59,76,.07);
        }

        h2 { color: #c05279; }

        .bintang {
            color: #d6a0b2;
            font-size: 35px;
            cursor: pointer;
        }

        .bintang.aktif { color: #e5a33c; }

        .btn-veloura {
            background: #633b4c;
            color: white;
            border: none;
            padding: 12px;
        }

        .btn-veloura:hover {
            background: #bd7887;
            color: white;
        }

        .upload-foto {
            border: 2px dashed #d9a2b1;
            border-radius: 14px;
            padding: 25px;
            text-align: center;
            background: #fffafd;
        }

        #previewFoto {
            display: none;
            max-width: 100%;
            max-height: 250px;
            object-fit: contain;
            margin: 15px auto 0;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card-ulasan">
        <h2 class="text-center fw-bold">Berikan Ulasan</h2>

        <p class="text-center text-secondary mb-4">
            Bagaimana pengalaman kamu menggunakan layanan Veloura?
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data ulasan:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ulasan.simpan') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="booking_id" value="{{ $booking->booking_id }}">

            <div class="mb-4 text-center">
                <label class="form-label d-block">Rating Pelayanan</label>

                <div id="pilihanBintang">
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="bintang" data-nilai="{{ $i }}">★</span>
                    @endfor
                </div>

                <input type="hidden" name="rating" id="rating"
                       value="{{ old('rating') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Komentar</label>
                <textarea name="komentar" class="form-control"
                    rows="4"
                    placeholder="Ceritakan pengalaman kamu..."
                    maxlength="1000">{{ old('komentar') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Pengalaman</label>

                <div class="upload-foto">
                    <label for="foto" style="cursor:pointer;">
                        <span style="font-size:35px;color:#bd7887;">＋</span>
                        <div class="fw-semibold">Tambah Foto</div>
                        <small class="text-secondary">
                            Pilih foto hasil perawatan atau pengalaman di salon
                        </small>
                    </label>

                    <input type="file"
                           name="foto"
                           id="foto"
                           class="form-control mt-3"
                           accept="image/jpeg,image/png,image/webp">

                    <img id="previewFoto" alt="Pratinjau foto ulasan">
                </div>

                <small class="text-secondary">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
            </div>

            <button type="submit" class="btn btn-veloura w-100">
                Kirim Ulasan
            </button>
        </form>
    </div>
</div>

<script>
    const bintang = document.querySelectorAll('.bintang');
    const inputRating = document.getElementById('rating');
    const form = document.querySelector('form');
    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');

    function tampilkanBintang(nilai) {
        bintang.forEach(item => {
            item.classList.toggle(
                'aktif',
                Number(item.dataset.nilai) <= nilai
            );
        });
    }

    bintang.forEach(item => {
        item.addEventListener('click', function () {
            const nilai = Number(this.dataset.nilai);
            inputRating.value = nilai;
            tampilkanBintang(nilai);
        });
    });

    if (inputRating.value) {
        tampilkanBintang(Number(inputRating.value));
    }

    inputFoto.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                previewFoto.style.display = 'none';
                return;
            }

            previewFoto.src = URL.createObjectURL(file);
            previewFoto.style.display = 'block';
        } else {
            previewFoto.style.display = 'none';
        }
    });

    form.addEventListener('submit', function (event) {
        if (inputRating.value === '') {
            event.preventDefault();
            alert('Silakan pilih rating bintang terlebih dahulu!');
        }
    });
</script>

</body>
</html>