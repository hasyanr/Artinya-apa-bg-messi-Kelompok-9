# GreenStep
## Oleh Hasya Nur Amalina Rahman (140810250002), Naomi Bennita Eunice Leksauly Marpaung (140810250092).

GreenStep adalah platform edukasi berbasis web yang bertujuan untuk mendorong gaya hidup yang hijau dan sejalan dengan alam. Sebagai acuan, GreenStep dibuat juga berdasarkan **SDG (Sustainable Development Goals) Target 12.8** yang berisi *"By 2030, ensure that people everywhere have the relevant information and awareness for sustainable development and lifestyles in harmony with nature"* ("Menjamin bahwa masyarakat di mana pun memiliki informasi yang relevan dan kesadaran terhadap pembangunan berkelanjutan serta gaya hidup yang selaras dengan alam").
---

## Fitur

**Edukasi**: Artikel dan infografis seputar gaya hidup ramah lingkungan (contoh: memilah sampah, menghemat air, menghitung jejak karbon).
**Eco-Challenge**: Tantangan harian atau mingguan (seperti "3 Hari Tanpa Kantong Plastik" atau "Bawa Tumbler Sendiri") untuk mengumpulkan poin dan lencana.
**Papan Peringkat (Leaderboard)**: Menampilkan jajaran pengguna dengan poin tertinggi untuk meningkatkan keterlibatan.
**Log Harian**: Catatan progres dan unggah bukti aksi nyata harian.

---

## Target Pengguna

Target pengguna GreenStep berfokus pada masyarakat umum Indonesia dengan status siswa dan mahasiswa (sampai S1). Tampilan dan konsep GreenStep juga disesuaikan. Adapun alasan di balik batasan target pengguna pada penggunaan platform GreenStep adalah untuk memberikan edukasi awal kepada masyarakat umum yang masih muda. Pengguna diharapkan untuk dapat memahami pentingnya gaya hidup yang sejalan dengan alam, dan membagikan ilmunya juga ke masyarakat umum lain dengan rentang di luar target pengguna platform GreenStep.

---

## Skema Database

- **Users**: Menyimpan data pengguna dan akumulasi poin (`user_id`, `username`, `email`, `password`, `total_points`, `created_at`).
- **Articles**: Menyimpan materi edukasi (`article_id`, `title`, `content`, `image_url`, `published_at`).
- **Challenges**: Menyimpan daftar tantangan yang tersedia (`challenge_id`, `title`, `description`, `duration_days`, `points_reward`, `created_at`).
- **User_Challenges**: Menyimpan relasi tantangan yang diambil pengguna (`id`, `user_id`, `challenge_id`, `status`, `start_date`, `end_date`).
- **Daily_Logs**: Menyimpan catatan harian/bukti check-in tantangan (`log_id`, `user_challenge_id`, `day_number`, `is_completed`, `proof_image_url`, `logged_at`).

---
