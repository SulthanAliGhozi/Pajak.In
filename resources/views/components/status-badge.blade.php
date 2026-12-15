@props([
    'status' => 'pending',
    'label' => null,
])

@php
    $normalized = strtolower(trim((string) $status));

    $styles = match ($normalized) {
        'approved', 'lunas' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
        'rejected' => 'bg-red-100 text-red-800 border border-red-200',
        'belum_lunas', 'pending', 'fallback', 'local' => 'bg-amber-100 text-amber-800 border border-amber-200',
        'api', 'pribadi', 'usaha' => 'bg-blue-100 text-blue-800 border border-blue-200',
        default => 'bg-slate-100 text-slate-700 border border-slate-200',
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
