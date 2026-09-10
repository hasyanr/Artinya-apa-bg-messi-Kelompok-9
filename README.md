## 🌱 GreenStep

> Platform edukasi berbasis web untuk mendorong gaya hidup ramah lingkungan dan selaras dengan alam.

---

## Anggota Kelompok

* **Hasya Nur Amalina Rahman** (140810250002)
* **Naomi Bennita Eunice Leksauly Marpaung** (140810250092)

---

## Tentang GreenStep

**GreenStep** adalah platform edukasi berbasis web yang bertujuan untuk meningkatkan kesadaran masyarakat terhadap pembangunan berkelanjutan. 

Pengembangan platform ini mengacu pada **SDG (Sustainable Development Goals) Target 12.8**:

> *"By 2030, ensure that people everywhere have the relevant information and awareness for sustainable development and lifestyles in harmony with nature"*  
> **(Menjamin bahwa masyarakat di mana pun memiliki informasi yang relevan dan kesadaran terhadap pembangunan berkelanjutan serta gaya hidup yang selaras dengan alam).**

---

## Fitur Utama

- **Edukasi**: Menyediakan artikel dan infografis interaktif seputar gaya hidup ramah lingkungan (contoh: pemilahan sampah, penghematan air, serta perhitungan jejak karbon).
- **Eco-Challenge**: Tantangan harian atau mingguan (seperti *"3 Hari Tanpa Kantong Plastik"* atau *"Bawa Tumbler Sendiri"*) untuk mengumpulkan poin dan lencana penghargaan.
- **Papan Peringkat (Leaderboard)**: Menampilkan jajaran pengguna dengan akumulasi poin tertinggi untuk mendorong partisipasi aktif dan kompetisi positif.
- **Log Harian**: Catatan progres harian serta fitur unggah bukti aksi nyata secara langsung.

---

## Target Pengguna

Target pengguna GreenStep berfokus pada masyarakat umum Indonesia dengan status siswa dan mahasiswa (sampai S1). Tampilan dan konsep GreenStep juga disesuaikan. Adapun alasan di balik batasan target pengguna pada penggunaan platform GreenStep adalah untuk memberikan edukasi awal kepada masyarakat umum yang masih muda. Pengguna diharapkan untuk dapat memahami pentingnya gaya hidup yang sejalan dengan alam, dan membagikan ilmunya juga ke masyarakat umum lain dengan rentang di luar target pengguna platform GreenStep.

**Alasan & Tujuan:**
1. **Edukasi Sejak Dini**: Memberikan pemahaman awal kepada generasi muda mengenai pentingnya menjaga keseimbangan ekosistem.
2. **Multiplication Effect**: Pengguna diharapkan dapat menyebarkan pengetahuan dan kebiasaan ramah lingkungan ini kepada masyarakat luas di luar target umur platform.

---

## Skema Database

| Tabel | Deskripsi | Field / Kolom |
| :--- | :--- | :--- |
| **`Users`** | Menyimpan data pengguna dan akumulasi poin | `user_id`, `username`, `email`, `password`, `total_points`, `created_at` |
| **`Articles`** | Menyimpan materi dan artikel edukasi | `article_id`, `title`, `content`, `image_url`, `published_at` |
| **`Challenges`** | Menyimpan daftar tantangan yang tersedia | `challenge_id`, `title`, `description`, `duration_days`, `points_reward`, `created_at` |
| **`User_Challenges`** | Menyimpan relasi tantangan yang diambil pengguna | `id`, `user_id`, `challenge_id`, `status`, `start_date`, `end_date` |
| **`Daily_Logs`** | Menyimpan catatan harian / bukti *check-in* tantangan | `log_id`, `user_challenge_id`, `day_number`, `is_completed`, `proof_image_url`, `logged_at` |
