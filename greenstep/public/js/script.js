// ===== data dari database =====
// GS diisi sama partials/gs.blade.php: user yang login, daftar misi, misi yang udah selesai, peringkat
const GS = window.GS;
const daftarMisi = GS.misi;

// ===== isi halaman =====
// teks yang tampil di home dan about waktu tombolnya diklik, ambil dari readme
// isi "peringkat" dan "log" dibuat sama fungsi di bawah, jadi dikosongin dulu di sini

// biar teks dari database (yang bisa diisi admin) nggak bisa nyisipin kode html
function esc(teks) {
    const peta = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" };
    return String(teks == null ? "" : teks).replace(/[&<>"']/g, function (c) { return peta[c]; });
}

function buatDaftar(data) {
    if (!data || data.length === 0) return "<p>Belum ada konten.</p>";
    let html = "";
    data.forEach(function (a) {
        html += "<div class='kartu'>" +
            "<span class='tag-kategori'>" + esc(a.nama_kategori) + "</span> " +
            "<b>" + esc(a.judul) + "</b> <small>(" + esc(a.tanggal) + ")</small>" +
            "<p class='cuplikan'>" + esc(a.isi) + "</p>" +
            "<button type='button' class='btn btn-kecil btn-baca' data-baca='" + a.id_artikel + "'>Baca selengkapnya</button>" +
            "</div>";
    });
    return html;
}

const isiHalaman = {
    home: {
        _awal: { judul: "Apa itu GreenStep?", html:
            "<p>Platform edukasi berbasis web untuk mendorong gaya hidup ramah lingkungan dan selaras dengan alam.</p>" +
            "<p>Selesaikan Eco-Challenge, kumpulkan poin, lalu ajak teman dan keluargamu ikut beraksi. Pilih ikon di bawah untuk melihat fitur utama.</p>" },
        edukasi: { judul: "Edukasi", html:
            "<p>Artikel dan infografis seputar gaya hidup ramah lingkungan:</p>" +
            "<ul><li>Pemilahan sampah organik dan anorganik</li><li>Penghematan air di rumah dan kos</li><li>Menghitung jejak karbon harianmu</li></ul>" },
        eco: { judul: "Eco-Challenge", html:
            "<p>Tantangan harian atau mingguan, misalnya <b>3 Hari Tanpa Kantong Plastik</b> atau <b>Bawa Tumbler Sendiri</b>. Selesaikan untuk mengumpulkan poin dan lencana.</p>" +
            "<p>Ada " + daftarMisi.length + " misi menunggumu di halaman Activities.</p>" },
        peringkat: { judul: "Peringkat", html: "" },
        log: { judul: "Log Harian", html: "" }
    },
    about: {
        tentang: { judul: "Tentang GreenStep", html:
            "<p>GreenStep adalah platform edukasi berbasis web yang bertujuan meningkatkan kesadaran masyarakat terhadap pembangunan berkelanjutan.</p>" },
        sdg: { judul: "SDG Target 12.8", html:
            "<div class='kutipan'>By 2030, ensure that people everywhere have the relevant information and awareness for sustainable development and lifestyles in harmony with nature.</div>" +
            "<p>Artinya: memastikan masyarakat di mana pun punya informasi dan kesadaran tentang pembangunan berkelanjutan serta gaya hidup yang selaras dengan alam.</p>" },
        target: { judul: "Target Pengguna", html:
            "<p>Masyarakat umum Indonesia berstatus siswa dan mahasiswa (sampai S1).</p>" +
            "<div class='kartu'><b>Edukasi sejak dini.</b> Pemahaman awal bagi generasi muda tentang menjaga keseimbangan ekosistem.</div>" +
            "<div class='kartu'><b>Multiplication effect.</b> Pengguna membagikan ilmu dan kebiasaannya ke masyarakat di luar rentang usia target.</div>" },
        tim: { judul: "Tim Pembuat", html:
            "<div class='kartu'><b>Hasya Nur Amalina Rahman</b><br>140810250002</div>" +
            "<div class='kartu'><b>Naomi Bennita Eunice Leksauly Marpaung</b><br>140810250092</div>" },

        artikel: { judul: "Articles", html: buatDaftar(window.dataArtikel) },
        berita:  { judul: "News", html: buatDaftar(window.dataBerita) }
    }
};


// ===== state =====
// nama halaman yang lagi dibuka, diambil dari data-page di body
const halaman = document.body.dataset.page;

// tempat poin ditampilkan di bar atas
const nilaiPoin = document.getElementById("nilaiPoin");

// poin dan misi yang udah selesai diambil dari database (lewat session login)
// kalo belum login poinnya 0 dan belum ada misi yang selesai
let totalPoin = GS.user ? GS.user.poin : 0;
let selesai = GS.selesai.slice();

// update tampilan poin (penyimpanan ke database dilakuin server)
function simpan() {
    nilaiPoin.textContent = totalPoin;
}

// popup "harus login dulu"
function bukaModalLogin() {
    document.getElementById("modalLogin").hidden = false;
}

function tutupModalLogin() {
    document.getElementById("modalLogin").hidden = true;
}

// kirim aksi ke server, balikannya json. kalo belum login / sesi habis, popup login muncul
function kirim(url) {
    return fetch(url, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": GS.csrf, "Accept": "application/json" },
        credentials: "same-origin"
    }).then(function (res) {
        if (res.status === 401 || res.status === 419) {
            bukaModalLogin();
            throw new Error("belum login");
        }
        if (!res.ok) { throw new Error("gagal"); }
        return res.json();
    });
}

function ph(kelas, file) {
    if (!file) { return ""; }
    return "<span class='ph " + kelas + "'><img src='/img/" + file + "' alt=''></span>";
}

// ===== panel info di menu =====
const TIPS = [
    "Bring your own tumbler today and skip one disposable cup.",
    "Unplug chargers you are not using.",
    "Turn off the tap while brushing your teeth.",
    "Walk or cycle for short trips today.",
    "Sort your trash into organic and inorganic."
];

function kartuInfo(kelas, judul, isi, href, label) {
    return "<div class='info-kartu " + kelas + "'>" +
        "<b>" + esc(judul) + "</b><p>" + esc(isi) + "</p>" +
        (href ? "<a class='btn btn-kecil' href='" + esc(href) + "'>" + esc(label) + "</a>" : "") +
        "</div>";
}

function infoHtml() {
    const i = GS.info || {};
    let h = "<div class='info-judul'>Info Hari Ini</div><div class='info-list'>";

    if (i.artikel) {
        h += kartuInfo("info-lime", "Have you read this article today?", i.artikel.judul, "/about?baca=" + i.artikel.id, "Read it");
    }
    if (i.berita) {
        h += kartuInfo("info-biru", "Fresh news!", i.berita.judul, "/about?baca=" + i.berita.id, "See the news");
    }
    if (GS.user) {
        const sisa = daftarMisi.length - selesai.length;
        h += kartuInfo("info-pink", "Hi, " + GS.user.nama + "!",
            sisa > 0 ? "You still have " + sisa + " Eco-Challenge missions waiting." : "All missions done, amazing!",
            "/activities", "Go to Activities");
    } else {
        h += kartuInfo("info-pink", "Join the Eco-Challenge!", "Login to complete missions and collect points.", "/login", "Login");
    }
    h += kartuInfo("info-kuning", "Tip of the day", TIPS[(i.hari || 0) % TIPS.length], null, null);
    return h + "</div>";
}

// ===== menu =====
// nambahin ikon
function pasangMenu() {
    const menu = document.querySelector(".menu");

    // tiap tombol menu dikasih slot ikon, tulisan katakana, dan penanda kalo itu halaman yang lagi dibuka
    document.querySelectorAll(".nav-btn").forEach(function (a) {
        a.insertAdjacentHTML("afterbegin", ph("ph-ikon ikon", a.dataset.nav + ".png"));

        if (a.dataset.nav === halaman) {
            a.classList.add("aktif");
        }
    });

    // di activities menunya jadi bar di bawah, udah selesai di sini
    if (halaman === "activities") {
        menu.classList.add("menu-bawah");
        return;
    }

    // di home dan about menunya jadi tray layar penuh, isinya panel di tengah
    menu.classList.add("menu-tray");
    const panel = document.createElement("div");
    panel.className = "tray-panel";
    panel.innerHTML =
        "<div class='tray-judul'>Menu</div>" +
        "<div class='tray-isi'>" +
            "<div class='tray-kiri'>" + infoHtml() + "</div>" +
            "<div class='tray-kanan'>" +
                "<div class='tray-tab'>Pilih Halaman</div>" +
                "<div class='tray-daftar'></div>" +
                "<div class='tray-hint'>" +
                    "<span><i class='kunci'>Klik</i>Pilih</span>" +
                    "<button class='hint-tutup' id='trayTutup'><i class='kunci'>Esc</i>Tutup</button>" +
                "</div>" +
            "</div>" +
        "</div>";
    menu.appendChild(panel);

    // pindahin tombol menu ke daftar di dalam panel
    const daftar = panel.querySelector(".tray-daftar");
    document.querySelectorAll(".nav-btn").forEach(function (a) {
        daftar.appendChild(a);
    });

    // tombol buat buka tray, ditaruh di kiri bar atas
    const tombolBuka = document.createElement("button");
    tombolBuka.className = "btn btn-biru btn-kecil tray-btn";
    tombolBuka.textContent = "Menu";
    document.getElementById("topbarKiri").appendChild(tombolBuka);

    // buka atau tutup tray lewat class di body
    function atur(buka) {
        document.body.classList.toggle("tray-open", buka);
    }
    tombolBuka.addEventListener("click", function () { atur(true); });
    document.getElementById("trayTutup").addEventListener("click", function () { atur(false); });

    // klik area di luar panel juga nutup tray
    menu.addEventListener("click", function (e) {
        if (e.target === menu) { atur(false); }
    });

    // tombol esc nutup tray
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") { atur(false); }
    });
}


