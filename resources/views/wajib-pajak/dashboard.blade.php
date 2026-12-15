@extends('layouts.app')

@section('title', 'Ringkasan Wajib Pajak')

@section('content')
    @php
        $kendaraanItems = collect($kendaraanList ?? []);
        $tagihanItems = isset($tagihanAktif)
            ? collect($tagihanAktif)
            : $kendaraanItems->pluck('tagihan')->flatten()->where('status', 'belum_lunas');
        $summaryData = is_array($summary ?? null) ? $summary : [];

        $totalKendaraan = $summaryData['total_kendaraan'] ?? $kendaraanItems->count();
        $approvedCount = $summaryData['disetujui'] ?? $summaryData['approved'] ?? $kendaraanItems->where('status_verifikasi', 'approved')->count();
        $pendingCount = $summaryData['pending_verifikasi'] ?? $summaryData['menunggu_verifikasi'] ?? $kendaraanItems->where('status_verifikasi', 'pending')->count();
        $unpaidCount = $summaryData['tagihan_belum_lunas'] ?? $tagihanItems->count();
        $unpaidTotal = $summaryData['total_nominal_belum_lunas'] ?? $summaryData['total_tagihan_aktif'] ?? $tagihanItems->sum('total_tagihan');
        $rejectedVehicles = $kendaraanItems->where('status_verifikasi', 'rejected');
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $user->name }}</h1>
            <p class="mt-1 text-sm text-slate-600">
                {{ $profile ? ($profile->jenis_entitas === 'usaha' ? 'Badan Usaha' : 'Wajib Pajak Pribadi') . ' · Provinsi ' . ucwords(strtolower($profile->provinsi)) : 'Portal Wajib Pajak' }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('wp.profil.edit') }}"
               class="inline-flex items-center gap-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-3.5 py-2 rounded-lg transition">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 20h9" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z" stroke-linejoin="round" />
                </svg>
                <span>Ubah Profil</span>
            </a>
            <a href="{{ route('wp.kendaraan.create') }}"
               class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm text-sm transition">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round" />
                </svg>
                <span>Daftarkan Kendaraan</span>
            </a>
        </div>
    </div>

    @if ($rejectedVehicles->isNotEmpty())
        <div role="alert" class="mt-6 bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-900">
            <div class="space-y-3">
                @foreach ($rejectedVehicles as $rv)
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8v5M12 16h.01" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-red-900">
                                    Pengajuan Kendaraan Ditolak: <span class="font-mono">{{ $rv->plat_nomor }}</span>
                                </p>
                                <p class="mt-0.5 text-xs text-red-700">
                                    Catatan petugas: {{ $rv->catatan_petugas ?: 'Periksa kembali kelengkapan data dan berkas.' }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('wp.kendaraan.edit', $rv) }}"
                           class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg text-xs sm:text-sm shadow-sm transition shrink-0">
                            Perbaiki Berkas
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <section aria-label="Ringkasan akun" class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="rounded-xl border bg-blue-50/80 border-blue-200 text-blue-900 p-5 shadow-xs">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Total Kendaraan</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 17h14M6 17l1.5-7h9L18 17M4 17a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2M7 17v2M17 17v2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-3xl font-bold tabular-nums">{{ $totalKendaraan }}</p>
            <p class="mt-1 text-xs text-blue-700/80">Unit terdaftar pada akun</p>
        </div>

        <div class="rounded-xl border bg-emerald-50/80 border-emerald-200 text-emerald-900 p-5 shadow-xs">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Terverifikasi</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 3l8 3.5v5.5c0 4.5-3.4 8.2-8 9.5-4.6-1.3-8-5-8-9.5V6.5L12 3Z" stroke-linejoin="round" />
                        <path d="M9 12.2l2 2 4-4.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-3xl font-bold tabular-nums">{{ $approvedCount }}</p>
            <p class="mt-1 text-xs text-emerald-700/80">Siap transaksi pajak</p>
        </div>

        <div class="rounded-xl border bg-amber-50/80 border-amber-200 text-amber-900 p-5 shadow-xs">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Menunggu Verifikasi</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-3xl font-bold tabular-nums">{{ $pendingCount }}</p>
            <p class="mt-1 text-xs text-amber-700/80">Dalam antrean petugas</p>
        </div>

        <div class="rounded-xl border bg-rose-50/80 border-rose-200 text-rose-900 p-5 shadow-xs">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-rose-700">Tagihan Aktif ({{ $unpaidCount }})</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-rose-100 text-rose-700" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z" stroke-linejoin="round" />
                        <path d="M9 8h6M9 12h6M9 16h4" stroke-linecap="round" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-xl sm:text-2xl font-bold tabular-nums whitespace-nowrap">
                Rp {{ number_format((float) $unpaidTotal, 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-rose-700/80">Perlu segera dilunasi</p>
        </div>
    </section>

    <div class="space-y-6">
        <section aria-labelledby="tagihan-aktif-heading" class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 id="tagihan-aktif-heading" class="font-headline text-lg font-bold text-slate-900">Tagihan Belum Lunas</h2>
                    <p class="text-xs text-slate-500">Daftar kewajiban pajak aktif yang menunggu pembayaran</p>
                </div>
                <a href="{{ route('wp.tagihan.index') }}"
                   class="inline-flex shrink-0 items-center gap-1 text-xs sm:text-sm font-semibold text-emerald-700 hover:text-emerald-800 hover:underline underline-offset-4 whitespace-nowrap">
                    <span>Semua Tagihan</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            @if ($tagihanItems->isEmpty())
                <div class="p-8 text-center">
                    <p class="font-headline text-base font-semibold text-slate-900">Tidak ada tagihan aktif saat ini</p>
                    <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                        Semua tagihan kendaraan terverifikasi telah dilunasi, atau pengajuan baru masih menunggu verifikasi petugas.
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('wp.tagihan.index') }}"
                           class="inline-flex items-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-lg transition">
                            Lihat Riwayat Tagihan
                        </a>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-100 border-b border-slate-200 text-slate-700 text-xs uppercase font-bold">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Nomor Polisi</th>
                                <th scope="col" class="px-5 py-3.5">Kendaraan &amp; Tahun Pajak</th>
                                <th scope="col" class="px-5 py-3.5">Jatuh Tempo STNK</th>
                                <th scope="col" class="px-5 py-3.5">Nominal Tagihan</th>
                                <th scope="col" class="px-5 py-3.5">Status</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($tagihanItems as $tagihan)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="font-mono text-sm font-bold text-slate-900">
                                            {{ $tagihan->kendaraan?->plat_nomor ?? 'Kendaraan' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-900">
                                            {{ $tagihan->kendaraan?->merek }} {{ $tagihan->kendaraan?->model_kendaraan }}
                                        </p>
                                        <p class="text-xs text-slate-500">Tahun Pajak {{ $tagihan->tahun_pajak }}</p>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <p class="font-mono text-xs font-semibold text-slate-700">{{ $tagihan->jatuh_tempo?->format('d/m/Y') }}</p>
                                        @if ((float) $tagihan->denda_keterlambatan > 0)
                                            <p class="mt-0.5 text-xs font-medium text-red-600">
                                                Denda Rp {{ number_format((float) $tagihan->denda_keterlambatan, 0, ',', '.') }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap font-mono text-sm font-bold text-slate-900 tabular-nums">
                                        Rp {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center bg-amber-100 text-amber-800 border border-amber-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                                            Belum Lunas
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('wp.tagihan.show', $tagihan) }}"
                                           class="inline-flex items-center justify-center bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-3.5 py-2 rounded-lg shadow-sm transition">
                                            Bayar Tagihan
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section aria-labelledby="aset-status-heading" class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 id="aset-status-heading" class="font-headline text-lg font-bold text-slate-900">Aset Kendaraan</h2>
                    <p class="text-xs text-slate-500">Ringkasan status verifikasi kendaraan terdaftar Anda</p>
                </div>
                <a href="{{ route('wp.kendaraan.index') }}"
                   class="inline-flex shrink-0 items-center gap-1 text-xs sm:text-sm font-semibold text-emerald-700 hover:text-emerald-800 hover:underline underline-offset-4 whitespace-nowrap">
                    <span>Kelola Aset</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            @if ($kendaraanItems->isEmpty())
                <div class="p-8 text-center">
                    <p class="font-headline text-base font-semibold text-slate-900">Belum ada kendaraan</p>
                    <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">Daftarkan motor atau mobil beserta KTP dan STNK untuk mulai verifikasi.</p>
                    <div class="mt-4">
                        <a href="{{ route('wp.kendaraan.create') }}"
                           class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-4 py-2 rounded-lg shadow-sm transition">
                            Daftarkan Kendaraan
                        </a>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-100 border-b border-slate-200 text-slate-700 text-xs uppercase font-bold">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Nomor Polisi</th>
                                <th scope="col" class="px-5 py-3.5">Kendaraan</th>
                                <th scope="col" class="px-5 py-3.5">NJKB</th>
                                <th scope="col" class="px-5 py-3.5">Status Verifikasi</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($kendaraanItems->take(6) as $k)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <a href="{{ route('wp.kendaraan.show', $k) }}" class="font-mono text-sm font-bold text-slate-900 hover:text-emerald-700 hover:underline underline-offset-4">
                                            {{ $k->plat_nomor }}
                                        </a>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-900">{{ $k->merek }} {{ $k->model_kendaraan }}</p>
                                        <p class="text-xs text-slate-500">
                                            {{ ucfirst($k->jenis_kendaraan) }} &middot; {{ $k->tahun_pembuatan }} &middot; {{ $k->kapasitas_cc }} cc
                                        </p>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                        Rp {{ number_format((float) $k->njkb, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        @if ($k->status_verifikasi === 'approved')
                                            <span class="inline-flex items-center bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold px-3 py-1 rounded-full">
                                                Disetujui
                                            </span>
                                        @elseif ($k->status_verifikasi === 'rejected')
                                            <a href="{{ route('wp.kendaraan.edit', $k) }}"
                                               class="inline-flex items-center gap-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow-sm transition">
                                                Ditolak &middot; Perbaiki Berkas
                                            </a>
                                        @else
                                            <span class="inline-flex items-center bg-amber-100 text-amber-800 border border-amber-200 text-xs font-semibold px-3 py-1 rounded-full">
                                                Menunggu Verifikasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('wp.kendaraan.show', $k) }}"
                                           class="inline-flex items-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
