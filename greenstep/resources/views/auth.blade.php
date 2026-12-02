<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenStep - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=M+PLUS+Rounded+1c:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
@php
    // kalau register yang gagal, tab register yang dibuka lagi
    $mode = $errors->hasBag('register') ? 'register' : ($mode ?? 'login');
@endphp
<body data-page="auth">

    <main class="auth-stage">
        <div class="win">

            <!-- bar judul window ala autorun jadul -->
            <div class="jendela-bar">
                <span id="judulWindow">greenstep_{{ $mode }}</span>
                <div class="kontrol">
                    <span class="min"></span>
                    <span class="max"></span>
                    <button class="tutup" type="button" aria-label="Kembali ke home" onclick="location.href='/'"></button>
                </div>
            </div>

            <div class="win-badan">

                <section class="art">
                    <!-- stiker clover di pojok kanan atas -->
                    <svg class="stiker" viewBox="0 0 100 100" aria-hidden="true">
                        <path d="M50 8 A30.2 30.2 0 0 0 8 50 A30.2 30.2 0 0 0 50 92 A30.2 30.2 0 0 0 92 50 A30.2 30.2 0 0 0 50 8Z" fill="#8fd93a" stroke="#2f6a12" stroke-width="4" stroke-linejoin="round"/>
                        <path d="M50 8 A30.2 30.2 0 0 0 8 50 A30.2 30.2 0 0 0 50 92 A30.2 30.2 0 0 0 92 50 A30.2 30.2 0 0 0 50 8Z" fill="none" stroke="#fff" stroke-width="2" stroke-dasharray="5 4" transform="translate(50 50) scale(.8) translate(-50 -50)"/>
                        <circle cx="50" cy="50" r="7" fill="#fff4a8" stroke="#c9a800" stroke-width="2.5"/>
                    </svg>

                    <h1 class="judul-art" data-t="GreenStep">GreenStep</h1>
                    <p class="sub-art">Eco-Challenge ♪ kumpulkan poin, jaga bumi</p>

                    <div class="kartu-form">

    <!-- ===== form login ===== -->
    <form class="form {{ $mode === 'login' ? 'aktif' : '' }}" id="formLogin" method="POST" action="/login" novalidate>
    @csrf
    @if ($errors->login->any())
        <ul class="galat">
            @foreach ($errors->login->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    @endif

    <!-- masuk sebagai pengguna (email) atau admin (username) -->
    <div class="peran" role="radiogroup" aria-label="Masuk sebagai">
        <label class="peran-opsi">
            <input type="radio" name="peran" value="pengguna" {{ old('peran', 'pengguna') === 'pengguna' ? 'checked' : '' }}>
            <span>Pengguna</span>
        </label>
        <label class="peran-opsi">
            <input type="radio" name="peran" value="admin" {{ old('peran') === 'admin' ? 'checked' : '' }}>
            <span>Admin</span>
        </label>
    </div>

    <label class="baris">
        <span id="labelIdentitas">Email</span>
        <input class="kolom" type="text" name="identitas" id="login_identitas" autocomplete="username"
               value="{{ $mode === 'login' ? old('identitas') : '' }}" placeholder="nama@email.com" required>
    </label>
    <label class="baris">
        <span>Password</span>
        <input class="kolom" type="password" name="password" id="login_password" autocomplete="current-password" placeholder="••••••••" required>
    </label>

    <!-- ingat saya: login dipulihkan lewat cookie selama 30 hari -->
    <label class="ingat">
        <input type="checkbox" name="ingat" value="1">
        <span>Ingat saya (30 hari)</span>
    </label>
    <button class="btn btn-kuning aksi" type="submit">Masuk</button>
</form>

                        <!-- ===== form register ===== -->
                        <form class="form {{ $mode === 'register' ? 'aktif' : '' }}" id="formRegister" method="POST" action="/register" novalidate>
                            @csrf
                            @if ($errors->register->any())
                                <ul class="galat">
                                    @foreach ($errors->register->all() as $pesan)
                                        <li>{{ $pesan }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <label class="baris">
                                <span>Nama</span>
                                <input class="kolom" type="text" name="nama" id="reg_nama" autocomplete="name" maxlength="100"
                                       value="{{ $mode === 'register' ? old('nama') : '' }}" placeholder="Nama panggilanmu" required>
                            </label>
                            <label class="baris">
                                <span>Email</span>
                                <input class="kolom" type="email" name="email" id="reg_email" autocomplete="email" maxlength="100"
                                       value="{{ $mode === 'register' ? old('email') : '' }}" placeholder="nama@email.com" required>
                            </label>
                            <div class="dua">
                                <label class="baris">
                                    <span>Password</span>
                                    <input class="kolom" type="password" name="password" id="reg_password" autocomplete="new-password" placeholder="min. 6 karakter" required>
                                </label>
                                <label class="baris">
                                    <span>Ulangi</span>
                                    <input class="kolom" type="password" name="password_confirmation" id="reg_password2" autocomplete="new-password" placeholder="ketik lagi" required>
                                </label>
                            </div>
                            <button class="btn aksi" type="submit">Buat Akun</button>
                        </form>

                    </div>

                    <div class="merek"><i></i><b>GreenStep</b><small>Eco-Challenge</small></div>
                </section>

                <!-- deretan tombol di bawah, dua pertama buat ganti tab -->
                <nav class="tombol-bawah" aria-label="Menu">
                    <a href="/login" class="b {{ $mode === 'login' ? 'aktif' : '' }}" data-mode="login">Login</a>
                    <a href="/register" class="b {{ $mode === 'register' ? 'aktif' : '' }}" data-mode="register">Register</a>
                    <a href="/" class="b">Home</a>
                    <a href="/about" class="b">About</a>
                </nav>

            </div>
        </div>
    </main>

    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>