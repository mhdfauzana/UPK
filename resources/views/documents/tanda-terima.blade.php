<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tanda Terima Klaim - {{ $klaim->nomor_tiket }}</title>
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
    <div class="max-w-2xl mx-auto bg-white p-8 sm:p-10 border border-slate-300 dark:border-slate-800 shadow-lg rounded-2xl print:shadow-none print:border-none print:p-0">

        <!-- Print Action Toolbar -->
        <div class="no-print flex justify-between items-center pb-4 mb-6 border-b border-slate-200">
            <a href="{{ route('portal.index') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Portal
            </a>
            <button onclick="window.print()" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 flex items-center gap-1.5 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Tanda Terima
            </button>
        </div>

        <!-- Official Header -->
        <div class="text-center pb-4 border-b border-slate-300">
            <h1 class="text-sm font-extrabold uppercase text-slate-800 tracking-wider">
                SISTEM INFORMASI PENATAUSAHAAN UPK & KEPAILITAN
            </h1>
            <h2 class="text-base font-bold text-slate-900 mt-1">SURAT TANDA TERIMA PENDAFTARAN KLAIM ONLINE</h2>
            <p class="text-[11px] text-slate-500">Bukti Registrasi Permohonan Hak Pencairan Dana Kas Titipan Pihak Ketiga</p>
        </div>

        <!-- Ticket Box -->
        <div class="my-6 p-4 rounded-xl bg-slate-50 border-2 border-dashed border-slate-300 text-center">
            <span class="text-xs text-slate-500 uppercase tracking-wider block font-semibold">Nomor Tiket Pelacakan</span>
            <span class="text-2xl font-black font-mono text-slate-900 block mt-0.5 tracking-wider">{{ $klaim->nomor_tiket }}</span>
            <span class="text-[10px] text-slate-400 block mt-1">Gunakan nomor ini untuk memantau status secara berkala di portal publik.</span>
        </div>

        <!-- Claim Summary Table -->
        <div class="text-xs space-y-3 mb-6">
            <table class="w-full text-left">
                <tr class="border-b border-slate-100">
                    <td class="py-2 text-slate-500 w-40">Waktu Pendaftaran</td>
                    <td class="py-2 font-semibold text-slate-800">{{ $klaim->created_at?->format('d F Y H:i:s') }} WIB</td>
                </tr>
                <tr class="border-b border-slate-100">
                    <td class="py-2 text-slate-500">Nama Pemohon</td>
                    <td class="py-2 font-bold text-slate-800">{{ $klaim->nama_pemohon }}</td>
                </tr>
                <tr class="border-b border-slate-100">
                    <td class="py-2 text-slate-500">Kapasitas / Hubungan</td>
                    <td class="py-2 text-slate-800">{{ $klaim->hubungan_pemohon->label() }}</td>
                </tr>
                <tr class="border-b border-slate-100">
                    <td class="py-2 text-slate-500">Perkara Kepailitan</td>
                    <td class="py-2 text-slate-800 font-semibold">{{ $klaim->perkara?->nomor_register_niaga }}</td>
                </tr>
                <tr class="border-b border-slate-100">
                    <td class="py-2 text-slate-500">Debitur Pailit</td>
                    <td class="py-2 text-slate-800">{{ $klaim->perkara?->debiturPailit?->nama }}</td>
                </tr>
                <tr class="border-b border-slate-100">
                    <td class="py-2 text-slate-500">Kreditur Terdaftar</td>
                    <td class="py-2 font-bold text-slate-800">{{ $klaim->kreditur?->nama }}</td>
                </tr>
                <tr class="border-b border-slate-100">
                    <td class="py-2 text-slate-500">Rekening Tujuan</td>
                    <td class="py-2 text-slate-800 font-mono">{{ $klaim->nama_bank }} rek. {{ $klaim->masked_nomor_rekening }} a.n {{ $klaim->atas_nama_rekening }}</td>
                </tr>
                <tr>
                    <td class="py-2 text-slate-500">Nominal Hak Dana</td>
                    <td class="py-2 font-extrabold text-brand-700 font-mono text-sm">
                        Rp {{ number_format((float) $klaim->nominal_diajukan, 2, ',', '.') }}
                    </td>
                </tr>
            </table>
        </div>

        <!-- Instructions -->
        <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-[11px] text-amber-900 leading-relaxed mb-6">
            <span class="font-bold block mb-1">Catatan Penting Pemohon:</span>
            <ul class="list-disc list-inside space-y-0.5 text-amber-800">
                <li>Permohonan Anda saat ini dalam proses verifikasi kelengkapan berkas fisik & digital (Tier 1).</li>
                <li>Simpan bukti tanda terima ini sebagai dokumen klaim yang sah.</li>
                <li>Apabila diperlukan klarifikasi fisik dokumen asli, verifikator akan menghubungi kontak pemohon.</li>
            </ul>
        </div>

        <!-- Footer -->
        <div class="pt-4 border-t border-slate-200 text-center text-[10px] text-slate-400">
            Dicetak otomatis oleh Sistem Informasi UPK & Kepailitan pada {{ date('d/m/Y H:i') }}.
        </div>

    </div>
</body>
</html>
