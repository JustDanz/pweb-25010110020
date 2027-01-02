# Tugas 4 Pemrograman Web: Toko Produk

- Nama : (isi nama lengkap)
- NIM : 25010110020
- Kelas : (isi kelas)
- Toko : Toko Elektronik "Sinar Jaya"

## Cara Menjalankan

1. Clone repo ini ke folder `htdocs` XAMPP.
2. Buat database `pweb_tugas`, lalu impor `database/pweb_tugas.sql`.
3. Buka http://localhost/pweb-25010110020/
4. Login: admin@pweb.test / admin123

## Struktur Tabel

Satu kategori punya banyak produk (kategori 1 : N produk).

**users**: user_id (INT PK), user_name (VARCHAR 100), user_email (VARCHAR 100 UNIQUE), user_password (VARCHAR 255), created_at (TIMESTAMP).

**kategori**: kategori_id (INT PK), kategori_name (VARCHAR 50 UNIQUE), kategori_keterangan (VARCHAR 255 NULL), created_at (TIMESTAMP).

**produk**: produk_id (INT PK), kategori_id (INT FK -> kategori), produk_kode (VARCHAR 10 UNIQUE), produk_name (VARCHAR 100), produk_harga (INT UNSIGNED), produk_stok (INT UNSIGNED), produk_kondisi (ENUM baru/bekas), produk_deskripsi (TEXT NULL), produk_gambar (VARCHAR 100 NULL), produk_status (TINYINT 1), created_at (TIMESTAMP).

## Tangkapan Layar

![Login](docs/1-login.png)
![Kategori](docs/2-kategori.png)
![Produk](docs/3-produk.png)
![Form Produk](docs/4-form-produk.png)
![Detail Produk](docs/5-detail.png)
![Hapus](docs/6-hapus.png)

## Tabel Uji Fungsi

| No | Skenario | Langkah | Hasil yang diharapkan | Hasil |
|----|----------|---------|-----------------------|-------|
| 1 | Login password salah | Masukkan password salah | Muncul pesan "Email atau password salah." | Sesuai |
| 2 | Login berhasil | Masukkan email dan password benar | Diarahkan ke /kategori | Sesuai |
| 3 | Akses tanpa login | Buka /kategori langsung | Diarahkan ke halaman login | Sesuai |
| 4 | Kode produk kembar | Tambah produk dengan kode yang sama | Pesan "Kode Produk sudah terdaftar." | Sesuai |
| 5 | Kategori nama kembar | Tambah kategori nama sama | Pesan "Nama Kategori sudah terdaftar." | Sesuai |
| 6 | Upload file PDF | Pilih file PDF di form produk | Ditolak browser/server | Sesuai |
| 7 | Hapus kategori berisi produk | Hapus kategori yang punya produk | Pesan error SweetAlert2 | Sesuai |
| 8 | URL hapus langsung | Buka /kategori/delete/1 di address bar | 404 | Sesuai |
| 9 | Produk tanpa gambar | Tambah produk tanpa gambar | Tampil gambar default | Sesuai |
| 10 | Ganti gambar produk | Ubah produk dengan gambar baru | Gambar baru tampil, file lama hilang | Sesuai |
| 11 | Switch status mati | Matikan switch Dijual | Status tersimpan 0 | Sesuai |
| 12 | Detail id tidak ada | Buka /produk/detail/999 | 404 | Sesuai |
EOF