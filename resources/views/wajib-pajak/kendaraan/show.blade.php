@extends('layouts.app')

@section('title', 'Detail Kendaraan ' . $kendaraan->plat_nomor)

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-mono text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $kendaraan->plat_nomor }}</h1>
                <x-status-badge :status="$kendaraan->status_verifikasi" />
            </div>
            <p class="mt-1 text-sm text-slate-600">
                {{ $kendaraan->merek }} {{ $kendaraan->model_kendaraan }} ({{ $kendaraan->tahun_pembuatan }})
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('wp.kendaraan.index') }}"
               class="inline-flex items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-3.5 py-2 rounded-lg text-sm transition">
                Kembali ke Daftar
            </a>
            @if ($kendaraan->status_verifikasi === 'rejected')
                <a href="{{ route('wp.kendaraan.edit', $kendaraan) }}"
                   class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg shadow-sm text-sm transition">
                    Perbaiki Data &amp; Berkas
                </a>
            @elseif ($kendaraan->status_verifikasi === 'pending')
                <a href="{{ route('wp.kendaraan.edit', $kendaraan) }}"
                   class="inline-flex items-center justify-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2 rounded-lg shadow-sm text-sm transition">
                    Ubah Data &amp; Berkas
                </a>
            @endif
        </div>
    </div>

    @if ($kendaraan->status_verifikasi === 'rejected')
        <div role="alert" class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 sm:p-5 text-sm text-red-900">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-bold">Pengajuan Verifikasi Ditolak</p>
                    <p class="mt-1 text-xs sm:text-sm text-red-700">
                        Alasan petugas: {{ $kendaraan->catatan_petugas ?: 'Periksa kembali kesesuaian data kendaraan serta kejelasan berkas KTP dan STNK.' }}
                    </p>
                </div>
                <a href="{{ route('wp.kendaraan.edit', $kendaraan) }}"
                   class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg shadow-sm text-xs transition shrink-0">
                    Perbaiki Data &amp; Ajukan Ulang
                </a>
            </div>
        </div>
    @elseif ($kendaraan->status_verifikasi === 'approved' && $kendaraan->catatan_petugas)
        <div role="status" class="mb-6 bg-emerald-50 border border-emerald-200 rounded-xl p-4 sm:p-5 text-sm text-emerald-900">
            <p class="font-bold">Catatan Verifikasi Petugas</p>
            <p class="mt-0.5 text-emerald-800">{{ $kendaraan->catatan_petugas }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        <div class="space-y-6 lg:col-span-7">
            <section aria-labelledby="spec-heading" class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
                <h2 id="spec-heading" class="font-headline text-lg font-bold text-slate-900">Spesifikasi Kendaraan</h2>
                <dl class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <dt class="text-xs text-slate-500">Jenis Kendaraan</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $kendaraan->jenis_kendaraan === 'mobil' ? 'Mobil' : 'Sepeda Motor' }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <dt class="text-xs text-slate-500">Kapasitas Mesin</dt>
                        <dd class="mt-0.5 font-mono font-bold text-slate-900 tabular-nums">{{ $kendaraan->kapasitas_cc }} cc</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <dt class="text-xs text-slate-500">NJKB</dt>
                        <dd class="mt-0.5 font-mono font-bold text-slate-900 tabular-nums">Rp {{ number_format((float) $kendaraan->njkb, 0, ',', '.') }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <dt class="text-xs text-slate-500">Urutan Kepemilikan</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">Kendaraan ke-{{ $kendaraan->urutan_kepemilikan }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <dt class="text-xs text-slate-500">Provinsi Terdaftar</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $kendaraan->provinsi }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <dt class="text-xs text-slate-500">Jatuh Tempo STNK</dt>
                        <dd class="mt-0.5 font-mono font-semibold text-slate-900">{{ $kendaraan->jatuh_tempo_stnk?->format('d/m/Y') }}</dd>
                    </div>
                </dl>
            </section>

            <section aria-labelledby="berkas-heading" class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
                <h2 id="berkas-heading" class="font-headline text-lg font-bold text-slate-900">Berkas Privat</h2>
                @if ($kendaraan->berkas->isEmpty())
                    <p class="mt-3 text-sm text-slate-600">Belum ada berkas KTP atau STNK yang terunggah.</p>
                @else
                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ($kendaraan->berkas as $b)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 flex flex-col justify-between gap-3 p-4">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">
                                        {{ strtoupper($b->jenis_berkas) }}
                                    </p>
                                    <p class="mt-0.5 truncate text-xs text-slate-600">{{ $b->original_name }}</p>
                                    <p class="mt-0.5 font-mono text-[11px] text-slate-500">
                                        {{ number_format($b->size_bytes / 1024, 1) }} KB &middot; {{ $b->uploaded_at?->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <a href="{{ route('berkas.show', $b) }}" target="_blank" rel="noopener"
                                   class="inline-flex w-full items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-3.5 py-2 rounded-lg text-xs transition">
                                    Lihat Berkas
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section aria-labelledby="riwayat-tagihan-heading" class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h2 id="riwayat-tagihan-heading" class="font-headline text-lg font-bold text-slate-900">Riwayat Tagihan Pajak</h2>
                </div>
                @if ($kendaraan->tagihan->isEmpty())
                    <p class="p-6 text-sm text-slate-600">
                        Tagihan belum diterbitkan. Tagihan otomatis dibuat setelah pengajuan disetujui petugas.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-100 border-b border-slate-200 text-slate-700 text-xs uppercase font-bold">
                                <tr>
                                    <th scope="col" class="px-5 py-3">Tahun Pajak</th>
                                    <th scope="col" class="px-5 py-3">Jatuh Tempo</th>
                                    <th scope="col" class="px-5 py-3">Total</th>
                                    <th scope="col" class="px-5 py-3">Status</th>
                                    <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($kendaraan->tagihan as $t)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-5 py-3.5 font-bold text-slate-900 whitespace-nowrap">{{ $t->tahun_pajak }}</td>
                                        <td class="px-5 py-3.5 font-mono text-xs text-slate-600 whitespace-nowrap">{{ $t->jatuh_tempo?->format('d/m/Y') }}</td>
                                        <td class="px-5 py-3.5 font-mono text-sm font-bold text-slate-900 tabular-nums whitespace-nowrap">
                                            Rp {{ number_format((float) $t->total_tagihan, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <x-status-badge :status="$t->status" />
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <div class="inline-flex flex-wrap justify-end gap-2">
                                                <a href="{{ route('wp.tagihan.show', $t) }}"
                                                   class="inline-flex items-center {{ $t->isLunas() ? 'border border-slate-300 bg-white hover:bg-slate-50 text-slate-700' : 'bg-emerald-700 hover:bg-emerald-800 text-white shadow-sm' }} font-semibold px-3 py-1.5 rounded-lg text-xs transition">
                                                    {{ $t->isLunas() ? 'Detail Pembayaran' : 'Bayar Sekarang' }}
                                                </a>
                                                @if ($t->isLunas() && $t->pembayaran)
                                                    <a href="{{ route('wp.pembayaran.etbpkp', $t->pembayaran) }}"
                                                       class="inline-flex items-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-3 py-1.5 rounded-lg shadow-sm text-xs transition">
                                                        Unduh e-TBPKP
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        <aside aria-labelledby="simulasi-heading" class="lg:col-span-5 space-y-5">
            @if (isset($simulasi) && $simulasi !== null)
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
                    <h2 id="simulasi-heading" class="font-headline text-lg font-bold text-slate-900">Simulasi Kewajiban PKB</h2>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $simulasi->ruleName }}</p>

                    <dl class="mt-4 divide-y divide-slate-200 text-sm">
                        <div class="flex justify-between py-2.5">
                            <dt class="text-slate-600">PKB Pokok</dt>
                            <dd class="font-mono text-xs font-bold text-slate-900 tabular-nums">Rp {{ number_format($simulasi->pkbPokok, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-slate-600">Pajak Progresif</dt>
                            <dd class="font-mono text-xs font-bold text-slate-900 tabular-nums">Rp {{ number_format($simulasi->pajakProgresif, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-slate-600">Opsen PKB ({{ number_format($simulasi->opsenRate * 100, 0, ',', '.') }}%)</dt>
                            <dd class="font-mono text-xs font-bold text-slate-900 tabular-nums">Rp {{ number_format($simulasi->opsenPkb, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-slate-600">SWDKLLJ</dt>
                            <dd class="font-mono text-xs font-bold text-slate-900 tabular-nums">Rp {{ number_format($simulasi->swdkllj, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-slate-600">Denda ({{ $simulasi->bulanTerlambat }} bulan)</dt>
                            <dd class="font-mono text-xs font-bold {{ $simulasi->dendaKeterlambatan > 0 ? 'text-red-600' : 'text-slate-900' }} tabular-nums">
                                Rp {{ number_format($simulasi->dendaKeterlambatan, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>
                    <div class="mt-3 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50/80 px-4 py-3">
                        <span class="text-sm font-bold text-emerald-900">Estimasi Total</span>
                        <span class="font-mono text-base font-bold text-emerald-800 tabular-nums">
                            Rp {{ number_format($simulasi->totalTagihan, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            @else
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
                    <h2 id="simulasi-heading" class="font-headline text-lg font-bold text-slate-900">Status Pemeriksaan</h2>
                    <div class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-600">Status Verifikasi</span>
                            <x-status-badge :status="$kendaraan->status_verifikasi" />
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-600">Diperiksa Oleh</span>
                            <span class="font-semibold text-slate-900">{{ $kendaraan->verifier?->name ?? 'Menunggu petugas' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-600">Tanggal Verifikasi</span>
                            <span class="font-mono text-xs font-semibold text-slate-900">{{ $kendaraan->verified_at?->format('d/m/Y H:i') ?? '-' }}</span>
                        </div>
                        <div class="border-t border-slate-200 pt-4">
                            <a href="{{ route('kalkulator.index') }}"
                               class="inline-flex w-full items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-3.5 py-2 rounded-lg text-xs transition">
                                Buka Kalkulator Simulasi PKB
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </aside>
    </div>
@endsection
