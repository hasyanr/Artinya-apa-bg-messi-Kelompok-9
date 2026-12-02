<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenStep - Profile</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=M+PLUS+Rounded+1c:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body data-page="profile">

    <!-- definisi bentuk clover buat motong foto (dipakai css clip-path) -->
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <defs>
            <clipPath id="clipClover" clipPathUnits="objectBoundingBox">
                <path d="M0.5 0.08 A0.302 0.302 0 0 0 0.08 0.5 A0.302 0.302 0 0 0 0.5 0.92 A0.302 0.302 0 0 0 0.92 0.5 A0.302 0.302 0 0 0 0.5 0.08Z"/>
            </clipPath>
        </defs>
    </svg>

    <div class="pf-wrap">

        <!-- bar atas: navigasi, poin, logout -->
        <header class="pf-top">
            <nav class="pf-nav">
                <a class="btn btn-biru btn-kecil" href="/">Home</a>
                <a class="btn btn-biru btn-kecil" href="/about">About</a>
                <a class="btn btn-biru btn-kecil" href="/activities">Activities</a>
            </nav>
            <span class="poin">Poin: <span>{{ $user->total_poin }}</span></span>
            <form method="POST" action="/logout" class="pf-keluar">
                @csrf
                <button class="btn btn-kuning btn-kecil" type="submit">Logout</button>
            </form>
        </header>

        <section class="dialog pf-dialog">

            <!-- ===== kiri: foto clover, name tag, bubble ===== -->
            <div class="pf-kiri">

                <div class="clover">
                    <svg class="clover-svg" viewBox="0 0 100 100" aria-hidden="true">
                        <path class="clover-luar" d="M50 8 A30.2 30.2 0 0 0 8 50 A30.2 30.2 0 0 0 50 92 A30.2 30.2 0 0 0 92 50 A30.2 30.2 0 0 0 50 8Z"/>
                        <path class="clover-jahit" d="M50 8 A30.2 30.2 0 0 0 8 50 A30.2 30.2 0 0 0 50 92 A30.2 30.2 0 0 0 92 50 A30.2 30.2 0 0 0 50 8Z" transform="translate(50 50) scale(.9) translate(-50 -50)"/>
                    </svg>

                    <!-- foto dipotong bentuk clover, object-fit cover biar nggak gepeng -->
                    <div class="clover-foto">
                        <img src="{{ asset($foto) }}" alt="Foto profil {{ $user->nama }}">
                    </div>

                    <!-- dua paperclip -->
                    <svg class="klip" viewBox="0 0 70 100" aria-hidden="true">
                        <g fill="none" stroke="#8d8d8d" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M30 24 V62 A11 11 0 0 1 8 62 V18 A8 8 0 0 1 24 18 V58 A3.5 3.5 0 0 1 17 58 V26"/>
                            <path transform="translate(30 14) scale(.8)" d="M30 24 V62 A11 11 0 0 1 8 62 V18 A8 8 0 0 1 24 18 V58 A3.5 3.5 0 0 1 17 58 V26"/>
                        </g>
                    </svg>
                </div>

                <div class="nametag">{{ $user->nama }}</div>

                <!-- bubble ringkasan, isinya dari database -->
                <div class="bubble">
                    Halo, {{ $user->nama }}! Kamu sudah menyelesaikan
                    <b>{{ $misiSelesai }} dari {{ $totalMisi }}</b> misi dan mengumpulkan
                    <b>{{ $user->total_poin }}</b> poin. @if ($misiSelesai >= $totalMisi && $totalMisi > 0) Semua misi beres, keren! @else Yuk lanjutkan! @endif ♪
                </div>

                <!-- ganti foto -->
                <form id="formFoto" class="ganti-foto" method="POST" action="/profile/foto" enctype="multipart/form-data">
                    @csrf
                    <label class="btn btn-kuning btn-kecil" for="inputFoto">Ganti Foto</label>
                    <input type="file" id="inputFoto" name="foto" accept="image/jpeg,image/png,image/webp,image/gif" hidden>
                    @php $galatFoto = $errors->foto->first(); @endphp
                    <p id="pesanFoto" class="info-foto {{ $galatFoto ? 'galat-kecil' : '' }}">
                        {{ $galatFoto ?: 'JPG, PNG, WEBP, GIF. Maksimal 1 MB.' }}
                    </p>
                </form>

                <!-- hapus foto (cuma muncul kalau user punya foto sendiri) -->
                @if ($foto !== 'img/profil/default.svg')
                    <form class="ganti-foto" style="margin-top: 8px;" method="POST" action="/profile/foto"
                          onsubmit="return confirm('Hapus foto profilmu?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-biru btn-kecil" type="submit">Hapus Foto</button>
                    </form>
                @endif
            </div>

            <!-- ===== kanan: panel ringkasan ===== -->
            <aside class="pf-kanan">

                @if (session('status'))
                    <div class="status-ok">{{ session('status') }}</div>
                @endif

                <div class="rumah"><span>Ringkasan</span></div>

                <div class="kapsul-list">
                    <div class="kapsul k-putih">
                        <i class="ikon-k">@</i><span class="k-label">Email</span><span class="k-nilai">{{ $user->email }}</span>
                    </div>
                    <div class="kapsul k-lime">
                        <i class="ikon-k">★</i><span class="k-label">Total Poin</span><span class="k-nilai">{{ $user->total_poin }}</span>
                    </div>
                    <div class="kapsul k-pink">
                        <i class="ikon-k">✓</i><span class="k-label">Misi Selesai</span><span class="k-nilai">{{ $misiSelesai }} / {{ $totalMisi }}</span>
                    </div>
                    <div class="kapsul k-biru">
                        <i class="ikon-k">#</i><span class="k-label">Peringkat</span><span class="k-nilai">{{ $peringkat }} dari {{ $jumlahUser }}</span>
                    </div>
                </div>

                <!-- pita polkadot jadi judul riwayat -->
                <div class="pita"><span>Riwayat Misi</span></div>

                <ul class="riwayat-list">
                    @forelse ($riwayat as $m)
                        <li class="riwayat {{ $m->status }}">
                            <span class="r-tag">{{ $m->nama_kategori }}</span>
                            <div class="r-isi">
                                <b>{{ $m->judul }}</b>
                                <small>
                                    @if ($m->status === 'selesai')
                                        Selesai · {{ \Carbon\Carbon::parse($m->tanggal_selesai)->format('d/m/Y') }}
                                    @else
                                        Belum selesai
                                    @endif
                                </small>
                            </div>
                            <span class="r-poin">{{ $m->status === 'selesai' ? '+' : '' }}{{ $m->poin }}</span>
                        </li>
                    @empty
                        <li class="riwayat kosong">Belum ada misi yang diambil. Mulai dari halaman Activities ya!</li>
                    @endforelse
                </ul>
            </aside>

        </section>
    </div>

    <script src="{{ asset('js/profile.js') }}"></script>
</body>
</html>