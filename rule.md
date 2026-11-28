# Rule Proyek Aplikasi Pendaftaran Anggota Gym

Acuan proyek adalah `soal.pdf` halaman 1–3, formulir FR.IA.04A skema Pengembang Web (621/UMDP/XI/Q/2022). Targetnya aplikasi web dinamis dan interaktif yang dapat didemonstrasikan dari pendaftaran akun hingga verifikasi pembayaran.

## 1. Ketentuan dari soal

- Gunakan **Laravel** sebagai framework PHP, **MySQL** dengan minimal tiga tabel, serta framework CSS seperti Bootstrap atau Tailwind CSS.
- Terapkan autentikasi, otorisasi berdasarkan peran, operasi CRUD, serta alert saat aplikasi bermasalah. Gunakan library eksternal bila diperlukan.
- Tampilkan unsur multimedia seperti gambar dan video. Untuk proyek ini, gunakan keduanya pada halaman publik, masing-masing untuk memperkenalkan gym dan memberi gambaran fasilitas atau latihan.
- Gunakan GitHub untuk version control dan simpan dokumentasi di `README.md` dalam repositori. Catat instalasi, spesifikasi, dependensi, dan cara menggunakan aplikasi.
- Waktu pengembangan **10 jam**. Penyajian aplikasi maksimal **10 menit**, dilanjutkan tanya jawab maksimal **30 menit**.

## 2. Fitur berdasarkan peran

| Aktor | Fitur wajib |
| --- | --- |
| Calon member | Mendaftar akun, melihat status pendaftaran akun, login, mengajukan pendaftaran member baru, melihat status pendaftaran member, mengonfirmasi pembayaran, dan melihat pengumuman. |
| Admin | Login, menerima atau menolak pendaftaran akun, menerima atau menolak pendaftaran member, menerima atau menolak pembayaran, serta menambah, melihat, mengubah, dan menghapus pengumuman. |

## 3. Alur yang digunakan dalam proyek

Urutan berikut adalah keputusan implementasi untuk menghubungkan use case dari soal.

```mermaid
flowchart TD
    A["Calon member mendaftar akun"] --> B{"Admin menyetujui akun?"}
    B -->|Ya| C["Login dan ajukan pendaftaran member"]
    B -->|Ditolak| X["Tampilkan status dan alasan penolakan"]
    C --> D{"Admin menyetujui pendaftaran member?"}
    D -->|Ya| E["Calon member mengirim konfirmasi pembayaran"]
    D -->|Ditolak| X
    E --> F{"Admin menyetujui pembayaran?"}
    F -->|Ya| G["Keanggotaan aktif"]
    F -->|Ditolak| H["Tampilkan alasan dan buka konfirmasi ulang"]
    H --> E
```

| Tahap | Yang dilihat calon member | Yang dilakukan admin |
| --- | --- | --- |
| Akun | Cek status melalui tautan acak yang diterima setelah mendaftar. Jika disetujui, lanjut login. | Tinjau akun yang menunggu dan pilih Setujui atau Tolak. |
| Pendaftaran member | Isi formulir dari dashboard. Status menunggu, disetujui, atau ditolak terlihat di dashboard. | Tinjau pengajuan dan catat keputusan. |
| Pembayaran | Setelah pengajuan disetujui, kirim konfirmasi beserta bukti pembayaran. Status aktif tampil setelah pembayaran disetujui. | Tinjau konfirmasi dan bukti, lalu terima atau tolak. |
| Pengumuman | Baca pengumuman dari dashboard setelah login. | Tambah, lihat, ubah, atau hapus pengumuman. |

Tampilkan aksi lanjutan sesuai tahap. Simpan status akun, pengajuan member, dan pembayaran sebagai status terpisah. Minta alasan saat admin menolak suatu pengajuan, lalu tampilkan alasannya kepada pemilik pengajuan. Terapkan pemeriksaan peran, kepemilikan data, dan urutan status di server, termasuk pada unggahan dan akses bukti pembayaran.

## 4. Arahan desain aplikasi

- Buat halaman publik bertema gym dengan foto latihan yang relevan, judul singkat, dan tombol utama **Daftar Akun**. Gunakan desain responsif untuk laptop dan ponsel.
- Gunakan latar gelap dan aksen lime pada halaman publik, lalu gunakan latar terang dan kontras yang nyaman dibaca pada dashboard. Terapkan tipografi, spasi, tombol, dan ikon secara konsisten.
- Di dashboard calon member, gunakan pelacak tiga tahap **Akun → Pendaftaran Member → Pembayaran**. Beri label pada tahap aktif dan tampilkan satu aksi utama yang sesuai.
- Di dashboard admin, kelompokkan antrean verifikasi berdasarkan jenisnya. Tampilkan status, tanggal, dan tombol untuk membuka detail sebelum admin mengambil keputusan.
- Gunakan teks pada label status agar maknanya tetap jelas tanpa mengandalkan warna. Siapkan tampilan ketika data kosong, input keliru, aksi berhasil, dan operasi gagal.
- Sediakan label formulir, fokus keyboard yang terlihat, teks alternatif pada gambar informatif, dan kontrol pemutaran video.

## 5. Struktur data awal

| Tabel usulan | Fungsi |
| --- | --- |
| `users` | Identitas, peran, dan status verifikasi akun. |
| `member_applications` | Pengajuan keanggotaan dan hasil verifikasi. |
| `payments` | Konfirmasi, bukti bayar, dan hasil verifikasi pembayaran. |
| `announcements` | Judul, isi, dan informasi publikasi pengumuman. |

