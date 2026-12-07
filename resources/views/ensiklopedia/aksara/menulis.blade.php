
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aksara Bali | Ensiklopedi Budaya Bali</title>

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
            color: #e8c58a;
            font-size: 20px;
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
            padding: 75px 7%;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            margin: 12px 0;
        }

        .hero p {
            max-width: 750px;
            margin: auto;
        }

        .aksara-hero {
            font-size: 65px;
            color: #f4d69e;
            margin-top: 25px;
            letter-spacing: 10px;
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
            margin-bottom: 30px;
        }

        .info div {
            background: #f2e4cd;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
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

        .content p {
            margin-bottom: 10px;
        }

        .aksara-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 12px;
            margin-top: 20px;
        }

        .aksara-card {
            background: #fff8eb;
            border: 1px solid #ead8bd;
            border-radius: 10px;
            padding: 15px 8px;
            text-align: center;
        }

        .aksara-card .huruf {
            font-size: 42px;
            color: #9b542f;
        }

        .aksara-card p {
            font-size: 14px;
            margin: 0;
        }

        .example {
            background: #f8efdf;
            padding: 20px;
            border-radius: 10px;
            margin-top: 15px;
            text-align: center;
        }

        .example .huruf-besar {
            font-size: 48px;
            color: #9b542f;
        }

        .exercise {
            background: #f2e4cd;
            padding: 22px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .exercise button {
            background: #75432a;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 12px;
        }

        .exercise button:hover {
            background: #542f20;
        }

        #jawaban {
            margin-top: 12px;
            font-weight: bold;
            color: #75432a;
        }

        /* Kartu pembelajaran */
        .learning-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .learning-card {
            background: #fff8eb;
            border: 1px solid #ead8bd;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            transition: .3s;
        }

        .learning-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,.10);
        }

        .learning-icon {
            font-size: 45px;
            color: #9b542f;
            margin-bottom: 10px;
        }

        .learning-card h3 {
            color: #75432a;
            margin-bottom: 10px;
        }

        .learning-card p {
            font-size: 14px;
            margin-bottom: 18px;
        }

        .learning-card a {
            display: inline-block;
            background: #75432a;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .learning-card a:hover {
            background: #542f20;
        }

        .back {
            display: inline-block;
            background: #d89b38;
            color: #321d13;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 6px;
            font-weight: bold;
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
            .hero h1 {
                font-size: 32px;
            }

            .aksara-hero {
                font-size: 42px;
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
    <p>ENSIKLOPEDIA BUDAYA BALI</p>

    <h1>Mengenal Aksara Bali</h1>

    <p>
        Mari mengenal warisan tulisan tradisional Bali,
        mulai dari sejarah, bentuk huruf, tanda bunyi,
        hingga cara membaca dan menulis Aksara Bali.
    </p>

    <div class="aksara-hero">
        ᬅ ᬓ ᬲ ᬭ
    </div>
</section>

<main class="container">

    <section class="info">
        <div>
            <h3>Warisan Budaya</h3>
            <p>Sistem tulisan tradisional Bali</p>
        </div>

        <div>
            <h3>Aksara Dasar</h3>
            <p>Aksara Wreastra</p>
        </div>

        <div>
            <h3>Pembelajaran</h3>
            <p>Membaca dan menulis aksara</p>
        </div>
    </section>

    <!-- MENU PEMBELAJARAN AKSARA -->
    <section class="content">
        <h2>Mulai Belajar Aksara Bali</h2>

        <p>
            Pilih materi pembelajaran berikut untuk
            mengenal dan mempelajari Aksara Bali
            secara bertahap.
        </p>

        <div class="learning-grid">

            <div class="learning-card">
                <div class="learning-icon">ᬳ</div>
                <h3>Pengenalan Aksara</h3>
                <p>
                    Mengenal sejarah, bentuk, dan jenis
                    huruf dasar dalam Aksara Bali.
                </p>
                <a href="{{ route('aksara.pengenalan') }}">
                    Lihat Selengkapnya
                </a>
            </div>

            <div class="learning-card">
                <div class="learning-icon">ᬓ</div>
                <h3>Belajar Membaca</h3>
                <p>
                    Belajar mengenali bunyi aksara dan
                    membaca gabungan huruf sederhana.
                </p>
                <a href="{{ route('aksara.membaca') }}">
                    Lihat Selengkapnya
                </a>
            </div>

            <div class="learning-card">
                <div class="learning-icon">ᬫ</div>
                <h3>Belajar Menulis</h3>
                <p>
                    Mengenal cara menulis bentuk aksara
                    dan mencoba latihan menulis sederhana.
                </p>
                <a href="{{ route('aksara.menulis') }}">
                    Lihat Selengkapnya
                </a>
            </div>

        </div>
    </section>

    <section class="content">
        <h2>1. Sejarah Aksara Bali</h2>

        <p>
            Aksara Bali merupakan sistem tulisan tradisional
            yang digunakan oleh masyarakat Bali. Aksara ini
            memiliki hubungan sejarah dengan perkembangan
            aksara Brahmi di India melalui tradisi tulisan
            di wilayah Nusantara.
        </p>

        <p>
            Dalam perkembangannya, Aksara Bali digunakan
            untuk menulis berbagai naskah, seperti karya
            sastra, cerita tradisional, pengetahuan, dan
            teks keagamaan.
        </p>

        <p>
            Aksara Bali menjadi salah satu warisan budaya
            yang penting untuk dipelajari dan dilestarikan
            oleh generasi sekarang.
        </p>
    </section>

    <section class="content">
        <h2>2. Jenis-Jenis Aksara Bali</h2>

        <p>
            Secara umum, Aksara Bali memiliki beberapa
            kelompok penggunaan, antara lain:
        </p>

        <p>
            <b>Aksara Wreastra</b> digunakan untuk menulis
            bahasa Bali sehari-hari dan berbagai keperluan
            penulisan dalam bahasa Bali.
        </p>

        <p>
            <b>Aksara Swalalita</b> digunakan untuk penulisan
            bahasa Kawi dan Sanskerta, terutama dalam
            teks sastra dan keagamaan.
        </p>

        <p>
            Selain itu, terdapat kelompok aksara dan tanda
            khusus yang digunakan sesuai kebutuhan penulisan.
        </p>
    </section>

    <section class="content">
        <h2>3. Mengenal Aksara Wreastra</h2>

        <p>
            Aksara Wreastra merupakan kelompok aksara
            yang digunakan untuk menulis bahasa Bali.
            Berikut contoh 18 aksara dasar Wreastra:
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

    <section class="content">
        <h2>4. Mengenal Aksara Swalalita</h2>

        <p>
            Aksara Swalalita merupakan kelompok aksara
            yang digunakan untuk menulis bahasa Kawi
            dan Sanskerta. Penggunaannya dapat ditemukan
            dalam karya sastra, kakawin, dan teks
            keagamaan tradisional.
        </p>

        <p>
            Aksara Swalalita memiliki cakupan bunyi
            yang lebih luas dibandingkan aksara Wreastra.
            Penggunaannya membantu mempertahankan
            bunyi bahasa yang ditulis.
        </p>

        <div class="example">
            <div class="huruf-besar">ᬅ ᬇ ᬉ</div>
            <p>Contoh aksara suara</p>
        </div>
    </section>

    <section class="content">
        <h2>5. Pengangge Aksara</h2>

        <p>
            Pengangge Aksara merupakan tanda yang
            digunakan untuk mengubah atau melengkapi
            bunyi pada aksara dasar.
        </p>

        <p>Berikut beberapa contoh pengangge suara:</p>

        <div class="aksara-grid">
            <div class="aksara-card"><div class="huruf">ᬶ</div><p>Ulu (i)</p></div>
            <div class="aksara-card"><div class="huruf">ᬸ</div><p>Suku (u)</p></div>
            <div class="aksara-card"><div class="huruf">ᬾ</div><p>Taling (e)</p></div>
            <div class="aksara-card"><div class="huruf">ᭂ</div><p>Pepet (ě)</p></div>
            <div class="aksara-card"><div class="huruf">ᬵ</div><p>Tedong (ā)</p></div>
        </div>

        <p style="margin-top: 18px;">
            Pengangge tersebut ditempatkan pada aksara
            dasar untuk menghasilkan bunyi yang berbeda.
        </p>
    </section>

    <section class="content">
        <h2>6. Contoh Membaca dan Menulis Aksara Bali</h2>

        <p>
            Salah satu cara mempelajari Aksara Bali adalah
            dengan mengenal bentuk huruf dan memahami
            perubahan bunyi ketika tanda pengangge
            ditambahkan.
        </p>

        <div class="example">
            <div class="huruf-besar">ᬓ</div>
            <p>Aksara Ka</p>
        </div>

        <div class="example">
            <div class="huruf-besar">ᬓᬶ</div>
            <p>Ka + Ulu = Ki</p>
        </div>

        <div class="example">
            <div class="huruf-besar">ᬓᬸ</div>
            <p>Ka + Suku = Ku</p>
        </div>

        <p style="margin-top: 18px;">
            Dengan berlatih secara bertahap, kita dapat
            mengenali bentuk aksara, membaca bunyinya,
            dan mulai menulis kata sederhana menggunakan
            Aksara Bali.
        </p>

        <div class="exercise">
            <h3>Latihan Sederhana</h3>

            <p>Perhatikan aksara berikut:</p>

            <div class="example">
                <div class="huruf-besar">ᬓᬶ</div>
            </div>

            <p>Apa bunyi aksara tersebut?</p>

            <button onclick="lihatJawaban()">
                Lihat Jawaban
            </button>

            <p id="jawaban"></p>
        </div>
    </section>

    <a href="{{ route('ensiklopedia.index') }}" class="back">
        ← Kembali ke Beranda
    </a>

</main>

<footer>
    <p>Ensiklopedi Tari & Aksara Bali Digital</p>
    <p>Melestarikan Budaya Bali Melalui Teknologi Digital</p>
</footer>

<script>
    function lihatJawaban() {
        document.getElementById("jawaban").innerHTML =
            "Jawabannya adalah KI (Ka + Ulu).";
    }
</script>

</body>
</html>
