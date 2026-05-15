# Laporan Tugas: Pengembangan API Mahasiswa (PHP + MySQL)

**Mata Kuliah:** Pengujian Perangkat Lunak  
**Dosen:** Samsul Bahri, S.Kom, M. Kom  

---

## 1. Pendahuluan
Proyek ini bertujuan untuk membangun RESTful API sederhana menggunakan PHP dan MySQL untuk mengelola data mahasiswa. API ini mendukung operasi CRUD (Create, Read, Update, Delete) serta metode PATCH untuk pembaruan data parsial.

## 2. Persiapan Lingkungan
- **Web Server:** XAMPP (Apache & MySQL)
- **Database:** MySQL (phpMyAdmin)
- **Tools Pengujian:** Postman
- **Text Editor:** VS Code

## 3. Implementasi Database
Database `db_mahasiswa` dibuat dengan tabel `mahasiswa` yang memiliki struktur sebagai berikut:
- `id`: INT (Auto Increment, Primary Key)
- `nama`: VARCHAR(100)
- `jurusan`: VARCHAR(100)

**Langkah-langkah:**
1. Masuk ke `http://localhost/phpmyadmin`.
2. Jalankan query SQL yang terdapat di file `schema.sql`.

![Screenshot 1: Struktur Tabel di phpMyAdmin](image-1.png)
> **[Screenshot 1: Struktur Tabel di phpMyAdmin]**  
> *Deskripsi: Menampilkan tabel `mahasiswa` yang telah berhasil dibuat dengan kolom id, nama, dan jurusan.*

---

## 4. Implementasi Kode Program

### 4.1. Koneksi Database (`db.php`)
File ini menangani koneksi ke server MySQL menggunakan ekstensi `mysqli`.
```php
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_mahasiswa";
$conn = new mysqli($host, $user, $pass, $dbname);
// ... penanganan error ...
?>
```

### 4.2. Endpoint Utama (`index.php`)
Menampilkan daftar rute yang tersedia dalam format JSON.

### 4.3. Operasi CRUD
- **Read (`read.php`):** Mengambil semua data mahasiswa menggunakan metode `GET`.
- **Create (`create.php`):** Menambah mahasiswa baru menggunakan metode `POST` dengan body JSON.
- **Update (`update.php`):** Memperbarui seluruh data mahasiswa berdasarkan ID menggunakan metode `PUT`.
- **Patch (`patch.php`):** Memperbarui sebagian data (nama atau jurusan saja) menggunakan metode `PATCH`.
- **Delete (`delete.php`):** Menghapus data mahasiswa berdasarkan ID menggunakan metode `DELETE`.

---

## 5. Pengujian API (Postman)

Berikut adalah detail pengujian yang dilakukan menggunakan Postman:

| Method | URL | Deskripsi |
|--------|-----|-----------|
| **GET** | `http://localhost/api_mahasiswa/read.php` | Mengambil semua data mahasiswa. |
| **POST** | `http://localhost/api_mahasiswa/create.php` | Menambah data mahasiswa baru. |
| **PUT** | `http://localhost/api_mahasiswa/update.php?id=1` | Mengubah seluruh data (ID=1). |
| **PATCH** | `http://localhost/api_mahasiswa/patch.php?id=1` | Mengubah sebagian data (ID=1). |
| **DELETE** | `http://localhost/api_mahasiswa/delete.php?id=1` | Menghapus data mahasiswa (ID=1). |

### Dokumentasi Screenshot Pengujian:

1. **Pengujian GET (Read Data)**  
![Screenshot 4: Pengujian GET (Lihat Data)](image-3.png)
   > **[Screenshot 2: Hasil GET di Postman]**  
   > *Deskripsi: Menampilkan response JSON berisi daftar mahasiswa yang tersimpan di database.*

2. **Pengujian POST (Create Data)**  
![Screenshot 3: Pengujian POST (Tambah Data)](image-2.png)
   > **[Screenshot 3: Hasil POST di Postman]**  
   > *Deskripsi: Menampilkan response sukses setelah mengirimkan data nama dan jurusan melalui body JSON.*

3. **Pengujian PUT (Update Data)**  
![Screenshot 5: Pengujian PUT (Update Full)](image-4.png)
   > **[Screenshot 4: Hasil PUT di Postman]**  
   > *Deskripsi: Menunjukkan pembaruan data lengkap mahasiswa berdasarkan parameter ID.*

4. **Pengujian PATCH (Partial Update)**  
![Screenshot 6: Pengujian PATCH (Update Parsial)](image-5.png)
   > **[Screenshot 5: Hasil PATCH di Postman]**  
   > *Deskripsi: Menunjukkan perubahan hanya pada salah satu field (misalnya jurusan) tanpa mengubah field lainnya.*

5. **Pengujian DELETE (Delete Data)**  
![Screenshot 7: Pengujian DELETE](image-6.png)
   > **[Screenshot 6: Hasil DELETE di Postman]**  
   > *Deskripsi: Menampilkan pesan konfirmasi bahwa data mahasiswa dengan ID tertentu telah berhasil dihapus.*

---

## 6. Kesimpulan & Saran Perbaikan
Seluruh tahapan implementasi API Mahasiswa telah selesai dikerjakan sesuai dengan modul praktikum. API berfungsi dengan baik untuk semua metode HTTP yang diuji.

**Saran Pengembangan:**
- **Keamanan:** Menggunakan *Prepared Statements* untuk mencegah SQL Injection.
- **Validasi:** Menambahkan validasi input yang lebih ketat pada sisi server.
- **Automasi:** Melakukan pengujian otomatis menggunakan Selenium untuk integrasi frontend di masa mendatang.

---
**Disusun oleh:**  
[Andi Liani]  
NIM: [1003240053]
