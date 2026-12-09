@extends('layouts.admin')

@section('title', 'Admin Workspace - Dashboard Operasional & Buku Kas UPK')

@section('content')
<div class="space-y-6">

    <!-- Top Admin Header -->
    <div x-show="adminTab === 'ringkasan'" class="flex flex-wrap justify-between items-center gap-4 mb-2">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-[#0d1b38] dark:bg-gold-500 text-white dark:text-navy-950 uppercase tracking-wider">Internal Admin Workspace</span>
                <span class="text-xs text-slate-500 dark:text-slate-400">BHP Medan &bull; E-Office Pengayoman</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 dark:text-white tracking-tight">Dashboard Operasional & Buku Kas UPK</h1>
        </div>
    </div>

    <!-- Executive KPI Grid -->
    <div x-show="adminTab === 'ringkasan'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
        <!-- KPI 1 -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/90 dark:border-slate-800 shadow-sm flex items-center gap-4 transition-colors">
            <div class="w-12 h-12 rounded-xl bg-brand-50 dark:bg-brand-950/60 text-brand-700 dark:text-brand-300 flex items-center justify-center text-xl">
                <i class="fa-solid fa-vault"></i>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 block">Total Saldo Kas UPK</span>
                <span class="text-xl font-extrabold text-slate-900 dark:text-white font-mono">Rp {{ number_format($kpi['total_saldo_upk'], 0, ',', '.') }}</span>
                <span class="text-[11px] text-emerald-600 dark:text-emerald-400 font-medium block mt-0.5"><i class="fa-solid fa-lock"></i> Tersimpan di Sub-Buku Kas</span>
            </div>
        </div>

        <!-- KPI 4 -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/90 dark:border-slate-800 shadow-sm flex items-center gap-4 transition-colors">
            <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 flex items-center justify-center text-xl">
                <i class="fa-solid fa-gavel"></i>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 block">Perkara Aktif</span>
                <span class="text-xl font-extrabold text-slate-900 dark:text-white font-mono">{{ $kpi['total_perkara_aktif'] }} Kasus</span>
                <span class="text-[11px] text-purple-600 dark:text-purple-400 font-medium block mt-0.5">Pengadilan Niaga</span>
            </div>
        </div>
    </div>

    <!-- Workspace Main Container -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden mb-8 transition-colors">

        <!-- ========================================== -->
        <!-- TAB 0: BERANDA (RINGKASAN EKSEKUTIF)       -->
        <!-- ========================================== -->
        <div x-show="adminTab === 'ringkasan'" class="p-6 space-y-6">
            <div class="bg-gradient-to-r from-navy-900 via-navy-850 to-navy-800 rounded-2xl p-6 text-white border border-navy-700/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <span class="text-xs font-bold text-gold-400 uppercase tracking-wider block mb-1">E-Office Balai Harta Peninggalan Medan</span>
                    <h2 class="text-xl font-extrabold text-white">Selamat Datang di Sistem Informasi UPK & Kepailitan</h2>
                    <p class="text-xs text-slate-300 mt-1 max-w-2xl">
                        Penatausahaan terpadu pengelolaan dana Uang Pihak Ketiga (UPK), buku kas per register perkara, dan pemantauan aging daluwarsa 30 tahun.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button @click="adminTab = 'dana_titipan'" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/20 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-scale-balanced text-gold-400"></i>
                        <span>Dana Titipan UPK</span>
                    </button>
                </div>
            </div>

            <section aria-labelledby="saldo-layanan-upk-title" class="rounded-2xl border border-slate-200 dark:border-slate-800">
                <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <div>
                        <h2 id="saldo-layanan-upk-title" class="font-bold text-navy-900 dark:text-white">Saldo Dana Titipan per Jenis UPK</h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Berdasarkan register dana yang belum dicairkan.</p>
                    </div>
                    <button type="button" @click="adminTab = 'dana_titipan'" class="text-xs font-semibold text-brand-700 hover:underline dark:text-gold-400">Lihat register dana</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-xs text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th scope="col" class="px-4 py-2 text-left">Jenis layanan</th>
                                <th scope="col" class="px-4 py-2 text-right">Register</th>
                                <th scope="col" class="px-4 py-2 text-right">Saldo tercatat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($layananUpk as $layanan)
                                <tr>
                                    <th scope="row" class="px-4 py-2 text-left font-medium">{{ $layanan['jenis']->label() }}</th>
                                    <td class="px-4 py-2 text-right tabular-nums text-slate-600 dark:text-slate-300">{{ $layanan['jumlah'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-2 text-right font-semibold tabular-nums">Rp {{ number_format($layanan['saldo'], 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t border-slate-200 bg-slate-50 font-bold dark:border-slate-700 dark:bg-slate-800">
                            <tr>
                                <th scope="row" class="px-4 py-2.5 text-left">Total dana titipan</th>
                                <td class="px-4 py-2.5 text-right tabular-nums">{{ $layananUpk->sum('jumlah') }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right tabular-nums">Rp {{ number_format($layananUpk->sum('saldo'), 2, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <div>
                <!-- Dana Titipan UPK Terbaru -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-bold text-navy-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-vault text-emerald-600"></i>
                            Pencatatan Terakhir Dana Titipan UPK
                        </h3>
                        <button @click="adminTab = 'dana_titipan'" class="text-xs text-gold-600 dark:text-gold-400 font-bold hover:underline">
                            Lihat Semua &rarr;
                        </button>
                    </div>
                    <div class="space-y-3">
                        @forelse($danaTitipanList->take(3) as $dt)
                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800 flex justify-between items-center">
                                <div>
                                    <span class="text-[10px] font-mono font-bold text-emerald-700 dark:text-emerald-400 block">{{ $dt->nomor_register }}</span>
                                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200 block truncate max-w-[200px]">{{ $dt->nama_subjek_hukum }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $dt->asal_perolehan }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-mono font-extrabold text-slate-900 dark:text-white block">Rp {{ number_format((float) $dt->nominal, 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono block">Daluwarsa: {{ $dt->batas_daluwarsa?->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic py-4 text-center">Belum ada pencatatan dana titipan UPK.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 2: PENATAUSAHAAN BUKU KAS UPK          -->
        <!-- ========================================== -->
        <div x-show="adminTab === 'buku_kas'" class="p-6 space-y-8">
            <!-- Sub-Kas Cards -->
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-4">Sub-Buku Kas UPK per Register Perkara</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($subKasList as $subKas)
                        <div class="bg-slate-50 dark:bg-slate-800/60 rounded-2xl p-5 border border-slate-200 dark:border-slate-700">
                            <div class="flex justify-between items-start gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-brand-100 dark:bg-brand-950 text-brand-800 dark:text-brand-300 font-mono">
                                    {{ $subKas->nomor_rekening_virtual }}
                                </span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $subKas->status->value === 'aktif' ? 'bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300' : 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300' }}">
                                    {{ $subKas->status->label() }}
                                </span>
                            </div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-sm mt-3 leading-snug">{{ $subKas->perkara?->debiturPailit?->nama }}</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-mono">{{ $subKas->perkara?->nomor_register_niaga }}</p>

                            <div class="mt-4 pt-3 border-t border-slate-200/80 dark:border-slate-700">
                                <span class="text-[10px] text-slate-400 uppercase font-bold block">Saldo Kas Boedel</span>
                                <span class="text-lg font-extrabold text-emerald-700 dark:text-emerald-400 font-mono">Rp {{ number_format((float) $subKas->saldo_tersimpan, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Cash Mutations Table -->
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-brand-600 dark:text-brand-400"></i>
                    Mutasi Kas UPK Terbaru (Buku Kasir)
                </h3>
                <div class="overflow-x-auto bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="py-3 px-3">Tanggal / User</th>
                                <th class="py-3 px-3">Sub-Kas Perkara</th>
                                <th class="py-3 px-3">Jenis Mutasi</th>
                                <th class="py-3 px-3 text-right">Nominal</th>
                                <th class="py-3 px-3 text-right">Saldo Sesudah</th>
                                <th class="py-3 px-3">Keterangan / Voucher</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($mutasiTerbaru as $mutasi)
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                    <td class="py-3.5 px-3">
                                        <span class="font-bold text-slate-800 dark:text-slate-200 block">{{ $mutasi->created_at?->format('d M Y H:i') }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $mutasi->recordedByUser?->name ?? 'Sistem' }}</span>
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <span class="font-mono text-slate-800 dark:text-slate-200 font-semibold">{{ $mutasi->subBukuKasUpk?->nomor_rekening_virtual }}</span>
                                        <span class="text-[10px] text-slate-500 dark:text-slate-400 block truncate max-w-[200px]">{{ $mutasi->subBukuKasUpk?->perkara?->debiturPailit?->nama }}</span>
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase
                                            {{ $mutasi->jenis_mutasi->value === 'KREDIT' ? 'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300' : 'bg-rose-100 dark:bg-rose-950/80 text-rose-800 dark:text-rose-300' }}">
                                            {{ $mutasi->jenis_mutasi->value === 'KREDIT' ? 'Kredit (Masuk)' : 'Debet (Keluar)' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-3 text-right font-mono font-bold
                                        {{ $mutasi->jenis_mutasi->value === 'KREDIT' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-700 dark:text-rose-400' }}">
                                        {{ $mutasi->jenis_mutasi->value === 'KREDIT' ? '+' : '-' }} Rp {{ number_format((float) $mutasi->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 text-right font-mono font-semibold text-slate-900 dark:text-white">
                                        Rp {{ number_format((float) $mutasi->saldo_setelahnya, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <span class="text-slate-800 dark:text-slate-200 block">{{ $mutasi->keterangan }}</span>
                                        @if($mutasi->referensi_voucher)
                                            <span class="text-[10px] font-mono text-brand-700 dark:text-brand-300 bg-brand-50 dark:bg-brand-950 px-1.5 py-0.5 rounded border border-brand-200 dark:border-brand-800">Ref: {{ $mutasi->referensi_voucher }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400 italic">Belum ada catatan mutasi kas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 3: AGING ANALYSIS (DANA KEDALUWARSA)   -->
        <!-- ========================================== -->
        <div x-show="adminTab === 'aging'" class="p-6 space-y-6">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Analisis Penuaan Saldo Hak UPK (Aging Analysis)</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Pengingat otomatis untuk dana hasil pemberesan yang belum diambil oleh kreditur guna mencegah kedaluwarsa hak perdata.</p>
            </div>

            <!-- Aging Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Bucket 1: < 6 Bulan -->
                <div class="p-5 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900/60">
                    <div class="flex justify-between items-center text-emerald-800 dark:text-emerald-300 mb-2">
                        <span class="text-xs font-bold uppercase">&lt; 6 Bulan</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-200 dark:bg-emerald-900">Normal</span>
                    </div>
                    <p class="text-2xl font-black text-emerald-900 dark:text-emerald-200 font-mono">{{ $agingData['kategori']['dibawah_6_bulan']['count'] }} <span class="text-xs font-medium text-emerald-700 dark:text-emerald-400">Kreditur</span></p>
                    <p class="text-xs text-emerald-800 dark:text-emerald-300 font-mono font-bold mt-1">Rp {{ number_format($agingData['kategori']['dibawah_6_bulan']['nominal'], 0, ',', '.') }}</p>
                </div>

                <!-- Bucket 2: 6 - 12 Bulan -->
                <div class="p-5 rounded-2xl bg-amber-50/70 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-900/60">
                    <div class="flex justify-between items-center text-amber-800 dark:text-amber-300 mb-2">
                        <span class="text-xs font-bold uppercase">6 - 12 Bulan</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-200 dark:bg-amber-900">Perhatian</span>
                    </div>
                    <p class="text-2xl font-black text-amber-900 dark:text-amber-200 font-mono">{{ $agingData['kategori']['bulan_6_sampai_12']['count'] }} <span class="text-xs font-medium text-amber-700 dark:text-amber-400">Kreditur</span></p>
                    <p class="text-xs text-amber-800 dark:text-amber-300 font-mono font-bold mt-1">Rp {{ number_format($agingData['kategori']['bulan_6_sampai_12']['nominal'], 0, ',', '.') }}</p>
                </div>

                <!-- Bucket 3: 1 - 3 Tahun -->
                <div class="p-5 rounded-2xl bg-orange-50/70 dark:bg-orange-950/40 border border-orange-200 dark:border-orange-900/60">
                    <div class="flex justify-between items-center text-orange-800 dark:text-orange-300 mb-2">
                        <span class="text-xs font-bold uppercase">1 - 3 Tahun</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-orange-200 dark:bg-orange-900">Peringatan</span>
                    </div>
                    <p class="text-2xl font-black text-orange-900 dark:text-orange-200 font-mono">{{ $agingData['kategori']['tahun_1_sampai_3']['count'] }} <span class="text-xs font-medium text-orange-700 dark:text-orange-400">Kreditur</span></p>
                    <p class="text-xs text-orange-800 dark:text-orange-300 font-mono font-bold mt-1">Rp {{ number_format($agingData['kategori']['tahun_1_sampai_3']['nominal'], 0, ',', '.') }}</p>
                </div>

                <!-- Bucket 4: > 3 Tahun -->
                <div class="p-5 rounded-2xl bg-rose-50/70 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60">
                    <div class="flex justify-between items-center text-rose-800 dark:text-rose-300 mb-2">
                        <span class="text-xs font-bold uppercase">&gt; 3 Tahun</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-200 dark:bg-rose-900">Mendekati Kedaluwarsa</span>
                    </div>
                    <p class="text-2xl font-black text-rose-900 dark:text-rose-200 font-mono">{{ $agingData['kategori']['diatas_3_tahun']['count'] }} <span class="text-xs font-medium text-rose-700 dark:text-rose-400">Kreditur</span></p>
                    <p class="text-xs text-rose-800 dark:text-rose-300 font-mono font-bold mt-1">Rp {{ number_format($agingData['kategori']['diatas_3_tahun']['nominal'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                <i class="fa-solid fa-circle-info text-brand-600 dark:text-brand-400 mr-1.5"></i>
                Berdasarkan ketentuan hukum kepailitan dan KUHPerdata, hak tagih atas dana titipan yang tidak diambil setelah lewat masa tertentu dapat diproses untuk rekonsiliasi akhir ke kas negara atau penetapan lebih lanjut oleh Hakim Pengawas.
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 4: MASTER PERKARA KEPAILITAN           -->
        <!-- ========================================== -->
        <section x-show="adminTab === 'perkara'" x-cloak
                 x-data="{
                     searchPerkara: '',
                     tahapPerkara: '',
                     cocok(perkara) {
                         return perkara.dataset.search.includes(this.searchPerkara.trim().toLowerCase())
                             && (!this.tahapPerkara || this.tahapPerkara === perkara.dataset.stage);
                     }
                 }"
                 aria-labelledby="daftar-perkara-title" class="p-4 sm:p-6 lg:p-8">
            @php
                $canEditPerkara = auth()->user()?->hasRole(\App\Enums\UserRole::Admin);
            @endphp
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 id="daftar-perkara-title" class="text-xl font-extrabold text-slate-900 dark:text-white sm:text-2xl">Daftar Perkara Kepailitan</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $perkaras->count() }} perkara terdaftar</p>
                </div>
                @if($canEditPerkara)
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}" class="rounded-lg bg-gold-500 px-3 py-2 text-sm font-semibold text-navy-950 hover:bg-gold-400">Masuk untuk mengubah status</a>
                @endif
            </div>

            @if(session('status'))
                <p role="status" class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">{{ session('status') }}</p>
            @endif
            @if($errors->any())
                <ul role="alert" class="mt-4 list-disc rounded-xl bg-rose-50 py-3 pl-8 pr-4 text-sm text-rose-800 dark:bg-rose-950/40 dark:text-rose-300">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @if($perkaras->isNotEmpty())
                <div class="mb-5 mt-6 grid gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(12rem,16rem)]">
                    <label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                        Cari perkara
                        <span class="relative mt-1.5 block">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                            <input type="search" x-model="searchPerkara" placeholder="Nama debitur atau nomor register"
                                   class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-9 pr-3 text-sm font-normal dark:border-slate-700 dark:bg-slate-950">
                        </span>
                    </label>
                    <label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                        Tahap perkara
                        <select x-model="tahapPerkara" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm font-normal dark:border-slate-700 dark:bg-slate-950">
                            <option value="">Semua tahap</option>
                            @foreach(\App\Enums\PerkaraStatus::stages() as $stage)
                                <option value="{{ $stage->value }}">{{ $stage->label() }}</option>
                            @endforeach
                            @if($perkaras->contains(fn ($perkara) => $perkara->status->stage() === null))
                                <option value="belum_dikonfirmasi">Belum dikonfirmasi</option>
                            @endif
                        </select>
                    </label>
                </div>
            @endif

            <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        <tr>
                            <th scope="col" class="px-3 py-2.5">Perkara</th>
                            <th scope="col" class="px-3 py-2.5">Kurator</th>
                            <th scope="col" class="px-3 py-2.5">Tahap</th>
                            <th scope="col" class="whitespace-nowrap px-3 py-2.5 text-right">Saldo Kas Boedel</th>
                            <th scope="col" class="px-3 py-2.5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($perkaras as $perk)
                            @php
                                $stage = $perk->status->stage();
                                $stageClasses = match ($stage) {
                                    \App\Enums\PerkaraStatus::Pengurusan => 'bg-blue-50 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300',
                                    \App\Enums\PerkaraStatus::Pemberesan => 'bg-amber-50 text-amber-900 dark:bg-amber-950/60 dark:text-amber-300',
                                    \App\Enums\PerkaraStatus::Pengakhiran => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
                                    default => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
                                };
                                $searchText = mb_strtolower($perk->nomor_register_niaga.' '.$perk->debiturPailit?->nama);
                            @endphp
                            <tr data-search="{{ $searchText }}" data-stage="{{ $stage?->value ?? 'belum_dikonfirmasi' }}"
                                x-show="cocok($el)" x-data tabindex="0" aria-haspopup="dialog"
                                @click="if (!$event.target.closest('button, a, dialog, form, input, select, textarea')) $refs.detailPerkara.showModal()"
                                @keydown.enter.self.prevent="$refs.detailPerkara.showModal()"
                                @keydown.space.self.prevent="$refs.detailPerkara.showModal()"
                                class="cursor-pointer hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-amber-500 dark:hover:bg-slate-800/50">
                                <th scope="row" class="px-3 py-2.5 text-left">
                                    <span class="block font-bold text-slate-900 dark:text-white">{{ $perk->debiturPailit?->nama }}</span>
                                    <span class="block break-words text-xs font-normal text-slate-600 dark:text-slate-300">{{ $perk->nomor_register_niaga }}</span>
                                    <span class="block text-xs font-normal text-slate-500 dark:text-slate-400">{{ $perk->pengadilan_niaga }}</span>
                                    @include('dashboard.perkara-detail-modal', ['perkara' => $perk, 'stage' => $stage])
                                </th>
                                <td class="px-3 py-2.5 text-xs text-slate-700 dark:text-slate-300">{{ $perk->kurator?->name ?? 'BHP / Kurator' }}</td>
                                <td class="px-3 py-2.5">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $stageClasses }}">{{ $stage?->label() ?? 'Belum dikonfirmasi' }}</span>
                                    @if($stage === null)
                                        <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">Data lama: Inkracht</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-2.5 text-right">
                                    <span class="block font-semibold tabular-nums text-emerald-700 dark:text-emerald-300">Rp {{ number_format((float) ($perk->subBukuKasUpk?->saldo_tersimpan ?? 0), 0, ',', '.') }}</span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $perk->krediturs_count }} kreditur · {{ count($perk->aset_lelang ?? []) }} objek lelang</span>
                                </td>
                                <td class="px-3 py-2.5">
                                    <div class="flex items-center gap-1.5">
                                        @if($canEditPerkara)
                                            @include('dashboard.perkara-status-form', ['perkara' => $perk])
                                        @endif
                                        <button type="button" @click="openAsetLelangModal({{ $perk->id }}, @js($perk->nomor_register_niaga))"
                                                title="Tambah aset lelang" aria-label="Tambah aset lelang"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-xs hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">
                                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-6 text-center text-sm text-slate-500 dark:text-slate-400">Belum ada perkara terdaftar.</td>
                            </tr>
                        @endforelse
                        @if($perkaras->isNotEmpty())
                            <tr x-cloak x-show="!Array.from($el.parentElement.querySelectorAll('tr[data-stage]')).some(perkara => cocok(perkara))">
                                <td colspan="5" role="status" class="px-3 py-6 text-center text-sm text-slate-500 dark:text-slate-400">Tidak ada perkara yang cocok dengan pencarian atau tahap yang dipilih.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 5: AUDIT TRAIL LOG                     -->
        <!-- ========================================== -->
        <div x-show="adminTab === 'audit'" class="p-6">
            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                <i class="fa-solid fa-shield-halved text-brand-600 dark:text-brand-400"></i>
                Rekam Jejak Audit Sistem (Audit Trail)
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs font-mono">
                    <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="py-3 px-3">Waktu</th>
                            <th class="py-3 px-3">Aktor (User)</th>
                            <th class="py-3 px-3">Aksi (Action)</th>
                            <th class="py-3 px-3">Entitas</th>
                            <th class="py-3 px-3">Nilai Perubahan (Snapshot)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-[11px]">
                        @foreach($auditLogs as $log)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="py-3 px-3 text-slate-500 dark:text-slate-400">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td class="py-3 px-3 font-sans font-bold text-slate-800 dark:text-slate-200">{{ $log->user?->name ?? 'Sistem / Anonim' }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded font-bold bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200">{{ $log->action }}</span>
                                </td>
                                <td class="py-3 px-3 text-slate-500 dark:text-slate-400">{{ class_basename($log->auditable_type ?? '') }} #{{ $log->auditable_id }}</td>
                                <td class="py-3 px-3 max-w-xs truncate text-slate-600 dark:text-slate-400">
                                    {{ json_encode($log->new_values) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- TAB 6: PENCATATAN DANA TITIPAN UPK (TRANSPARANSI)        -->
        <!-- ======================================================== -->
        <div x-show="adminTab === 'dana_titipan'" class="p-6">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Dana Titipan UPK (Transparansi) - Pencatatan Terbuka</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Penatausahaan dana kas titipan pihak ketiga, hasil lelang eksekusi boedel, dan sisa dividen pailit (Aging Otomatis & Daluwarsa 30 Tahun).</p>
                </div>
                <button @click="openDanaTitipanModal()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Tambah Catatan UPK</span>
                </button>
            </div>

            <div class="overflow-x-auto overflow-y-auto max-h-[480px] rounded-xl border border-slate-100 dark:border-slate-800">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 z-10 bg-slate-50 dark:bg-slate-950">
                        <tr class="border-b border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-3">No. Register / Tanggal</th>
                            <th class="py-3 px-3">Nama Subjek Hukum UPK</th>
                            <th class="py-3 px-3">Asal Perolehan</th>
                            <th class="py-3 px-3">Dasar Hukum / Dokumen</th>
                            <th class="py-3 px-3 text-right">Nominal (Rp)</th>
                            <th class="py-3 px-3 text-center">Aging (Otomatis)</th>
                            <th class="py-3 px-3 text-center">Batas Daluwarsa</th>
                            <th class="py-3 px-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                        @forelse($danaTitipanList as $dt)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="py-3 px-3">
                                    <span class="font-mono font-bold text-slate-900 dark:text-white block">{{ $dt->nomor_register }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $dt->tanggal_perolehan?->format('d/m/Y') }}</span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="font-bold text-slate-900 dark:text-white block">{{ $dt->nama_subjek_hukum }}</span>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-amber-100 dark:bg-amber-500/15 text-amber-900 dark:text-amber-300 text-[10px] font-bold">
                                        {{ $dt->jenis_upk->label() }}
                                    </span>
                                    @if($dt->perkara)
                                        <span class="text-[10px] text-brand-600 dark:text-brand-400 font-mono block mt-0.5">{{ $dt->perkara->nomor_register_niaga }}</span>
                                    @else
                                        <span class="text-[10px] text-slate-400 block mt-0.5">Penitipan Non-Perkara / Langsung</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-slate-700 dark:text-slate-300">
                                    <span class="text-xs">{{ $dt->asal_perolehan }}</span>
                                </td>
                                <td class="py-3 px-3 max-w-xs truncate text-slate-600 dark:text-slate-400 text-[11px]" title="{{ $dt->dasar_hukum }}">
                                    {{ $dt->dasar_hukum }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-emerald-700 dark:text-emerald-400">
                                    Rp {{ number_format((float) $dt->nominal, 2, ',', '.') }}
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $dt->aging_badge_class }} block mb-0.5">
                                        {{ $dt->aging_kategori }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">{{ $dt->aging_teks }}</span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="font-mono text-slate-800 dark:text-slate-200 block text-[11px]">{{ $dt->batas_daluwarsa?->format('d/m/Y') }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $dt->sisa_waktu_daluwarsa }}</span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 uppercase">
                                        {{ $dt->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-400 italic">
                                    Belum ada data pencatatan dana titipan UPK.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Form: Catat Dana Titipan UPK (Transparansi) -->
    <div x-show="isDanaTitipanModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 p-0">
            <div @click="isDanaTitipanModalOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
            <div class="inline-block bg-white dark:bg-slate-900 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-xl sm:w-full border border-slate-200 dark:border-slate-800 relative z-10">
                <div class="bg-gradient-to-r from-emerald-900 to-emerald-700 px-6 py-4 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-sm font-bold">Pencatatan Baru Dana Titipan UPK</h3>
                        <p class="text-[11px] text-emerald-200">Asas Transparansi Publik, Aging Otomatis & Daluwarsa 30 Tahun</p>
                    </div>
                    <button @click="isDanaTitipanModalOpen = false" class="text-emerald-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form @submit.prevent="submitDanaTitipanForm()" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Nama Subjek Hukum UPK <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" x-model="danaTitipanForm.nama_subjek_hukum" required placeholder="Contoh: PT Semesta Sentosa Pailit / Budi Santoso"
                                   class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Jenis Layanan UPK <span class="text-rose-500">*</span>
                            </label>
                            <select x-model="danaTitipanForm.jenis_upk" required
                                    class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                                @foreach (\App\Enums\JenisUpk::cases() as $jenisUpk)
                                    <option value="{{ $jenisUpk->value }}">{{ $jenisUpk->label() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Asal Perolehan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" x-model="danaTitipanForm.asal_perolehan" required placeholder="Contoh: Hasil Lelang Boedel / Rekening Koran"
                                   class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Nominal Titipan (Rp) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" step="0.01" x-model="danaTitipanForm.nominal" required placeholder="Contoh: 150000000"
                                   class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5 font-mono">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Tanggal Perolehan <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" x-model="danaTitipanForm.tanggal_perolehan" @change="updateBatasDaluwarsa()" required
                                   class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Batas Daluwarsa (30 Tahun) <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" x-model="danaTitipanForm.batas_daluwarsa" required
                                   class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-white p-2.5">
                            <span class="text-[10px] text-slate-400 mt-0.5 block">Default +30 Tahun (Pasal 1967 KUHPerdata)</span>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Dasar Hukum / Dokumen Legalitas <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" x-model="danaTitipanForm.dasar_hukum" required placeholder="Contoh: Putusan PN Niaga No. 77/Pdt.Sus-Pailit/2026 jo. Risalah Lelang No. 04"
                                   class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Perkara Kepailitan Terkait (Opsional)
                            </label>
                            <select x-model="danaTitipanForm.perkara_id" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                                <option value="">Non-Perkara / Penitipan BHP Langsung</option>
                                @foreach($perkaras as $p)
                                    <option value="{{ $p->id }}">{{ $p->nomor_register_niaga }} - {{ $p->debiturPailit?->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Keterangan Tambahan
                            </label>
                            <textarea x-model="danaTitipanForm.keterangan" rows="2" placeholder="Catatan mengenai peruntukan dana titipan..."
                                      class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="isDanaTitipanModalOpen = false"
                                class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-500/20 transition-all">
                            Simpan & Publikasikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Form: Setor Dana Boedel Pailit Manual -->
    <div x-show="isMutasiModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 p-0">
            <div @click="isMutasiModalOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
            <div class="inline-block bg-white dark:bg-slate-900 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-lg sm:w-full border border-slate-200 dark:border-slate-800 relative z-10">
                <div class="bg-gradient-to-r from-brand-900 to-brand-700 px-6 py-4 text-white flex justify-between items-center">
                    <h3 class="text-sm font-bold">Penyetoran Dana Boedel Pailit (Kas Titipan UPK)</h3>
                    <button @click="isMutasiModalOpen = false" class="text-brand-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form @submit.prevent="submitMutasiForm()" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Sub-Buku Kas UPK Perkara</label>
                        <select x-model="mutasiForm.sub_buku_kas_upk_id" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                            <option value="">Pilih Sub-Kas Perkara...</option>
                            @foreach($subKasList as $sk)
                                <option value="{{ $sk->id }}">{{ $sk->nomor_rekening_virtual }} - {{ $sk->perkara?->debiturPailit?->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nominal Penerimaan (Rupiah)</label>
                        <input type="number" step="0.01" x-model="mutasiForm.nominal" required placeholder="Contoh: 150000000" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Keterangan Sumber Dana</label>
                        <input type="text" x-model="mutasiForm.keterangan" required placeholder="Contoh: Hasil Lelang Aset Pabrik via KPKNL" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor Referensi / Risalah Lelang</label>
                        <input type="text" x-model="mutasiForm.referensi_voucher" placeholder="Nomor Risalah Lelang KPKNL / Bukti Setor Bank" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5 font-mono">
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="isMutasiModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-300">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold">Simpan Mutasi Kas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Form: Tambah Aset (Objek Lelang) Perkara -->
    <div x-show="isAsetLelangModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 p-0">
            <div @click="isAsetLelangModalOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
            <div class="inline-block bg-white dark:bg-slate-900 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-lg sm:w-full border border-slate-200 dark:border-slate-800 relative z-10">
                <div class="bg-[#0d1b38] px-6 py-4 text-white flex justify-between items-center border-b border-amber-400/30">
                    <div>
                        <h3 class="text-sm font-bold">Tambah Aset (Objek Lelang)</h3>
                        <p class="text-[11px] text-amber-300 font-mono" x-text="asetLelangForm.nomor_register"></p>
                    </div>
                    <button type="button" @click="isAsetLelangModalOpen = false" class="text-slate-300 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form @submit.prevent="submitAsetLelangForm()" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Objek Lelang <span class="text-rose-500">*</span></label>
                        <input type="text" x-model="asetLelangForm.nama" required placeholder="Contoh: Tanah & Bangunan Gudang (SHGB No. 12)"
                               class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kategori Aset <span class="text-rose-500">*</span></label>
                            <select x-model="asetLelangForm.kategori" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                                <option value="Tanah & Bangunan">Tanah &amp; Bangunan</option>
                                <option value="Mesin & Inventaris">Mesin &amp; Inventaris</option>
                                <option value="Kendaraan Operasional">Kendaraan Operasional</option>
                                <option value="Aset Lainnya">Aset Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nilai Limit / Taksiran (Rp) <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.01" min="0" x-model="asetLelangForm.nilai_limit" required placeholder="500000000"
                                   class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5 font-mono">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Status Lelang <span class="text-rose-500">*</span></label>
                            <select x-model="asetLelangForm.status" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                                <option value="Terdaftar Boedel">Terdaftar Boedel</option>
                                <option value="Siap Lelang KPKNL">Siap Lelang KPKNL</option>
                                <option value="Dalam Proses Lelang">Dalam Proses Lelang</option>
                                <option value="Terjual Lelang KPKNL">Terjual Lelang KPKNL</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Ilustrasi / Foto Objek</label>
                            <select x-model="asetLelangForm.gambar" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                                <option value="/images/aset-lelang/pabrik-baja.svg">Tanah &amp; Bangunan Pabrik</option>
                                <option value="/images/aset-lelang/gudang-logistik.svg">Gudang Logistik</option>
                                <option value="/images/aset-lelang/mesin-cnc.svg">Mesin &amp; Inventaris</option>
                                <option value="/images/aset-lelang/truk-kontainer.svg">Kendaraan / Truk</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Unggah Foto Custom (Opsional)</label>
                        <input type="file" accept="image/*" @change="asetLelangFile = $event.target.files[0]"
                               class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300 p-2">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Lokasi Objek</label>
                        <input type="text" x-model="asetLelangForm.lokasi" placeholder="Alamat atau lokasi penyimpanan aset"
                               class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white p-2.5">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="isAsetLelangModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-300">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#ffbf00] hover:bg-[#eab308] text-navy-950 text-xs font-bold">Simpan Objek Lelang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
function backOfficeApp() {
    return {
        adminTab: @js(request()->query('tab') === 'perkara' ? 'perkara' : 'ringkasan'),
        isSidebarOpen: false,
        isDark: document.documentElement.classList.contains('dark'),
        isAsetLelangModalOpen: false,
        asetLelangFile: null,
        asetLelangForm: {
            perkara_id: null,
            nomor_register: '',
            nama: '',
            kategori: 'Tanah & Bangunan',
            nilai_limit: '',
            lokasi: '',
            status: 'Siap Lelang KPKNL',
            gambar: '/images/aset-lelang/pabrik-baja.svg',
        },
        openAsetLelangModal(perkaraId, nomorRegister) {
            this.asetLelangFile = null;
            this.asetLelangForm = {
                perkara_id: perkaraId,
                nomor_register: nomorRegister,
                nama: '',
                kategori: 'Tanah & Bangunan',
                nilai_limit: '',
                lokasi: '',
                status: 'Siap Lelang KPKNL',
                gambar: '/images/aset-lelang/pabrik-baja.svg',
            };
            this.isAsetLelangModalOpen = true;
        },
        async submitAsetLelangForm() {
            const formData = new FormData();
            formData.append('nama', this.asetLelangForm.nama);
            formData.append('kategori', this.asetLelangForm.kategori);
            formData.append('nilai_limit', this.asetLelangForm.nilai_limit);
            formData.append('lokasi', this.asetLelangForm.lokasi || '');
            formData.append('status', this.asetLelangForm.status);
            formData.append('gambar', this.asetLelangForm.gambar || '');
            if (this.asetLelangFile) {
                formData.append('gambar_file', this.asetLelangFile);
            }

            try {
                const response = await fetch(`/api/v1/perkara/${this.asetLelangForm.perkara_id}/aset-lelang`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                const data = await response.json();
                if (!response.ok) {
                    alert(data.message || 'Gagal menambahkan objek lelang.');
                } else {
                    alert('Objek lelang berhasil ditambahkan dan ditampilkan di halaman detail perkara.');
                    window.location.reload();
                }
            } catch (err) {
                alert('Terjadi kesalahan jaringan.');
            }
        },

        toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
                this.isDark = false;
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
                this.isDark = true;
            }
        },

        // Dana Titipan UPK Modal & Form
        isDanaTitipanModalOpen: false,
        danaTitipanForm: {
            jenis_upk: 'harta_lainnya',
            nama_subjek_hukum: '',
            asal_perolehan: '',
            nominal: '',
            tanggal_perolehan: new Date().toISOString().split('T')[0],
            dasar_hukum: '',
            batas_daluwarsa: '',
            perkara_id: '',
            keterangan: '',
        },

        openDanaTitipanModal() {
            const today = new Date();
            const dateStr = today.toISOString().split('T')[0];
            const daluwarsaYear = today.getFullYear() + 30;
            const daluwarsaDate = new Date(today);
            daluwarsaDate.setFullYear(daluwarsaYear);

            this.danaTitipanForm = {
                jenis_upk: 'harta_lainnya',
                nama_subjek_hukum: '',
                asal_perolehan: '',
                nominal: '',
                tanggal_perolehan: dateStr,
                dasar_hukum: '',
                batas_daluwarsa: daluwarsaDate.toISOString().split('T')[0],
                perkara_id: '',
                keterangan: '',
            };
            this.isDanaTitipanModalOpen = true;
        },

        updateBatasDaluwarsa() {
            if (this.danaTitipanForm.tanggal_perolehan) {
                const d = new Date(this.danaTitipanForm.tanggal_perolehan);
                d.setFullYear(d.getFullYear() + 30);
                this.danaTitipanForm.batas_daluwarsa = d.toISOString().split('T')[0];
            }
        },

        async submitDanaTitipanForm() {
            try {
                const response = await fetch('/api/v1/dana-titipan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(this.danaTitipanForm)
                });

                const data = await response.json();
                if (!response.ok) {
                    alert(data.message || 'Gagal menyimpan data dana titipan UPK.');
                } else {
                    alert('Data Dana Titipan UPK berhasil dicatat dan dipublikasikan ke Landing Page.');
                    window.location.reload();
                }
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat menyimpan.');
            }
        },

        // Mutasi Form
        isMutasiModalOpen: false,
        mutasiForm: {
            sub_buku_kas_upk_id: '',
            jenis_mutasi: 'KREDIT',
            nominal: '',
            keterangan: '',
            referensi_voucher: '',
        },

        openMutasiModal() {
            this.isMutasiModalOpen = true;
        },

        async submitMutasiForm() {
            try {
                const response = await fetch('/api/v1/buku-kas/mutasi', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(this.mutasiForm)
                });

                const data = await response.json();
                if (!response.ok) {
                    alert(data.message || 'Gagal menyimpan mutasi kas.');
                } else {
                    alert('Mutasi kas berhasil dibukukan.');
                    window.location.reload();
                }
            } catch (err) {
                alert('Terjadi kesalahan koneksi.');
            }
        },

        formatRupiah(amount) {
            if (amount === undefined || amount === null) return 'Rp 0';
            return 'Rp ' + Number(amount).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
        }
    }
}
</script>
@endsection
