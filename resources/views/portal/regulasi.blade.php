@extends('layouts.app')

@section('title', 'Pusat Regulasi, SOP & Template Formulir - SIM-UPK Kepailitan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header Banner -->
    <div class="mb-10 text-center max-w-3xl mx-auto">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-50 dark:bg-brand-950/60 text-brand-700 dark:text-brand-300 border border-brand-200 dark:border-brand-800">
            <i class="fa-solid fa-book-bookmark text-xs"></i> Panduan Resmi & Legalitas
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mt-3">
            Pusat Regulasi, SOP & Template Dokumen Klaim UPK
        </h1>
        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 mt-2">
            Pedoman tata laksana pencairan Uang Pihak Ketiga (UPK), dasar hukum kepailitan, serta format formulir baku yang dipersyaratkan oleh Balai Harta Peninggalan & Pengadilan Niaga.
        </p>
    </div>

    <!-- Legal Framework Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm hover:border-brand-300 dark:hover:border-brand-700 transition-all">
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl mb-4">
                <i class="fa-solid fa-scale-unbalanced"></i>
            </div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">UU No. 37 Tahun 2004</h3>
            <p class="text-xs font-semibold text-blue-600 dark:text-blue-400 mt-0.5">Kepailitan dan PKPU</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">
                Landasan yuridis penatausahaan harta pailit (boedel) dan hak kreditur konkuren, separatis, maupun preferen atas pembagian dividen pailit yang dititipkan melalui UPK.
            </p>
            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 text-[11px] text-slate-400">
                Pasal 189 s.d. Pasal 203 (Daftar Pembagian & Penitipan Kas)
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm hover:border-brand-300 dark:hover:border-brand-700 transition-all">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl mb-4">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">UU No. 27 Tahun 2022</h3>
            <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 mt-0.5">Pelindungan Data Pribadi (PDP)</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">
                Kepatuhan pemrosesan data identitas kependudukan (NIK), rekening perbankan, dan data finansial kreditur yang dilindungi secara kriptografis (AES-256 dan Masking).
            </p>
            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 text-[11px] text-slate-400">
                Pencegahan kebocoran data & penipuan pihak ketiga
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm hover:border-brand-300 dark:hover:border-brand-700 transition-all">
            <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 flex items-center justify-center text-xl mb-4">
                <i class="fa-solid fa-building-columns"></i>
            </div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Regulasi Balai Harta Peninggalan</h3>
            <p class="text-xs font-semibold text-purple-600 dark:text-purple-400 mt-0.5">Tata Usaha Kas Titipan UPK</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">
                Standar Operating Procedure (SOP) pengelolaan kas rekening penampungan pemerintah, verifikasi 4-tier berjenjang, dan penerbitan SP2D bendahara pengeluaran.
            </p>
            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 text-[11px] text-slate-400">
                Mekanisme kadaluwarsa & aging dana > 3 tahun
            </div>
        </div>
    </div>

    <!-- Step by Step SOP Section -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 border border-slate-200/90 dark:border-slate-800 shadow-sm mb-12">
        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-2 flex items-center gap-2">
            <i class="fa-solid fa-list-check text-brand-600 dark:text-brand-400"></i>
            Alur & Tata Cara Pengajuan Pencairan Hak Dividen UPK
        </h2>
        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mb-8">
            Empat tahapan verifikasi terpadu untuk memastikan keabsahan subjek hukum dan keamanan transfer dana ke rekening pemohon:
        </p>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative">
            <!-- Step 1 -->
            <div class="relative bg-slate-50 dark:bg-slate-950/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <div class="w-8 h-8 rounded-full bg-brand-600 text-white font-black text-xs flex items-center justify-center mb-3">1</div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Pencarian & Registrasi</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                    Kreditur mencari hak dividen dengan NIK/Nama melalui portal publik dan mengisi formulir pengajuan online beserta unggahan berkas KTP & Buku Tabungan.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="relative bg-slate-50 dark:bg-slate-950/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-black text-xs flex items-center justify-center mb-3">2</div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Verifikasi Dokumen</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                    Petugas Verifikator memeriksa keaslian KTP, nama pemilik rekening bank, surat kuasa (jika dikuasakan), serta SPTJM bermeterai Rp 10.000.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="relative bg-slate-50 dark:bg-slate-950/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <div class="w-8 h-8 rounded-full bg-indigo-600 text-white font-black text-xs flex items-center justify-center mb-3">3</div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Validasi & Persetujuan</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                    Kurator yang bersangkutan memvalidasi kecocokan daftar piutang tetap dan Pimpinan Balai Harta Peninggalan memberikan penetapan persetujuan pencairan.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="relative bg-slate-50 dark:bg-slate-950/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <div class="w-8 h-8 rounded-full bg-emerald-600 text-white font-black text-xs flex items-center justify-center mb-3">4</div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Penerbitan SP2D & Transfer</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                    Bendahara Kas UPK menerbitkan Surat Perintah Pencairan Dana (SP2D), membukukan mutasi debit kas, dan mentransfer dana ke rekening kreditur.
                </p>
            </div>
        </div>
    </div>

    <!-- Downloadable / Copyable Form Templates -->
    <div class="space-y-6" x-data="{ copiedTab: null }">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-file-contract text-brand-600 dark:text-brand-400"></i>
                Format Baku Formulir & Surat Pernyataan
            </h2>
            <span class="text-xs text-slate-500 dark:text-slate-400">Salin template untuk mempermudah pendaftaran</span>
        </div>

        <!-- Template 1: SPTJM -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300">Wajib Diunggah</span>
                        Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Format pernyataan kebenaran data rekening bank penerima hak dividen UPK (Wajib Meterai Rp 10.000).</p>
                </div>
                <button @click="navigator.clipboard.writeText($refs.sptjmText.innerText); copiedTab = 'sptjm'; setTimeout(() => copiedTab = null, 2500)"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold transition-all">
                    <i class="fa-regular fa-copy"></i>
                    <span x-text="copiedTab === 'sptjm' ? 'Tersalin ke Clipboard!' : 'Salin Template Teks'"></span>
                </button>
            </div>
            <div class="mt-4 p-5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 font-mono text-xs text-slate-700 dark:text-slate-300 leading-relaxed overflow-x-auto whitespace-pre-wrap" x-ref="sptjmText">SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)
