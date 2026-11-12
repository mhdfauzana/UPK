<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SP2D - {{ $klaim->sp2d_nomor }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; background: white !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-950 text-slate-900 font-sans p-4 sm:p-10 transition-colors">
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 border border-slate-300 dark:border-slate-800 shadow-lg rounded-2xl print:shadow-none print:border-none print:p-0">

        <!-- Print Action Toolbar -->
        <div class="no-print flex justify-between items-center pb-6 mb-6 border-b border-slate-200">
            <a href="{{ route('dashboard.index') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
                &larr; Kembali ke Dashboard
            </a>
            <button onclick="window.print()" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak / Simpan PDF
            </button>
        </div>

        <!-- Formal Header / Kop Surat -->
        <div class="text-center pb-6 border-b-2 border-slate-900">
            <h3 class="text-xs font-bold tracking-widest uppercase text-slate-600">REPUBLIK INDONESIA</h3>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight uppercase mt-0.5">
                PENGADILAN NIAGA & BALAI HARTA PENINGGALAN
            </h1>
            <p class="text-xs font-medium text-slate-600 mt-1">PENATAUSAHAAN UANG PIHAK KETIGA (UPK) & PEMBERESAN BOEDEL PAILIT</p>
            <p class="text-[10px] text-slate-400 mt-0.5">Berdasarkan Ketentuan Undang-Undang Republik Indonesia Nomor 37 Tahun 2004</p>
        </div>

        <!-- Document Title -->
        <div class="text-center my-6">
            <h2 class="text-base font-extrabold uppercase tracking-wide text-slate-900 underline underline-offset-4">
                SURAT PERINTAH PENCAIRAN DANA (SP2D)
            </h2>
            <p class="text-xs font-mono font-bold text-slate-700 mt-1">Nomor: {{ $klaim->sp2d_nomor }}</p>
        </div>

        <!-- Information Table -->
        <div class="text-xs space-y-4">
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <span class="font-bold text-slate-700 uppercase tracking-wider block mb-2 text-[11px]">I. Dasar Perkara Kepailitan</span>
                <table class="w-full text-left">
                    <tr class="border-b border-slate-200/60">
                        <td class="py-1.5 text-slate-500 w-44">Nomor Register Niaga</td>
                        <td class="py-1.5 font-bold font-mono text-slate-800">{{ $klaim->perkara?->nomor_register_niaga }}</td>
                    </tr>
                    <tr class="border-b border-slate-200/60">
                        <td class="py-1.5 text-slate-500">Debitur Pailit</td>
                        <td class="py-1.5 font-bold text-slate-800">{{ $klaim->perkara?->debiturPailit?->nama }}</td>
                    </tr>
                    <tr class="border-b border-slate-200/60">
                        <td class="py-1.5 text-slate-500">Pengadilan Niaga</td>
                        <td class="py-1.5 text-slate-800">{{ $klaim->perkara?->pengadilan_niaga }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500">Sub-Buku Kas UPK</td>
                        <td class="py-1.5 font-mono text-slate-800">{{ $klaim->perkara?->subBukuKasUpk?->nomor_rekening_virtual }}</td>
                    </tr>
                </table>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <span class="font-bold text-slate-700 uppercase tracking-wider block mb-2 text-[11px]">II. Rincian Penerima Hak Pembayaran</span>
                <table class="w-full text-left">
                    <tr class="border-b border-slate-200/60">
                        <td class="py-1.5 text-slate-500 w-44">Kreditur Terdaftar</td>
                        <td class="py-1.5 font-bold text-slate-800">{{ $klaim->kreditur?->nama }}</td>
                    </tr>
                    <tr class="border-b border-slate-200/60">
                        <td class="py-1.5 text-slate-500">Nama Penerima / Kuasa</td>
                        <td class="py-1.5 font-bold text-slate-800">{{ $klaim->nama_pemohon }} ({{ $klaim->hubungan_pemohon->label() }})</td>
                    </tr>
                    <tr class="border-b border-slate-200/60">
                        <td class="py-1.5 text-slate-500">NIK Penerima</td>
                        <td class="py-1.5 font-mono text-slate-800">{{ $klaim->nik_pemohon }}</td>
                    </tr>
                    <tr class="border-b border-slate-200/60">
                        <td class="py-1.5 text-slate-500">Bank & Rekening Tujuan</td>
                        <td class="py-1.5 font-bold text-slate-800">{{ $klaim->nama_bank }} — Rek. No: <span class="font-mono">{{ $klaim->nomor_rekening }}</span> a.n {{ $klaim->atas_nama_rekening }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500">Nomor Tiket Klaim</td>
                        <td class="py-1.5 font-mono text-slate-800">{{ $klaim->nomor_tiket }}</td>
                    </tr>
                </table>
            </div>

            <!-- Amount Section -->
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300">
                <div class="flex justify-between items-center">
                    <span class="text-xs uppercase font-bold text-emerald-900 tracking-wider">Jumlah Pembayaran Bersih (Netto):</span>
                    <span class="text-xl font-extrabold text-emerald-800 font-mono">
                        Rp {{ number_format((float) $klaim->nominal_diajukan, 2, ',', '.') }}
                    </span>
                </div>
                <div class="mt-2 pt-2 border-t border-emerald-200/80 text-xs">
                    <span class="text-emerald-700 font-medium">Terbilang:</span>
                    <span class="font-bold text-emerald-900 italic block mt-0.5 font-serif">
                        "{{ \App\Helpers\TerbilangHelper::make((float) $klaim->nominal_diajukan) }}"
                    </span>
                </div>
            </div>
        </div>

        <!-- 4-Tier Multi Approval Signature Grid -->
        <div class="mt-10 pt-6 border-t border-slate-200">
            <p class="text-[11px] text-slate-500 text-center mb-6 italic">
                Dokumen ini telah divalidasi dan disetujui secara bertingkat melalui Sistem Informasi Penatausahaan UPK & Kepailitan pada tanggal {{ $klaim->sp2d_tanggal?->format('d F Y') }}.
            </p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center text-xs">
                <!-- Tier 1 -->
                <div class="p-3 border border-slate-200 rounded-xl">
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">1. Verifikasi Berkas</span>
                    <div class="my-6">
                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">TERVERIFIKASI</span>
                    </div>
                    <p class="font-bold text-slate-800 text-[11px]">{{ $klaim->verifikatorUser?->name ?? 'Staf Verifikator' }}</p>
                    <span class="text-[10px] text-slate-400 block">Staf Verifikator</span>
                </div>

                <!-- Tier 2 -->
                <div class="p-3 border border-slate-200 rounded-xl">
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">2. Validasi Hak Piutang</span>
                    <div class="my-6">
                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">TERVALIDASI</span>
                    </div>
                    <p class="font-bold text-slate-800 text-[11px]">{{ $klaim->kuratorUser?->name ?? 'Kurator / Pengurus' }}</p>
                    <span class="text-[10px] text-slate-400 block">Kurator / BHP</span>
                </div>

                <!-- Tier 3 -->
                <div class="p-3 border border-slate-200 rounded-xl">
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">3. Otorisasi Pencairan</span>
                    <div class="my-6">
                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">DISETUJUI</span>
                    </div>
                    <p class="font-bold text-slate-800 text-[11px]">{{ $klaim->pimpinanUser?->name ?? 'Pimpinan Pengawas' }}</p>
                    <span class="text-[10px] text-slate-400 block">Pimpinan / Hakim Pengawas</span>
                </div>

                <!-- Tier 4 -->
                <div class="p-3 border border-slate-200 rounded-xl bg-slate-50">
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">4. Pembukuan & Kasir</span>
                    <div class="my-6">
                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">DIBAYARKAN</span>
                    </div>
                    <p class="font-bold text-slate-800 text-[11px]">{{ $klaim->bendaharaUser?->name ?? 'Bendahara UPK' }}</p>
                    <span class="text-[10px] text-slate-400 block">Bendahara / Kasir UPK</span>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
