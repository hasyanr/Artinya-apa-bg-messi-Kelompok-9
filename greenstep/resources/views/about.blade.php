<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenStep - About</title>

    <!-- font dari google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=M+PLUS+Rounded+1c:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tray.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
</head>
<body data-page="about">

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
            <section class="peta">

                <!-- isi utama, ada di tengah lingkaran -->
                <div class="peta-tengah">
                    <h1 id="dialogJudul"></h1>
                    <div id="dialogTeks"></div>
                </div>

                <!-- enam menu di sekeliling lingkaran, ganti teks PNG dengan gambar ikon -->
                <button class="pulau pulau-1" data-isi="tentang">
                    <span class="pulau-label">Tentang</span>
                </button>

                <button class="pulau pulau-2" data-isi="sdg">
                    <span class="pulau-label">SDG 12.8</span>
                </button>

                <button class="pulau pulau-3" data-isi="target">
                    <span class="pulau-label">Target</span>
                </button>

                <button class="pulau pulau-4" data-isi="tim">
                    <span class="pulau-label">Tim</span>
                </button>

                <button class="pulau pulau-5" data-isi="artikel">
                    <span class="pulau-label">Articles</span>
                </button>

                <button class="pulau pulau-6" data-isi="berita">
                    <span class="pulau-label">News</span>
                </button>

            </section>
        </main>

        <footer>
            <a class="btn btn-lebar" href="/">Kembali ke Home</a>
        </footer>

    </div>

    <!-- popup baca artikel/berita, isinya diisi script.js -->
    <div class="modal-gs" id="modalBaca" hidden>
        <div class="modal-kotak modal-baca" role="dialog" aria-modal="true" aria-labelledby="bacaJudul">
            <div class="jendela-bar">
                <span id="bacaBar">article_viewer</span>
                <div class="kontrol">
                    <button class="tutup" type="button" data-tutup-baca aria-label="Tutup"></button>
                </div>
            </div>
            <div class="baca-isi" id="bacaIsi"></div>
        </div>
    </div>

    <script>
        window.dataArtikel = @json($artikel);
        window.dataBerita  = @json($berita);
    </script>

    @include('partials.gs')
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>