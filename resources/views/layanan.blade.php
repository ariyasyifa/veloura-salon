<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layanan | Veloura Salon</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --cream: #faf6f0;
            --white: #ffffff;
            --rose: #b47c80;
            --dark: #392c29;
            --muted: #897a73;
            --border: #eee5dd;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        nav {
            background: white;
            padding: 22px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            letter-spacing: 3px;
        }

        .logo small {
            display: block;
            text-align: center;
            font-family: Arial;
            font-size: 9px;
            letter-spacing: 4px;
            color: var(--rose);
            margin-top: 4px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 30px;
            font-size: 12px;
            color: var(--dark);
        }

        .menu a:hover {
            color: var(--rose);
        }

        .booking-btn {
            background: var(--rose);
            color: white;
            padding: 13px 22px;
            font-size: 11px;
            letter-spacing: 1px;
            transition: .3s;
        }

        .booking-btn:hover {
            background: var(--dark);
        }

        .hero {
            text-align: center;
            padding: 85px 20px 75px;
            background: #eee1d6;
        }

        .label {
            font-size: 10px;
            letter-spacing: 4px;
            color: var(--rose);
            font-weight: 700;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 5vw, 55px);
            font-weight: 400;
            margin-bottom: 18px;
        }

        .hero p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            padding: 75px 25px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 400;
            margin-bottom: 12px;
        }

        .section-title p {
            color: var(--muted);
            font-size: 13px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .service-card {
            background: white;
            padding: 35px 28px;
            border: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            min-height: 260px;
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px #392c2910;
            border-color: #d8b7b2;
        }

        .service-number {
            font-family: 'Playfair Display', serif;
            color: #c9a5a0;
            font-size: 30px;
            margin-bottom: 20px;
        }

        .service-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 400;
            margin-bottom: 13px;
        }

        .service-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
            margin-bottom: 22px;
        }

        .price {
            color: var(--rose);
            font-size: 17px;
            font-weight: 700;
            margin-top: auto;
            margin-bottom: 22px;
        }

        .card-btn {
            display: block;
            text-align: center;
            background: var(--dark);
            color: white;
            padding: 13px;
            font-size: 10px;
            letter-spacing: 1.5px;
            transition: .3s;
        }

        .card-btn:hover {
            background: var(--rose);
            color: white;
        }

        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px;
            background: white;
            color: var(--muted);
        }

        .bottom-promo {
            background: #eee1d6;
            padding: 55px 20px;
            text-align: center;
        }

        .bottom-promo h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 400;
            margin-bottom: 15px;
        }

        .bottom-promo p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 25px;
        }

        footer {
            background: #2b211f;
            color: #d8c9c2;
            text-align: center;
            padding: 30px 15px;
            font-size: 11px;
            line-height: 2;
        }

        @media(max-width: 800px) {
            nav {
                padding: 20px 5%;
                flex-wrap: wrap;
                gap: 18px;
            }

            .menu {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 17px;
            }

            .service-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 550px) {
            .service-grid {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 60px 20px;
            }

            .section-title h2 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="/" class="logo">
        VELOURA
        <small>SALON KECANTIKAN</small>
    </a>

    <div class="menu">
        <a href="/">Beranda</a>
        <a href="/layanan">Layanan</a>
        <a href="/#tentang">Tentang Kami</a>
        <a href="/#galeri">Galeri</a>
        <a href="/#ulasan">Ulasan</a>
        <a href="/admin">Admin</a>
    </div>

    <a href="/booking" class="booking-btn">BUAT JANJI</a>
</nav>

<section class="hero">
    <div class="label">PERAWATAN ISTIMEWA UNTUKMU</div>
    <h1>Layanan Kecantikan</h1>
    <p>
        Temukan perawatan terbaik untuk menjaga kecantikan dan
        <br>meningkatkan rasa percaya dirimu bersama Veloura.
    </p>
</section>

<main class="container">

    <div class="section-title">
        <div class="label">PILIHAN PERAWATAN</div>
        <h2>Temukan Layanan Favoritmu</h2>
        <p>Berikan waktu terbaik untuk merawat dan memanjakan dirimu.</p>
    </div>

    <div class="service-grid">

        @forelse($data as $layanan)

            <div class="service-card">

                <div class="service-number">
                    ✦
                </div>

                <h3>{{ $layanan->nama_layanan }}</h3>

                <p>
                    {{ $layanan->deskripsi ?? 'Nikmati perawatan kecantikan terbaik dengan pelayanan profesional dari Veloura.' }}
                </p>

                <div class="price">
                    Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                </div>

                <a href="/booking" class="card-btn">
                    BOOKING SEKARANG →
                </a>

            </div>

        @empty

            <div class="empty">
                Belum ada layanan yang tersedia.
            </div>

        @endforelse

    </div>

</main>

<section class="bottom-promo">
    <div class="label">YOUR BEAUTY, OUR PRIORITY</div>
    <h2>Waktunya Memanjakan Diri.</h2>
    <p>
        Jadwalkan perawatan favoritmu dan nikmati pengalaman istimewa bersama Veloura.
    </p>
    <a href="/booking" class="booking-btn">
        BUAT BOOKING SEKARANG
    </a>
</section>

<footer>
    <div style="font-family:'Playfair Display',serif;font-size:23px;letter-spacing:3px;">
        VELOURA
    </div>
    <p>Salon Kecantikan · Merawat Kecantikan, Membangun Kepercayaan Diri.</p>
    <p>© 2026 Veloura Salon. All Rights Reserved.</p>
</footer>

</body>
</html>
