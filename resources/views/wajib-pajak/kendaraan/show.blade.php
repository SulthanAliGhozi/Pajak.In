@extends('layouts.app')

@section('title', 'Detail Kendaraan ' . $kendaraan->plat_nomor)

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-mono text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">{{ $kendaraan->plat_nomor }}</h1>
                <x-status-badge :status="$kendaraan->status_verifikasi" />
            </div>
            <p class="mt-1 text-sm text-[#404849]">
                {{ $kendaraan->merek }} {{ $kendaraan->model_kendaraan }} ({{ $kendaraan->tahun_pembuatan }})
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('wp.kendaraan.index') }}" class="civic-btn-secondary">
                Kembali ke Daftar
            </a>
            @if (in_array($kendaraan->status_verifikasi, ['pending', 'rejected'], true))
                <a href="{{ route('wp.kendaraan.edit', $kendaraan) }}" class="civic-btn-primary">
                    Ubah Data &amp; Berkas
                </a>
            @endif
        </div>
    </div>

    @if ($kendaraan->status_verifikasi === 'rejected')
        <div role="alert" class="mb-6 rounded-2xl bg-[#FFDAD6] p-5 text-sm text-[#93000A]">
            <p class="font-bold">Pengajuan Verifikasi Ditolak</p>
            <p class="mt-1">
                Alasan petugas: {{ $kendaraan->catatan_petugas ?: 'Periksa kembali kesesuaian data kendaraan serta kejelasan berkas KTP dan STNK.' }}
            </p>
            <div class="mt-3">
                <a href="{{ route('wp.kendaraan.edit', $kendaraan) }}" class="civic-btn-danger text-xs">
                    Perbaiki Data &amp; Ajukan Ulang
                </a>
            </div>
        </div>
    @elseif ($kendaraan->status_verifikasi === 'approved' && $kendaraan->catatan_petugas)
        <div role="status" class="mb-6 rounded-2xl bg-[#DCFCE7] p-5 text-sm text-[#14532D]">
            <p class="font-bold">Catatan Verifikasi Petugas</p>
            <p class="mt-0.5">{{ $kendaraan->catatan_petugas }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        <div class="space-y-6 lg:col-span-7">
            <section aria-labelledby="spec-heading" class="stitch-card p-6">
                <h2 id="spec-heading" class="font-headline text-lg font-bold text-[#191C1E]">Spesifikasi Kendaraan</h2>
                <dl class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div class="stitch-panel p-3.5">
                        <dt class="text-xs text-[#404849]">Jenis Kendaraan</dt>
                        <dd class="mt-0.5 font-semibold text-[#191C1E]">{{ $kendaraan->jenis_kendaraan === 'mobil' ? 'Mobil' : 'Sepeda Motor' }}</dd>
                    </div>
                    <div class="stitch-panel p-3.5">
                        <dt class="text-xs text-[#404849]">Kapasitas Mesin</dt>
                        <dd class="mt-0.5 font-mono font-bold text-[#191C1E] tabular-nums">{{ $kendaraan->kapasitas_cc }} cc</dd>
                    </div>
                    <div class="stitch-panel p-3.5">
                        <dt class="text-xs text-[#404849]">NJKB</dt>
                        <dd class="mt-0.5 font-mono font-bold text-[#003A3E] tabular-nums">Rp {{ number_format((float) $kendaraan->njkb, 0, ',', '.') }}</dd>
                    </div>
                    <div class="stitch-panel p-3.5">
                        <dt class="text-xs text-[#404849]">Urutan Kepemilikan</dt>
                        <dd class="mt-0.5 font-semibold text-[#191C1E]">Kendaraan ke-{{ $kendaraan->urutan_kepemilikan }}</dd>
                    </div>
                    <div class="stitch-panel p-3.5">
                        <dt class="text-xs text-[#404849]">Provinsi Terdaftar</dt>
                        <dd class="mt-0.5 font-semibold text-[#191C1E]">{{ $kendaraan->provinsi }}</dd>
                    </div>
                    <div class="stitch-panel p-3.5">
                        <dt class="text-xs text-[#404849]">Jatuh Tempo STNK</dt>
                        <dd class="mt-0.5 font-mono font-semibold text-[#191C1E]">{{ $kendaraan->jatuh_tempo_stnk?->format('d/m/Y') }}</dd>
                    </div>
                </dl>
            </section>

            <section aria-labelledby="berkas-heading" class="stitch-card p-6">
                <h2 id="berkas-heading" class="font-headline text-lg font-bold text-[#191C1E]">Berkas Privat</h2>
                @if ($kendaraan->berkas->isEmpty())
                    <p class="mt-3 text-sm text-[#404849]">Belum ada berkas KTP atau STNK yang terunggah.</p>
                @else
                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ($kendaraan->berkas as $b)
                            <div class="stitch-panel flex flex-col justify-between gap-3 p-4">
                                <div>
                                    <p class="text-sm font-bold text-[#191C1E]">
                                        {{ strtoupper($b->jenis_berkas) }}
                                    </p>
                                    <p class="mt-0.5 truncate text-xs text-[#404849]">{{ $b->original_name }}</p>
                                    <p class="mt-0.5 font-mono text-[11px] text-[#404849]">
                                        {{ number_format($b->size_bytes / 1024, 1) }} KB &middot; {{ $b->uploaded_at?->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <a href="{{ route('berkas.show', $b) }}" target="_blank" rel="noopener" class="civic-btn-secondary w-full text-xs">
                                    Lihat Berkas
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section aria-labelledby="riwayat-tagihan-heading" class="stitch-card p-6">
                <h2 id="riwayat-tagihan-heading" class="font-headline text-lg font-bold text-[#191C1E]">Riwayat Tagihan Pajak</h2>
                @if ($kendaraan->tagihan->isEmpty())
                    <p class="mt-3 text-sm text-[#404849]">
                        Tagihan belum diterbitkan. Tagihan otomatis dibuat setelah pengajuan disetujui petugas.
                    </p>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach ($kendaraan->tagihan as $t)
                            <div class="stitch-panel flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-bold text-[#191C1E]">Tahun Pajak {{ $t->tahun_pajak }}</p>
                                        <x-status-badge :status="$t->status" />
                                    </div>
                                    <p class="mt-1 text-xs text-[#404849]">
                                        Tempo: <span class="font-mono">{{ $t->jatuh_tempo?->format('d/m/Y') }}</span> &middot;
                                        Total: <strong class="font-mono text-[#003A3E] tabular-nums">Rp {{ number_format((float) $t->total_tagihan, 0, ',', '.') }}</strong>
                                    </p>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('wp.tagihan.show', $t) }}" class="civic-btn-secondary text-xs">
                                        {{ $t->isLunas() ? 'Detail Pembayaran' : 'Bayar Sekarang' }}
                                    </a>
                                    @if ($t->isLunas() && $t->pembayaran)
                                        <a href="{{ route('wp.pembayaran.etbpkp', $t->pembayaran) }}" class="civic-btn-primary text-xs">
                                            Unduh e-TBPKP
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <aside aria-labelledby="simulasi-heading" class="lg:col-span-5 space-y-5">
            @if (isset($simulasi) && $simulasi !== null)
                <div class="stitch-card p-6">
                    <h2 id="simulasi-heading" class="font-headline text-lg font-bold text-[#191C1E]">Simulasi Kewajiban PKB</h2>
                    <p class="mt-0.5 text-xs text-[#404849]">{{ $simulasi->ruleName }}</p>

                    <dl class="mt-4 divide-y divide-[#ECEEF0] text-sm">
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[#404849]">PKB Pokok</dt>
                            <dd class="font-mono text-xs font-bold text-[#191C1E] tabular-nums">Rp {{ number_format($simulasi->pkbPokok, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[#404849]">Pajak Progresif</dt>
                            <dd class="font-mono text-xs font-bold text-[#191C1E] tabular-nums">Rp {{ number_format($simulasi->pajakProgresif, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[#404849]">Opsen PKB ({{ number_format($simulasi->opsenRate * 100, 0, ',', '.') }}%)</dt>
                            <dd class="font-mono text-xs font-bold text-[#191C1E] tabular-nums">Rp {{ number_format($simulasi->opsenPkb, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[#404849]">SWDKLLJ</dt>
                            <dd class="font-mono text-xs font-bold text-[#191C1E] tabular-nums">Rp {{ number_format($simulasi->swdkllj, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[#404849]">Denda ({{ $simulasi->bulanTerlambat }} bulan)</dt>
                            <dd class="font-mono text-xs font-bold {{ $simulasi->dendaKeterlambatan > 0 ? 'text-[#BA0035]' : 'text-[#191C1E]' }} tabular-nums">
                                Rp {{ number_format($simulasi->dendaKeterlambatan, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>
                    <div class="mt-3 flex items-center justify-between rounded-xl bg-[#F2F4F6] px-4 py-3">
                        <span class="text-sm font-bold text-[#191C1E]">Estimasi Total</span>
                        <span class="font-mono text-base font-bold text-[#003A3E] tabular-nums">
                            Rp {{ number_format($simulasi->totalTagihan, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            @else
                <div class="stitch-card p-6">
                    <h2 id="simulasi-heading" class="font-headline text-lg font-bold text-[#191C1E]">Status Pemeriksaan</h2>
                    <div class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[#404849]">Status Verifikasi</span>
                            <x-status-badge :status="$kendaraan->status_verifikasi" />
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[#404849]">Diperiksa Oleh</span>
                            <span class="font-semibold text-[#191C1E]">{{ $kendaraan->verifier?->name ?? 'Menunggu petugas' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[#404849]">Tanggal Verifikasi</span>
                            <span class="font-mono text-xs font-semibold text-[#191C1E]">{{ $kendaraan->verified_at?->format('d/m/Y H:i') ?? '-' }}</span>
                        </div>
                        <div class="border-t border-[#ECEEF0] pt-4">
                            <a href="{{ route('kalkulator.index') }}" class="civic-btn-secondary w-full text-xs">
                                Buka Kalkulator Simulasi PKB
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </aside>
    </div>
@endsection
