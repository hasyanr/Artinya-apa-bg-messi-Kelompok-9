<script>
    window.GS = @json($gs);
</script>

<div class="modal-gs" id="modalLogin" hidden>
    <div class="modal-kotak" role="dialog" aria-modal="true" aria-labelledby="modalJudul">
        <div class="jendela-bar">
            <span>login_required</span>
            <div class="kontrol">
                <button class="tutup" type="button" data-tutup-modal aria-label="Tutup"></button>
            </div>
        </div>
        <div class="modal-isi">
            <h2 id="modalJudul">Login dulu ya!</h2>
            <p>Kamu harus login untuk menyelesaikan misi dan mengumpulkan poin.</p>
            <div class="modal-aksi">
                <a class="btn btn-kuning" href="/login?next=activities">Login</a>
                <a class="btn" href="/register?next=activities">Register</a>
            </div>
            <button class="modal-nanti" type="button" data-tutup-modal>Nanti saja</button>
        </div>
    </div>
</div>