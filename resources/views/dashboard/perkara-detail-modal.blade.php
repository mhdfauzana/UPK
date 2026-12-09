<dialog x-ref="detailPerkara" aria-labelledby="detail-perkara-title-{{ $perkara->id }}"
        class="m-auto max-h-[calc(100%_-_2rem)] w-[calc(100%_-_2rem)] max-w-2xl cursor-auto overflow-y-auto rounded-2xl bg-white p-0 text-left font-normal text-slate-900 shadow-2xl backdrop:bg-slate-950/60 dark:bg-slate-900 dark:text-white">
    <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-5 py-4 dark:border-slate-700 sm:px-6">
        <div class="min-w-0">
            <h3 id="detail-perkara-title-{{ $perkara->id }}" class="text-lg font-bold">{{ $perkara->debiturPailit?->nama }}</h3>
            <p class="mt-1 break-words text-sm text-slate-600 dark:text-slate-300">{{ $perkara->nomor_register_niaga }}</p>
        </div>
        <button type="button" autofocus @click="$refs.detailPerkara.close()" aria-label="Tutup detail perkara"
                class="rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    <div class="space-y-5 px-5 py-5 sm:px-6">
        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">Tahap perkara</dt>
                <dd class="mt-1 font-semibold">{{ $stage?->label() ?? 'Belum dikonfirmasi' }}</dd>
                @if($perkara->status_diperbarui_pada)
                    <dd class="mt-1 text-xs text-slate-500 dark:text-slate-400">Diperbarui {{ $perkara->status_diperbarui_pada->format('d/m/Y') }}</dd>
                @endif
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">Pengadilan niaga</dt>
                <dd class="mt-1">{{ $perkara->pengadilan_niaga }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">Kurator</dt>
                <dd class="mt-1">{{ $perkara->kurator?->name ?? 'BHP / Kurator' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">Tanggal putusan</dt>
                <dd class="mt-1">{{ $perkara->tanggal_putusan_pailit?->format('d/m/Y') ?? 'Belum tercatat' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">Saldo Kas Boedel</dt>
                <dd class="mt-1 font-semibold tabular-nums text-emerald-700 dark:text-emerald-300">Rp {{ number_format((float) ($perkara->subBukuKasUpk?->saldo_tersimpan ?? 0), 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">Kreditur dan aset</dt>
                <dd class="mt-1">{{ $perkara->krediturs_count }} kreditur · {{ count($perkara->aset_lelang ?? []) }} objek lelang</dd>
            </div>
        </dl>

        @if($perkara->catatan_status || $perkara->deskripsi || $perkara->pengumuman_resmi)
            <dl class="space-y-3 border-t border-slate-200 pt-4 text-sm dark:border-slate-700">
                @foreach(['Catatan publik' => $perkara->catatan_status, 'Ringkasan perkara' => $perkara->deskripsi, 'Pengumuman resmi' => $perkara->pengumuman_resmi] as $label => $content)
                    @if($content)
                        <div>
                            <dt class="font-semibold">{{ $label }}</dt>
                            <dd class="mt-1 whitespace-pre-line text-slate-600 dark:text-slate-300">{{ $content }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>
        @endif
    </div>
</dialog>
