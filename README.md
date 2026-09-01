# GreenStep 🌱

GreenStep adalah platform gamifikasi berbasis web yang bertujuan untuk mendorong gaya hidup berkelanjutan. Proyek ini dibuat untuk mendukung **SDG Target 12.8**: *Menjamin bahwa masyarakat di mana pun memiliki informasi yang relevan dan kesadaran terhadap pembangunan berkelanjutan serta gaya hidup yang selaras dengan alam.*

---

## Fitur

- **Edukasi**: Artikel dan infografis seputar gaya hidup ramah lingkungan (contoh: memilah sampah, menghemat air, menghitung jejak karbon).
- **Eco-Challenge**: Tantangan harian atau mingguan (seperti "3 Hari Tanpa Kantong Plastik" atau "Bawa Tumbler Sendiri") untuk mengumpulkan poin dan lencana.
- **Papan Peringkat (Leaderboard)**: Menampilkan jajaran pengguna dengan poin tertinggi untuk meningkatkan keterlibatan.
- **Log Harian**: Catatan progres dan unggah bukti aksi nyata harian.

---

## 🎯 Target Pengguna

- **Milenial & Gen Z**: Generasi yang peduli isu lingkungan dan ingin memulai aksi nyata.
- **Masyarakat Umum & Komunitas**: Siapa saja yang ingin membangun kebiasaan ramah lingkungan secara bertahap dan menyenangkan.

---

## 🗄️ Skema Database

- **Users**: Menyimpan data pengguna dan akumulasi poin (`user_id`, `username`, `email`, `password`, `total_points`, `created_at`).
- **Articles**: Menyimpan materi edukasi (`article_id`, `title`, `content`, `image_url`, `published_at`).
- **Challenges**: Menyimpan daftar tantangan yang tersedia (`challenge_id`, `title`, `description`, `duration_days`, `points_reward`, `created_at`).
- **User_Challenges**: Menyimpan relasi tantangan yang diambil pengguna (`id`, `user_id`, `challenge_id`, `status`, `start_date`, `end_date`).
- **Daily_Logs**: Menyimpan catatan harian/bukti check-in tantangan (`log_id`, `user_challenge_id`, `day_number`, `is_completed`, `proof_image_url`, `logged_at`).

---
