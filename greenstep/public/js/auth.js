// ===== halaman login/register =====
// ganti tab login <-> register tanpa reload
(function () {
    const tabs = document.querySelectorAll(".tombol-bawah [data-mode]");
    const formLogin = document.getElementById("formLogin");
    const formRegister = document.getElementById("formRegister");
    const judulWindow = document.getElementById("judulWindow");

    function pilih(mode, ubahUrl) {
        formLogin.classList.toggle("aktif", mode === "login");
        formRegister.classList.toggle("aktif", mode === "register");
        tabs.forEach(function (t) {
            t.classList.toggle("aktif", t.dataset.mode === mode);
        });
        judulWindow.textContent = "greenstep_" + mode;
        document.title = "GreenStep - " + (mode === "login" ? "Login" : "Register");
        if (ubahUrl) history.replaceState(null, "", "/" + mode);
    }

    tabs.forEach(function (t) {
        t.addEventListener("click", function (e) {
            e.preventDefault();
            pilih(t.dataset.mode, true);
            const f = t.dataset.mode === "login" ? formLogin : formRegister;
            const input = f.querySelector("input");
            if (input) input.focus();
        });
    });

    // judul tab sesuai tab yang lagi aktif waktu halaman dibuka
    pilih(formRegister.classList.contains("aktif") ? "register" : "login", false);
})();

// ===== login sebagai pengguna atau admin =====
// pilihan peran mengubah label kolom: pengguna pakai email, admin pakai username
(function () {
    const radios = document.querySelectorAll("#formLogin input[name='peran']");
    const label = document.getElementById("labelIdentitas");
    const kolom = document.getElementById("login_identitas");
    if (!radios.length) return;

    function atur(peran) {
        const admin = peran === "admin";
        label.textContent = admin ? "Username" : "Email";
        kolom.placeholder = admin ? "username admin" : "nama@email.com";
    }

    // cookie biasa (bukan data penting): ingat peran yang terakhir dipilih
    function bacaPeran() {
        const m = document.cookie.match(/(?:^|; )gs_peran=([^;]*)/);
        return m ? m[1] : "";
    }

    radios.forEach(function (r) {
        r.addEventListener("change", function () {
            atur(r.value);
            document.cookie = "gs_peran=" + r.value + "; max-age=" + 60 * 60 * 24 * 365 + "; path=/; samesite=lax";
        });
    });

    // kalau form belum diisi (bukan habis salah login), pakai peran terakhir dari cookie
    if (!kolom.value && bacaPeran() === "admin") {
        radios.forEach(function (r) { r.checked = r.value === "admin"; });
    }
    radios.forEach(function (r) { if (r.checked) atur(r.value); });
})();