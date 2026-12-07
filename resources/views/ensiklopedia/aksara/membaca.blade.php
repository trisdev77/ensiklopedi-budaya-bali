
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Belajar Membaca Aksara Bali</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
        }

        header h2 {
            color: #e8c58a;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .hero {
            background: linear-gradient(120deg, #542f20, #96613d);
            color: white;
            text-align: center;
            padding: 65px 20px;
        }

        .hero h1 {
            font-size: 38px;
            margin: 12px 0;
        }

        .hero .aksara {
            font-size: 60px;
            color: #f4d69e;
            margin-top: 15px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 40px 20px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        h2 {
            color: #75432a;
            margin-bottom: 12px;
        }

        .contoh-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .contoh {
            background: #fff8eb;
            border: 1px solid #ead8bd;
            border-radius: 10px;
            padding: 18px;
            text-align: center;
        }

        .contoh .huruf {
            font-size: 48px;
            color: #9b542f;
        }

        .contoh p {
            font-weight: bold;
        }

        .latihan {
            background: #f2e4cd;
            padding: 22px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .pertanyaan {
            font-size: 50px;
            text-align: center;
            color: #9b542f;
            margin: 15px 0;
        }

        .pilihan {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 15px;
        }

        .pilihan button {
            padding: 12px;
            border: 1px solid #c9a77d;
            border-radius: 7px;
            background: white;
            color: #543923;
            cursor: pointer;
            font-size: 16px;
        }

        .pilihan button:hover {
            background: #ead8bd;
        }

        #hasil {
            margin-top: 15px;
            font-weight: bold;
            text-align: center;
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

        footer {
            background: #542f20;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: 40px;
        }

        @media(max-width: 600px) {
            .hero h1 {
                font-size: 30px;
            }

            .pilihan {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>BALI CULTURE</h2>
    <a href="{{ route('aksara.index') }}">← Kembali ke Aksara Bali</a>
</header>

<section class="hero">
    <p>ENSIKLOPEDIA BUDAYA BALI</p>
    <h1>Belajar Membaca Aksara Bali</h1>
    <p>
        Kenali bentuk huruf dan pelajari cara membaca
        Aksara Bali melalui contoh sederhana.
    </p>
    <div class="aksara">ᬳ ᬦ ᬓ ᬲ</div>
</section>

<main class="container">

    <section class="content">
        <h2>1. Cara Membaca Aksara Bali</h2>

        <p>
            Untuk membaca Aksara Bali, kita perlu mengenali
            bentuk aksara dasar dan tanda pengangge yang
            menyertainya. Setiap tanda dapat memengaruhi
            bunyi dari aksara dasar.
        </p>

        <p>
            Mulailah dengan mengenali huruf dasar, kemudian
            pelajari perubahan bunyi ketika tanda vokal
            ditambahkan.
        </p>
    </section>

    <section class="content">
        <h2>2. Membaca Aksara Dasar</h2>

        <p>Berikut beberapa contoh aksara dasar dan bunyinya:</p>

        <div class="contoh-grid">
            <div class="contoh">
                <div class="huruf">ᬳ</div>
                <p>Ha</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬦ</div>
                <p>Na</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬓ</div>
                <p>Ka</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬲ</div>
                <p>Sa</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬫ</div>
                <p>Ma</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬧ</div>
                <p>Pa</p>
            </div>
        </div>
    </section>

    <section class="content">
        <h2>3. Membaca Pengangge Suara</h2>

        <p>
            Pengangge suara merupakan tanda yang digunakan
            untuk mengubah bunyi vokal pada aksara dasar.
        </p>

        <div class="contoh-grid">
            <div class="contoh">
                <div class="huruf">ᬓ</div>
                <p>Ka</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬓᬶ</div>
                <p>Ki</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬓᬸ</div>
                <p>Ku</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬓᬾ</div>
                <p>Ke</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬓᭂ</div>
                <p>Ke (pepet)</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬓᭀ</div>
                <p>Ko</p>
            </div>
        </div>
    </section>

    <section class="content">
        <h2>4. Contoh Latihan Membaca</h2>

        <p>
            Perhatikan beberapa contoh berikut dan
            pelajari cara membacanya.
        </p>

        <div class="contoh-grid">
            <div class="contoh">
                <div class="huruf">ᬓᬶ</div>
                <p>Ki</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬓᬸ</div>
                <p>Ku</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬫᬶ</div>
                <p>Mi</p>
            </div>

            <div class="contoh">
                <div class="huruf">ᬦᬸ</div>
                <p>Nu</p>
            </div>
        </div>
    </section>

    <section class="content">
        <h2>5. Kuis Interaktif</h2>

        <div class="latihan">
            <p><b>Bacalah aksara berikut:</b></p>

            <div class="pertanyaan">ᬓᬶ</div>

            <p style="text-align:center;">
                Apa bunyi dari aksara tersebut?
            </p>

            <div class="pilihan">
                <button onclick="periksaJawaban('Ka')">Ka</button>
                <button onclick="periksaJawaban('Ki')">Ki</button>
                <button onclick="periksaJawaban('Ku')">Ku</button>
                <button onclick="periksaJawaban('Ko')">Ko</button>
            </div>

            <p id="hasil"></p>
        </div>
    </section>

    <a href="{{ route('aksara.index') }}" class="back">
        ← Kembali ke Aksara Bali
    </a>

</main>

<footer>
    <p>Ensiklopedi Tari & Aksara Bali Digital</p>
    <p>Melestarikan Budaya Bali Melalui Teknologi Digital</p>
</footer>

<script>
    function periksaJawaban(jawaban) {
        const hasil = document.getElementById("hasil");

        if (jawaban === "Ki") {
            hasil.innerHTML = "Benar! ᬓᬶ dibaca KI.";
            hasil.style.color = "green";
        } else {
            hasil.innerHTML = "Belum tepat. Coba perhatikan tanda ulu di atas aksara Ka.";
            hasil.style.color = "#a33";
        }
    }
</script>

</body>
</html>
