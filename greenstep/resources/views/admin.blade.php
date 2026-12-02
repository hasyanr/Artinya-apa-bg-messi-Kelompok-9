<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenStep - Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=M+PLUS+Rounded+1c:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body data-page="admin">

    <div class="adm-wrap">

        <!-- bar atas: navigasi, nama admin, logout -->
        <header class="adm-top">
            <nav class="adm-nav">
                <a class="btn btn-biru btn-kecil" href="/">Home</a>
                <a class="btn btn-biru btn-kecil" href="/about">About</a>
                <a class="btn btn-biru btn-kecil" href="/activities">Activities</a>
            </nav>
            <span class="adm-nama">Admin: {{ $admin->username }}</span>
            <form method="POST" action="/logout">
                @csrf
                <button class="btn btn-kuning btn-kecil" type="submit">Logout</button>
            </form>
        </header>

        <main class="buku-area">
            <div class="buku" id="buku">

                <!-- tempelan (tab) di sisi kanan buku, jadi tombol ganti halaman -->
                <nav class="tab-list" aria-label="Menu admin">
                    <button class="tab t-lime aktif" type="button" data-tab="beranda" data-ik="♪">Beranda</button>
                    <button class="tab t-biru" type="button" data-tab="pengguna" data-ik="☺">Pengguna</button>
                    <button class="tab t-pink" type="button" data-tab="berita" data-ik="★">Berita</button>
                    <button class="tab t-kuning" type="button" data-tab="artikel" data-ik="✎">Artikel</button>
                    <button class="tab t-hijau" type="button" data-tab="misi" data-ik="♥">Misi</button>
                </nav>

                <!-- dua halaman buku, isinya digambar admin.js -->
                <section class="hal hal-kiri" id="halKiri"></section>
                <section class="hal hal-kanan" id="halKanan"></section>

                <!-- lembar yang dibalik waktu ganti halaman -->
                <div class="daun" id="daun" aria-hidden="true" hidden>
                    <div class="muka depan hal hal-kanan" id="daunDepan"></div>
                    <div class="muka belakang hal hal-kiri" id="daunBelakang"></div>
                </div>

                <span class="sudut s1" aria-hidden="true"></span>
                <span class="sudut s2" aria-hidden="true"></span>
                <span class="sudut s3" aria-hidden="true"></span>
                <span class="sudut s4" aria-hidden="true"></span>
                <span class="washi w1" aria-hidden="true"></span>
                <span class="washi w2" aria-hidden="true"></span>
                <span class="pita-buku" aria-hidden="true"></span>
            </div>
        </main>

        <div class="toast" id="toast" hidden></div>
    </div>

    <script>
        window.ADMIN = @json($data);
    </script>
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>