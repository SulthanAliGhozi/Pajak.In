@extends('layouts.app')

@section('title', 'Antrean Verifikasi Petugas')

@section('content')
    @php
        $pendingItems = collect($pendingList ?? []);
        $recentItems = collect($recentVerified ?? []);
        $countData = is_array($counts ?? null) ? $counts : [];

        $pendingCount = $countData['pending'] ?? $pendingItems->count();
        $approvedCount = $countData['approved'] ?? 0;
        $rejectedCount = $countData['rejected'] ?? 0;
        $lunasCount = $countData['lunas'] ?? $countData['tagihan_belum_lunas'] ?? 0;
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">Antrean Verifikasi Samsat</h1>
            <p class="mt-1 text-sm text-[#404849]">
                Pantau pengajuan kendaraan baru, periksa keabsahan berkas, dan terbitkan tagihan PKB.
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('petugas.tagihan.index') }}" class="civic-btn-secondary">
                Pantau Tagihan
            </a>
            <a href="{{ route('petugas.verifikasi.index', ['status' => 'pending']) }}" class="civic-btn-primary">
                Semua Antrean
            </a>
        </div>
    </div>

    <section aria-label="Ringkasan verifikasi" class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="stitch-card p-5">
            <p class="text-xs font-medium text-[#404849]">Menunggu Verifikasi</p>
            <p class="mt-2 font-mono text-2xl font-bold text-[#B45309] tabular-nums">{{ $pendingCount }}</p>
        </div>
        <div class="stitch-card p-5">
            <p class="text-xs font-medium text-[#404849]">Disetujui</p>
            <p class="mt-2 font-mono text-2xl font-bold text-[#15803D] tabular-nums">{{ $approvedCount }}</p>
        </div>
        <div class="stitch-card p-5">
            <p class="text-xs font-medium text-[#404849]">Ditolak</p>
            <p class="mt-2 font-mono text-2xl font-bold text-[#BA1A1A] tabular-nums">{{ $rejectedCount }}</p>
        </div>
        <div class="stitch-card p-5">
            <p class="text-xs font-medium text-[#404849]">Tagihan Lunas</p>
            <p class="mt-2 font-mono text-2xl font-bold text-[#003A3E] tabular-nums">{{ $lunasCount }}</p>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        <section aria-labelledby="antrean-pending-heading" class="stitch-card p-6 lg:col-span-8">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 id="antrean-pending-heading" class="font-headline text-xl font-bold text-[#191C1E]">Pengajuan Menunggu Verifikasi</h2>
                <a href="{{ route('petugas.verifikasi.index', ['status' => 'pending']) }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-[#003A3E] hover:underline underline-offset-4">
                    Lihat Semua
                </a>
            </div>

            @if ($pendingItems->isEmpty())
                <div class="stitch-panel p-6 text-center">
                    <p class="font-headline text-base font-semibold text-[#191C1E]">Antrean verifikasi kosong</p>
                    <p class="mt-1 text-xs text-[#404849]">
                        Tidak ada kendaraan menunggu verifikasi saat ini. Periksa daftar kendaraan terverifikasi atau pantau tagihan.
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('petugas.verifikasi.index', ['status' => 'all']) }}" class="civic-btn-secondary text-xs">
                            Lihat Semua Kendaraan
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($pendingItems as $k)
                        <article class="stitch-panel p-4 sm:p-5">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="plate-code text-sm">{{ $k->plat_nomor }}</span>
                                        <x-status-badge :status="$k->status_verifikasi" />
                                        @if ($k->user?->profile)
                                            <x-status-badge :status="$k->user->profile->jenis_entitas" />
                                        @endif
                                    </div>
                                    <p class="mt-1.5 text-sm font-medium text-[#191C1E]">
                                        {{ $k->merek }} {{ $k->model_kendaraan }} ({{ $k->tahun_pembuatan }}) &middot; {{ $k->user?->name ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#404849]">
                                        NJKB Diajukan: <span class="font-mono font-bold text-[#191C1E]">Rp {{ number_format((float) $k->njkb, 0, ',', '.') }}</span> &middot;
                                        {{ $k->provinsi }}
                                    </p>
                                </div>
                                <a href="{{ route('petugas.verifikasi.show', $k) }}" class="civic-btn-primary shrink-0 text-xs">
                                    Periksa &amp; Verifikasi
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section aria-labelledby="riwayat-verifikasi-heading" class="stitch-card p-6 lg:col-span-4">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 id="riwayat-verifikasi-heading" class="font-headline text-xl font-bold text-[#191C1E]">Verifikasi Terbaru</h2>
                <a href="{{ route('petugas.verifikasi.index', ['status' => 'all']) }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-[#003A3E] hover:underline underline-offset-4">
                    Riwayat
                </a>
            </div>
            @if ($recentItems->isEmpty())
                <div class="stitch-panel p-5 text-sm text-[#404849]">
                    Belum ada riwayat verifikasi kendaraan yang tercatat.
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach ($recentItems as $rv)
                        <div class="stitch-panel flex items-center justify-between gap-3 px-4 py-3.5">
                            <div class="min-w-0">
                                <a href="{{ route('petugas.verifikasi.show', $rv) }}" class="plate-code text-sm hover:underline underline-offset-4">
                                    {{ $rv->plat_nomor }}
                                </a>
                                <p class="mt-0.5 truncate text-xs text-[#404849]">
                                    {{ $rv->merek }} {{ $rv->model_kendaraan }} &middot; {{ $rv->user?->name ?? '-' }}
                                </p>
                            </div>
                            <x-status-badge :status="$rv->status_verifikasi" />
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
