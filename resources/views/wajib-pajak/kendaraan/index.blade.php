@extends('layouts.app')

@section('title', 'Kendaraan Saya')

@section('content')
    @php
        $items = $kendaraanList ?? collect();
    @endphp

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">Daftar Kendaraan Saya</h1>
            <p class="mt-1 text-sm text-[#404849]">
                Pantau status verifikasi dokumen dan rincian aset kendaraan bermotor yang terdaftar.
            </p>
        </div>
        <a href="{{ route('wp.kendaraan.create') }}" class="civic-btn-primary shrink-0">
            Daftarkan Kendaraan
        </a>
    </div>

    @if ($items->isEmpty())
        <x-empty-state
            title="Belum ada kendaraan terdaftar"
            description="Tambahkan sepeda motor atau mobil beserta scan KTP dan STNK untuk memulai proses verifikasi."
            :action-href="route('wp.kendaraan.create')"
            action-label="Daftarkan Kendaraan Pertama"
        />
    @else
        <div class="space-y-3 md:hidden">
            @foreach ($items as $k)
                <article class="stitch-card p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="plate-code text-base">{{ $k->plat_nomor }}</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#191C1E]">{{ $k->merek }} {{ $k->model_kendaraan }}</p>
                        </div>
                        <x-status-badge :status="$k->status_verifikasi" />
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-[#F2F4F6] p-3.5 text-xs">
                        <div>
                            <dt class="text-[#404849]">Jenis / Tahun</dt>
                            <dd class="mt-0.5 font-semibold text-[#191C1E]">{{ ucfirst($k->jenis_kendaraan) }} ({{ $k->tahun_pembuatan }})</dd>
                        </div>
                        <div>
                            <dt class="text-[#404849]">NJKB</dt>
                            <dd class="mt-0.5 font-mono font-bold text-[#191C1E] tabular-nums">Rp {{ number_format((float) $k->njkb, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404849]">Provinsi</dt>
                            <dd class="mt-0.5 font-semibold text-[#191C1E]">{{ $k->provinsi }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404849]">Jatuh Tempo STNK</dt>
                            <dd class="mt-0.5 font-mono font-semibold text-[#191C1E]">{{ $k->jatuh_tempo_stnk?->format('d/m/Y') }}</dd>
                        </div>
                    </dl>
                    @if ($k->status_verifikasi === 'rejected' && $k->catatan_petugas)
                        <p class="mt-3 rounded-xl bg-[#FFDAD6] px-3.5 py-2.5 text-xs text-[#93000A]">
                            Catatan petugas: {{ $k->catatan_petugas }}
                        </p>
                    @endif
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ route('wp.kendaraan.show', $k) }}" class="civic-btn-primary flex-1 text-xs">
                            Lihat Detail
                        </a>
                        @if (in_array($k->status_verifikasi, ['pending', 'rejected'], true))
                            <a href="{{ route('wp.kendaraan.edit', $k) }}" class="civic-btn-secondary flex-1 text-xs">
                                Ubah Data
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="hidden md:block stitch-card p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#BFC8C9] text-xs font-semibold text-[#404849]">
                            <th scope="col" class="px-4 py-3">Plat Nomor</th>
                            <th scope="col" class="px-4 py-3">Kendaraan</th>
                            <th scope="col" class="px-4 py-3">NJKB</th>
                            <th scope="col" class="px-4 py-3">Provinsi &amp; Tempo</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ECEEF0]">
                        @foreach ($items as $k)
                            <tr class="transition-colors hover:bg-[#F2F4F6]">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="plate-code text-sm">{{ $k->plat_nomor }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-[#191C1E]">{{ $k->merek }} {{ $k->model_kendaraan }}</p>
                                    <p class="text-xs text-[#404849]">
                                        {{ ucfirst($k->jenis_kendaraan) }} &middot; {{ $k->tahun_pembuatan }} &middot; {{ $k->kapasitas_cc }} cc &middot; Ke-{{ $k->urutan_kepemilikan }}
                                    </p>
                                </td>
                                <td class="px-4 py-4 font-mono text-xs font-bold text-[#191C1E] tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float) $k->njkb, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4">
                                    <p class="text-[#191C1E]">{{ $k->provinsi }}</p>
                                    <p class="font-mono text-xs text-[#404849]">Tempo {{ $k->jatuh_tempo_stnk?->format('d/m/Y') }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <x-status-badge :status="$k->status_verifikasi" />
                                    @if ($k->status_verifikasi === 'rejected' && $k->catatan_petugas)
                                        <p class="mt-1 max-w-xs text-xs text-[#BA1A1A]">{{ $k->catatan_petugas }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('wp.kendaraan.show', $k) }}" class="civic-btn-secondary px-3.5 py-2 text-xs">
                                            Detail
                                        </a>
                                        @if (in_array($k->status_verifikasi, ['pending', 'rejected'], true))
                                            <a href="{{ route('wp.kendaraan.edit', $k) }}" class="civic-btn-primary px-3.5 py-2 text-xs">
                                                Ubah
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if (method_exists($items, 'links') && $items->hasPages())
            <div class="mt-5">{{ $items->links() }}</div>
        @endif
    @endif
@endsection
