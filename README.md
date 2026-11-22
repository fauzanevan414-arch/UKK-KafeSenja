# KEDAI KOPI SENJA
### Sistem Manajemen Kedai Kopi — UKK RPL 2026/2027

## 1. Deskripsi Proyek

Kedai Kopi Senja merupakan aplikasi manajemen kedai kopi yang dibuat untuk memenuhi Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak Tahun 2026/2027.

Aplikasi memiliki tiga jenis pengguna:
- **Pelanggan:** melakukan pemesanan melalui aplikasi Android.
- **Kasir:** mengelola pesanan dan status pesanan.
- **Manajer:** mengelola menu, bahan baku, resep, stok, dan menerima laporan.

## 2. Teknologi yang Digunakan

- Backend: Laravel 13
- Bahasa backend: PHP 8.5
- Database: MySQL
- Panel administrasi: Filament 5
- Halaman Kasir : Laravel (Blade)
- Aplikasi pelanggan: Ionic React
- Mobile framework: Capacitor 8
- API: REST API
- Version control: Git dan GitHub

Teknologi dipilih karena saling mendukung dalam pengembangan sistem serta sesuai dengan kebutuhan aplikasi dan teknologi yang telah dipahami selama proses pembelajaran.

## 3. Cara Menjalankan Backend

### Persyaratan
- PHP
- Composer
- Node.js dan NPM
- MySQL
- Git

### Langkah instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/fauzanevan414-arch/UKK-KafeSenja.git
   ```

2. Masuk ke folder proyek:

   ```bash
   cd UKK-Kafe
   ```

3. Install dependency:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Atur koneksi database MySQL pada file `.env`.

7. Jalankan migrasi:

   ```bash
   php artisan migrate
   ```

8. Jalankan seeder jika diperlukan:

   ```bash
   php artisan db:seed
   ```

   Pastikan seeder yang diperlukan sudah tersedia dan konfigurasi database sudah benar.

9. Jalankan server:

   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

## 4. Cara Menjalankan Aplikasi Android

Aplikasi pelanggan dibuat menggunakan Ionic React dan Capacitor.

File APK tersedia di:

```text
apk/Kedai-Kopi-Senja.apk
```

Langkah penggunaan:

1. Pastikan MySQL dan server Laravel sudah berjalan.
2. Pastikan HP dan laptop terhubung ke jaringan Wi-Fi yang sama.
3. Pastikan alamat API pada konfigurasi aplikasi Android mengarah ke alamat IP laptop yang digunakan.
4. Instal `Kedai-Kopi-Senja.apk` pada perangkat Android.
5. Buka aplikasi dan lakukan login atau registrasi pelanggan.

Catatan: alamat IP server harus disesuaikan dengan jaringan yang digunakan. Jangan menggunakan `localhost` sebagai alamat server pada HP.

## 5. Akun Pengujian

| Role | Username / Nomor HP | Password |
|---|---|---|
| Manajer | manajer | Manajer55 |
| Kasir | kasir | Kasir444 |
| Pelanggan | 0812345678 | Ujicoba09 |

## 6. Struktur Dokumentasi

```text
UKK-Kafe/
├── apk/
│   └── Kedai-Kopi-Senja.apk
├── docs/
│   ├── erd/
│   │   └── Kedai_Kopi_Senja_ERD.pdf
│   └── uml/
│       └── Kedai_Kopi_Senja_Class_Diagram.pdf
├── kafe-senja-pelanggan/
└── README.md
```

Source code backend berada pada direktori utama Laravel, sedangkan aplikasi pelanggan berada di folder `kafe-senja-pelanggan`.

## 7. Keputusan Perancangan

- Pengguna Pelanggan, Kasir, dan Manajer menggunakan tabel `users` dengan pembeda role.
- Aplikasi pelanggan menggunakan REST API untuk berkomunikasi dengan backend.
- Detail pesanan menyimpan harga jual saat transaksi dibuat.
- Satuan bahan baku menggunakan satuan dasar gram (g), mililiter (ml), dan pcs.
- Metode pembayaran yang tersedia adalah Tunai dan QRIS. Sistem mencatat metode pembayaran dan tidak memproses transaksi pembayaran secara langsung.

## 8. Pengujian Sistem

Pengujian dilakukan berdasarkan 14 kriteria penerimaan pada dokumen UKK.

Status setiap pengujian akan diisi berdasarkan hasil pengujian aktual.

| No. | Kriteria Pengujian | Status |
|---|---|---|
| 1 | CRUD bahan, menu, dan resep | Lulus |
| 2 | Stok masuk dan batas minimum | Lulus |
| 3 | Pemesanan dan pengurangan stok | Lulus |
| 4 | Pemeriksaan kekurangan stok | Lulus |
| 5 | Status menu otomatis Habis | Lulus |
| 6 | Perubahan status dan pembatalan pesanan | Lulus |
| 7 | Perhitungan struk dan harga historis | Lulus |
| 8 | Perhitungan HPP dan margin | Lulus |
| 9 | Laporan dan pembatasan akses role | Lulus |
| 10 | Import dan penyesuaian data CSV | Lulus |
| 11 | Integrasi Supplier dan fallback harga | Lulus |
| 12 | Registrasi dan autentikasi pelanggan | Lulus |
| 13 | Pemesanan pelanggan melalui APK | Lulus |
| 14 | Riwayat status dan struk pelanggan | Lulus |

## 9. Keterbatasan Sistem

Butir 3: Menu Nonaktif dan menu tanpa resep tidak ditampilkan kepada pelanggan, sehingga penolakan pemesanan secara langsung tidak dapat diuji.

## 10. Referensi
## A. Dokumentasi dan Referensi

- Filament Documentation: https://filamentphp.com/docs
- Ionic Documentation: https://ionicframework.com/docs
- Capacitor Documentation: https://capacitorjs.com/docs
- Dokumen kebutuhan UKK RPL 2026/2027 Varian C (Kafe).

## B. Bantuan Kecerdasan Buatan (AI)

Nama AI: **ChatGPT (OpenAI).**
Sumber: **https://chatgpt.com**

## Bagian yang dibantu:

- Memahami konsep dan alur pengembangan aplikasi Laravel dan Ionic React.
- Membantu menjelaskan kode, konfigurasi, dan hubungan database.
- Membantu menganalisis serta mencari solusi terhadap error selama pengembangan.
- Membantu menyusun dokumentasi proyek, README, dan persiapan pengujian.

## Hasil dan perubahan:
Saran dan penjelasan dari AI digunakan sebagai bahan pembelajaran dan referensi. Kode serta konfigurasi disesuaikan dengan kebutuhan proyek, diperiksa kembali, dan diuji oleh pengembang. Keputusan akhir mengenai implementasi dan hasil pengujian dilakukan oleh pengembang.