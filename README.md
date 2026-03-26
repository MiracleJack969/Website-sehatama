# SehatKu - Website Kesehatan 🏥

Platform kesehatan digital berbasis PHP + React.js + Bootstrap 5 + Tailwind CSS.

## 📁 Struktur File

```
sehat-web/
├── index.php          ← Entry point utama (PHP backend + React frontend)
├── .htaccess          ← URL rewriting & konfigurasi Apache
└── README.md          ← Dokumentasi ini
```

## 🛠️ Teknologi

| Teknologi     | Versi  | Fungsi                              |
|---------------|--------|-------------------------------------|
| PHP           | 7.4+   | Backend, routing, API endpoint      |
| React.js      | 18     | UI komponen & state management      |
| Bootstrap     | 5.3.2  | Grid system, navbar, accordion, dll |
| Tailwind CSS  | CDN    | Utility classes tambahan            |
| Bootstrap Icons | 1.11 | Icon set                            |

## 📄 Halaman

### 1. 🏠 Beranda (Home)
- Hero section dengan animasi
- Dashboard kesehatan interaktif (tekanan darah, detak jantung, BMI)
- Statistik platform
- Grid 6 fitur layanan
- Preview 3 artikel terbaru
- CTA section

### 2. ℹ️ Tentang (About)
- Profil perusahaan & visi misi
- Timeline perjalanan (2014-2024)
- Tim dokter & pakar

### 3. 📚 Konten (Artikel)
- Grid artikel dengan filter kategori
- Fitur pencarian real-time
- Halaman detail artikel
- Data dari PHP API endpoint

### 4. 📬 Kontak (Contact)
- Form kontak dengan validasi
- Info kontak lengkap
- Tombol sosial media
- FAQ accordion (Bootstrap)
- Submit ke PHP backend

## 🔌 PHP API Endpoints

| Endpoint              | Method | Respons                        |
|-----------------------|--------|--------------------------------|
| `?api=articles`       | GET    | Daftar 6 artikel kesehatan     |
| `?api=stats`          | GET    | Statistik platform (4 item)    |
| `?api=contact`        | POST   | Proses pengiriman form kontak  |

## 🚀 Cara Deploy

### Local (XAMPP/WAMP/Laragon)
1. Copy folder `sehat-web/` ke `htdocs/` atau `www/`
2. Pastikan Apache dan PHP aktif
3. Buka `http://localhost/sehat-web/`

### Server (cPanel / VPS)
1. Upload semua file via FTP/File Manager
2. Pastikan mod_rewrite aktif di Apache
3. Set permissions: file 644, folder 755

### PHP Built-in Server (Development)
```bash
cd sehat-web
php -S localhost:8000
# Buka http://localhost:8000
```

## 🎨 Kustomisasi

### Ganti Warna Tema
Edit CSS variables di `index.php`:
```css
:root {
    --primary: #0a7c4f;        /* Hijau utama */
    --primary-light: #12a368;  /* Hijau terang */
    --accent: #f0b429;         /* Kuning aksen */
}
```

### Tambah Artikel
Tambahkan objek ke array `$articles` di PHP section (baris ~50):
```php
[
    'id' => 7,
    'title' => 'Judul Artikel Baru',
    'category' => 'Kategori',
    'excerpt' => 'Ringkasan artikel...',
    'icon' => '🌿',
    'color' => 'green',
    ...
]
```

## ✅ Fitur Utama
- ✅ Single Page Application (SPA) dengan React Router manual
- ✅ PHP API Backend (JSON responses)
- ✅ Responsive design (mobile-first)
- ✅ Filter & search artikel
- ✅ Form kontak dengan validasi
- ✅ Animasi & transisi CSS
- ✅ Dark footer dengan newsletter

## 📝 Catatan
- Tidak memerlukan database untuk versi dasar
- Dapat dikembangkan dengan MySQL untuk data dinamis
- React JSX dikompilasi via Babel CDN (untuk production: gunakan build tool)
