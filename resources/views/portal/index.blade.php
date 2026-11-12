@extends('layouts.app')

@section('title', 'Portal Layanan Mandiri UPK & Kepailitan - Kementerian Hukum RI')

@section('content')
<div x-data="portalInquiry()" class="relative">

    <!-- Hero Section (Clean Pengayoman Navy & Gold) -->
    <section class="relative bg-gradient-to-b from-navy-950 via-navy-900 to-navy-950 text-white pt-14 pb-24 border-b border-navy-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <!-- Badge Pengayoman -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-navy-800/80 border border-gold-500/40 text-gold-300 text-xs font-bold uppercase tracking-wider mb-5">
                <i class="fa-solid fa-scale-balanced text-gold-400"></i>
                Kementerian Hukum Republik Indonesia
            </div>

            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white max-w-4xl mx-auto leading-tight">
                Penatausahaan Uang Pihak Ketiga (UPK) & Kepailitan
            </h1>

            <p class="mt-3 text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Layanan resmi pengecekan hak dana dividen kepailitan dan transparansi kas titipan Balai Harta Peninggalan.
            </p>

            <!-- Action Buttons -->
            <div class="mt-6 flex flex-wrap justify-center items-center gap-3">
                <a href="#layanan-mandiri" class="px-6 py-3 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold text-xs shadow-md transition-all flex items-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Cek Hak Dana UPK</span>
                </a>
                <a href="#transparansi-upk" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-semibold text-xs border border-white/20 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-scale-balanced text-gold-400"></i>
                    <span>Data Transparansi UPK</span>
                </a>
            </div>

            <!-- Ringkasan Statistik Singkat (4 Cards Bersih) -->
            <div class="mt-12 grid grid-cols-2 lg:grid-cols-4 gap-4 max-w-5xl mx-auto text-left">
                <!-- Card 1 -->
                <div class="bg-navy-900/90 rounded-2xl p-4 border border-navy-800 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/30 text-gold-400 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block font-medium">Kas UPK Tersimpan</span>
                        <span class="text-base sm:text-lg font-bold text-white block mt-0.5">Rp {{ number_format($stats['total_upk_tersimpan'], 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-navy-900/90 rounded-2xl p-4 border border-navy-800 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/30 text-gold-400 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block font-medium">Perkara Terdaftar</span>
                        <span class="text-base sm:text-lg font-bold text-white block mt-0.5">{{ $stats['total_perkara'] }} Register</span>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-navy-900/90 rounded-2xl p-4 border border-navy-800 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/30 text-gold-400 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block font-medium">Hak Dividen Tersedia</span>
                        <span class="text-base sm:text-lg font-bold text-white block mt-0.5">{{ $stats['total_dividen_tersedia'] }} Alokasi</span>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="bg-navy-900/90 rounded-2xl p-4 border border-navy-800 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/30 text-gold-400 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block font-medium">Klaim Dicairkan</span>
                        <span class="text-base sm:text-lg font-bold text-white block mt-0.5">{{ $stats['total_klaim_selesai'] }} Berhasil</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan Mandiri (Cek Hak Dana & Lacak Tiket) -->
    <section id="layanan-mandiri" class="max-w-4xl mx-auto px-4 sm:px-6 -mt-12 relative z-20">
        <div class="bg-white dark:bg-navy-900 rounded-3xl shadow-lg border border-slate-200 dark:border-navy-800 overflow-hidden transition-colors">
            <!-- Tabs Bar (Biru & Emas) -->
            <div class="flex border-b border-slate-200 dark:border-navy-800 bg-slate-50 dark:bg-navy-950 p-2 gap-2">
                <button @click="activeTab = 'inquiry'" 
                        :class="activeTab === 'inquiry' ? 'bg-white dark:bg-navy-800 text-navy-900 dark:text-gold-400 shadow-sm border border-slate-200 dark:border-navy-700 font-bold' : 'text-slate-500 dark:text-slate-400 hover:text-navy-900 dark:hover:text-white font-medium'"
                        class="flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm flex items-center justify-center gap-2 transition-all">
                    <i class="fa-solid fa-magnifying-glass-dollar text-gold-500"></i>
                    <span>Cek Hak Dana UPK (NIK/NPWP)</span>
                </button>

                <button @click="activeTab = 'tracking'" 
                        :class="activeTab === 'tracking' ? 'bg-white dark:bg-navy-800 text-navy-900 dark:text-gold-400 shadow-sm border border-slate-200 dark:border-navy-700 font-bold' : 'text-slate-500 dark:text-slate-400 hover:text-navy-900 dark:hover:text-white font-medium'"
                        class="flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm flex items-center justify-center gap-2 transition-all">
                    <i class="fa-solid fa-ticket text-gold-500"></i>
                    <span>Lacak Status Tiket Klaim</span>
                </button>
            </div>

            <!-- Tab 1: Cek Alokasi Dana UPK via NIK/NPWP -->
            <div x-show="activeTab === 'inquiry'" class="p-6 sm:p-8">
                <div class="max-w-xl mx-auto text-center mb-6">
                    <h2 class="text-lg sm:text-xl font-bold text-navy-900 dark:text-white">Pemeriksaan Hak Dana Titipan UPK</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Masukkan 16 digit NIK KTP atau Nomor Pokok Wajib Pajak (NPWP).</p>
                </div>

                <form @submit.prevent="searchHakUpk()" class="max-w-xl mx-auto">
                    <div class="flex gap-2">
                        <input type="text" x-model="nikInput" required placeholder="Contoh: 3175041208850003"
                               class="flex-1 px-4 py-3 text-xs sm:text-sm rounded-xl border border-slate-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-slate-900 dark:text-white focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 font-mono transition-all">
                        <button type="submit" :disabled="isLoadingInquiry"
                                class="px-6 py-3 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold text-xs disabled:opacity-50 transition-all flex items-center gap-2 flex-shrink-0">
                            <span x-show="!isLoadingInquiry"><i class="fa-solid fa-search mr-1"></i> Periksa</span>
                            <span x-show="isLoadingInquiry"><i class="fa-solid fa-circle-notch animate-spin"></i></span>
                        </button>
                    </div>
                </form>

                <!-- Error Message -->
                <div x-show="inquiryError" x-cloak class="max-w-xl mx-auto mt-4 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 text-rose-800 dark:text-rose-300 text-xs">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i>
                    <span x-text="inquiryError"></span>
                </div>

                <!-- Result Cards -->
                <div x-show="inquiryResults.length > 0" x-cloak class="max-w-xl mx-auto mt-6 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200 dark:border-navy-800 text-xs text-slate-500">
                        <span>Ditemukan <strong class="text-navy-900 dark:text-gold-400" x-text="inquiryResults.length"></strong> Hak Dana</span>
                    </div>

                    <template x-for="item in inquiryResults" :key="item.dividen_hak_id">
                        <div class="bg-slate-50 dark:bg-navy-950 p-4 rounded-xl border border-slate-200 dark:border-navy-800 flex flex-wrap justify-between items-center gap-3">
                            <div>
                                <span class="font-bold text-navy-900 dark:text-white text-xs block" x-text="item.kreditur.nama"></span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 block" x-text="item.perkara.nomor_register_niaga + ' (' + item.perkara.debitur + ')'"></span>
                            </div>

                            <div class="text-right">
                                <span class="text-xs font-extrabold text-navy-900 dark:text-gold-400 font-mono block" x-text="formatRupiah(item.nominal_dividen)"></span>
                                <div class="mt-1.5">
                                    <template x-if="!item.is_claimed">
                                        <button @click="openClaimModal(item)" class="px-3 py-1 rounded-lg bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold text-[11px] shadow-sm transition-all">
                                            Ajukan Klaim
                                        </button>
                                    </template>
                                    <template x-if="item.is_claimed">
                                        <span class="text-[11px] text-slate-400 font-semibold">Telah Dicairkan</span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Tab 2: Lacak Status Tiket Klaim -->
            <div x-show="activeTab === 'tracking'" id="lacak-klaim" class="p-6 sm:p-8">
                <div class="max-w-xl mx-auto text-center mb-6">
                    <h2 class="text-lg sm:text-xl font-bold text-navy-900 dark:text-white">Pelacakan Status Tiket Klaim</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Masukkan Nomor Tiket Registrasi Anda (Contoh: CLM-202603-0001).</p>
                </div>

                <form @submit.prevent="trackKlaim()" class="max-w-xl mx-auto">
                    <div class="flex gap-2">
                        <input type="text" x-model="ticketInput" required placeholder="Contoh: CLM-202603-0001"
                               class="flex-1 px-4 py-3 text-xs sm:text-sm uppercase rounded-xl border border-slate-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-slate-900 dark:text-white focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 font-mono transition-all">
                        <button type="submit" :disabled="isLoadingTracker"
                                class="px-6 py-3 rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-bold text-xs border border-gold-500/40 disabled:opacity-50 transition-all flex items-center gap-2 flex-shrink-0">
                            <span x-show="!isLoadingTracker">Lacak</span>
                            <span x-show="isLoadingTracker"><i class="fa-solid fa-circle-notch animate-spin"></i></span>
                        </button>
                    </div>
                </form>

                <!-- Tracker Error -->
                <div x-show="trackerError" x-cloak class="max-w-xl mx-auto mt-4 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 text-rose-800 dark:text-rose-300 text-xs">
                    <span x-text="trackerError"></span>
                </div>

                <!-- Tracker Result Display -->
                <div x-show="trackerData" x-cloak class="max-w-xl mx-auto mt-6 bg-slate-50 dark:bg-navy-950 rounded-2xl p-5 border border-slate-200 dark:border-navy-800">
                    <div class="flex justify-between items-center pb-3 border-b border-slate-200 dark:border-navy-800">
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase font-bold">Nomor Tiket</span>
                            <p class="text-base font-bold text-navy-900 dark:text-white font-mono" x-text="trackerData?.nomor_tiket"></p>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400">Nominal</span>
                            <p class="text-base font-bold text-gold-600 dark:text-gold-400 font-mono" x-text="formatRupiah(trackerData?.nominal)"></p>
                        </div>
                    </div>

                    <!-- 4-Step Stepper -->
                    <div class="py-5">
                        <div class="grid grid-cols-4 gap-2 text-center">
                            <div>
                                <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold text-xs"
                                     :class="trackerData?.status?.step >= 1 ? 'bg-gold-500 text-navy-950' : 'bg-slate-200 dark:bg-navy-800 text-slate-400'">1</div>
                                <span class="text-[10px] font-semibold mt-1 block text-slate-700 dark:text-slate-300">Pendaftaran</span>
                            </div>
                            <div>
                                <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold text-xs"
                                     :class="trackerData?.status?.step >= 2 ? 'bg-gold-500 text-navy-950' : 'bg-slate-200 dark:bg-navy-800 text-slate-400'">2</div>
                                <span class="text-[10px] font-semibold mt-1 block text-slate-700 dark:text-slate-300">Verifikator</span>
                            </div>
                            <div>
                                <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold text-xs"
                                     :class="trackerData?.status?.step >= 3 ? 'bg-gold-500 text-navy-950' : 'bg-slate-200 dark:bg-navy-800 text-slate-400'">3</div>
                                <span class="text-[10px] font-semibold mt-1 block text-slate-700 dark:text-slate-300">Pimpinan</span>
                            </div>
                            <div>
                                <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold text-xs"
                                     :class="trackerData?.status?.step >= 4 ? 'bg-emerald-600 text-white' : 'bg-slate-200 dark:bg-navy-800 text-slate-400'">4</div>
                                <span class="text-[10px] font-semibold mt-1 block text-slate-700 dark:text-slate-300">SP2D Cair</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-white dark:bg-navy-900 border border-slate-200 dark:border-navy-800 text-xs">
                        <span class="font-bold text-navy-900 dark:text-gold-400">Status: </span>
                        <span x-text="trackerData?.status?.label"></span>
                    </div>

                    <div class="mt-3 flex justify-end">
                        <a :href="'/inquiry/cetak-tanda-terima/' + trackerData?.nomor_tiket" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-200 dark:bg-navy-800 text-slate-800 dark:text-slate-200 font-bold text-xs hover:bg-slate-300 transition-colors">
                            <i class="fa-solid fa-print"></i> Cetak Tanda Terima
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Transparansi Penatausahaan Dana Titipan UPK & Daluwarsa -->
    <section id="transparansi-upk" x-data="transparansiUpkApp()" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Section Header -->
        <div class="flex flex-wrap justify-between items-end gap-4 mb-6">
            <div>
                <span class="text-[11px] font-bold text-gold-600 dark:text-gold-400 uppercase tracking-wider block">Keterbukaan Informasi Publik</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 dark:text-white tracking-tight mt-0.5">
                    Transparansi Penatausahaan Dana Titipan UPK
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Daftar terbuka penerimaan dana titipan pihak ketiga dengan aging otomatis & batas daluwarsa 30 Tahun.
                </p>
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-400">
                <span>Total Data: <strong class="text-navy-900 dark:text-gold-400" x-text="filteredItems.length"></strong> Catatan</span>
            </div>
        </div>

        <!-- Filter & Search Toolbar (Simpel & Rapi) -->
        <div class="bg-white dark:bg-navy-900 rounded-2xl p-5 border border-slate-200 dark:border-navy-800 shadow-sm mb-6 transition-colors">
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                <!-- Search Input -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-search text-xs"></i>
                    </div>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama subjek, asal perolehan, atau dasar putusan..."
                           class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-navy-700 bg-slate-50 dark:bg-navy-950 text-slate-900 dark:text-white text-xs placeholder-slate-400 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all">
                </div>

                <!-- Aging Filter Buttons -->
                <div class="flex flex-wrap items-center gap-1 text-xs">
                    <button @click="selectedAging = 'semua'"
                            :class="selectedAging === 'semua' ? 'bg-navy-800 dark:bg-gold-500 text-white dark:text-navy-950 font-bold' : 'bg-slate-100 dark:bg-navy-950 text-slate-600 dark:text-slate-300 hover:bg-slate-200'"
                            class="px-3 py-1.5 rounded-lg transition-colors">
                        Semua
                    </button>
                    <button @click="selectedAging = '< 6 Bulan'"
                            :class="selectedAging === '< 6 Bulan' ? 'bg-emerald-600 text-white font-bold' : 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100'"
                            class="px-3 py-1.5 rounded-lg transition-colors">
                        &lt; 6 Bulan
                    </button>
                    <button @click="selectedAging = '6 - 12 Bulan'"
                            :class="selectedAging === '6 - 12 Bulan' ? 'bg-blue-600 text-white font-bold' : 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 hover:bg-blue-100'"
                            class="px-3 py-1.5 rounded-lg transition-colors">
                        6 - 12 Bulan
                    </button>
                    <button @click="selectedAging = '1 - 3 Tahun'"
                            :class="selectedAging === '1 - 3 Tahun' ? 'bg-amber-600 text-white font-bold' : 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800 hover:bg-amber-100'"
                            class="px-3 py-1.5 rounded-lg transition-colors">
                        1 - 3 Tahun
                    </button>
                    <button @click="selectedAging = '> 3 Tahun'"
                            :class="selectedAging === '> 3 Tahun' ? 'bg-rose-600 text-white font-bold' : 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800 hover:bg-rose-100'"
                            class="px-3 py-1.5 rounded-lg transition-colors">
                        &gt; 3 Tahun (Kritis)
                    </button>
                </div>
            </div>

            <!-- Transparency Table (Lega & Bersih) -->
            <div class="overflow-x-auto mt-4">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-navy-800 text-[11px] font-bold text-navy-800 dark:text-gold-400 uppercase tracking-wider">
                            <th class="py-3 px-3">No. Register / Tanggal</th>
                            <th class="py-3 px-3">Nama Subjek Hukum UPK</th>
                            <th class="py-3 px-3">Asal Perolehan</th>
                            <th class="py-3 px-3">Dasar Dokumen</th>
                            <th class="py-3 px-3 text-right">Nominal (Rp)</th>
                            <th class="py-3 px-3 text-center">Aging</th>
                            <th class="py-3 px-3 text-center">Batas Daluwarsa (30 Tahun)</th>
                            <th class="py-3 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-navy-800 text-xs">
                        <template x-for="item in filteredItems" :key="item.id">
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-navy-950/60 transition-colors">
                                <td class="py-3 px-3">
                                    <span class="font-mono font-bold text-navy-900 dark:text-white block" x-text="item.nomor_register"></span>
                                    <span class="text-[10px] text-slate-400" x-text="item.tanggal_perolehan"></span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="font-bold text-navy-900 dark:text-white block" x-text="item.nama_subjek_hukum"></span>
                                </td>
                                <td class="py-3 px-3 text-slate-600 dark:text-slate-300">
                                    <span x-text="item.asal_perolehan"></span>
                                </td>
                                <td class="py-3 px-3 max-w-xs text-slate-500 dark:text-slate-400 text-[11px]" :title="item.dasar_hukum">
                                    <span class="line-clamp-1" x-text="item.dasar_hukum"></span>
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-navy-900 dark:text-gold-400 whitespace-nowrap">
                                    <span x-text="item.nominal_format"></span>
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border block mb-0.5"
                                          :class="item.aging_badge_class"
                                          x-text="item.aging_kategori"></span>
                                    <span class="text-[10px] text-slate-400" x-text="item.aging_teks"></span>
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <span class="font-mono text-slate-700 dark:text-slate-200 block text-[11px]" x-text="item.batas_daluwarsa"></span>
                                    <span class="text-[10px] text-slate-400" x-text="item.sisa_waktu_daluwarsa"></span>
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <a href="#layanan-mandiri"
                                       class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-gold-100 hover:bg-gold-200 text-gold-900 dark:bg-gold-500/20 dark:hover:bg-gold-500/30 dark:text-gold-300 font-bold text-[11px] transition-colors">
                                        Klaim
                                    </a>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredItems.length === 0">
                            <td colspan="8" class="py-8 text-center text-slate-400 italic">
                                Tidak ada data yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Katalog Perkara Kepailitan (Simpel & Rapi) -->
    <section id="katalog-perkara" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex justify-between items-end mb-6">
            <div>
                <span class="text-[11px] font-bold text-gold-600 dark:text-gold-400 uppercase tracking-wider block">Putusan Pengadilan Niaga</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 dark:text-white tracking-tight mt-0.5">
                    Katalog Perkara Kepailitan
                </h2>
            </div>
            <a href="#layanan-mandiri" class="text-xs font-bold text-navy-800 dark:text-gold-400 hover:underline">
                Cek Hak Anda &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($perkaras as $perkara)
                <div class="bg-white dark:bg-navy-900 rounded-2xl border border-slate-200 dark:border-navy-800 p-5 shadow-sm hover:border-gold-500/50 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-navy-100 dark:bg-navy-950 text-navy-800 dark:text-gold-400 border border-navy-200 dark:border-navy-800">
                                {{ $perkara->status->value }}
                            </span>
                            <span class="text-[11px] text-slate-400">{{ $perkara->tanggal_putusan_pailit?->format('d/m/Y') }}</span>
                        </div>

                        <h3 class="font-bold text-sm text-navy-900 dark:text-white line-clamp-2">
                            {{ $perkara->debiturPailit?->nama }}
                        </h3>

                        <p class="text-[11px] font-mono text-slate-500 dark:text-slate-400 mt-1">
                            {{ $perkara->nomor_register_niaga }}
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-navy-800 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400 truncate max-w-[150px]">{{ $perkara->pengadilan_niaga }}</span>
                        <a href="{{ route('portal.perkara.show', $perkara->id) }}" class="font-bold text-navy-800 dark:text-gold-400 hover:underline">
                            Detail &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 py-8 text-center text-slate-400 italic">
                    Belum ada data perkara terdaftar.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Modal Form Pengajuan Klaim Online (Clean Design) -->
    <div x-show="isClaimModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 p-0">
            <div @click="isClaimModalOpen = false" class="fixed inset-0 bg-navy-950/70 backdrop-blur-sm transition-opacity"></div>

            <div class="inline-block bg-white dark:bg-navy-900 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-lg sm:w-full border border-slate-200 dark:border-navy-800 relative z-10">
                <!-- Modal Header Biru Kemenkumham & Emas -->
                <div class="bg-navy-900 px-6 py-4 border-b border-navy-800 flex justify-between items-center text-white">
                    <div>
                        <h3 class="text-sm font-bold text-gold-400">Formulir Pengajuan Klaim UPK</h3>
                        <p class="text-[11px] text-slate-300">Registrasi Permohonan Hak Pencairan Dana</p>
                    </div>
                    <button @click="isClaimModalOpen = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form @submit.prevent="submitClaimForm()" class="p-6 space-y-4">
                    <div class="p-3 rounded-xl bg-gold-50 dark:bg-navy-950 border border-gold-200 dark:border-navy-800 text-xs">
                        <span class="text-slate-500 dark:text-slate-400">Nominal Hak Dana: </span>
                        <strong class="font-mono text-navy-900 dark:text-gold-400 text-sm" x-text="formatRupiah(selectedDividen?.nominal_dividen)"></strong>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Pemohon (Sesuai KTP)</label>
                        <input type="text" x-model="claimForm.nama_pemohon" required
                               class="w-full text-xs rounded-xl border border-slate-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-slate-900 dark:text-white p-2.5">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Hubungan Pemohon</label>
                        <select x-model="claimForm.hubungan_pemohon" required
                                class="w-full text-xs rounded-xl border border-slate-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-slate-900 dark:text-white p-2.5">
                            <option value="diri_sendiri">Pemilik Hak Langsung</option>
                            <option value="kuasa_hukum">Kuasa Hukum / Advokat</option>
                            <option value="ahli_waris">Ahli Waris Sah</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Bank</label>
                            <input type="text" x-model="claimForm.nama_bank" placeholder="Contoh: Bank Mandiri" required
                                   class="w-full text-xs rounded-xl border border-slate-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-slate-900 dark:text-white p-2.5">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor Rekening</label>
                            <input type="text" x-model="claimForm.nomor_rekening" placeholder="Nomor rekening" required
                                   class="w-full text-xs rounded-xl border border-slate-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-slate-900 dark:text-white p-2.5 font-mono">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Pemilik Rekening</label>
                        <input type="text" x-model="claimForm.atas_nama_rekening" placeholder="Harus sesuai buku tabungan" required
                               class="w-full text-xs rounded-xl border border-slate-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-slate-900 dark:text-white p-2.5">
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-navy-800">
                        <button type="button" @click="isClaimModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-navy-700 text-xs font-bold text-slate-600 dark:text-slate-300">
                            Batal
                        </button>
                        <button type="submit" :disabled="isSubmittingClaim" class="px-5 py-2 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 text-xs font-bold disabled:opacity-50">
                            <span x-show="!isSubmittingClaim">Kirim Permohonan</span>
                            <span x-show="isSubmittingClaim"><i class="fa-solid fa-circle-notch animate-spin"></i></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Modal with Tracking Ticket -->
    <div x-show="isSuccessModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 p-0">
            <div @click="isSuccessModalOpen = false" class="fixed inset-0 bg-navy-950/70 backdrop-blur-sm"></div>

            <div class="inline-block bg-white dark:bg-navy-900 rounded-3xl p-6 text-center shadow-2xl sm:max-w-md sm:w-full border border-slate-200 dark:border-navy-800 relative z-10">
                <div class="w-12 h-12 rounded-full bg-gold-100 dark:bg-gold-500/20 text-gold-600 dark:text-gold-400 flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h3 class="text-base font-bold text-navy-900 dark:text-white">Pengajuan Berhasil Tercatat</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Gunakan nomor tiket ini untuk melacak status verifikasi permohonan.</p>

                <div class="my-4 p-3.5 rounded-xl bg-slate-50 dark:bg-navy-950 border border-slate-200 dark:border-navy-800">
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">Nomor Tiket Anda</span>
                    <span class="text-xl font-bold text-navy-900 dark:text-gold-400 font-mono block mt-0.5" x-text="newTicketNumber"></span>
                </div>

                <div class="mb-3">
                    <a :href="'/inquiry/cetak-tanda-terima/' + newTicketNumber" target="_blank"
                       class="w-full py-2.5 px-4 rounded-xl border border-gold-400/60 text-navy-900 dark:text-gold-300 font-bold text-xs hover:bg-gold-50 dark:hover:bg-navy-800 flex items-center justify-center gap-2 transition-colors">
                        <i class="fa-solid fa-print text-gold-500"></i> Cetak Tanda Terima
                    </a>
                </div>

                <div class="flex gap-2">
                    <button @click="switchToTrackingTab()" class="flex-1 py-2.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold text-xs">
                        Lacak Tiket
                    </button>
                    <button @click="isSuccessModalOpen = false" class="py-2.5 px-4 rounded-xl border border-slate-300 dark:border-navy-700 text-slate-600 dark:text-slate-300 font-bold text-xs">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
function portalInquiry() {
    return {
        activeTab: 'inquiry',
        nikInput: '',
        isLoadingInquiry: false,
        inquiryError: null,
        inquiryResults: [],

        ticketInput: '',
        isLoadingTracker: false,
        trackerError: null,
        trackerData: null,

        isClaimModalOpen: false,
        selectedDividen: null,
        isSubmittingClaim: false,
        claimForm: {
            dividen_hak_id: null,
            nama_pemohon: '',
            nik_pemohon: '',
            hubungan_pemohon: 'diri_sendiri',
            nama_bank: '',
            nomor_rekening: '',
            atas_nama_rekening: '',
        },

        isSuccessModalOpen: false,
        newTicketNumber: '',

        async searchHakUpk() {
            if (!this.nikInput) return;
            this.isLoadingInquiry = true;
            this.inquiryError = null;
            this.inquiryResults = [];

            try {
                const response = await fetch('/api/public/inquiry/search-hak', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ nik_npwp: this.nikInput })
                });

                const data = await response.json();

                if (!response.ok) {
                    this.inquiryError = data.message || 'Tidak ditemukan alokasi dana untuk identitas yang dimasukkan.';
                } else {
                    this.inquiryResults = data.data || [];
                }
            } catch (err) {
                this.inquiryError = 'Terjadi kesalahan jaringan saat memeriksa data. Silakan coba lagi.';
            } finally {
                this.isLoadingInquiry = false;
            }
        },

        async trackKlaim() {
            if (!this.ticketInput) return;
            this.isLoadingTracker = true;
            this.trackerError = null;
            this.trackerData = null;

            try {
                const response = await fetch(`/api/public/inquiry/track-klaim/${encodeURIComponent(this.ticketInput.trim())}`, {
                    headers: {
                        'Accept': 'application/json',
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    this.trackerError = data.message || 'Nomor tiket tidak ditemukan.';
                } else {
                    this.trackerData = data.data || data;
                }
            } catch (err) {
                this.trackerError = 'Gagal menghubungi server pelacak tiket.';
            } finally {
                this.isLoadingTracker = false;
            }
        },

        openClaimModal(item) {
            this.selectedDividen = item;
            this.claimForm.dividen_hak_id = item.dividen_hak_id;
            this.claimForm.nama_pemohon = item.kreditur?.nama || '';
            this.claimForm.nik_pemohon = this.nikInput;
            this.isClaimModalOpen = true;
        },

        async submitClaimForm() {
            this.isSubmittingClaim = true;

            try {
                const response = await fetch('/api/public/klaim', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(this.claimForm)
                });

                const result = await response.json();

                if (!response.ok) {
                    alert(result.message || 'Gagal mengirimkan pengajuan klaim.');
                } else {
                    this.newTicketNumber = result.nomor_tiket;
                    this.isClaimModalOpen = false;
                    this.isSuccessModalOpen = true;
                    this.searchHakUpk();
                }
            } catch (err) {
                alert('Terjadi kesalahan sistem saat mengirimkan data klaim.');
            } finally {
                this.isSubmittingClaim = false;
            }
        },

        switchToTrackingTab() {
            this.isSuccessModalOpen = false;
            this.activeTab = 'tracking';
            this.ticketInput = this.newTicketNumber;
            this.trackKlaim();
            document.getElementById('layanan-mandiri')?.scrollIntoView({ behavior: 'smooth' });
        },

        formatRupiah(amount) {
            if (amount === undefined || amount === null) return 'Rp 0';
            return 'Rp ' + Number(amount).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
        }
    }
}

function transparansiUpkApp() {
    return {
        searchQuery: '',
        selectedAging: 'semua',
        items: @js($danaTitipans->map(fn($d) => [
            'id' => $d->id,
            'nomor_register' => $d->nomor_register,
            'nama_subjek_hukum' => $d->nama_subjek_hukum_masked,
            'asal_perolehan' => $d->asal_perolehan,
            'nominal' => (float) $d->nominal,
            'nominal_format' => 'Rp ' . number_format((float) $d->nominal, 2, ',', '.'),
            'tanggal_perolehan' => $d->tanggal_perolehan?->format('d/m/Y'),
            'dasar_hukum' => $d->dasar_hukum,
            'batas_daluwarsa' => $d->batas_daluwarsa?->format('d/m/Y'),
            'aging_teks' => $d->aging_teks,
            'aging_kategori' => $d->aging_kategori,
            'aging_badge_class' => $d->aging_badge_class,
            'sisa_waktu_daluwarsa' => $d->sisa_waktu_daluwarsa,
            'status' => $d->status,
        ])),
        get filteredItems() {
            return this.items.filter(item => {
                const query = this.searchQuery.toLowerCase().trim();
                const matchSearch = !query || 
                    item.nama_subjek_hukum.toLowerCase().includes(query) ||
                    item.asal_perolehan.toLowerCase().includes(query) ||
                    item.nomor_register.toLowerCase().includes(query) ||
                    item.dasar_hukum.toLowerCase().includes(query);

                const matchAging = this.selectedAging === 'semua' || item.aging_kategori === this.selectedAging;

                return matchSearch && matchAging;
            });
        }
    };
}
</script>
@endsection