PENCAIRAN DANA TITIPAN PIHAK KETIGA (UPK) KEPAILITAN

Yang bertanda tangan di bawah ini:
Nama Lengkap        : [Nama Sesuai KTP]
Nomor Induk (NIK)   : [16 Digit NIK KTP]
Alamat Lengkap      : [Alamat Lengkap Sesuai KTP]
Nomor Telepon/HP    : [Nomor WhatsApp Aktif]
Hubungan Pemohon    : [Kreditur Sendiri / Kuasa Hukum / Ahli Waris]

Sehubungan dengan permohonan pencairan hak pembagian dividen kepailitan atas perkara:
Debitur Pailit      : [Nama Debitur Pailit]
Nomor Register      : [Nomor Register Niaga / Putusan Pailit]

Dengan ini menyatakan dengan sebenar-benarnya bahwa:
1. Segala data identitas, rekening bank, serta dokumen pendukung yang saya unggah adalah BENAR, ASLI, dan SAH menurut hukum.
2. Rekening bank dengan nomor [Nomor Rekening] pada [Nama Bank] atas nama [Nama Pemilik Rekening] adalah benar milik yang berhak menerima dana pembagian UPK.
3. Apabila di kemudian hari terbukti terdapat ketidakbenaran data, tuntutan dari pihak ketiga lain, atau kekeliruan penerimaan dana, saya bersedia bertanggung jawab penuh secara perdata maupun pidana serta mengembalikan dana tersebut kepada kas Balai Harta Peninggalan.

Demikian surat pernyataan ini saya buat dengan sadar, sukarela, dan tanpa paksaan dari pihak manapun untuk dipergunakan sebagaimana mestinya.

[Kota], [Tanggal, Bulan, Tahun]
Yang Membuat Pernyataan,

(Meterai Rp 10.000)

___________________________
[Nama Lengkap & Tanda Tangan]</div>
        </div>

        <!-- Template 2: Surat Kuasa Khusus -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 dark:bg-blue-950/70 text-blue-800 dark:text-blue-300">Jika Dikuasakan</span>
                        Surat Kuasa Khusus Pengurusan & Pengambilan Hak UPK
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Wajib dilampirkan jika permohonan diajukan oleh kuasa hukum atau pihak perwakilan.</p>
                </div>
                <button @click="navigator.clipboard.writeText($refs.kuasaText.innerText); copiedTab = 'kuasa'; setTimeout(() => copiedTab = null, 2500)"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold transition-all">
                    <i class="fa-regular fa-copy"></i>
                    <span x-text="copiedTab === 'kuasa' ? 'Tersalin ke Clipboard!' : 'Salin Template Teks'"></span>
                </button>
            </div>
            <div class="mt-4 p-5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 font-mono text-xs text-slate-700 dark:text-slate-300 leading-relaxed overflow-x-auto whitespace-pre-wrap" x-ref="kuasaText">SURAT KUASA KHUSUS
PENCAIRAN DANA HAK KREDITUR PADA KAS UPK KEPAILITAN

Yang bertanda tangan di bawah ini:
Nama                : [Nama Kreditur Asli]
NIK                 : [16 Digit NIK Pemberi Kuasa]
Pekerjaan/Jabatan   : [Pekerjaan / Jabatan]
Alamat              : [Alamat Lengkap Pemberi Kuasa]
Selanjutnya disebut sebagai PEMBERI KUASA.

Dengan ini memberikan kuasa khusus kepada:
Nama                : [Nama Penerima Kuasa / Kuasa Hukum]
NIK / No. KTA Adv   : [NIK / Nomor Kartu Advokat]
Alamat Kantor       : [Alamat Lengkap Penerima Kuasa]
Selanjutnya disebut sebagai PENERIMA KUASA.

----------------------------------- KHUSUS -----------------------------------
Untuk dan atas nama Pemberi Kuasa mewakili, mendaftarkan klaim, menandatangani dokumen permohonan, menghadiri klarifikasi verifikasi dokumen di Balai Harta Peninggalan, dan menerima Surat Perintah Pencairan Dana (SP2D) atas hak dividen kepailitan perkara [Nama Debitur Pailit], Nomor Register Niaga: [Nomor Perkara].

Surat Kuasa ini diberikan dengan hak substitusi dan berlaku sampai proses pencairan dana selesai dilaksanakan.

[Kota], [Tanggal, Bulan, Tahun]

Penerima Kuasa,                                 Pemberi Kuasa,
                                                (Meterai Rp 10.000)

_____________________                           _____________________
[Nama Penerima Kuasa]                           [Nama Pemberi Kuasa]</div>
        </div>
    </div>

    <!-- Back to Portal CTA -->
    <div class="mt-12 text-center">
        <a href="{{ route('portal.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 dark:bg-brand-600 text-white font-bold text-sm hover:bg-brand-700 dark:hover:bg-brand-500 shadow-md transition-all">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Beranda Portal SIM-UPK
        </a>
    </div>

</div>
@endsection
