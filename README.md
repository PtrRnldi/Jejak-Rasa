<div align="center">

  <h1>🍜 Jejak Rasa</h1>
  <p>
    <strong>Menjelajahi Cerita dan Kelezatan Kuliner dalam Satu Platform</strong>
  </p>

  <!-- Badges -->
  <p>
    <img src="https://shields.io" alt="Laravel" />
    <img src="https://shields.io" alt="Tailwind CSS" />
    <img src="https://shields.io" alt="Vite" />
    <img src="https://shields.io" alt="Railway" />
  </p>

  <!-- Quick Links -->
  <p>
    <a href="https://jejakrasa.up.railway.app" target="_blank">🌐 Live Demo</a> •
    <a href="https://youtu.be/LCroXRFbdSc" target="_blank">🎥 Video Presentasi</a> •
    <a href="#-instalasi-lokal">⚙️ Instalasi</a>
  </p>

</div>

---

## 📖 Tentang Aplikasi

**Jejak Rasa** adalah aplikasi berbasis web yang dirancang untuk memudahkan pengguna dalam menemukan, mengeksplorasi, dan mendokumentasikan ragam kuliner beserta cerita di baliknya.

---

## ✨ Fitur Utama

- 🔍 **Eksplorasi Kuliner** — Pencarian dan penjelajahan daftar makanan/tempat kuliner dengan tampilan antarmuka yang bersih.
- 📍 **Detail Informasi & Cerita** — Menyajikan deskripsi lengkap, lokasi, dan keunikan dari setiap hidangan.
- 📱 **Desain Responsif** — Tampilan optimal di perangkat *desktop* maupun *mobile* berkat Tailwind CSS.
- 🔐 **Manajemen Data Terstruktur** — Sistem pengelolaan konten yang aman dan cepat menggunakan arsitektur MVC Laravel.

---

## 📸 Tangkapan Layar (Screenshots)

> *(Seret/drag & drop gambar screenshot tampilan aplikasimu ke baris ini saat mengedit di GitHub agar muncul otomatis)*

---

## 🛠️ Teknologi yang Digunakan

| Kategori | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel (PHP) |
| **Frontend Styling** | Tailwind CSS, PostCSS |
| **Asset Bundler** | Vite |
| **Deployment & Hosting** | Railway (Docker / Nixpacks) |

---

## ⚙️ Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal kamu:

1. **Clone repositori ini**
   ```bash
   git clone https://github.com
   cd Jejak-Rasa
   ```

2. **Install dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di file `.env` lalu jalankan migrasi**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan server pengembangan**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://localhost:8000`.

---

## 👨‍💻 Pengembang

- **PtrRnldi** — [GitHub Profile](https://github.com)

---

<div align="center">
  <sub>Dibuat dengan ❤️ untuk karya portofolio SeptaLabs.</sub>
</div>