Hubungkan pengajuan ke pemilik akun dan pembayaran ke pengajuan. Dokumentasikan hubungan tabel dalam ERD. Simpan kata sandi secara ter-hash, gunakan validasi Laravel, dan lakukan pembaruan pembayaran serta keanggotaan dalam satu transaksi jika keduanya disimpan terpisah.

## 6. Dokumentasi yang harus dibuat

Tulis `README.md` untuk pembaca yang baru pertama kali membuka proyek.

1. Jelaskan tujuan aplikasi, kedua peran, teknologi yang digunakan, dan alasan singkat memilih dependensi utama.
2. Tuliskan prasyarat dan perintah instalasi yang benar-benar bisa dijalankan dari hasil clone. Sertakan konfigurasi `.env`, pembuatan database, migrasi, data demo, dan cara menjalankan aplikasi sesuai konfigurasi proyek.
3. Tampilkan diagram alur dan ERD. Jelaskan arti setiap status, siapa yang mengubahnya, dan langkah berikutnya.
4. Sertakan contoh terpandu dari **daftar akun → admin menyetujui akun → ajukan member → admin menyetujui pengajuan → konfirmasi bayar → admin menerima pembayaran → member aktif**. Pada tiap langkah tulis siapa yang melakukan aksi, menu yang dibuka, dan hasil yang seharusnya muncul. Sertakan tangkapan layar untuk titik penting.
5. Berikan petunjuk singkat untuk cabang penolakan, konfirmasi ulang pembayaran, pengelolaan pengumuman, dan cara membaca pesan galat. Gunakan akun khusus demo dan data fiktif.
6. Catat hasil pengujian yang benar-benar dilakukan beserta langkah dan hasilnya. Cantumkan lokasi kode rute, controller, model, dan tampilan utama agar mudah ditelusuri saat tanya jawab.

Gunakan commit Git yang menjelaskan perubahan. Catat ruang lingkup, dependensi, dan keputusan penting proyek di repositori.

## 7. Bukti kompetensi halaman 1

Gunakan tabel ini untuk menyiapkan bukti kerja sesuai unit yang tercantum pada soal. Isi dengan hasil yang benar-benar dikerjakan dan konfirmasikan bentuk bukti yang dibutuhkan dengan asesor jika belum ditentukan.

| Unit kompetensi | Bukti yang bisa disiapkan |
| --- | --- |
| J.620100.041.01 — Cutover | Langkah menyiapkan dan menjalankan versi demo, migrasi, serta pengecekan setelah aplikasi dialihkan. |
| J.620100.045.01 — Pemantauan resource | Catatan pemeriksaan penggunaan CPU, memori, atau database saat demo. |
| J.620100.025.02 — Debugging | Contoh masalah, cara menelusuri penyebab, perbaikan, dan pengujian ulang. |
| J.620100.038.01 — UAT | Skenario dan hasil uji dari sudut pandang calon member serta admin. |
| J.620100.020.02 — SQL | Skema, relasi, dan contoh kueri yang digunakan. |
| J.620100.044.01 — Alert | Contoh pesan saat input atau operasi bermasalah. |
| J.620100.003.01 — Identifikasi library, komponen, atau framework | Daftar dependensi dan fungsi tiap komponen utama. |
| J.620100.039.02 — Petunjuk teknis | Panduan instalasi dan penggunaan dalam README. |
| J.620100.030.02 — Multimedia | Gambar serta video pada halaman publik. |
| M.702090.001.01 — Integrasi proyek | Riwayat Git dan hubungan antara pekerjaan frontend, backend, serta database. |
| J.620100.001.01 — Analisis tools | Alasan memilih Laravel, framework CSS, MySQL, dan alat kerja. |
| J.620100.002.01 — Skalabilitas | Catatan potensi pertumbuhan antrean verifikasi dan cara mengelolanya. |
| J.620100.043.01 — Dampak perubahan | Contoh dampak perubahan aturan verifikasi pada tampilan, data, dan pengujian. |
| J.620100.029.02 — Pemrograman paralel | Bukti praktik yang digunakan jika diterapkan, beserta cara memverifikasinya. |
| M.702090.005.01 — Kualitas proyek | Kriteria penerimaan fitur dan hasil pengujian. |
| J.620100.022.02 — Algoritma | Aturan transisi status dari pengajuan hingga persetujuan. |
| J.620100.028.02 — Pemrograman real time | Bukti praktik yang digunakan jika diterapkan, beserta cara memverifikasinya. |
| M.702090.002.01 — Ruang lingkup proyek | Daftar fitur wajib, aktor, dan keluaran proyek. |

## 8. Checklist sebelum demonstrasi

- [ ] Jalankan aplikasi dari repositori dengan mengikuti README dan database MySQL.
- [ ] Uji setiap fitur peran calon member dan admin, termasuk jalur persetujuan dan penolakan.
- [ ] Uji bahwa calon member hanya dapat melihat pengajuan serta bukti bayarnya sendiri dan tidak dapat membuka fungsi khusus admin.
- [ ] Cek CRUD pengumuman, multimedia, alert, serta tampilan pada laptop dan ponsel.
- [ ] Pastikan repositori GitHub memuat kode, migrasi, dokumentasi, dan petunjuk akun demo.
- [ ] Latih demonstrasi maksimal 10 menit. Tunjukkan database, framework dan library, alur utama, repositori, serta dokumentasi.
- [ ] Siapkan tanya jawab maksimal 30 menit dengan fokus pada ketepatan jawaban, penguasaan kode, dan kelengkapan ruang lingkup.
