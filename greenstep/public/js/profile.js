// ===== halaman profil =====
// cek ukuran foto (maks 1 MB) di browser, kalau aman langsung diupload
(function () {
    const input = document.getElementById("inputFoto");
    const form = document.getElementById("formFoto");
    const pesan = document.getElementById("pesanFoto");
    if (!input) return;

    const MAKS = 1024 * 1024;
    const BOLEH = ["image/jpeg", "image/png", "image/webp", "image/gif"];

    input.addEventListener("change", function () {
        const f = input.files[0];
        if (!f) return;

        if (BOLEH.indexOf(f.type) === -1) {
            pesan.textContent = "Format foto harus JPG, PNG, WEBP, atau GIF.";
            pesan.className = "info-foto galat-kecil";
            input.value = "";
            return;
        }
        if (f.size > MAKS) {
            pesan.textContent = "Ukuran foto maksimal 1 MB (punyamu " + (f.size / 1024 / 1024).toFixed(2) + " MB).";
            pesan.className = "info-foto galat-kecil";
            input.value = "";
            return;
        }

        pesan.textContent = "Mengupload...";
        pesan.className = "info-foto";
        form.submit();
    });
})();