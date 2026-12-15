@extends('layouts.app')

@section('title', 'Kendaraan Saya')

@section('content')
    @php
        $items = $kendaraanList ?? collect();
    @endphp

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Daftar Kendaraan Saya</h1>
            <p class="mt-1 text-sm text-slate-600">
                Pantau status verifikasi dokumen dan rincian aset kendaraan bermotor yang terdaftar.
            </p>
        </div>
        <a href="{{ route('wp.kendaraan.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm text-sm transition shrink-0">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path d="M12 5v14M5 12h14" stroke-linecap="round" />
            </svg>
            <span>Daftarkan Kendaraan</span>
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
                <article class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-mono text-base font-bold text-slate-900">{{ $k->plat_nomor }}</p>
                            <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $k->merek }} {{ $k->model_kendaraan }}</p>
                        </div>
                        <x-status-badge :status="$k->status_verifikasi" />
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs">
                        <div>
                            <dt class="text-slate-500">Jenis / Tahun</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900">{{ ucfirst($k->jenis_kendaraan) }} ({{ $k->tahun_pembuatan }})</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">NJKB</dt>
                            <dd class="mt-0.5 font-mono font-bold text-slate-900 tabular-nums">Rp {{ number_format((float) $k->njkb, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Provinsi</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900">{{ $k->provinsi }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Jatuh Tempo STNK</dt>
                            <dd class="mt-0.5 font-mono font-semibold text-slate-900">{{ $k->jatuh_tempo_stnk?->format('d/m/Y') }}</dd>
                        </div>
                    </dl>
                    @if ($k->status_verifikasi === 'rejected' && $k->catatan_petugas)
                        <p class="mt-3 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800">
                            Catatan petugas: {{ $k->catatan_petugas }}
                        </p>
                    @endif
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ route('wp.kendaraan.show', $k) }}"
                           class="inline-flex flex-1 items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-3.5 py-2 rounded-lg text-xs transition">
                            Lihat Detail
                        </a>
                        @if ($k->status_verifikasi === 'rejected')
                            <a href="{{ route('wp.kendaraan.edit', $k) }}"
                               class="inline-flex flex-1 items-center justify-center bg-red-600 hover:bg-red-700 text-white font-semibold px-3.5 py-2 rounded-lg shadow-sm text-xs transition">
                                Perbaiki Berkas
                            </a>
                        @elseif ($k->status_verifikasi === 'pending')
                            <a href="{{ route('wp.kendaraan.edit', $k) }}"
                               class="inline-flex flex-1 items-center justify-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-3.5 py-2 rounded-lg shadow-sm text-xs transition">
                                Ubah Data
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="hidden md:block bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 border-b border-slate-200 text-slate-700 text-xs uppercase font-bold">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Plat Nomor</th>
                            <th scope="col" class="px-5 py-3.5">Kendaraan</th>
                            <th scope="col" class="px-5 py-3.5">NJKB</th>
                            <th scope="col" class="px-5 py-3.5">Provinsi &amp; Tempo</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($items as $k)
                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="font-mono text-sm font-bold text-slate-900">{{ $k->plat_nomor }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">{{ $k->merek }} {{ $k->model_kendaraan }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ ucfirst($k->jenis_kendaraan) }} &middot; {{ $k->tahun_pembuatan }} &middot; {{ $k->kapasitas_cc }} cc &middot; Ke-{{ $k->urutan_kepemilikan }}
                                    </p>
                                </td>
                                <td class="px-5 py-4 font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float) $k->njkb, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-slate-900">{{ $k->provinsi }}</p>
                                    <p class="font-mono text-xs text-slate-500">Tempo {{ $k->jatuh_tempo_stnk?->format('d/m/Y') }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <x-status-badge :status="$k->status_verifikasi" />
                                    @if ($k->status_verifikasi === 'rejected' && $k->catatan_petugas)
                                        <p class="mt-1 max-w-xs text-xs text-red-700">{{ $k->catatan_petugas }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('wp.kendaraan.show', $k) }}"
                                           class="inline-flex items-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-3.5 py-2 rounded-lg text-xs transition">
                                            Detail
                                        </a>
                                        @if ($k->status_verifikasi === 'rejected')
                                            <a href="{{ route('wp.kendaraan.edit', $k) }}"
                                               class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white font-semibold px-3.5 py-2 rounded-lg shadow-sm text-xs transition">
                                                Perbaiki Berkas
                                            </a>
                                        @elseif ($k->status_verifikasi === 'pending')
                                            <a href="{{ route('wp.kendaraan.edit', $k) }}"
                                               class="inline-flex items-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-3.5 py-2 rounded-lg shadow-sm text-xs transition">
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
