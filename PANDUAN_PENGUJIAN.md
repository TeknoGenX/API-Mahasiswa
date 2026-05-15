# Panduan Pengujian API & Pengambilan Screenshot

Dokumen ini akan membantu Anda melakukan pengujian API secara mandiri menggunakan XAMPP dan Postman, serta memberikan panduan kapan harus mengambil screenshot untuk laporan tugas Anda.

---

## Langkah 1: Persiapan Server (XAMPP)

Sebelum menguji API, pastikan server lokal Anda berjalan:
1. Buka **XAMPP Control Panel**.
2. Klik tombol **Start** pada modul **Apache** dan **MySQL**.
3. Pastikan indikator berubah menjadi warna hijau.

> **Screenshot 1: XAMPP Control Panel**
> *Ambil gambar XAMPP Control Panel yang menunjukkan Apache dan MySQL dalam status "Running".*

---

## Langkah 2: Persiapan Database (phpMyAdmin)

1. Buka browser dan akses `http://localhost/phpmyadmin`.
2. Klik tab **SQL**.
3. Salin isi dari file `schema.sql` ke dalam kotak query dan klik **Go**.
4. Klik pada database `db_mahasiswa` dan pilih tabel `mahasiswa`.

![Screenshot 2: Struktur Tabel di phpMyAdmin](image.png)

> **Screenshot 2: Struktur Tabel di phpMyAdmin**
> *Ambil gambar layar yang menunjukkan tabel `mahasiswa` dengan kolom `id`, `nama`, dan `jurusan`.*

---

## Langkah 3: Pengujian dengan Postman

Buka aplikasi **Postman** dan ikuti langkah berikut untuk setiap metode:

### 3.1. Menambah Data (POST)
1. Buat request baru, set metode ke **POST**.
2. Masukkan URL: `http://localhost/api_mahasiswa/create.php`.
3. Klik tab **Body** -> pilih **raw** -> pilih format **JSON**.
4. Masukkan data:
   ```json
   {
     "nama": "Andi Mahasiswa",
     "jurusan": "Teknik Informatika"
   }
   ```
5. Klik **Send**.
![Screenshot 3: Pengujian POST (Tambah Data)](image-2.png)
> **Screenshot 3: Pengujian POST (Tambah Data)**
> *Ambil gambar yang menunjukkan request body JSON dan response sukses dari API.*

### 3.2. Membaca Data (GET)
1. Buat request baru, set metode ke **GET**.
2. Masukkan URL: `http://localhost/api_mahasiswa/read.php`.
3. Klik **Send**.
![Screenshot 4: Pengujian GET (Lihat Data)](image-3.png)
> **Screenshot 4: Pengujian GET (Lihat Data)**
> *Ambil gambar yang menunjukkan daftar mahasiswa dalam format JSON pada kolom response.*

### 3.3. Mengubah Data Lengkap (PUT)
1. Buat request baru, set metode ke **PUT**.
2. Masukkan URL: `http://localhost/api_mahasiswa/update.php?id=1` (Pastikan ID 1 ada).
3. Di tab **Body** (raw JSON), masukkan:
   ```json
   {
     "nama": "Andi Update",
     "jurusan": "Sistem Informasi"
   }
   ```
4. Klik **Send**.
![Screenshot 5: Pengujian PUT (Update Full)](image-4.png)
> **Screenshot 5: Pengujian PUT (Update Full)**
> *Ambil gambar yang menunjukkan parameter ID di URL dan response data yang telah berubah.*

### 3.4. Mengubah Sebagian Data (PATCH)
1. Buat request baru, set metode ke **PATCH**.
2. Masukkan URL: `http://localhost/api_mahasiswa/patch.php?id=1`.
3. Di tab **Body** (raw JSON), masukkan:
   ```json
   {
     "jurusan": "Manajemen Informatika"
   }
   ```
4. Klik **Send**.
![Screenshot 6: Pengujian PATCH (Update Parsial)](image-5.png)
> **Screenshot 6: Pengujian PATCH (Update Parsial)**
> *Ambil gambar yang menunjukkan bahwa hanya satu field saja yang dikirim di body.*

### 3.5. Menghapus Data (DELETE)
1. Buat request baru, set metode ke **DELETE**.
2. Masukkan URL: `http://localhost/api_mahasiswa/delete.php?id=1`.
3. Klik **Send**.
![Screenshot 7: Pengujian DELETE](image-6.png)
> **Screenshot 7: Pengujian DELETE**
> *Ambil gambar pesan sukses yang menyatakan data telah dihapus.*

---
