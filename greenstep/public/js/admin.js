// ===== dashboard admin (buku) =====
// data awal dari AdminController lewat window.ADMIN. tiap ganti tempelan, buku "dibalik"
(function () {
    const D = window.ADMIN;
    const kiri = document.getElementById("halKiri");
    const kanan = document.getElementById("halKanan");
    const daun = document.getElementById("daun");
    const daunDepan = document.getElementById("daunDepan");
    const daunBelakang = document.getElementById("daunBelakang");
    const toastEl = document.getElementById("toast");

    // bagian yang lagi dibuka, id yang lagi diedit (null = form tambah), dan galat form
    const state = { bagian: "beranda", edit: null, galat: [] };
    let sedangBalik = false;
    let perluGambarUlang = false;

    // ----- alat kecil -----
    // teks dari database/form di-escape biar nggak bisa nyisipin html
    function esc(teks) {
        const peta = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" };
        return String(teks == null ? "" : teks).replace(/[&<>"']/g, function (c) { return peta[c]; });
    }

    // 2026-11-02 (atau 2026-11-02 10:00:00) jadi 02/11/2026
    function tgl(s) {
        const m = String(s).match(/^(\d{4})-(\d{2})-(\d{2})/);
        return m ? m[3] + "/" + m[2] + "/" + m[1] : s;
    }

    function hariIni() {
        const d = new Date();
        return new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    }

    function kunciId() { return state.bagian === "misi" ? "id_misi" : "id_artikel"; }
    function adaKonten() { return state.bagian === "berita" || state.bagian === "artikel"; }
    function labelBagian() { return state.bagian.charAt(0).toUpperCase() + state.bagian.slice(1); }

    function toast(teks) {
        toastEl.textContent = teks;
        toastEl.hidden = false;
        clearTimeout(toast.t);
        toast.t = setTimeout(function () { toastEl.hidden = true; }, 2600);
    }

    // kirim ke server sebagai json. sesi habis atau bukan admin: balik ke login
    function api(metode, url, body) {
        return fetch(url, {
            method: metode,
            headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": D.csrf },
            credentials: "same-origin",
            body: body ? JSON.stringify(body) : undefined
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (j) {
                if (res.status === 401 || res.status === 419) {
                    location.href = "/login";
                    throw new Error("sesi habis");
                }
                if (!res.ok) {
                    const e = new Error("gagal");
                    e.galat = j.errors ? [].concat.apply([], Object.values(j.errors)) : [j.pesan || j.message || "Terjadi kesalahan."];
                    throw e;
                }
                return j;
            });
        });
    }

    // ----- potongan html -----
    function kapsul(warna, ikon, label, nilai) {
        return "<div class='kapsul " + warna + "'><i class='ikon-k'>" + ikon + "</i><span class='k-label'>" + label +
               "</span><span class='k-nilai'>" + esc(nilai) + "</span></div>";
    }

    function opsiKategori(terpilih) {
        return D.kategori.map(function (k) {
            return "<option value='" + k.id_kategori + "'" + (Number(terpilih) === k.id_kategori ? " selected" : "") + ">" +
                   esc(k.nama_kategori) + "</option>";
        }).join("");
    }

    function daftarGalat() {
        if (!state.galat.length) { return ""; }
        return "<ul class='galat'>" + state.galat.map(function (g) { return "<li>" + esc(g) + "</li>"; }).join("") + "</ul>";
    }

    function tombolItem(id) {
        return "<div class='item-aksi'>" +
            "<button class='btn btn-biru btn-ikon' type='button' data-edit='" + id + "' title='Edit'>✎</button>" +
            "<button class='btn btn-pink btn-ikon' type='button' data-hapus='" + id + "' title='Hapus'>✕</button>" +
            "</div>";
    }

    // maskot clover berwajah
    const clover =
        "<svg class='stiker-besar' viewBox='0 0 100 100' aria-hidden='true'>" +
        "<path d='M50 8 A30.2 30.2 0 0 0 8 50 A30.2 30.2 0 0 0 50 92 A30.2 30.2 0 0 0 92 50 A30.2 30.2 0 0 0 50 8Z' fill='#8fd93a' stroke='#2f6a12' stroke-width='4' stroke-linejoin='round'/>" +
        "<path d='M50 8 A30.2 30.2 0 0 0 8 50 A30.2 30.2 0 0 0 50 92 A30.2 30.2 0 0 0 92 50 A30.2 30.2 0 0 0 50 8Z' fill='none' stroke='#fff' stroke-width='2' stroke-dasharray='5 4' transform='translate(50 50) scale(.8) translate(-50 -50)'/>" +
        "<ellipse cx='40' cy='47' rx='3.6' ry='4.8' fill='#2f6a12'/><ellipse cx='60' cy='47' rx='3.6' ry='4.8' fill='#2f6a12'/>" +
        "<circle cx='41.2' cy='45.2' r='1.3' fill='#fff'/><circle cx='61.2' cy='45.2' r='1.3' fill='#fff'/>" +
        "<ellipse cx='32' cy='58' rx='5.5' ry='3.4' fill='#ff9cc6' opacity='.85'/><ellipse cx='68' cy='58' rx='5.5' ry='3.4' fill='#ff9cc6' opacity='.85'/>" +
        "<path d='M44 58 Q50 65 56 58' stroke='#2f6a12' stroke-width='2.8' fill='none' stroke-linecap='round'/></svg>";

    // ----- isi halaman kiri -----
    function kiriHtml() {
        const b = state.bagian;

        if (b === "beranda") {
            return "<h2>Buku Admin</h2><div class='sambut'>" + clover +
                "<div class='bubble'>Halo, <b>" + esc(D.admin.username) + "</b>! Ini buku catatan GreenStep. " +
                "Pilih tempelan berwarna di sisi kanan buku untuk melihat pengguna atau mengelola berita, artikel, dan misi. ♪</div></div>";
        }

        if (b === "pengguna") {
            let html = "<h2>Pengguna Terdaftar</h2><p class='sub'>" + D.pengguna.length + " akun. Admin hanya bisa melihat data ini.</p>";
            if (!D.pengguna.length) { html += "<p class='kosong'>Belum ada pengguna.</p>"; }
            D.pengguna.forEach(function (u) {
                html += "<div class='item'><div class='item-isi'><b>" + esc(u.nama) + "</b>" +
                        "<small>Bergabung " + esc(tgl(u.tanggal_daftar)) + "</small></div>" +
                        "<span class='poin-pil'>" + u.total_poin + " poin</span></div>";
            });
            return html;
        }

        const data = D[b];
        let html = "<h2>Daftar " + labelBagian() + "</h2><p class='sub'>" + data.length + " data. Klik ✎ untuk mengubah, ✕ untuk menghapus.</p>";
        if (!data.length) { html += "<p class='kosong'>Belum ada data.</p>"; }
        data.forEach(function (x) {
            const id = x[kunciId()];
            const sedang = state.edit === id ? " sedang-edit" : "";
            const kecil = b === "misi" ? "" : "<small>" + esc(tgl(x.tanggal)) + "</small>";
            html += "<div class='item" + sedang + "'><div class='item-isi'>" +
                    "<span class='tag-kategori'>" + esc(x.nama_kategori) + "</span>" +
                    "<b>" + esc(x.judul) + "</b>" + kecil + "</div>" +
                    (b === "misi" ? "<span class='poin-pil'>" + x.poin + " poin</span>" : "") +
                    tombolItem(id) + "</div>";
        });
        return html;
    }

    // ----- isi halaman kanan -----
    function kananHtml() {
        const b = state.bagian;

        if (b === "beranda") {
            return "<h2>Ringkasan</h2><div class='form-buku'><div class='kapsul-list'>" +
                kapsul("k-biru", "@", "Pengguna terdaftar", D.pengguna.length) +
                kapsul("k-pink", "N", "Berita", D.berita.length) +
                kapsul("k-lime", "A", "Artikel", D.artikel.length) +
                kapsul("k-putih", "★", "Misi", D.misi.length) +
                "</div></div>";
        }

        if (b === "pengguna") {
            let total = 0, teratas = null;
            D.pengguna.forEach(function (u) {
                total += u.total_poin;
                if (!teratas || u.total_poin > teratas.total_poin) { teratas = u; }
            });
            return "<h2>Ringkasan</h2><div class='form-buku'><div class='kapsul-list'>" +
                kapsul("k-biru", "@", "Jumlah pengguna", D.pengguna.length) +
                kapsul("k-lime", "★", "Total poin semua", total) +
                kapsul("k-pink", "#", "Poin tertinggi", teratas ? teratas.nama + " (" + teratas.total_poin + ")" : "-") +
                "</div><p class='catatan'>Data pengguna hanya bisa dilihat, tidak bisa diubah dari sini.</p></div>";
        }

        // form tambah / edit
        const kunci = kunciId();
        const lama = state.edit === null ? null : D[b].find(function (x) { return x[kunci] === state.edit; });
        const v = lama || {};
        const judulForm = (lama ? "Ubah " : "Tambah ") + labelBagian();

        let isi;
        if (b === "misi") {
            isi =
                "<label class='baris'><span>Kategori</span><select class='kolom' name='id_kategori'>" + opsiKategori(v.id_kategori) + "</select></label>" +
                "<label class='baris'><span>Judul misi</span><input class='kolom' name='judul' maxlength='100' value='" + esc(v.judul) + "' placeholder='Contoh: Bawa Tumbler Sendiri'></label>" +
                "<label class='baris'><span>Deskripsi</span><textarea class='kolom area' name='deskripsi' placeholder='Apa yang harus dilakukan pengguna?'>" + esc(v.deskripsi) + "</textarea></label>" +
                "<label class='baris'><span>Poin</span><input class='kolom' type='number' name='poin' min='0' max='1000' value='" + esc(lama ? v.poin : 10) + "'></label>" +
                "<p class='catatan'>Mengubah poin atau menghapus misi akan menghitung ulang total poin pengguna.</p>";
        } else {
            isi =
                "<div class='adm-dua'>" +
                "<label class='baris'><span>Kategori</span><select class='kolom' name='id_kategori'>" + opsiKategori(v.id_kategori) + "</select></label>" +
                "<label class='baris'><span>Tanggal</span><input class='kolom' type='date' name='tanggal' value='" + esc(lama ? v.tanggal : hariIni()) + "'></label>" +
                "</div>" +
                "<label class='baris'><span>Judul</span><input class='kolom' name='judul' maxlength='150' value='" + esc(v.judul) + "' placeholder='Judul " + b + "'></label>" +
                "<label class='baris'><span>Isi</span><textarea class='kolom area' name='isi' placeholder='Tulis isi " + b + " di sini'>" + esc(v.isi) + "</textarea></label>" +
                "<label class='baris'><span>Gambar (opsional)</span><input class='kolom' name='gambar_url' maxlength='255' value='" + esc(v.gambar_url) + "' placeholder='img/artikel/nama.jpg atau alamat gambar'></label>";
        }

        return "<h2>" + judulForm + "</h2>" +
            "<form class='form-buku' data-form novalidate autocomplete='off'>" + daftarGalat() + isi +
            "<div class='form-aksi'><button class='btn btn-kuning' type='submit'>" + (lama ? "Simpan Perubahan" : "Tambah") + "</button>" +
            (lama ? "<button class='btn btn-biru' type='button' data-batal>Batal</button>" : "") +
            "</div></form>";
    }

    // gambar ulang kedua halaman (tanpa balik halaman)
    function gambar() {
        const y = kiri.scrollTop;
        kiri.innerHTML = kiriHtml();
        kanan.innerHTML = kananHtml();
        kiri.scrollTop = y;
    }

    function tandaiTab() {
        document.querySelectorAll("[data-tab]").forEach(function (t) {
            t.classList.toggle("aktif", t.dataset.tab === state.bagian);
        });
    }

    // data pengguna selalu diambil baru dari server (pengguna bisa nambah kapan aja)
    function segarkanPengguna() {
        api("GET", "/admin/pengguna").then(function (d) {
            D.pengguna = d;
            if (sedangBalik) { perluGambarUlang = true; } else { gambar(); }
        }).catch(function () {});
    }

    // ----- balik halaman -----
    function pindah(bagian) {
        if (bagian === state.bagian || sedangBalik) { return; }

        const pelan = window.matchMedia("(prefers-reduced-motion: reduce)").matches || window.innerWidth <= 900;
        const kananLama = kanan.innerHTML;

        state.bagian = bagian;
        state.edit = null;
        state.galat = [];
        tandaiTab();

        if (pelan) {
            gambar();
        } else {
            // halaman kanan baru langsung dipasang (ketutup lembar), lembar membawa halaman kanan lama
            // dan di baliknya ada halaman kiri baru. selesai dibalik, halaman kiri baru dipasang
            kanan.innerHTML = kananHtml();
            daunDepan.innerHTML = kananLama;
            daunBelakang.innerHTML = kiriHtml();
            daun.hidden = false;
            daun.classList.remove("jalan");
            void daun.offsetWidth; // paksa browser menghitung ulang biar animasinya jalan
            daun.classList.add("jalan");
            sedangBalik = true;

            setTimeout(function () {
                kiri.innerHTML = kiriHtml();
                if (perluGambarUlang) { kanan.innerHTML = kananHtml(); }
                perluGambarUlang = false;
                daun.hidden = true;
                daun.classList.remove("jalan");
                sedangBalik = false;
            }, 780);
        }

        if (bagian === "pengguna" || bagian === "beranda") { segarkanPengguna(); }
    }

    // ----- klik: tempelan, edit, hapus, batal -----
    document.getElementById("buku").addEventListener("click", function (e) {
        const tab = e.target.closest("[data-tab]");
        if (tab) { pindah(tab.dataset.tab); return; }
        if (sedangBalik) { return; }

        const edit = e.target.closest("[data-edit]");
        if (edit) {
            state.edit = Number(edit.dataset.edit);
            state.galat = [];
            gambar();
            kanan.scrollTop = 0;
            return;
        }

        if (e.target.closest("[data-batal]")) {
            state.edit = null;
            state.galat = [];
            gambar();
            return;
        }

        const hapus = e.target.closest("[data-hapus]");
        if (hapus) {
            const id = Number(hapus.dataset.hapus);
            const peringatan = state.bagian === "misi"
                ? "Hapus misi ini? Log misi pengguna ikut terhapus dan total poin dihitung ulang."
                : "Hapus " + state.bagian + " ini?";
            if (!confirm(peringatan)) { return; }

            api("DELETE", "/admin/" + (state.bagian === "misi" ? "misi" : "artikel") + "/" + id).then(function (j) {
                D[state.bagian] = j.data;
                if (state.edit === id) { state.edit = null; }
                gambar();
                toast(j.pesan);
            }).catch(function (err) {
                toast((err.galat && err.galat[0]) || "Gagal menghapus.");
            });
        }
    });

    // ----- simpan (tambah atau ubah) -----
    document.getElementById("buku").addEventListener("submit", function (e) {
        const form = e.target.closest("form[data-form]");
        if (!form) { return; }
        e.preventDefault();

        const b = state.bagian;
        const id = state.edit;
        const body = {};
        new FormData(form).forEach(function (nilai, nama) { body[nama] = nilai; });
        if (adaKonten()) { body.jenis = b; }

        const url = "/admin/" + (b === "misi" ? "misi" : "artikel") + (id === null ? "" : "/" + id);

        api(id === null ? "POST" : "PUT", url, body).then(function (j) {
            D[b] = j.data;
            state.edit = null;
            state.galat = [];
            gambar();
            toast(j.pesan);
        }).catch(function (err) {
            if (!err.galat) { return; }
            state.galat = err.galat;
            kanan.innerHTML = kananHtml();
            // isian yang sudah diketik jangan hilang
            const f = kanan.querySelector("form");
            Object.keys(body).forEach(function (nama) {
                if (f.elements[nama]) { f.elements[nama].value = body[nama]; }
            });
            kanan.scrollTop = 0;
        });
    });

    // efek 3D: buku miring tipis mengikuti arah kursor (hanya di layar lebar)
    const area = document.querySelector(".buku-area");
    const bukuEl = document.getElementById("buku");
    const boleh = !window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    area.addEventListener("mousemove", function (e) {
        if (!boleh || window.innerWidth <= 900) { return; }
        const r = bukuEl.getBoundingClientRect();
        const x = (e.clientX - (r.left + r.width / 2)) / r.width;
        const y = (e.clientY - (r.top + r.height / 2)) / r.height;
        bukuEl.style.transform = "rotateX(" + (-y * 4).toFixed(2) + "deg) rotateY(" + (x * 5).toFixed(2) + "deg)";
    });
    area.addEventListener("mouseleave", function () { bukuEl.style.transform = ""; });

    gambar();
})();