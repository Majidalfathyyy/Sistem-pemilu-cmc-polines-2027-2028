# Sistem Pemilu CMC Polines 2027/2028

Aplikasi pemilihan Direktur dan Wakil Direktur CMC Polines periode 2027/2028. Proyek ini menyediakan halaman informasi pasangan calon, bilik suara digital untuk pemilih, serta panel admin untuk mengelola data pemilihan.

**Demo online:** [Buka aplikasi Pemilu CMC Polines](https://pemilu.cmcpolines2027-2028.galeri.website/)

> **Data contoh:** dump `database/db_pemilu_CMCPolines.sql` berisi akun seed untuk pengujian (1 admin dan 7 akun pemilih) serta 6 ballot contoh. Sesuai keterangan proyek, data tersebut adalah data uji. Pastikan tidak ada akun, kata sandi, atau suara nyata sebelum repositori dipublikasikan; kata sandi pada dump disimpan dalam teks biasa, jadi jangan gunakan ulang kredensial tersebut.

## Daftar isi

- [Tentang proyek](#tentang-proyek)
- [Pratinjau aplikasi](#pratinjau-aplikasi)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Menjalankan secara lokal](#menjalankan-secara-lokal)
- [Struktur berkas](#struktur-berkas)
- [Struktur basis data](#struktur-basis-data)
- [Keamanan dan penggunaan](#keamanan-dan-penggunaan)
- [Alur singkat](#alur-singkat)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

## Tentang proyek

Sistem ini dibuat untuk mendukung alur pemilihan organisasi secara daring. Pengunjung dapat melihat informasi calon dan visi-misi. Pemilih masuk menggunakan akun yang diberikan panitia, memilih satu pasangan calon, lalu mengonfirmasi pilihannya. Admin dapat mengelola pasangan calon dan akun pemilih serta memantau hasil dan partisipasi.

### Fitur

- Halaman beranda pemilihan dengan informasi periode dan navigasi.
- Informasi pasangan calon, foto, visi, dan misi.
- Login dengan pemisahan peran admin dan pemilih.
- Bilik suara dengan konfirmasi sebelum pilihan dikirim.
- Pembatasan satu suara per akun melalui status pemilih dan batas unik pada tabel ballot.
- Panel admin untuk melihat hasil suara dan status partisipasi.
- Pengelolaan pasangan calon dan akun pemilih.
- Tampilan responsif untuk desktop dan perangkat seluler.

## Pratinjau aplikasi

### Desktop

<table>
  <tr>
    <td align="center"><strong>Beranda</strong><br><img src="Hasil/preview/Desktop1.png" alt="Beranda pemilihan pada desktop" width="360"></td>
    <td align="center"><strong>Hasil pemilihan</strong><br><img src="Hasil/preview/Desktop-2.png" alt="Panel admin dan hasil pemilihan" width="360"></td>
  </tr>
  <tr>
    <td align="center"><strong>Manajemen pemilih</strong><br><img src="Hasil/preview/Desktop-3.png" alt="Panel admin dan daftar pemilih" width="360"></td>
    <td></td>
  </tr>
</table>

### Ponsel

<table>
  <tr>
    <td align="center"><strong>Beranda</strong><br><img src="Hasil/preview/Device-1.jpeg" alt="Beranda pada perangkat seluler" width="220"></td>
    <td align="center"><strong>Pasangan calon</strong><br><img src="Hasil/preview/Device-2.jpeg" alt="Halaman pasangan calon pada perangkat seluler" width="220"></td>
  </tr>
  <tr>
    <td align="center"><strong>Visi dan misi</strong><br><img src="Hasil/preview/Device-3.jpeg" alt="Halaman visi dan misi pada perangkat seluler" width="220"></td>
    <td></td>
  </tr>
</table>

## Teknologi

- **PHP** untuk halaman dan pemrosesan aplikasi.
- **MySQLi** untuk koneksi dan operasi basis data MySQL/MariaDB.
- **MySQL atau MariaDB** untuk penyimpanan akun, pasangan calon, dan ballot.
- **HTML, CSS, dan JavaScript** untuk antarmuka.
- **Tailwind CSS, Google Fonts, Font Awesome, dan jQuery** dimuat melalui CDN pada halaman tertentu; koneksi internet diperlukan agar aset tersebut dimuat.

## Persyaratan

- PHP 8.x dengan ekstensi `mysqli` aktif.
- MySQL atau MariaDB.
- Web server lokal seperti Apache (contoh: XAMPP).
- Browser modern.
- Koneksi internet untuk aset frontend yang menggunakan CDN.

## Menjalankan secara lokal

1. Salin atau clone proyek ke direktori web server, misalnya `htdocs` pada XAMPP.
2. Jalankan Apache dan MySQL/MariaDB.
3. Buat basis data bernama `db_pemilu` melalui phpMyAdmin atau klien SQL.
4. Import `database/db_pemilu_CMCPolines.sql`. Dump menyediakan skema dan data seed untuk pengujian. Periksa kembali agar seluruh akun dan ballot di dalamnya adalah data dummy sebelum dibagikan.
5. Sesuaikan pengaturan koneksi pada `koneksi.php` dengan konfigurasi lokal Anda:

   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "db_pemilu";
   ```

   Ubah nilai `$user` dan `$pass` jika konfigurasi MySQL Anda berbeda. Untuk deployment, jangan simpan rahasia koneksi langsung di file yang dilacak Git; gunakan environment variable atau konfigurasi server.

6. Buka proyek melalui browser. Jika folder proyek bernama `Sistem-pemilu-CMCPolines-2027-2028`, alamat lokalnya biasanya:

   ```text
   http://localhost/Sistem-pemilu-CMCPolines-2027-2028/
   ```

   Halaman beranda menggunakan `index.php`. Akun admin dan pemilih harus disiapkan sendiri di basis data; README ini tidak menyediakan kredensial login.

## Struktur berkas

```text
.
├── database/
│   └── db_pemilu_CMCPolines.sql          # Dump skema dan seed pengujian
├── Hasil/                                 # Tangkapan layar pratinjau
├── img/                                   # Logo dan foto pasangan calon
├── index.php                              # Halaman beranda
├── login.php                              # Halaman login
├── voting.php                             # Bilik suara pemilih
├── proses_vote.php                        # Validasi dan penyimpanan suara
├── admin.php                              # Panel admin
├── hasil_vote.php                         # Endpoint data hasil untuk admin
├── candidate_pages.php                    # Tampilan informasi pasangan calon
├── user.php                               # Halaman pemilih lama/alternatif
├── proses_login.php                       # Proses autentikasi
├── proses_kelola_user.php                 # Proses pengelolaan akun pemilih
├── proses_simpan_paslon.php               # Proses penyimpanan pasangan calon
├── proses_tambah_user.php                 # Alias proses tambah pemilih
├── logout.php                             # Mengakhiri sesi
└── koneksi.php                            # Konfigurasi koneksi basis data
```

## Struktur basis data

Dump SQL mendefinisikan tiga tabel utama:

| Tabel | Kegunaan |
| --- | --- |
| `users` | Akun admin/pemilih, peran, dan status apakah akun sudah memilih. |
| `candidates` | Nama pasangan calon, visi-misi, foto, dan jumlah suara. |
| `ballots` | Catatan pilihan pemilih dan waktu suara disimpan. |

> Tabel `ballots` memiliki batas unik pada `user_id` untuk mencegah satu akun memiliki lebih dari satu ballot. Proses voting juga memperbarui ballot, status pemilih, dan jumlah suara dalam satu transaksi basis data.

## Keamanan dan penggunaan

- Dump SQL menyimpan kata sandi seed dalam teks biasa dan memuat ballot pengujian. Gunakan hanya akun dummy dengan kata sandi khusus pengujian; jangan masukkan kredensial atau data pemilihan nyata ke repositori publik.
- Mekanisme login saat ini membaca kata sandi dari tabel pengguna. Sebelum digunakan untuk pemilihan nyata atau deployment publik, implementasikan penyimpanan kata sandi menggunakan `password_hash()` dan verifikasi menggunakan `password_verify()`, lalu migrasikan/reset akun yang ada.
- Jangan menaruh kata sandi, kredensial database, atau data pemilih nyata di source code, screenshot, commit, maupun dokumentasi.
- Batasi akses panel admin dan lindungi server serta database sesuai kebutuhan penyelenggara.
- Aplikasi ini adalah proyek pemilihan organisasi. Tinjau dan uji keamanan, privasi, pencadangan, dan prosedur penghitungan sebelum dipakai untuk pemilihan yang membutuhkan jaminan formal.

## Alur singkat

1. Pengunjung membuka beranda dan membaca informasi calon.
2. Pemilih masuk dengan akun yang disediakan panitia.
3. Pemilih memilih pasangan calon dan mengonfirmasi pilihan.
4. Sistem menyimpan ballot serta memperbarui status pemilih dalam transaksi.
5. Admin memantau partisipasi dan hasil melalui panel admin.

## Kontribusi

Silakan buat branch untuk perubahan, jelaskan tujuan perubahan, dan pastikan tidak menyertakan data pemilih atau kredensial nyata pada pull request.

## Lisensi

Kode proyek ini menggunakan [MIT License](LICENSE). Logo, foto, dan aset pihak ketiga dapat memiliki ketentuan penggunaan tersendiri.