// ===== dialog home dan about =====
// buat daftar peringkat dari database, poin kamu ikut diupdate kalo baru nyelesaiin misi
function peringkatHtml() {
    const semua = GS.peringkat.map(function (u) {
        const aku = GS.user && u.id === GS.user.id;
        return { nama: u.nama, poin: aku ? totalPoin : u.poin, aku: aku };
    });
    semua.sort(function (a, b) { return b.poin - a.poin; });

    let html = "<p>Pengguna dengan poin tertinggi. Ayo kejar posisi teratas!</p>";
    semua.forEach(function (r, i) {
        const kelas = r.aku ? "rank-row kamu" : "rank-row";
        html += "<div class='" + kelas + "'>" +
            "<span class='lencana'>" + (i + 1) + "</span>" +
            "<span class='nama'>" + esc(r.nama) + (r.aku ? " (Kamu)" : "") + "</span>" +
            "<span class='skor'>" + r.poin + " poin</span>" +
            "</div>";
    });
    if (!GS.user) {
        html += "<p><a href='/login'>Login</a> untuk ikut masuk peringkat.</p>";
    }
    return html;
}

// bikin daftar misi yang udah diselesaikan
function logHtml() {
    if (!GS.user) {
        return "<p>Login dulu untuk melihat log aksimu. <a href='/login'>Login</a></p>";
    }
    if (selesai.length === 0) {
        return "<p>Belum ada aksi tercatat. Buka Activities dan selesaikan misi pertamamu!</p>";
    }
    let html = "<p>Aksi nyata yang sudah kamu selesaikan:</p>";
    daftarMisi.forEach(function (m) {
        if (selesai.indexOf(m.id) !== -1) {
            html += "<div class='kartu'><b>" + esc(m.judul) + "</b> (+" + m.poin + " poin)</div>";
        }
    });
    return html;
}

