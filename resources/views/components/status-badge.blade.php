@props([
    'status' => 'pending',
    'label' => null,
])

@php
    $normalized = strtolower(trim((string) $status));

    $styles = match ($normalized) {
        'approved', 'lunas' => 'bg-[#DCFCE7] text-[#14532D]',
        'rejected' => 'bg-[#FFDAD6] text-[#93000A]',
        'belum_lunas', 'pending', 'fallback', 'local' => 'bg-[#FEF3C7] text-[#78350F]',
        'api', 'pribadi', 'usaha' => 'bg-[#DBE4E5] text-[#003A3E]',
        default => 'bg-[#ECEEF0] text-[#191C1E]',
    };

    $defaultLabel = match ($normalized) {
        'approved' => 'Disetujui',
        'lunas' => 'Lunas',
        'rejected' => 'Ditolak',
        'belum_lunas' => 'Belum Lunas',
        'pending' => 'Menunggu Verifikasi',
        'api' => 'API Referensi',
        'fallback', 'local' => 'Tarif Lokal',
        'pribadi' => 'Pribadi',
        'usaha' => 'Badan Usaha',
        default => ucfirst(str_replace('_', ' ', $normalized)),
    };

    $text = $label ?? $defaultLabel;
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold whitespace-nowrap {$styles}"]) }}>
    {{ $text }}
</span>
