# Spesifikasi Pengembangan Sistem Informasi Penatausahaan Uang Pihak Ketiga (UPK) & Kepailitan

## 1. Pendahuluan

### 1.1 Latar Belakang
Penatausahaan dana hasil pemberesan harta pailit dan pengelolaan Uang Pihak Ketiga (UPK) menuntut akuntabilitas finansial, kepatuhan regulasi hukum perdata/kepailitan, serta transparansi bagi para kreditur dan pihak ketiga yang berhak. Sistem Informasi ini dirancang untuk mendigitalkan pelacakan perkara kepailitan, pencatatan mutasi kas titipan UPK, serta proses verifikasi klaim pencairan dana.

### 1.2 Tujuan Sistem
- Menyediakan basis data terintegrasi antara perkara kepailitan dan rekening sub-buku kas UPK.
- Menjamin keterbukaan informasi publik terkait agenda perkara, daftar kreditur, dan status pembagian dividen.
- Mengotomatisasi alur validasi klaim pencairan hak UPK dengan verifikasi bertingkat (*multi-tier approval*).
- Memelihara rekam jejak audit (*audit trail*) yang aman terhadap setiap pergerakan data dan dana.

---

## 2. Aktor & Hak Akses (Role-Based Access Control)

| Peran (Role) | Ruang Lingkup Akses | Deskripsi Kewenangan |
| :--- | :--- | :--- |
| **Publik / Kreditur** | Front-Facing Portal | Pencarian perkara, pelacakan dividen/UPK, pengajuan klaim online, pemantauan status klaim. |
| **Staf Verifikator** | Back-Office Admin | Verifikasi berkas identitas dan bukti hak pemohon klaim; input data tagihan piutang. |
| **Kurator / Penata Kelola** | Back-Office Admin | Pengelolaan master perkara, input hasil lelang, penyusunan daftar pembagian piutang. |
| **Bendahara / Kasir UPK** | Modul Keuangan | Pembukuan mutasi sub-rekening UPK, rekonsiliasi bank, pemrosesan perintah bayar/pencairan. |
| **Pimpinan / Pengawas** | Executive Dashboard | Persetujuan akhir (*approval*) klaim, penutupan perkara, ekspor laporan berkala ke instansi pengawas. |

---

## 3. Struktur Modul & Fitur

### 3.1 Modul Publik (Front-Facing Portal)
1. **Pusat Informasi Perkara Kepailitan**
   - Katalog perkara aktif dan *inkracht* (Nomor Perkara, Pengadilan Niaga, Nama Debitur, Kurator/Pengurus).
   - Kalender agenda: Sidang verifikasi/pencocokan piutang, rapat kreditur, dan jadwal lelang aset boedel pailit.
   - Papan pengumuman resmi (berita insolvensi, penetapan pengakhiran kepailitan).
2. **Portal Layanan Mandiri UPK (Inquiry & Tracking)**
   - Formulir pencarian dana hak: Masukkan NIK/NPWP atau Nama Kreditur untuk memeriksa adanya alokasi UPK yang belum diambil.
   - Pelacak status permohonan klaim (*claim progress tracker*) menggunakan nomor tiket pelacakan.
3. **Pengajuan Klaim Online**
   - Pengisian formulir pemohon (pemilik hak langsung atau kuasa hukum).
   - Unggah dokumen legalitas: KTP, KK, Surat Kuasa Bermeterai, Salinan Putusan/Penetapan, dan Buku Rekening Bank tujuan.
4. **Pusat Regulasi & Formulir Baku**
   - Pengunduhan template surat pernyataan, surat tanda terima, dan panduan klaim.

### 3.2 Modul Operasional Internal (Back-Office)
1. **Manajemen Perkara & Verifikasi Piutang**
   - Pencatatan aset boedel pailit (bergerak, tidak bergerak, piutang debitur).
   - Matriks verifikasi piutang: Penggolongan kreditur (Separatis, Preferen, Konkuren) dan nilai tagihan yang diakui/dibantah.
   - Pembangkitan (*generator*) draf daftar pembagian dividen.