// nampilin judul dan isi sesuai tombol yang diklik, tombolnya juga dikasih tanda aktif
function tampilkan(kunci) {
    const data = isiHalaman[halaman][kunci];
    let html = data.html;
    if (kunci === "peringkat") { html = peringkatHtml(); }
    if (kunci === "log") { html = logHtml(); }

    document.getElementById("dialogJudul").textContent = data.judul;
    document.getElementById("dialogTeks").innerHTML = html;
    document.querySelectorAll("[data-isi]").forEach(function (el) {
        el.classList.toggle("aktif", el.dataset.isi === kunci);
    });
}

// pasang klik ke semua tombol yang punya data-isi, terus tampilin isi awal
function mulaiDialog() {
    document.querySelectorAll("[data-isi]").forEach(function (el) {
        el.addEventListener("click", function () { tampilkan(el.dataset.isi); });
    });
    tampilkan(halaman === "about" ? "tentang" : "_awal");
}


// ===== judul beranimasi di home =====
const CLOVER_SVG =
    "<svg viewBox='0 0 100 100'><g fill='currentColor' stroke='#2f6a12' stroke-width='3' stroke-linejoin='round'>" +
    [0, 90, 180, 270].map(function (d) {
        return "<path transform='rotate(" + d + " 50 50)' d='M50 50C38 44 24 34 28 20C32 8 48 14 50 28C52 14 68 8 72 20C76 34 62 44 50 50Z'/>";
    }).join("") + "</g></svg>";

