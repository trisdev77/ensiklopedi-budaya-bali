
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ensiklopedi Tari & Aksara Bali Digital</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f3e9;
            color: #493426;
            line-height: 1.7;
        }

        header {
            background: #493426;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: #e8c58a;
            font-size: 23px;
            font-weight: bold;
            text-decoration: none;
        }

        nav {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #e8c58a;
        }

        .hero {
            min-height: 480px;
            background:
                linear-gradient(rgba(40,25,15,0.65), rgba(40,25,15,0.65)),
                url('https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 50px 20px;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero h1 {
            font-size: 43px;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background: #a45d35;
            color: white;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn:hover {
            background: #754126;
        }

        .section {
            padding: 65px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 15px;
            font-size: 30px;
            color: #75452e;
        }

        .section-description {
            text-align: center;
            max-width: 750px;
            margin: 0 auto 35px;
            color: #6c594b;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .card,
        .gamelan-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover,
        .gamelan-card:hover {
            transform: translateY(-6px);
        }

        .card img,
        .gamelan-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .card-content,
        .gamelan-content {
            padding: 22px;
        }

        .card h3,
        .gamelan-content h3 {
            color: #75452e;
            margin-bottom: 10px;
        }

        .card p,
        .gamelan-content p {
            margin-bottom: 18px;
            color: #665548;
            font-size: 14px;
        }

        .card .btn {
            font-size: 13px;
            padding: 9px 17px;
        }

        .photo-credit {
            display: block;
            font-size: 11px;
            color: #8b796c;
            padding: 0 22px 12px;
        }

        .photo-credit a {
            color: #8b542f;
        }

        .aksara-section {
            background: #ead8bd;
        }

        .aksara-symbol {
            font-size: 55px;
            color: #9b542f;
            text-align: center;
            margin-bottom: 10px;
        }

        .gamelan-section {
            background: #fffaf1;
        }

        .gamelan-content p {
            margin-bottom: 0;
        }

        .gamelan-button {
            text-align: center;
            margin-top: 35px;
        }

        .about {
            text-align: center;
            max-width: 850px;
            margin: auto;
        }

        footer {
            background: #493426;
            color: white;
            text-align: center;
            padding: 25px 15px;
        }

        @media (max-width: 650px) {
            header {
                justify-content: center;
            }

            nav {
                justify-content: center;
                gap: 12px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .hero p {
                font-size: 15px;
            }

            .section {
                padding: 45px 6%;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header>
    <a href="{{ route('ensiklopedia.index') }}" class="logo">
        BALI CULTURE
    </a>

    <nav>
        <a href="#beranda">Beranda</a>
        <a href="#tari">Tari Bali</a>
        <a href="#aksara">Aksara Bali</a>
        <a href="#gamelan">Gamelan</a>
        <a href="#tentang">Tentang</a>
    </nav>
</header>

<!-- BERANDA -->
<section class="hero" id="beranda">
    <div class="hero-content">
        <h1>Ensiklopedi Tari & Aksara Bali Digital</h1>

        <p>
            Mengenal, mempelajari, dan melestarikan kekayaan
            budaya Bali melalui media digital yang menarik
            dan interaktif.
        </p>

        <a href="#tari" class="btn">Mulai Menjelajahi</a>
    </div>
</section>

<!-- TARI BALI -->
<section class="section" id="tari">

    <h2 class="section-title">Mengenal Tari Bali</h2>

    <p class="section-description">
        Bali memiliki berbagai jenis tarian tradisional yang
        mengandung nilai sejarah, filosofi, dan makna budaya.
        Mari mengenal beberapa tarian khas Bali.
    </p>

    <div class="card-container">

        <div class="card">
            <img
                src="https://commons.wikimedia.org/wiki/Special:FilePath/Balinese_Rejang_Dance.jpg"
                alt="Penari Tari Rejang Bali">

            <div class="card-content">
                <h3>Tari Rejang</h3>
                <p>
                    Tarian sakral yang dipersembahkan sebagai
                    bentuk penghormatan dan rasa bakti kepada
                    Ida Sang Hyang Widhi Wasa.
                </p>

                <a href="{{ route('tari.rejang') }}" class="btn">
                    Pelajari Selengkapnya
                </a>
            </div>

            <span class="photo-credit">
                Foto:
                <a href="https://commons.wikimedia.org/wiki/File:Balinese_Rejang_Dance.jpg" target="_blank">
                    Wikimedia Commons
                </a>
            </span>
        </div>

        <div class="card">
            <img
                src="https://commons.wikimedia.org/wiki/Special:FilePath/Barong_Dance_in_Bali.jpg"
                alt="Pertunjukan Tari Barong Bali">

            <div class="card-content">
                <h3>Tari Barong</h3>
                <p>
                    Pertunjukan seni tradisional Bali yang
                    menggambarkan pertarungan antara kebaikan
                    dan keburukan.
                </p>

                <a href="{{ route('tari.barong') }}" class="btn">
                    Pelajari Selengkapnya
                </a>
            </div>

            <span class="photo-credit">
                Foto:
                <a href="https://commons.wikimedia.org/wiki/File:Barong_Dance_in_Bali.jpg" target="_blank">
                    Wikimedia Commons
                </a>
            </span>
        </div>

        <div class="card">
            <img
                src="https://commons.wikimedia.org/wiki/Special:FilePath/Pendet_dancers.jpg"
                alt="Penari Tari Pendet Bali">

            <div class="card-content">
                <h3>Tari Pendet</h3>
                <p>
                    Tarian tradisional Bali yang dikenal sebagai
                    tarian penyambutan dan ungkapan rasa
                    penghormatan kepada tamu.
                </p>

                <a href="{{ route('tari.pendet') }}" class="btn">
                    Pelajari Selengkapnya
                </a>
            </div>

            <span class="photo-credit">
                Foto:
                <a href="https://commons.wikimedia.org/wiki/File:Pendet_dancers.jpg" target="_blank">
                    Wikimedia Commons
                </a>
            </span>
        </div>

    </div>
</section>

<!-- AKSARA BALI -->
<section class="section aksara-section" id="aksara">

    <h2 class="section-title">Mengenal Aksara Bali</h2>

    <p class="section-description">
        Aksara Bali merupakan warisan budaya berupa sistem
        tulisan tradisional yang perlu dikenal dan dilestarikan
        oleh generasi muda.
    </p>

    <div class="card-container">

        <div class="card">
            <div class="card-content">
                <div class="aksara-symbol">ᬳ</div>
                <h3>Pengenalan Aksara</h3>
                <p>
                    Mengenal bentuk dan nama huruf dasar
                    dalam Aksara Bali.
                </p>

                <a href="{{ route('aksara.index') }}" class="btn">
                    Lihat Selengkapnya
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <div class="aksara-symbol">ᬓ</div>
                <h3>Belajar Membaca</h3>
                <p>
                    Mulai memahami bunyi dan cara membaca
                    Aksara Bali secara bertahap.
                </p>

                <a href="{{ route('aksara.index') }}" class="btn">
                    Lihat Selengkapnya
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <div class="aksara-symbol">ᬫ</div>
                <h3>Belajar Menulis</h3>
                <p>
                    Mengenal penulisan huruf dan bentuk
                    Aksara Bali.
                </p>

                <a href="{{ route('aksara.index') }}" class="btn">
                    Lihat Selengkapnya
                </a>
            </div>
        </div>

    </div>
</section>

<!-- GAMELAN BALI -->
<section class="section gamelan-section" id="gamelan">

    <h2 class="section-title">Mengenal Gamelan Bali</h2>

    <p class="section-description">
        Gamelan merupakan bagian penting dalam kebudayaan Bali.
        Alat musik tradisional ini digunakan untuk mengiringi
        berbagai tarian, upacara adat, dan pertunjukan seni.
    </p>

    <div class="card-container">

        <div class="gamelan-card">
            <img
                src="https://commons.wikimedia.org/wiki/Special:FilePath/Bali_musicians.jpg"
                alt="Pemain gamelan Bali">

            <div class="gamelan-content">
                <h3>Gong Kebyar</h3>
                <p>
                    Gong Kebyar merupakan salah satu jenis
                    gamelan Bali yang memiliki irama dinamis,
                    keras, dan penuh semangat. Gamelan ini
                    sering digunakan untuk mengiringi
                    pertunjukan tari Bali.
                </p>
            </div>
        </div>

        <div class="gamelan-card">
            <img
                src="https://commons.wikimedia.org/wiki/Special:FilePath/Balinese_Gamelan_-_Trompong.jpg"
                alt="Instrumen gamelan Bali">

            <div class="gamelan-content">
                <h3>Semar Pegulingan</h3>
                <p>
                    Semar Pegulingan merupakan gamelan Bali
                    yang dikenal dengan karakter suara yang
                    lembut dan merdu. Gamelan ini sering
                    digunakan untuk mengiringi pertunjukan
                    seni dan tari tradisional.
                </p>
            </div>
        </div>

        <div class="gamelan-card">
            <img
                src="https://commons.wikimedia.org/wiki/Special:FilePath/Bali%2C_gamelan_player_1.jpg"
                alt="Pemain gamelan tradisional Bali">

            <div class="gamelan-content">
                <h3>Gamelan Angklung</h3>
                <p>
                    Gamelan Angklung merupakan salah satu
                    perangkat gamelan tradisional Bali yang
                    sering digunakan dalam kegiatan adat,
                    keagamaan, dan pertunjukan budaya.
                </p>
            </div>
        </div>

    </div>

    <!-- TOMBOL MENUJU HALAMAN GAMELAN -->
    <div class="gamelan-button">
        <a href="{{ route('gamelan.index') }}" class="btn">
            Pelajari Selengkapnya
        </a>
    </div>

    <p style="text-align:center; margin-top:25px; font-size:12px; color:#806c5b;">
        Foto instrumen gamelan:
        <a href="https://commons.wikimedia.org/wiki/Category:Balinese_gamelan"
           target="_blank" style="color:#8b542f;">
            Wikimedia Commons
        </a>
    </p>

</section>

<!-- TENTANG WEBSITE -->
<section class="section" id="tentang">

    <div class="about">

        <h2 class="section-title">Tentang Website</h2>

        <p>
            Ensiklopedi Tari & Aksara Bali Digital merupakan
            website edukasi yang dibuat untuk memperkenalkan
            kekayaan budaya Bali kepada masyarakat,
            khususnya generasi muda.
        </p>

        <p style="margin-top:15px;">
            Melalui website ini, pengguna dapat mempelajari
            berbagai tarian tradisional, mengenal Aksara Bali,
            serta mengetahui alat musik tradisional yang
            menjadi bagian dari kebudayaan Bali.
        </p>

    </div>

</section>

<!-- FOOTER -->
<footer>
    <p>
        © 2026 Bali Culture |
        Ensiklopedi Tari & Aksara Bali Digital
    </p>

    <p>
        Melestarikan Budaya Bali Melalui Teknologi Digital
    </p>
</footer>

</body>
</html>
