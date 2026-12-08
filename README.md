# Klasifikasi Tingkat Kesulitan Soal Berbasis Machine Learning Pada Sistem Ujian Online Berbasis Web

Proyek skripsi berupa sistem ujian online berbasis web dengan modul analisis/klasifikasi tingkat kesulitan soal menggunakan Machine Learning.

## Teknologi
- PHP
- MySQL
- HTML, CSS, JavaScript
- Modul analisis Machine Learning dan berkas hasil evaluasi CSV

## Struktur utama
- `admin/` — halaman dan pengelolaan administrator
- `siswa/` — halaman peserta dan proses ujian
- `assets/` — stylesheet, JavaScript, dan aset antarmuka
- `machine_learning/` — berkas keluaran prediksi dan evaluasi yang disertakan
- `koneksi.example.php` — contoh konfigurasi koneksi database

## Menjalankan secara lokal (XAMPP)
1. Clone atau unduh repository ini ke `C:/xampp/htdocs/`.
2. Buat database MySQL bernama `ujianaka_ujian` melalui phpMyAdmin.
3. Siapkan database menggunakan dump SQL milik pengembang yang disimpan secara terpisah. Dump database tidak disertakan di repository publik karena dapat berisi data akun atau data pengguna.
4. Salin `koneksi.example.php` menjadi `koneksi.php`.
5. Sesuaikan host, username, password, dan nama database di `koneksi.php`.
6. Jalankan Apache dan MySQL dari XAMPP.
7. Buka `http://localhost/NAMA-FOLDER/` di browser.

## Catatan keamanan dan batasan
- Repository ini untuk dokumentasi kode dan pembelajaran, bukan deployment produksi.
- Jangan memasukkan dump database, akun peserta/admin, password, data pribadi, log, atau file upload pengguna ke repository publik.
- Sebelum digunakan pada lingkungan nyata, lakukan audit keamanan. Beberapa bagian kode lama perlu ditinjau, termasuk pengelolaan password dan validasi query.
- File database SQL tidak disertakan. Siapkan database uji yang sudah dianonimkan secara terpisah.

## Dokumentasi
Tangkapan layar halaman Login Siswa dan Login Admin dapat ditambahkan pada folder `docs/` setelah dipersiapkan untuk publikasi.