let timerBurst;

// pecah "GreenStep" jadi huruf-huruf biar bisa dianimasikan satu-satu
function pasangJudul() {
    const h = document.getElementById("judulBesar");
    h.innerHTML = "";
    "GreenStep".split("").forEach(function (c, i) {
        const s = document.createElement("span");
        s.className = "huruf";
        s.textContent = c;
        s.setAttribute("aria-hidden", "true");
        s.style.setProperty("--i", i);
        h.appendChild(s);
    });
}

function semburClover() {
    const intro = document.getElementById("intro");
    if (!intro || intro.hidden) { return; }
    const h = document.getElementById("judulBesar").getBoundingClientRect();
    const o = intro.getBoundingClientRect();
    const cy = h.top + h.height / 2 - o.top;
    const warna = ["#7ccb28", "#a6e63a", "#5fb11b", "#c9f276"];

    for (let i = 0; i < 20; i++) {
        const kilau = i % 3 === 2;
        const el = document.createElement("span");
        el.className = kilau ? "kilau" : "semanggi";
        el.innerHTML = kilau ? "✦" : CLOVER_SVG;
        const sudut = Math.random() * Math.PI * 2;
        const jarak = 120 + Math.random() * Math.min(280, window.innerWidth / 3);
        el.style.left = (h.left + h.width * (0.15 + Math.random() * 0.7) - o.left) + "px";
        el.style.top = cy + "px";
        el.style.setProperty("--dx", Math.cos(sudut) * jarak + "px");
        el.style.setProperty("--dy", (Math.sin(sudut) * jarak * 0.6 - 70) + "px");
        el.style.setProperty("--rot", (Math.random() * 720 - 360) + "deg");
        el.style.setProperty("--s", 0.5 + Math.random() * 0.9);
        el.style.color = kilau ? (i % 2 ? "#fff36b" : "#ffffff") : warna[i % warna.length];
        el.addEventListener("animationend", function () { el.remove(); });
        intro.appendChild(el);
    }
}

