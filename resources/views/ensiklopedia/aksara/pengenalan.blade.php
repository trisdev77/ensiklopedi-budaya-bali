
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengenalan Aksara Bali</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #faf6ed;
            color: #49372b;
            line-height: 1.7;
        }

        header {
            background: #65452f;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 20px;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .hero {
            text-align: center;
            padding: 65px 20px;
            background: #eee1cc;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .hero p {
            max-width: 650px;
            margin: auto;
        }

        .aksara-besar {
            font-size: 65px;
            margin-top: 15px;
        }

        .container {
            max-width: 1050px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .section {
            background: white;
            padding: 28px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .section h2 {
            color: #795334;
            margin-bottom: 12px;
        }

        .aksara-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .aksara-card {
            background: #faf3e7;
            border: 1px solid #e7d6bd;
            border-radius: 10px;
            padding: 15px 8px;
            text-align: center;
        }

        .aksara-card .huruf {
            font-size: 42px;
            color: #65452f;
        }

        .aksara-card p {
            font-weight: bold;
        }

        .catatan {
            background: #f5ead8;
            padding: 15px;
            border-left: 4px solid #9b7048;
            border-radius: 6px;
            margin-top: 18px;
        }

        .tombol {
            display: inline-block;
            background: #795334;
            color: white;
            padding: 12px 24px;
            border-radius: 7px;
            text-decoration: none;
            margin-top: 20px;
        }

        .tombol:hover {
            background: #543923;
        }

        footer {
            background: #65452f;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<header>
    <h2>BALI CULTURE</h2>
    <a href="{{ route('ensiklopedia.index') }}">Kembali ke Beranda</a>
</header>

<section class="hero">
    <h1>Pengenalan Aksara Bali</h1>
    <p>
        Mari mengenal bentuk, nama, dan bunyi huruf dasar
        dalam Aksara Bali sebagai salah satu warisan budaya Bali.
    </p>
    <div class="aksara-besar">ᬅ ᬓ ᬳ</div>
</section>

<main class="container">

    <section class="section">
        <h2>Apa Itu Aksara Bali?</h2>
        <p>
            Aksara Bali merupakan sistem tulisan tradisional yang digunakan
            oleh masyarakat Bali untuk menulis berbagai macam teks.
            Aksara ini menjadi bagian penting dari kebudayaan Bali dan
            digunakan dalam berbagai naskah serta kegiatan adat dan keagamaan.
        </p>
    </section>

    <section class="section">
        <h2>Mengenal Aksara Wreastra</h2>
        <p>
            Aksara Wreastra merupakan kelompok aksara yang umum diperkenalkan
            untuk menulis bahasa Bali. Berikut beberapa bentuk huruf dasarnya.
        </p>

        <div class="aksara-grid">
            <div class="aksara-card"><div class="huruf">ᬳ</div><p>Ha</p></div>
            <div class="aksara-card"><div class="huruf">ᬦ</div><p>Na</p></div>
            <div class="aksara-card"><div class="huruf">ᬘ</div><p>Ca</p></div>
            <div class="aksara-card"><div class="huruf">ᬭ</div><p>Ra</p></div>
            <div class="aksara-card"><div class="huruf">ᬓ</div><p>Ka</p></div>
            <div class="aksara-card"><div class="huruf">ᬤ</div><p>Da</p></div>
            <div class="aksara-card"><div class="huruf">ᬢ</div><p>Ta</p></div>
            <div class="aksara-card"><div class="huruf">ᬲ</div><p>Sa</p></div>
            <div class="aksara-card"><div class="huruf">ᬯ</div><p>Wa</p></div>
            <div class="aksara-card"><div class="huruf">ᬮ</div><p>La</p></div>
            <div class="aksara-card"><div class="huruf">ᬫ</div><p>Ma</p></div>
            <div class="aksara-card"><div class="huruf">ᬕ</div><p>Ga</p></div>
            <div class="aksara-card"><div class="huruf">ᬩ</div><p>Ba</p></div>
            <div class="aksara-card"><div class="huruf">ᬗ</div><p>Nga</p></div>
            <div class="aksara-card"><div class="huruf">ᬧ</div><p>Pa</p></div>
            <div class="aksara-card"><div class="huruf">ᬚ</div><p>Ja</p></div>
            <div class="aksara-card"><div class="huruf">ᬬ</div><p>Ya</p></div>
            <div class="aksara-card"><div class="huruf">ᬜ</div><p>Nya</p></div>
        </div>
    </section>

    <section class="section">
        <h2>Mengapa Perlu Mengenal Aksara Bali?</h2>
        <p>
            Mempelajari Aksara Bali membantu kita mengenal warisan leluhur,
            memahami tulisan tradisional, serta ikut menjaga agar budaya
            Bali tetap dikenal oleh generasi berikutnya.
        </p>

        <div class="catatan">
            <strong>Tahukah Kamu?</strong>
            <p>
                Aksara Bali dapat ditemukan dalam lontar, prasasti,
                papan nama tradisional, dan berbagai media budaya lainnya.
            </p>
        </div>
    </section>

    <center>
        <a href="{{ route('ensiklopedia.index') }}" class="tombol">
            Kembali ke Halaman Utama
        </a>
    </center>

</main>

<footer>
    <p>Ensiklopedi Tari & Aksara Bali Digital</p>
    <p>Melestarikan Budaya Bali Melalui Teknologi</p>
</footer>

</body>
</html>
