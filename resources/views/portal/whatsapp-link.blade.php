@php
    $whatsappNumber = trim((string) config('services.whatsapp.number'));
    $whatsappMessage = isset($nomorPerkara)
        ? "Halo, saya ingin menanyakan informasi dana titipan UPK terkait perkara {$nomorPerkara}. Terima kasih."
        : 'Halo, saya ingin menanyakan informasi dana titipan UPK. Terima kasih.';
@endphp

@if (preg_match('/\A[1-9][0-9]{7,14}\z/', $whatsappNumber))
    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode($whatsappMessage) }}"
       target="_blank" rel="noopener noreferrer"
       class="inline-flex items-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-xs font-bold text-navy-950 hover:bg-gold-400">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        Tanya via WhatsApp
    </a>
@else
    <p class="text-sm text-slate-600 dark:text-slate-300">Kontak WhatsApp petugas belum tersedia.</p>
@endif
