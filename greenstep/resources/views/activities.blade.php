<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenStep - Activities</title>

    <!-- font dari google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=M+PLUS+Rounded+1c:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/activities.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
</head>
<body data-page="activities">

    <div class="app">

        <!-- bar atas: kiri kosong, tengah logo, kanan poin -->
        <header class="topbar">
            <div class="topbar-kiri" id="topbarKiri"></div>

                        <!-- kanan: poin + tombol login/profil/logout -->
            <div class="topbar-kanan">
                <span class="poin">Poin: <span id="nilaiPoin">0</span></span>
                @include('partials.auth-nav')
            </div>
        </header>

        <!-- menu navigasi, di halaman ini jadi bar di bawah -->
        <nav class="menu">
            <a class="btn btn-biru nav-btn" href="/" data-nav="home">Home</a>
            <a class="btn btn-biru nav-btn" href="/about" data-nav="about">About</a>
            <a class="btn btn-biru nav-btn" href="/activities" data-nav="activities">Activities</a>
        </nav>

        <main class="stage">
            <section class="dialog shop">

                <!-- baris atas: papan judul dan ikon kecil -->
                <div class="shop-top">
                    <div class="shop-judul">
                        <h1>Eco-Challenge</h1>
                    </div>
                </div>

                <!-- kiri: tab kategori, kanan: panel kartu misi (diisi script.js) -->
                <div class="shop-body">
                    <div class="shop-tabs" id="misiTabs"></div>

                    <div class="shop-panel">
                        <div class="misi-list" id="misiList"></div>
                        <button class="btn btn-bulat btn-panah" id="nextBtn" title="Halaman berikutnya">▶</button>
                    </div>
                </div>

                <!-- info halaman, misalnya "Halaman 1/2" -->
                <p class="shop-info">
                    Selesaikan tantangan untuk mengumpulkan poin.
                    <span id="halInfo"></span>
                </p>

                <!-- tombol x buat balik ke home -->
                <a class="btn btn-bulat btn-tutup" href="/" title="Tutup">✕</a>

            </section>
        </main>

        <!-- tombol reset poin dan misi -->
        <footer>
            <button class="btn btn-kuning btn-lebar" id="resetBtn">Ulangi dari Awal</button>
        </footer>

    </div>

    @include('partials.gs')
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>