2. **Penatausahaan Buku Kas UPK**
   - Manajemen rekening virtual / sub-perkara per nomor register.
   - Pencatatan transaksi masuk (sisa dividen tak terambil, titipan konsinyasi, hasil pemberesan).
   - Modul *Aging Analysis*: Pengingat otomatis untuk dana yang mendekati masa kedaluwarsa klaim (sesuai hukum perdata yang berlaku).
3. **Alur Persetujuan Klaim (Approval Workflow)**
   - Tahap 1: Verifikasi kelengkapan berkas fisik & digital oleh Staf Verifikator.
   - Tahap 2: Validasi legalitas hak dan kecocokan daftar pembagian oleh Kurator.
   - Tahap 3: Persetujuan pencairan (*authorisation*) oleh Pimpinan/Pengawas.
   - Tahap 4: Penerbitan Surat Perintah Pencairan Dana (SP2D/Voucher Pengeluaran) oleh Bendahara.

---

## 4. Skema Entitas Data Inti (Entity Relationship Overview)

```
[DEBITUR_PAILIT]
       │
       ▼ (1 : N)
   [PERKARA] ─────────────── (1 : N) ───────────────┐
       │                                            │
       ▼ (1 : N)                                    ▼ (1 : 1)
   [KREDITUR]                               [SUB_BUKU_KAS_UPK]
       │                                            │
       ▼ (1 : N)                                    ▼ (1 : N)
[DAFTAR_TAGIHAN]                             [MUTASI_KAS]
       │                                            ▲
       ▼ (1 : 1)                                    │
  [DIVIDEN_HAK] ─── (Ditarik ke Klaim) ───► [PERMOHONAN_KLAIM]
```

### Atribut Kunci:
- **PERKARA:** `id_perkara`, `nomor_register_niaga`, `nama_debitur`, `status_perkara`, `tanggal_putusan_pailit`.
- **SUB_BUKU_KAS_UPK:** `id_sub_kas`, `id_perkara`, `saldo_tersimpan`, `tanggal_pembukuan`, `status_rekening`.
- **MUTASI_KAS:** `id_mutasi`, `id_sub_kas`, `jenis_mutasi` (DEBET/KREDIT), `nominal`, `keterangan`, `referensi_voucher`.
- **PERMOHONAN_KLAIM:** `id_klaim`, `nomor_tiket`, `id_kreditur`, `nominal_diajukan`, `status_approval`, `rekening_tujuan`.

---

## 5. Kebutuhan Non-Fungsional & Keamanan

1. **Perlindungan Data Pribadi (PDP) & Informasi Finansial:**
   - Enkripsi data sensitif (nomor rekening, NIK, dan dokumen lampiran klaim) menggunakan algoritma AES-256.
   - Masking data identitas perbankan pada antarmuka publik.
2. **Audit Trail Komprehensif:**
   - Log sistem mencatat `user_id`, `timestamp`, `ip_address`, serta parameter data sebelum dan sesudah perubahan (*state snapshot*) untuk setiap transaksi mutasi kas dan persetujuan klaim.
3. **Pencadangan Data (Backup & Recovery):**
   - Mekanisme *daily automated backup* untuk basis data transaksional dan penyimpanan berkas dokumen terdistribusi.
4. **Kinerja & Responsivitas:**
   - Waktu respons kueri pencarian perkara dan klaim rata-rata $\le 2$ detik.
   - Antarmuka web responsif dan dapat diakses dengan baik di perangkat desktop maupun seluler.

---

## 6. Rencana Tahapan Implementasi (Roadmap)

```
Minggu 1 - 2   : Analisis Kebutuhan, Finalisasi Alur Hukum & Desain Skema Database
Minggu 3 - 5   : Pengembangan Modul Master Perkara & Verifikasi Piutang
Minggu 6 - 8   : Pengembangan Pembukuan Kas UPK & Mekanisme Mutasi
Minggu 9 - 10  : Pembangunan Portal Publik, Layanan Pencarian & Modul Klaim Online
Minggu 11      : Pengujian Sistem (UAT, Vulnerability Assessment, & Audit Logging)
Minggu 12      : Deployment & Pelatihan Operator/Verifikator
```