// mulai ulang animasi (dipanggil saat load dan saat balik dari window isi home)
function putarIntro() {
    const intro = document.getElementById("intro");
    intro.classList.remove("mainkan");
    void intro.offsetWidth; // paksa browser mulai animasi dari awal
    intro.classList.add("mainkan");
    clearTimeout(timerBurst);
    if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        timerBurst = setTimeout(semburClover, 1550);
    }
}

function mulaiIntro() {
    const intro = document.getElementById("intro");
    const isiHome = document.getElementById("isiHome");

    pasangJudul();
    putarIntro();

    document.getElementById("btnApa").addEventListener("click", function () {
        intro.hidden = true;
        isiHome.hidden = false;
        tampilkan("_awal");
    });

    document.getElementById("tutupHome").addEventListener("click", function () {
        isiHome.hidden = true;
        intro.hidden = false;
        putarIntro();
    });
}


// ===== activities =====
// satu halaman nampilin 4 misi, tab kategori buat nyaring
const PER_HALAMAN = 4;
let filter = "Semua";
let hal = 0;

// ambil misi sesuai tab yang dipilih, nomor aslinya ikut disimpen
function misiTampil() {
    const hasil = [];
    daftarMisi.forEach(function (m, i) {
        if (filter === "Semua" || m.tag === filter) {
            hasil.push({ misi: m, nomor: i });
        }
    });
    return hasil;
}

// bikin tombol tab kategori di kiri, angkanya jumlah misi
function gambarTab() {
    const tabs = document.getElementById("misiTabs");
    tabs.innerHTML = "";

    const daftarTag = ["Semua"];
    daftarMisi.forEach(function (m) {
        if (daftarTag.indexOf(m.tag) === -1) { daftarTag.push(m.tag); }
    });

    daftarTag.forEach(function (tag) {
        let jumlah = 0;
        daftarMisi.forEach(function (m) {
            if (tag === "Semua" || m.tag === tag) { jumlah = jumlah + 1; }
        });

        const tombol = document.createElement("button");
        tombol.className = "tab-item" + (tag === filter ? " aktif" : "");
        tombol.innerHTML = esc(tag) + "<span class='lencana'>" + jumlah + "</span>";
        tombol.addEventListener("click", function () {
            filter = tag;
            hal = 0;
            gambarTab();
            gambarMisi();
        });
        tabs.appendChild(tombol);
    });
}

// bikin kartu misi buat halaman yang lagi dibuka
function gambarMisi() {
    const list = document.getElementById("misiList");
    const semua = misiTampil();
    const jumlahHal = Math.max(1, Math.ceil(semua.length / PER_HALAMAN));
    if (hal >= jumlahHal) { hal = 0; }
    document.getElementById("halInfo").textContent = "Halaman " + (hal + 1) + "/" + jumlahHal;

    list.innerHTML = "";
    semua.slice(hal * PER_HALAMAN, (hal + 1) * PER_HALAMAN).forEach(function (x) {
        const m = x.misi;
        const sudah = selesai.indexOf(m.id) !== -1;

        const item = document.createElement("div");
        item.className = "misi-item" + (sudah ? " selesai" : "");
        item.innerHTML =
            "<h3>" + esc(m.judul) + "</h3>" +
            "<p>" + esc(m.deskripsi) + "</p>" +
            "<div class='misi-bawah'>" +
                "<span>" + ph("ph-koin", "koin.png") + "+" + m.poin + " poin</span>" +
                "<button class='btn btn-kecil'" + (sudah ? " disabled" : "") + ">" +
                    (sudah ? "Misi Selesai" : "Selesaikan") +
                "</button>" +
            "</div>";

                // belum login: popup login. udah login: dikirim ke server, poin dan log masuk database
        const tombol = item.querySelector("button");
        tombol.addEventListener("click", function () {
            if (!GS.user) {
                bukaModalLogin();
                return;
            }
            tombol.disabled = true;
            kirim("/misi/" + m.id + "/selesai").then(function (d) {
                if (selesai.indexOf(m.id) === -1) { selesai.push(m.id); }
                totalPoin = d.poin;
                simpan();
                gambarMisi();
            }).catch(function () {
                tombol.disabled = false;
            });
        });
        list.appendChild(item);
    });
}

