@extends('layouts.app')

@section('title', 'Detail Perkara: ' . $perkara->nomor_register_niaga)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb -->
    <nav class="flex text-xs font-semibold text-slate-500 dark:text-slate-400 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
            <li><a href="{{ route('portal.index') }}" class="hover:text-brand-600 dark:hover:text-brand-400"><i class="fa-solid fa-house mr-1"></i> Beranda</a></li>
            <li><span class="text-slate-400">/</span></li>
            <li><a href="{{ route('portal.index') }}#katalog-perkara" class="hover:text-brand-600 dark:hover:text-brand-400">Katalog Perkara</a></li>
            <li><span class="text-slate-400">/</span></li>
            <li class="text-slate-900 dark:text-white font-bold font-mono">{{ $perkara->nomor_register_niaga }}</li>
        </ol>
    </nav>

    <!-- Header Card -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200/90 dark:border-slate-800 shadow-sm mb-8 transition-colors">
        <div class="flex flex-wrap justify-between items-start gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider bg-brand-50 dark:bg-brand-950/60 text-brand-700 dark:text-brand-300 border border-brand-200 dark:border-brand-800">
                        {{ $perkara->status->stage()?->label() ?? 'Tahap belum dikonfirmasi' }}
                    </span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">Putusan: {{ $perkara->tanggal_putusan_pailit?->format('d F Y') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    {{ $perkara->debiturPailit?->nama }}
                </h1>
                <p class="text-sm font-mono text-brand-600 dark:text-brand-400 font-bold mt-1">
                    Nomor Register Niaga: {{ $perkara->nomor_register_niaga }}
                </p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 flex items-center gap-1.5">
                    <i class="fa-solid fa-building-columns text-slate-400"></i>
                    {{ $perkara->pengadilan_niaga }}
                </p>
            </div>

            <!-- Sub Kas Summary Pill -->
            <div class="bg-slate-50 dark:bg-slate-800/80 p-4 rounded-2xl border border-slate-200 dark:border-slate-700 min-w-[260px] text-right">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Rekening Sub-Kas UPK</span>
                <span class="text-sm font-mono font-bold text-slate-800 dark:text-slate-200 block mt-0.5">{{ $perkara->subBukuKasUpk?->nomor_rekening_virtual ?? 'N/A' }}</span>
                <div class="mt-2 pt-2 border-t border-slate-200 dark:border-slate-700">
                    <span class="text-[11px] text-slate-500 dark:text-slate-400 block">Saldo Kas Boedel Tersimpan</span>
                    <span class="text-xl font-extrabold text-emerald-700 dark:text-emerald-400 font-mono block">Rp {{ number_format((float) ($perkara->subBukuKasUpk?->saldo_tersimpan ?? 0), 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        @if($perkara->status_diperbarui_pada || $perkara->catatan_status)
            <div class="mt-4 text-sm text-slate-600 dark:text-slate-300">
                @if($perkara->status_diperbarui_pada)
                    <p class="text-xs">Status diperbarui {{ $perkara->status_diperbarui_pada->format('d/m/Y') }}</p>
                @endif
                @if($perkara->catatan_status)
                    <p class="mt-1 whitespace-pre-line">{{ $perkara->catatan_status }}</p>
                @endif
            </div>
        @endif

        @if($perkara->deskripsi)
            <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-800 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                <span class="font-bold text-slate-800 dark:text-slate-200 block mb-1">Keterangan / Ringkasan Perkara:</span>
                <p>{{ $perkara->deskripsi }}</p>
            </div>
        @endif
    </div>

    <!-- 2 Column Layout: Agenda Sidang & Daftar Kreditur / Dividen -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Col 1: Agenda Sidang, Lelang, & Pengumuman -->
        <div class="space-y-6">
            <!-- Agenda Sidang Card -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm transition-colors">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2 mb-4">
                    <i class="fa-regular fa-calendar-days text-brand-600 dark:text-brand-400"></i>
                    Kalender Agenda & Lelang
                </h3>

                @if(!empty($perkara->agenda_sidang) && count($perkara->agenda_sidang) > 0)
                    <div class="space-y-3">
                        @foreach($perkara->agenda_sidang as $agenda)
                            <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80 text-xs">
                                <div class="flex justify-between items-center text-brand-700 dark:text-brand-400 font-bold mb-1">
                                    <span><i class="fa-regular fa-clock mr-1"></i> {{ $agenda['tanggal'] ?? '' }}</span>
                                    <span class="text-[10px] bg-brand-100 dark:bg-brand-950 text-brand-800 dark:text-brand-300 px-2 py-0.5 rounded border border-brand-200 dark:border-brand-800">Resmi</span>
                                </div>
                                <p class="font-semibold text-slate-800 dark:text-slate-200">{{ $agenda['agenda'] ?? '' }}</p>
                                @if(!empty($agenda['lokasi']))
                                    <p class="text-slate-500 dark:text-slate-400 text-[11px] mt-1"><i class="fa-solid fa-location-dot text-slate-400 mr-1"></i> {{ $agenda['lokasi'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">Belum ada agenda persidangan atau lelang yang dijadwalkan.</p>
                @endif
            </div>

            <!-- Pengumuman Resmi Card -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm transition-colors">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-bullhorn text-amber-500"></i>
                    Pengumuman Resmi
                </h3>
                <div class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed bg-amber-50/50 dark:bg-amber-950/30 p-4 rounded-xl border border-amber-200/50 dark:border-amber-900/50">
                    <p>{{ $perkara->pengumuman_resmi ?? 'Diumumkan dalam Berita Negara Republik Indonesia dan 2 (dua) surat kabar harian nasional sesuai ketentuan Pasal 15 UU No. 37 Tahun 2004.' }}</p>
                </div>
            </div>

            <!-- Tim Kurator / Pengurus Card -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm transition-colors">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-user-shield text-brand-600 dark:text-brand-400"></i>
                    Kurator / Pengurus
                </h3>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center font-bold text-sm">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-900 dark:text-white">{{ $perkara->kurator?->name ?? 'Kurator Negara / Balai Harta Peninggalan' }}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $perkara->kurator?->email ?? 'BHP Kementerian Hukum dan HAM' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Col 2: Modul Aset (Objek Lelang) & Daftar Kreditur -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Modul Aset (Objek Lelang) -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200 dark:border-slate-800 shadow-sm transition-colors">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-gavel text-gold-500"></i>
                            Aset (Objek Lelang)
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Daftar aset boedel pailit yang menjadi objek lelang pemberesan.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[11px] font-bold">
                        {{ count($perkara->aset_lelang ?? []) }} Objek
                    </span>
                </div>

                @if(!empty($perkara->aset_lelang) && count($perkara->aset_lelang) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($perkara->aset_lelang as $aset)
                            <div class="group rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80 overflow-hidden flex flex-col justify-between">
                                <div>
                                    <div class="aspect-video w-full overflow-hidden bg-slate-200 dark:bg-slate-950 relative">
                                        @if(!empty($aset['gambar']))
                                            <img src="{{ asset($aset['gambar']) }}" alt="{{ $aset['nama'] ?? 'Objek Lelang' }}"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 dark:text-slate-500">
                                                <i class="fa-regular fa-image text-3xl mb-1"></i>
                                                <span class="text-[10px] font-semibold">Belum ada foto objek</span>
                                            </div>
                                        @endif
                                        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100/95 dark:bg-amber-950/90 text-amber-800 dark:text-amber-300 shadow-sm">
                                            {{ $aset['status'] ?? 'Terdaftar' }}
                                        </span>
                                    </div>

                                    <div class="p-4 pb-3">
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-navy-100 dark:bg-navy-950 text-navy-800 dark:text-gold-400 border border-navy-200 dark:border-navy-800 mb-1.5">
                                            {{ $aset['kategori'] ?? 'Aset Boedel' }}
                                        </span>
                                        <h4 class="text-xs font-bold text-slate-900 dark:text-white leading-snug">
                                            {{ $aset['nama'] ?? '-' }}
                                        </h4>
                                        @if(!empty($aset['lokasi']))
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                                                <i class="fa-solid fa-location-dot text-slate-400 mr-1"></i>{{ $aset['lokasi'] }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <div class="px-4 py-3 border-t border-slate-200/70 dark:border-slate-700 flex items-center justify-between text-xs bg-white/50 dark:bg-slate-900/40">
                                    <span class="text-[11px] text-slate-500 dark:text-slate-400">Nilai Limit / Taksiran</span>
                                    <span class="font-mono font-extrabold text-emerald-700 dark:text-emerald-400">
                                        Rp {{ number_format((float) ($aset['nilai_limit'] ?? 0), 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic py-4 text-center">Belum ada data aset objek lelang yang tercatat pada perkara ini.</p>
                @endif
            </div>

            <!-- Daftar Kreditur Card -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200 dark:border-slate-800 shadow-sm transition-colors">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-6">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-users text-brand-600 dark:text-brand-400"></i>
                            Daftar Kreditur & Tagihan
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Daftar kreditur beserta tagihan yang telah diakui dalam proses kepailitan.</p>
                    </div>
                </div>

                <!-- Creditors Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="py-3 px-3">Kreditur</th>
                                <th class="py-3 px-3">Jenis</th>
                                <th class="py-3 px-3 text-right">Tagihan Diakui</th>
                                <th class="py-3 px-3 text-center">Repo Dokumen</th>
                                <th class="py-3 px-3 text-center">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($perkara->krediturs as $kreditur)
                                @php
                                    $tagihan = $kreditur->daftarTagihans->first();
                                    $dividen = $kreditur->dividenHaks->first();
                                @endphp
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                    <td class="py-3.5 px-3">
                                        <span class="font-bold text-slate-800 dark:text-slate-200 block">{{ $kreditur->nama }}</span>
                                        <span class="text-[10px] text-slate-400 dark:text-slate-500 font-mono">{{ $kreditur->masked_nik_npwp }}</span>
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                            {{ $tagihan?->jenis_kreditur->value === 'separatis' ? 'bg-purple-100 dark:bg-purple-950/80 text-purple-800 dark:text-purple-300' : ($tagihan?->jenis_kreditur->value === 'preferen' ? 'bg-amber-100 dark:bg-amber-950/80 text-amber-800 dark:text-amber-300' : 'bg-blue-100 dark:bg-blue-950/80 text-blue-800 dark:text-blue-300') }}">
                                            {{ $tagihan?->jenis_kreditur->value ?? 'Konkuren' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-3 text-right font-mono font-medium text-slate-700 dark:text-slate-300">
                                        Rp {{ number_format((float) ($tagihan?->nominal_diakui ?? 0), 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 text-center">
                                        @if(!empty($tagihan?->repo_dokumen) && str_starts_with($tagihan->repo_dokumen, 'http'))
                                            <a href="{{ $tagihan->repo_dokumen }}" target="_blank" rel="noopener noreferrer"
                                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-brand-50 dark:bg-slate-800 text-brand-700 dark:text-gold-400 hover:underline text-[10px] font-bold">
                                                <i class="fa-regular fa-file-lines"></i> Lihat Dokumen
                                            </a>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[10px] font-semibold">
                                                <i class="fa-regular fa-file-lines text-slate-400"></i>
                                                {{ $tagihan?->repo_dokumen ?? 'Berkas Tagihan' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-center">
                                        @if($dividen?->is_claimed)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300">
                                                <i class="fa-solid fa-check"></i> Dicairkan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-100 dark:bg-sky-950/80 text-sky-800 dark:text-sky-300">
                                                Diakui
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400 italic">
                                        Belum ada data kreditur yang diverifikasi dalam perkara ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-xs text-slate-500 dark:text-slate-400 flex flex-wrap gap-3 items-center justify-between">
                    <span>Butuh informasi hak dana terkait perkara ini?</span>
                    @include('portal.whatsapp-link', ['nomorPerkara' => $perkara->nomor_register_niaga])
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
