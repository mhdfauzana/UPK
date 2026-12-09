@extends('layouts.app')

@section('title', 'Sistem Informasi Penatausahaan Uang Pihak Ketiga dan Kepailitan')

@section('content')
<div x-data="{ ranahLayanan: 'upk' }" class="relative">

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
                <span x-show="ranahLayanan === 'upk'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Dana titipan pihak ketiga yang dikelola Balai Harta Peninggalan. Pilih jenis layanan untuk melihat datanya.</span>
                <span x-show="ranahLayanan === 'kepailitan'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Pengurusan dan pemberesan harta pailit oleh Balai Harta Peninggalan selaku kurator.</span>
            </p>

            <!-- Pilihan Ranah Layanan: UPK / Kepailitan -->
            <div class="mt-6 inline-flex p-1 rounded-2xl bg-white/10 border border-white/20" role="tablist">
                <button type="button" role="tab" @click="ranahLayanan = 'upk'" :aria-selected="ranahLayanan === 'upk'"
                        :class="ranahLayanan === 'upk' ? 'bg-gold-500 text-navy-950 font-bold shadow-md scale-[1.02]' : 'text-white hover:bg-white/10 font-semibold'"
                        class="px-5 sm:px-6 py-3 rounded-xl text-xs transition-all duration-300 ease-out flex items-center gap-2">
                    <i class="fa-solid fa-vault"></i>
                    <span>Uang Pihak Ketiga</span>
                </button>
                <button type="button" role="tab" @click="ranahLayanan = 'kepailitan'" :aria-selected="ranahLayanan === 'kepailitan'"
                        :class="ranahLayanan === 'kepailitan' ? 'bg-gold-500 text-navy-950 font-bold shadow-md scale-[1.02]' : 'text-white hover:bg-white/10 font-semibold'"
                        class="px-5 sm:px-6 py-3 rounded-xl text-xs transition-all duration-300 ease-out flex items-center gap-2">
                    <i class="fa-solid fa-scale-balanced"></i>
                    <span>Kepailitan</span>
                </button>
            </div>

            <!-- Kartu Layanan UPK (2 Kolom: Total Kas & Pilihan Kategori UPK) -->
            @php
                $layananMap = $layananUpk->mapWithKeys(fn (array $item): array => [
                    $item['jenis']->value => [
                        'value' => $item['jenis']->value,
                        'label' => $item['jenis']->label(),
                        'deskripsi' => $item['jenis']->deskripsi(),
                        'icon' => $item['jenis']->icon(),
                        'saldo_format' => 'Rp ' . number_format($item['saldo'], 0, ',', '.'),
                        'jumlah' => $item['jumlah'],
                    ],
                ]);
                $totalKasUpk = $layananUpk->sum('saldo');
                $totalCatatanUpk = $layananUpk->sum('jumlah');
            @endphp
            <div x-show="ranahLayanan === 'upk'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-data="{
                     selectedJenis: '{{ $layananUpk->first()['jenis']->value ?? 'afwezigheid' }}',
                     items: @js($layananMap)
                 }"
                 class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto text-left">

                <!-- Kolom 1: Total Kas -->
                <button type="button"
                        @click="$dispatch('filter-jenis-upk', { jenis: 'semua' }); document.getElementById('transparansi-upk').scrollIntoView({ behavior: 'smooth' })"
                        class="group bg-navy-900/90 hover:bg-navy-800 rounded-2xl p-5 border border-navy-800 hover:border-gold-500/50 shadow-sm flex items-start gap-4 text-left transition-all">
                    <div class="w-11 h-11 rounded-xl bg-gold-500/10 border border-gold-500/30 text-gold-400 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="text-xs text-white font-bold block">Total Kas</span>
                        <span class="text-xl sm:text-2xl font-extrabold text-gold-400 block mt-1 break-words">
                            Rp {{ number_format($totalKasUpk, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-slate-400 block mt-1">
                            Akumulasi seluruh dana titipan UPK yang tersimpan
                        </span>
                        <span class="text-[11px] text-slate-400 group-hover:text-gold-300 block mt-2.5 transition-colors font-medium">
                            {{ $totalCatatanUpk }} catatan &middot; Lihat semua data <i class="fa-solid fa-arrow-down text-[10px]"></i>
                        </span>
                    </div>
                </button>

                <!-- Kolom 2: Pilihan Kategori (Afwezigheid, Harta Tak Terurus, dll) -->
                <div class="bg-navy-900/90 rounded-2xl p-5 border border-navy-800 hover:border-gold-500/50 shadow-sm flex items-start gap-4 text-left transition-all">
                    <div class="w-11 h-11 rounded-xl bg-gold-500/10 border border-gold-500/30 text-gold-400 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid" :class="items[selectedJenis]?.icon || 'fa-folder-open'"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <label for="pilih-jenis-upk" class="sr-only">Pilih Jenis Layanan UPK</label>
                            <select id="pilih-jenis-upk" x-model="selectedJenis"
                                    @change="$dispatch('filter-jenis-upk', { jenis: selectedJenis })"
                                    class="w-full bg-navy-950/80 text-white text-xs font-bold rounded-lg border border-navy-700 focus:border-gold-500 focus:ring-1 focus:ring-gold-500 px-2.5 py-1.5 cursor-pointer">
                                @foreach ($layananUpk as $layanan)
                                    <option value="{{ $layanan['jenis']->value }}" class="bg-navy-900 text-white">
                                        {{ $layanan['jenis']->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <span class="text-xl sm:text-2xl font-extrabold text-gold-400 block mt-2 break-words"
                              x-text="items[selectedJenis]?.saldo_format || 'Rp 0'"></span>
                        <span class="text-xs text-slate-400 block mt-1"
                              x-text="items[selectedJenis]?.deskripsi || ''"></span>
                        <button type="button"
                                @click="$dispatch('filter-jenis-upk', { jenis: selectedJenis }); document.getElementById('transparansi-upk').scrollIntoView({ behavior: 'smooth' })"
                                class="text-[11px] text-gold-300 hover:text-gold-200 inline-flex items-center gap-1 mt-2.5 font-semibold transition-colors">
                            <span x-text="(items[selectedJenis]?.jumlah ?? 0) + ' catatan · Lihat data'"></span>
                            <i class="fa-solid fa-arrow-down text-[10px]"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kartu Layanan Kepailitan -->
            <div x-show="ranahLayanan === 'kepailitan'" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="mt-10 grid grid-cols-2 lg:grid-cols-3 gap-4 max-w-5xl mx-auto text-left">
                <!-- Card 1 -->
                <div class="bg-navy-900/90 rounded-2xl p-4 border border-navy-800 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/30 text-gold-400 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block font-medium">Kas Boedel Pailit</span>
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

            </div>

            <!-- Aksi Kepailitan -->
            <div x-show="ranahLayanan === 'kepailitan'" x-cloak
                 x-transition:enter="transition ease-out duration-300 delay-75"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="mt-6 flex flex-wrap justify-center items-center gap-3">
                <a href="#layanan-mandiri" class="px-6 py-3 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold text-xs shadow-md transition-all flex items-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Tanya Informasi Dividen</span>
                </a>
                <a href="#katalog-perkara" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-semibold text-xs border border-white/20 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-folder-open text-gold-400"></i>
                    <span>Katalog Perkara</span>
                </a>
            </div>
        </div>
    </section>

    <section id="layanan-mandiri" class="max-w-4xl mx-auto px-4 sm:px-6 -mt-12 relative z-20">
        <div class="bg-white dark:bg-navy-900 rounded-3xl shadow-lg border border-slate-200 dark:border-navy-800 p-6 sm:p-8 text-center">
            <h2 class="text-lg sm:text-xl font-bold text-navy-900 dark:text-white">Informasi Hak Dana UPK</h2>
            <p class="mt-2 mb-4 text-sm text-slate-600 dark:text-slate-300">
                Hubungi petugas untuk menanyakan hak dana, informasi perkara, atau tindak lanjut atas permohonan yang pernah diajukan.
            </p>
            @include('portal.whatsapp-link')
        </div>
    </section>

    <!-- Transparansi Penatausahaan Dana Titipan UPK & Daluwarsa -->
    <section id="transparansi-upk" x-show="ranahLayanan === 'upk'"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-3"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-data="transparansiUpkApp()" @filter-jenis-upk.window="selectedJenis = $event.detail.jenis" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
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

            <!-- Transparency Table (Scrollable & Sticky Header) -->
            <div class="overflow-x-auto overflow-y-auto max-h-[480px] mt-4 rounded-xl border border-slate-100 dark:border-navy-800">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 z-10 bg-slate-50 dark:bg-navy-950 shadow-sm">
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
                            <tr @click="openDetail(item)" class="cursor-pointer hover:bg-gold-50/50 dark:hover:bg-navy-950/80 transition-colors">
                                <td class="py-3 px-3">
                                    <span class="font-mono font-bold text-navy-900 dark:text-white block" x-text="item.nomor_register"></span>
                                    <span class="text-[10px] text-slate-400" x-text="item.tanggal_perolehan"></span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="font-bold text-navy-900 dark:text-white block" x-text="item.nama_subjek_hukum"></span>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-gold-100 dark:bg-gold-500/15 text-gold-900 dark:text-gold-300 text-[10px] font-bold" x-text="item.jenis_upk_label"></span>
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
                                    <a x-show="item.whatsapp_url" :href="item.whatsapp_url" @click.stop
                                       target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-gold-100 hover:bg-gold-200 text-gold-900 dark:bg-gold-500/20 dark:hover:bg-gold-500/30 dark:text-gold-300 font-bold text-[11px] transition-colors">
                                        Tanya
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

        <!-- Modal Detail Data UPK (Saat Row Diklik) -->
        <div x-show="isDetailModalOpen" x-cloak @keydown.escape.window="closeDetail()"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 py-6">
                <div @click="closeDetail()" class="fixed inset-0 bg-navy-950/75 backdrop-blur-sm"></div>

                <div x-show="isDetailModalOpen"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     class="relative z-10 w-full max-w-xl bg-white dark:bg-navy-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-200 dark:border-navy-700 text-left">

                    <!-- Modal Header -->
                    <div class="bg-navy-900 px-6 py-4 text-white flex justify-between items-center border-b border-gold-500/30">
                        <div>
                            <span class="text-[10px] font-bold text-gold-400 uppercase tracking-wider block">Detail Data Transparansi UPK</span>
                            <h3 class="text-sm font-bold font-mono mt-0.5" x-text="selectedItem?.nomor_register"></h3>
                        </div>
                        <button type="button" @click="closeDetail()" class="text-slate-300 hover:text-white p-1" aria-label="Tutup">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="p-6 space-y-4 text-xs" x-if="selectedItem">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100 dark:border-navy-800">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Nama Subjek Hukum UPK</span>
                                <p class="text-base font-extrabold text-navy-900 dark:text-white mt-0.5" x-text="selectedItem.nama_subjek_hukum"></p>
                                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-md bg-gold-100 dark:bg-gold-500/15 text-gold-900 dark:text-gold-300 text-[10px] font-bold"
                                      x-text="selectedItem.jenis_upk_label"></span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Nominal Dana</span>
                                <p class="text-lg font-extrabold font-mono text-navy-900 dark:text-gold-400 mt-0.5" x-text="selectedItem.nominal_format"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-slate-50 dark:bg-navy-950 p-3.5 rounded-xl border border-slate-200/80 dark:border-navy-800">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Asal Perolehan</span>
                                <p class="font-semibold text-navy-900 dark:text-slate-200 mt-1" x-text="selectedItem.asal_perolehan"></p>
                            </div>

                            <div class="bg-slate-50 dark:bg-navy-950 p-3.5 rounded-xl border border-slate-200/80 dark:border-navy-800">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Status Penatausahaan</span>
                                <p class="font-bold uppercase text-navy-900 dark:text-gold-400 mt-1" x-text="selectedItem.status"></p>
                            </div>

                            <div class="bg-slate-50 dark:bg-navy-950 p-3.5 rounded-xl border border-slate-200/80 dark:border-navy-800">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Tanggal Perolehan & Aging</span>
                                <p class="font-mono font-bold text-navy-900 dark:text-white mt-1" x-text="selectedItem.tanggal_perolehan"></p>
                                <div class="mt-1.5 flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border"
                                          :class="selectedItem.aging_badge_class"
                                          x-text="selectedItem.aging_kategori"></span>
                                    <span class="text-[11px] text-slate-500 dark:text-slate-400" x-text="selectedItem.aging_teks"></span>
                                </div>
                            </div>

                            <div class="bg-slate-50 dark:bg-navy-950 p-3.5 rounded-xl border border-slate-200/80 dark:border-navy-800">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Batas Daluwarsa (30 Tahun)</span>
                                <p class="font-mono font-bold text-navy-900 dark:text-white mt-1" x-text="selectedItem.batas_daluwarsa"></p>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-1" x-text="selectedItem.sisa_waktu_daluwarsa"></span>
                            </div>
                        </div>

                        <div class="bg-slate-50 dark:bg-navy-950 p-3.5 rounded-xl border border-slate-200/80 dark:border-navy-800">
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Dasar Hukum / Dokumen</span>
                            <p class="text-slate-700 dark:text-slate-300 mt-1 leading-relaxed" x-text="selectedItem.dasar_hukum"></p>
                        </div>

                        <template x-if="selectedItem.perkara_nomor || selectedItem.keterangan">
                            <div class="bg-slate-50 dark:bg-navy-950 p-3.5 rounded-xl border border-slate-200/80 dark:border-navy-800 space-y-2">
                                <template x-if="selectedItem.perkara_nomor">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Perkara Kepailitan Terkait</span>
                                        <p class="font-semibold text-navy-900 dark:text-gold-400 mt-0.5" x-text="selectedItem.perkara_nomor + (selectedItem.perkara_debitur ? ' (' + selectedItem.perkara_debitur + ')' : '')"></p>
                                    </div>
                                </template>
                                <template x-if="selectedItem.keterangan">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Keterangan Tambahan</span>
                                        <p class="text-slate-600 dark:text-slate-300 mt-0.5" x-text="selectedItem.keterangan"></p>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Modal Footer -->
                        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-navy-800">
                            <button type="button" @click="closeDetail()"
                                    class="px-4 py-2 rounded-xl border border-slate-300 dark:border-navy-700 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-navy-800 transition-colors">
                                Tutup
                            </button>
                            <a x-show="selectedItem?.whatsapp_url" :href="selectedItem?.whatsapp_url"
                               target="_blank" rel="noopener noreferrer"
                               class="px-5 py-2 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 text-xs font-bold shadow-sm transition-colors">
                                Tanya Informasi Dana
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Perkara Kepailitan (Simpel & Rapi) -->
    <section id="katalog-perkara" x-show="ranahLayanan === 'kepailitan'" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-3"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex justify-between items-end mb-6">
            <div>
                <span class="text-[11px] font-bold text-gold-600 dark:text-gold-400 uppercase tracking-wider block">Putusan Pengadilan Niaga</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 dark:text-white tracking-tight mt-0.5">
                    Katalog Perkara Kepailitan
                </h2>
            </div>
            <a href="#layanan-mandiri" class="text-xs font-bold text-navy-800 dark:text-gold-400 hover:underline">
                Tanya Informasi &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($perkaras as $perkara)
                <div class="bg-white dark:bg-navy-900 rounded-2xl border border-slate-200 dark:border-navy-800 p-5 shadow-sm hover:border-gold-500/50 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-navy-100 dark:bg-navy-950 text-navy-800 dark:text-gold-400 border border-navy-200 dark:border-navy-800">
                                {{ $perkara->status->stage()?->label() ?? 'Tahap belum dikonfirmasi' }}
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

</div>
@endsection

@section('scripts')
@php
    $whatsappNumber = trim((string) config('services.whatsapp.number'));
    $whatsappBaseUrl = preg_match('/\A[1-9][0-9]{7,14}\z/', $whatsappNumber)
        ? "https://wa.me/{$whatsappNumber}?text="
        : null;

    $whatsappUrlFor = function (\App\Models\DanaTitipanUpk $danaTitipan) use ($whatsappBaseUrl): ?string {
        if ($whatsappBaseUrl === null) {
            return null;
        }

        $message = "Halo, saya ingin menanyakan informasi dana titipan UPK dengan nomor register {$danaTitipan->nomor_register}, jenis layanan {$danaTitipan->jenis_upk->label()}.";
        $nomorPerkara = $danaTitipan->perkara?->nomor_register_niaga;

        if ($nomorPerkara) {
            $message .= " Nomor perkara {$nomorPerkara}.";
        }

        return $whatsappBaseUrl.rawurlencode($message.' Mohon informasinya. Terima kasih.');
    };
@endphp
<script>
function transparansiUpkApp() {
    return {
        searchQuery: '',
        selectedAging: 'semua',
        selectedJenis: 'semua',
        isDetailModalOpen: false,
        selectedItem: null,
        openDetail(item) {
            this.selectedItem = item;
            this.isDetailModalOpen = true;
        },
        closeDetail() {
            this.isDetailModalOpen = false;
        },
        items: @js($danaTitipans->map(fn($d) => [
            'id' => $d->id,
            'nomor_register' => $d->nomor_register,
            'whatsapp_url' => $whatsappUrlFor($d),
            'jenis_upk' => $d->jenis_upk->value,
            'jenis_upk_label' => $d->jenis_upk->label(),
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
            'keterangan' => $d->keterangan,
            'perkara_nomor' => $d->perkara?->nomor_register_niaga,
            'perkara_debitur' => $d->perkara?->debiturPailit?->nama,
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

                const matchJenis = this.selectedJenis === 'semua' || item.jenis_upk === this.selectedJenis;

                return matchSearch && matchAging && matchJenis;
            });
        }
    };
}
</script>
@endsection
