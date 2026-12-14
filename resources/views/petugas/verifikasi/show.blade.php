@extends('layouts.app')

@section('title', 'Pemeriksaan Kendaraan ' . $kendaraan->plat_nomor)

@section('content')
    @php
        $owner = $kendaraan->user;
        $ownerProfile = $owner?->profile;
        $refNjkbValue = is_array($estimatedNjkb ?? null)
            ? (float) ($estimatedNjkb['estimated_njkb'] ?? 0)
            : (float) ($estimatedNjkb ?? 0);
        $njkbDiff = (float) $kendaraan->njkb - $refNjkbValue;
    @endphp

    <div class="mb-6">
        <a href="{{ route('petugas.verifikasi.index') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-[#003A3E] hover:underline underline-offset-4">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span>Kembali ke Daftar Verifikasi</span>
        </a>
        <div class="mt-1 flex flex-wrap items-center gap-3">
            <h1 class="font-mono text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">{{ $kendaraan->plat_nomor }}</h1>
            <x-status-badge :status="$kendaraan->status_verifikasi" />
        </div>
        <p class="mt-1 text-sm text-[#404849]">
            {{ $kendaraan->merek }} {{ $kendaraan->model_kendaraan }} ({{ $kendaraan->tahun_pembuatan }}) &middot; {{ $kendaraan->provinsi }}
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        <div class="space-y-6 lg:col-span-7">
            <section aria-labelledby="identitas-wp-heading" class="stitch-card p-6">
                <h2 id="identitas-wp-heading" class="font-headline text-xl font-bold text-[#191C1E]">Identitas Wajib Pajak</h2>
                <dl class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-[#404849]">Nama Lengkap / Badan Usaha</dt>
                        <dd class="mt-0.5 font-semibold text-[#191C1E]">{{ $owner?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#404849]">NIK / NPWP</dt>
                        <dd class="mt-0.5 font-mono text-xs font-bold text-[#191C1E] tabular-nums">{{ $ownerProfile?->nik_npwp ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#404849]">Jenis Wajib Pajak</dt>
                        <dd class="mt-0.5 font-semibold text-[#191C1E]">
                            {{ $ownerProfile?->jenis_entitas === 'usaha' ? 'Badan Usaha' : 'Pribadi' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#404849]">Kontak</dt>
                        <dd class="mt-0.5 font-semibold text-[#191C1E]">{{ $owner?->email }} &middot; {{ $ownerProfile?->no_telepon ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-[#404849]">Alamat Domisili</dt>
                        <dd class="mt-0.5 text-[#191C1E]">
                            {{ $ownerProfile?->alamat ?? '-' }}, {{ $ownerProfile?->kota ?? '' }} ({{ $ownerProfile?->provinsi ?? '' }})
                        </dd>
                    </div>
                </dl>
            </section>

            <section aria-labelledby="njkb-compare-heading" class="stitch-card p-6">
                <h2 id="njkb-compare-heading" class="font-headline text-xl font-bold text-[#191C1E]">Spesifikasi &amp; Perbandingan NJKB</h2>
                <dl class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-3">
                    <div>
                        <dt class="text-xs text-[#404849]">Jenis</dt>
                        <dd class="mt-0.5 font-semibold text-[#191C1E]">{{ $kendaraan->jenis_kendaraan === 'mobil' ? 'Mobil' : 'Sepeda Motor' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#404849]">Kapasitas Mesin</dt>
                        <dd class="mt-0.5 font-mono font-bold text-[#191C1E]">{{ number_format((int) $kendaraan->kapasitas_cc, 0, ',', '.') }} cc</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#404849]">Kepemilikan / Tempo</dt>
                        <dd class="mt-0.5 font-semibold text-[#191C1E]">Ke-{{ $kendaraan->urutan_kepemilikan }} &middot; {{ $kendaraan->jatuh_tempo_stnk?->format('d/m/Y') }}</dd>
                    </div>
                </dl>

                <dl class="mt-5 grid grid-cols-1 gap-4 rounded-2xl bg-[#F2F4F6] p-4 sm:grid-cols-3">
                    <div>
                        <dt class="text-xs text-[#404849]">NJKB Diajukan</dt>
                        <dd class="mt-1 font-mono text-sm font-bold text-[#191C1E] tabular-nums">
                            Rp {{ number_format((float) $kendaraan->njkb, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#404849]">Referensi Samsat</dt>
                        <dd class="mt-1 font-mono text-sm font-bold text-[#003A3E] tabular-nums">
                            @if ($refNjkbValue > 0)
                                Rp {{ number_format($refNjkbValue, 0, ',', '.') }}
                            @else
                                Tidak tersedia
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#404849]">Selisih</dt>
                        <dd class="mt-1 font-mono text-sm font-bold {{ $njkbDiff != 0 ? 'text-[#B45309]' : 'text-[#15803D]' }} tabular-nums">
                            @if ($refNjkbValue > 0)
                                {{ $njkbDiff >= 0 ? '+' : '' }}Rp {{ number_format($njkbDiff, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            <section aria-labelledby="berkas-privat-heading" class="stitch-card p-6">
                <h2 id="berkas-privat-heading" class="font-headline text-xl font-bold text-[#191C1E]">Pratinjau Berkas Dokumen</h2>
                @if ($kendaraan->berkas->isEmpty())
                    <p class="mt-3 text-sm text-[#BA1A1A]">Tidak ditemukan berkas terunggah untuk pengajuan kendaraan ini.</p>
                @else
                    <div class="mt-4 space-y-4">
                        @foreach ($kendaraan->berkas as $b)
                            <div class="stitch-panel p-4">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-sm font-bold text-[#191C1E]">{{ strtoupper($b->jenis_berkas) }} &middot; {{ $b->original_name }}</p>
                                        <p class="text-xs text-[#404849]">{{ $b->mime_type }} &middot; {{ number_format($b->size_bytes / 1024, 1) }} KB</p>
                                    </div>
                                    <a href="{{ route('berkas.show', $b) }}" target="_blank" rel="noopener" class="civic-btn-secondary shrink-0 text-xs">
                                        Buka Berkas
                                    </a>
                                </div>
                                <div class="mt-3">
                                    @if (str_starts_with((string) $b->mime_type, 'image/'))
                                        <img
                                            src="{{ route('berkas.show', $b) }}"
                                            alt="Pratinjau dokumen {{ strtoupper($b->jenis_berkas) }} {{ $kendaraan->plat_nomor }}"
                                            width="640"
                                            height="360"
                                            class="max-h-64 w-full rounded-xl border border-[#D8DADC] bg-white object-contain"
                                        >
                                    @else
                                        <iframe
                                            src="{{ route('berkas.show', $b) }}"
                                            title="Pratinjau PDF {{ strtoupper($b->jenis_berkas) }} {{ $kendaraan->plat_nomor }}"
                                            width="640"
                                            height="280"
                                            class="h-64 w-full rounded-xl border border-[#D8DADC] bg-white"
                                        ></iframe>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        @include('petugas.verifikasi._decision-panel')
    </div>
@endsection
