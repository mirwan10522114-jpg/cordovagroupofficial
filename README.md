# Cordova Group x PT. Adam Indonesia Bahagia: Website

Website company profile Cordova Group (PHP statis tanpa database) yang siap di-deploy ke **Vercel** sebagai static site melalui folder `dist/`.

## Pengembangan Lokal (Laragon)
Buka langsung `index.php` dan `dokumentasi.php` melalui Laragon (PHP 8.x).

## Alur Build & Deploy ke Vercel
Vercel menggunakan static hosting (`outputDirectory: "dist"`, `cleanUrls: true`) dan tidak menjalankan PHP saat runtime.

Setiap kali mengubah file `.php`, `data/content.php`, `data/gallery.json`, `includes/icons.php`, CSS, atau JS:

```bash
php build-static.php
git add .
git commit -m "Update website"
git push
```

`build-static.php` merender:
- `index.php` -> `dist/index.html` (tautan `dokumentasi.php` diubah ke `/dokumentasi`)
- `dokumentasi.php` -> `dist/dokumentasi.html` (tautan `index.php` diubah ke `/`)
- menyalin `robots.txt` dan `sitemap.xml` ke `dist/`

Saat deploy di Vercel, `vercel.json` otomatis menyalin `assets/` ke `dist/assets/` agar aset tidak terduplikasi di Git.

## Push Pertama Kali ke GitHub
```bash
git remote add origin <URL_REPOSITORY_GITHUB>
git push -u origin main
```

Lalu import repository tersebut di dashboard Vercel (Framework Preset: **Other** / otomatis dibaca dari `vercel.json`).

## File yang Sengaja Tidak Di-push (`.gitignore`)
- `REF/`: foto mentah Google Drive, HEIC, PPTX
- `ebook/`: file cetak PDF vektor, video preview, dan materi presentasi (PDF final & 6 halaman preview WebP + 4 thumbnail yang tampil di web sudah disalin ke `assets/docs/Cordova-Group-Master-Ebook-Lengkap-A4.pdf` dan `assets/img/ebook/pages/`)
- `assets/img/ebook/*` kecuali `assets/img/ebook/fasilitas12/` dan `assets/img/ebook/pages/`: aset khusus e-book yang tidak dipakai website
- `dist/assets/`: disalin otomatis saat build di Vercel