// nyalain tab, kartu misi, tombol panah, dan tombol reset
function mulaiActivities() {
    gambarTab();
    gambarMisi();

    // panah buat pindah ke halaman misi berikutnya
    document.getElementById("nextBtn").addEventListener("click", function () {
        hal = hal + 1;
        gambarMisi();
    });

    // reset poin dan misi ke awal
    document.getElementById("resetBtn").addEventListener("click", function () {
        if (!GS.user) {
            bukaModalLogin();
            return;
        }
        if (!confirm("Ulangi dari awal? Poin dan misi yang sudah selesai akan dihapus.")) { return; }
        kirim("/misi/reset").then(function (d) {
            totalPoin = d.poin;
            selesai = [];
            simpan();
            gambarMisi();
        }).catch(function () {});
    });
}

// ===== popup baca selengkapnya (halaman about) =====
// tombol "Baca selengkapnya" di kartu artikel/berita membuka popup, isinya diambil dari data yang sama
function pasangPopupBaca() {
    const modal = document.getElementById("modalBaca");
    if (!modal) { return; }
    const semua = [].concat(window.dataArtikel || [], window.dataBerita || []);

    function buka(id) {
        const a = semua.find(function (x) { return x.id_artikel === id; });
        if (!a) { return; }
        document.getElementById("bacaBar").textContent = a.jenis === "berita" ? "news_viewer" : "article_viewer";
        document.getElementById("bacaIsi").innerHTML =
            "<span class='tag-kategori'>" + esc(a.nama_kategori) + "</span>" +
            "<h2 id='bacaJudul'>" + esc(a.judul) + "</h2>" +
            "<small class='baca-tgl'>" + esc(a.tanggal) + "</small>" +
            (a.gambar_url ? "<img class='baca-gambar' src='" + esc(a.gambar_url) + "' alt='' onerror='this.remove()'>" : "") +
            "<div class='baca-teks'>" + esc(a.isi) + "</div>";
        document.getElementById("bacaIsi").scrollTop = 0;
        modal.hidden = false;
        document.body.style.overflow = "hidden";
    }

    function tutup() {
        modal.hidden = true;
        document.body.style.overflow = "";
    }

    // klik tombol baca, tombol x, atau area gelap di luar kotak
    document.addEventListener("click", function (e) {
        const tombol = e.target.closest("[data-baca]");
        if (tombol) { buka(Number(tombol.dataset.baca)); return; }
        if (e.target === modal || e.target.closest("[data-tutup-baca]")) { tutup(); }
    });
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && !modal.hidden) { tutup(); }
    });

    // dibuka dari panel info di menu: /about?baca=ID
    const idBaca = new URLSearchParams(location.search).get("baca");
    if (idBaca) { buka(Number(idBaca)); }
}

// ===== mulai =====
// slot koin di samping poin, tampilan poin, terus jalanin bagian sesuai halaman
document.querySelector(".poin").insertAdjacentHTML("afterbegin", ph("ph-koin", "koin.png"));
nilaiPoin.textContent = totalPoin;
pasangMenu();
pasangPopupBaca();

// tombol tutup popup login, klik di luar kotak, dan tombol esc
document.querySelectorAll("[data-tutup-modal]").forEach(function (el) {
    el.addEventListener("click", tutupModalLogin);
});
document.getElementById("modalLogin").addEventListener("click", function (e) {
    if (e.target === this) { tutupModalLogin(); }
});
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") { tutupModalLogin(); }
});

if (halaman === "activities") {
    mulaiActivities();
} else {
    mulaiDialog();
}

// cuma home yang punya tampilan awal
if (halaman === "home") {
    mulaiIntro();
}