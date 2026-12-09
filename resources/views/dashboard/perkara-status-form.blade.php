<div x-data>
    <button type="button" @click="$refs.dialogStatus.showModal()" title="Ubah status" aria-label="Ubah status"
            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gold-500 text-xs text-navy-950 hover:bg-gold-400">
        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
    </button>

    <dialog x-ref="dialogStatus" @close="$refs.formStatus.reset()"
            aria-labelledby="dialog-status-title-{{ $perkara->id }}"
            class="m-auto max-h-[calc(100%_-_2rem)] w-[calc(100%_-_2rem)] max-w-lg overflow-y-auto rounded-2xl bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/60 dark:bg-slate-900 dark:text-white">
        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700 sm:px-6">
            <h3 id="dialog-status-title-{{ $perkara->id }}" class="text-lg font-bold">Ubah status perkara</h3>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $perkara->debiturPailit?->nama }}</p>
            <p class="mt-1 break-words font-mono text-xs text-slate-500 dark:text-slate-400">{{ $perkara->nomor_register_niaga }}</p>
        </div>
        <form x-ref="formStatus" action="{{ route('admin.perkara.status', $perkara) }}" method="POST" class="space-y-4 px-5 py-5 sm:px-6">
            @csrf
            @method('PATCH')
            <label class="block text-sm font-semibold">
                Tahap perkara
                <select name="status" required autofocus
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white p-2.5 dark:border-slate-700 dark:bg-slate-950">
                    <option value="">Pilih tahap</option>
                    @foreach(\App\Enums\PerkaraStatus::stages() as $stage)
                        <option value="{{ $stage->value }}" @selected($perkara->status->stage() === $stage)>{{ $stage->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-semibold">
                Catatan publik <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span>
                <textarea name="catatan_status" rows="3" maxlength="1000"
                          class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white p-2.5 font-normal dark:border-slate-700 dark:bg-slate-950">{{ $perkara->catatan_status }}</textarea>
            </label>
            <p class="text-xs text-slate-500 dark:text-slate-400">Tahap dan catatan akan tampil di portal publik setelah disimpan.</p>
            <div class="flex flex-wrap justify-end gap-2 pt-1">
                <button type="button" @click="$refs.dialogStatus.close()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold dark:border-slate-700">Batal</button>
                <button class="rounded-lg bg-gold-500 px-4 py-2 text-sm font-bold text-navy-950 hover:bg-gold-400">Simpan status</button>
            </div>
        </form>
    </dialog>
</div>
