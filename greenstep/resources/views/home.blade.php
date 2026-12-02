<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenStep - Home</title>

    <!-- font dari google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=M+PLUS+Rounded+1c:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tray.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
</head>
<body data-page="home">

    <div class="app">

        <!-- bar atas: kiri tombol menu (diisi script.js), tengah logo, kanan poin -->
        <header class="topbar">
            <div class="topbar-kiri" id="topbarKiri"></div>

                        <!-- kanan: poin + tombol login/profil/logout -->
            <div class="topbar-kanan">
                <span class="poin">Poin: <span id="nilaiPoin">0</span></span>
                @include('partials.auth-nav')
            </div>
        </header>

        <!-- menu navigasi, jadi tray yang disembunyiin -->
        <nav class="menu">
            <a class="btn btn-biru nav-btn" href="/" data-nav="home">Home</a>
            <a class="btn btn-biru nav-btn" href="/about" data-nav="about">About</a>
            <a class="btn btn-biru nav-btn" href="/activities" data-nav="activities">Activities</a>
        </nav>

        <main class="stage">

            <!-- tampilan awal: judul besar dan tombol, ini yang pertama kelihatan -->
            <section class="intro" id="intro">
                <h1 class="judul-besar" id="judulBesar" aria-label="GreenStep">GreenStep</h1>
                <button class="btn btn-kuning btn-besar" id="btnApa">What is GreenStep?</button>
            </section>

            <!-- isi home, disembunyiin dulu sampai tombol di atas diklik -->
            <div class="isi-home" id="isiHome" hidden>

                <!-- bar judul window, tombol x buat balik ke tampilan awal -->
                <div class="jendela-bar">
                    <span>greenstep_home</span>
                    <div class="kontrol">
                        <span class="min"></span>
                        <span class="max"></span>
                        <button class="tutup" id="tutupHome" aria-label="Kembali ke judul"></button>
                    </div>
                </div>

                <!-- kotak isi, judul dan teksnya diisi script.js -->
                <section class="dialog">
                    <div class="dialog-teks">
                        <h1 id="dialogJudul"></h1>
                        <div id="dialogTeks"></div>

                        <div class="tiles">
                            <button class="tile" data-isi="edukasi">
                                <span>Edukasi</span>
                            </button>
                            <button class="tile" data-isi="eco">
                                <span>Eco-Challenge</span>
                            </button>
                            <button class="tile" data-isi="peringkat">
                                <span>Peringkat</span>
                            </button>
                            <button class="tile" data-isi="log">
                                <span>Log Harian</span>
                            </button>
                        </div>
                    </div>
                </section>

            </div>
        </main>

        <footer>
            <a class="btn btn-lebar" href="/activities">Mulai Eco-Challenge</a>
        </footer>

    </div>

    @include('partials.gs')
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>