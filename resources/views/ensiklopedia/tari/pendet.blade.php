
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tari Pendet | Ensiklopedi Budaya Bali</title>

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
            background: #fffaf0;
            color: #3b291e;
            line-height: 1.7;
        }

        header {
            background: #542f20;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            font-size: 20px;
            color: #e8c58a;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        header a:hover {
            color: #e8c58a;
        }

        .hero {
            background: linear-gradient(120deg, #542f20, #96613d);
            color: white;
            padding: 65px 7%;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            margin: 12px 0;
        }

        .hero p {
            max-width: 700px;
            margin: auto;
        }

        .hero-image {
            display: block;
            width: 100%;
            max-width: 850px;
            height: 380px;
            object-fit: cover;
            object-position: center;
            border-radius: 18px;
            margin: 30px auto 0;
            box-shadow: 0 8px 25px rgba(0,0,0,.25);
        }

        .photo-credit {
            font-size: 12px;
            margin-top: 10px;
            color: #f5dfbd;
        }

        .photo-credit a {
            color: #f5dfbd;
        }

        .container {
            max-width: 1050px;
            margin: auto;
            padding: 45px 25px;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .info div {
            background: #f2e4cd;
            padding: 20px;
            border-radius: 10px;
        }

        .info h3 {
            color: #75432a;
            margin-bottom: 5px;
        }

        .content {
            background: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .content h2 {
            color: #75432a;
            margin-bottom: 12px;
        }

        .back {
            display: inline-block;
            background: #d89b38;
            color: #321d13;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 6px;
            font-weight: bold;
            transition: .3s;
        }

        .back:hover {
            background: #c18425;
        }

        footer {
            background: #542f20;
            color: white;
            text-align: center;
            padding: 22px;
        }

        @media(max-width: 600px) {
            .hero {
                padding: 45px 6%;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero-image {
                height: 230px;
            }

            .container {
                padding: 30px 16px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>BALI CULTURE</h2>
    <a href="{{ route('ensiklopedia.index') }}">
        ← Kembali ke Beranda
    </a>
</header>

<section class="hero">
    <p>ENSIKLOPEDIA TARI BALI</p>

    <h1>Tari Pendet</h1>

    <p>
        Mengenal salah satu tarian tradisional Bali yang dikenal
        sebagai tarian penyambutan dan memiliki makna penghormatan
        serta ungkapan rasa syukur.
    </p>

    <img
        class="hero-image"
        src="https://commons.wikimedia.org/wiki/Special:FilePath/Tari_Pendet_-_Bali.jpg"
        alt="Pertunjukan Tari Pendet Bali">

    <p class="photo-credit">
        Foto oleh Septianepn,
        <a href="https://commons.wikimedia.org/wiki/File:Tari_Pendet_-_Bali.jpg"
           target="_blank">
            Wikimedia Commons
        </a>
        (CC BY-SA 4.0)
    </p>
</section>

<main class="container">

    <section class="info">
        <div>
            <h3>Jenis Kesenian</h3>
            <p>Tari tradisional Bali</p>
        </div>

        <div>
            <h3>Fungsi Tari</h3>
            <p>Penyambutan dan persembahan</p>
        </div>

        <div>
            <h3>Nilai Budaya</h3>
            <p>Penghormatan dan rasa syukur</p>
        </div>
    </section>

    <section class="content">
        <h2>1. Sejarah Tari Pendet</h2>
        <p>
            Tari Pendet merupakan salah satu tarian tradisional
            Bali yang pada awalnya berkembang sebagai tari
            persembahan dalam kegiatan keagamaan di pura.
            Seiring perkembangan zaman, Tari Pendet juga dikenal
            sebagai tarian penyambutan yang ditampilkan dalam
            berbagai acara budaya.
        </p>
    </section>

    <section class="content">
        <h2>2. Filosofi dan Makna</h2>
        <p>
            Tari Pendet memiliki makna penghormatan, rasa syukur,
            dan penyambutan. Gerakan serta penggunaan bunga
            melambangkan ungkapan rasa hormat dan ketulusan
            dalam menyambut tamu maupun persembahan.
        </p>
    </section>

    <section class="content">
        <h2>3. Fungsi Tari Pendet</h2>
        <p>
            Tari Pendet memiliki fungsi sebagai tari persembahan
            dalam kegiatan keagamaan dan sebagai tari penyambutan
            dalam berbagai acara. Tarian ini juga menjadi salah
            satu bentuk pengenalan seni dan budaya Bali kepada
            masyarakat luas.
        </p>
    </section>

    <section class="content">
        <h2>4. Gerakan Tari</h2>
        <p>
            Gerakan Tari Pendet memiliki ciri khas berupa gerakan
            tangan, mata, kepala, dan langkah kaki yang mengikuti
            irama musik. Penari biasanya membawa bokor berisi bunga
            yang digunakan sebagai bagian dari penyajian tarian.
        </p>
    </section>

    <section class="content">
        <h2>5. Iringan Musik Gamelan</h2>
        <p>
            Tari Pendet diiringi oleh musik gamelan Bali yang
            membantu mengatur tempo dan suasana pertunjukan.
            Iringan musik tersebut membuat gerakan tari terlihat
            lebih harmonis dan indah.
        </p>
    </section>

    <section class="content">
        <h2>6. Nilai Pelestarian Budaya</h2>
        <p>
            Tari Pendet merupakan salah satu warisan budaya Bali
            yang perlu dijaga dan dilestarikan. Pengenalan Tari
            Pendet melalui media digital dapat membantu generasi
            muda mengenal, memahami, dan menghargai budaya Bali.
        </p>
    </section>

    <a href="{{ route('ensiklopedia.index') }}" class="back">
        ← Kembali ke Beranda
    </a>

</main>

<footer>
    <p>Ensiklopedi Tari & Aksara Bali Digital</p>
    <p>Melestarikan Budaya Bali Melalui Teknologi Digital</p>
</footer>

</body>
</html>
