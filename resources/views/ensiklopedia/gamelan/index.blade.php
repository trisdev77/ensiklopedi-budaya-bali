<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ensiklopedi Gamelan Bali</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f3e9;
            color: #3e2b20;
            line-height: 1.7;
        }

        header {
            background: #4b281c;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            color: #f0c879;
        }

        header a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .hero {
            background: linear-gradient(120deg, #603522, #a65d32);
            color: white;
            text-align: center;
            padding: 75px 20px;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .container {
            width: 85%;
            max-width: 1100px;
            margin: 45px auto;
        }

        .intro {
            text-align: center;
            margin-bottom: 40px;
        }

        .intro h2 {
            color: #874526;
            margin-bottom: 12px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-bottom: 4px solid #b8793d;
        }

        .card h3 {
            color: #874526;
            margin-bottom: 12px;
        }

        .card p {
            text-align: justify;
        }

        .info {
            background: #eee0c9;
            padding: 30px;
            border-radius: 12px;
            margin-top: 40px;
        }

        .info h2 {
            color: #874526;
            margin-bottom: 15px;
        }

        .back {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 22px;
            background: #874526;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        footer {
            background: #4b281c;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        @media(max-width: 600px) {
            .hero h1 {
                font-size: 28px;
            }

            header {
                justify-content: center;
                text-align: center;
            }

            header a {
                margin: 5px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>BALI CULTURE</h2>
    <nav>
        <a href="{{ route('ensiklopedia.index') }}">Beranda</a>
        <a href="{{ route('aksara.index') }}">Aksara Bali</a>
    </nav>
</header>

<section class="hero">
    <h1>Mengenal Gamelan Bali</h1>
    <p>Warisan seni musik tradisional yang menjadi bagian dari kehidupan masyarakat Bali.</p>
</section>

<main class="container">

    <section class="intro">
        <h2>Apa Itu Gamelan Bali?</h2>
        <p>
            Gamelan Bali merupakan musik tradisional yang dimainkan secara berkelompok
            menggunakan berbagai alat musik seperti gong, kendang, gangsa, ceng-ceng,
            dan instrumen lainnya. Gamelan memiliki peran penting dalam upacara adat,
            kegiatan keagamaan, serta pertunjukan seni dan tari Bali.
        </p>
    </section>

    <h2 style="text-align:center; margin-bottom:25px;">Jenis-Jenis Gamelan Bali</h2>

    <section class="cards">

        <article class="card">
            <h3>1. Gamelan Gong Kebyar</h3>
            <p>
                Gong Kebyar merupakan salah satu jenis gamelan Bali yang dikenal
                dengan permainan musiknya yang dinamis, cepat, keras, dan penuh
                perubahan tempo. Gamelan ini sering digunakan untuk mengiringi
                berbagai pertunjukan tari Bali.
            </p>
        </article>

        <article class="card">
            <h3>2. Gamelan Semar Pegulingan</h3>
            <p>
                Semar Pegulingan memiliki suara yang lembut, merdu, dan memiliki
                nuansa musikal yang khas. Gamelan ini dahulu digunakan sebagai
                hiburan di lingkungan kerajaan Bali dan juga digunakan dalam
                berbagai kegiatan seni.
            </p>
        </article>

        <article class="card">
            <h3>3. Gamelan Angklung</h3>
            <p>
                Gamelan Angklung merupakan gamelan tradisional Bali yang umumnya
                menggunakan laras slendro empat nada. Gamelan ini sering digunakan
                dalam kegiatan upacara adat dan keagamaan.
            </p>
        </article>

        <article class="card">
            <h3>4. Gamelan Gong Luang</h3>
            <p>
                Gong Luang merupakan gamelan sakral yang berkaitan erat dengan
                pelaksanaan upacara keagamaan Hindu di Bali. Gamelan ini memiliki
                susunan instrumen dan karakter suara yang khas.
            </p>
        </article>

        <article class="card">
            <h3>5. Gamelan Gender Wayang</h3>
            <p>
                Gender Wayang merupakan gamelan yang digunakan untuk mengiringi
                pertunjukan wayang kulit Bali. Musiknya memiliki karakter khas
                yang mendukung suasana cerita dalam pertunjukan.
            </p>
        </article>

        <article class="card">
            <h3>6. Gamelan Baleganjur</h3>
            <p>
                Baleganjur merupakan gamelan yang biasanya dimainkan sambil
                berjalan dalam prosesi adat dan keagamaan. Musiknya memiliki
                irama yang kuat dan penuh semangat.
            </p>
        </article>

    </section>

    <section class="info">
        <h2>Fungsi Gamelan dalam Budaya Bali</h2>
        <p>
            Gamelan tidak hanya berfungsi sebagai hiburan, tetapi juga memiliki
            peran penting dalam kehidupan masyarakat Bali, antara lain:
        </p>

        <ul style="margin-left:25px; margin-top:10px;">
            <li>Mengiringi pertunjukan tari tradisional Bali.</li>
            <li>Mendukung pelaksanaan upacara adat dan keagamaan.</li>
            <li>Menjadi sarana pelestarian seni dan budaya Bali.</li>
            <li>Mempererat kebersamaan melalui kegiatan menabuh bersama.</li>
            <li>Menjadi media pembelajaran seni musik tradisional.</li>
        </ul>
    </section>

    <section class="info">
        <h2>Alat Musik dalam Gamelan Bali</h2>
        <p>
            Beberapa instrumen yang sering ditemukan dalam perangkat gamelan Bali
            antara lain gong, kendang, gangsa, reyong, ceng-ceng, suling, dan
            jegog. Setiap instrumen memiliki peran masing-masing untuk membentuk
            kesatuan irama dan melodi.
        </p>
    </section>

    <a href="{{ route('ensiklopedia.index') }}" class="back">
        ← Kembali ke Beranda
    </a>

</main>

<footer>
    <p>© 2026 Ensiklopedi Tari & Aksara Bali Digital</p>
    <p>Melestarikan Budaya Bali Melalui Teknologi Digital</p>
</footer>

</body>
</html>
