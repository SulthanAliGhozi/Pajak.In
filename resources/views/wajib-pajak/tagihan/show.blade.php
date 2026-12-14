@extends('layouts.app')

@section('title', 'Detail Tagihan & Pembayaran ' . ($tagihan->kendaraan?->plat_nomor ?? ''))

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">
                    Detail Tagihan &amp; Pembayaran
                </h1>
                <x-status-badge :status="$tagihan->status" />
            </div>
            <p class="mt-1 text-sm text-[#404849]">
                Tahun Pajak {{ $tagihan->tahun_pajak }} &middot; {{ $tagihan->kendaraan?->plat_nomor }} ({{ $tagihan->kendaraan?->merek }} {{ $tagihan->kendaraan?->model_kendaraan }})
            </p>
        </div>
        <a href="{{ route('wp.tagihan.index') }}" class="civic-btn-secondary shrink-0">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        <section aria-labelledby="rincian-tagihan-heading" class="stitch-card p-6 sm:p-7 lg:col-span-7 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                @if (!empty($tagihan->tarif_sumber))
                    <x-status-badge :status="$tagihan->tarif_sumber" />
                @else
                    <h2 id="rincian-tagihan-heading" class="font-headline text-base font-bold text-[#191C1E]">Rincian Tagihan</h2>
                @endif
                @if (!empty($tagihan->regulation_note))
                    <span class="text-xs font-semibold text-[#003A3E]">{{ $tagihan->regulation_note }}</span>
                @endif
            </div>

            <div class="stitch-panel flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="plate-code text-sm">{{ $tagihan->kendaraan?->plat_nomor }}</p>
                    <p class="mt-0.5 text-xs text-[#404849]">
                        {{ $tagihan->kendaraan?->merek }} {{ $tagihan->kendaraan?->model_kendaraan }} &middot;
                        {{ $tagihan->kendaraan?->jenis_kendaraan === 'mobil' ? 'Mobil' : 'Sepeda Motor' }} ({{ $tagihan->kendaraan?->tahun_pembuatan }})
                    </p>
                </div>
                <div class="text-xs text-[#404849] sm:text-right">
                    <p class="font-mono font-semibold text-[#191C1E]">NJKB: Rp {{ number_format((float) ($tagihan->kendaraan?->njkb ?? 0), 0, ',', '.') }}</p>
                    <p class="mt-0.5">Jatuh tempo {{ $tagihan->jatuh_tempo?->format('d/m/Y') }}</p>
                </div>
            </div>

            <div>
                <h2 id="rincian-tagihan-heading" class="sr-only">Rincian Komponen Tagihan</h2>
                <table class="w-full text-sm">
                    <caption class="sr-only">Rincian tagihan pajak kendaraan bermotor</caption>
                    <tbody class="divide-y divide-[#ECEEF0]">
                        <tr>
                            <th scope="row" class="py-3 pr-4 text-left font-normal text-[#404849]">PKB Pokok</th>
                            <td class="py-3 text-right font-mono text-xs sm:text-sm font-bold text-[#191C1E] tabular-nums">
                                Rp {{ number_format((float) $tagihan->pkb_pokok, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th scope="row" class="py-3 pr-4 text-left font-normal text-[#404849]">
                                Pajak Progresif (Ke-{{ $tagihan->kendaraan?->urutan_kepemilikan ?? 1 }})
                            </th>
                            <td class="py-3 text-right font-mono text-xs sm:text-sm font-bold text-[#191C1E] tabular-nums">
                                Rp {{ number_format((float) $tagihan->pajak_progresif, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th scope="row" class="py-3 pr-4 text-left font-normal text-[#404849]">Opsen PKB Kab/Kota</th>
                            <td class="py-3 text-right font-mono text-xs sm:text-sm font-bold text-[#191C1E] tabular-nums">
                                Rp {{ number_format((float) $tagihan->opsen_pkb, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th scope="row" class="py-3 pr-4 text-left font-normal text-[#404849]">SWDKLLJ</th>
                            <td class="py-3 text-right font-mono text-xs sm:text-sm font-bold text-[#191C1E] tabular-nums">
                                Rp {{ number_format((float) $tagihan->swdkllj, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th scope="row" class="py-3 pr-4 text-left font-normal text-[#404849]">Denda Keterlambatan</th>
                            <td class="py-3 text-right font-mono text-xs sm:text-sm font-bold {{ (float) $tagihan->denda_keterlambatan > 0 ? 'text-[#BA0035]' : 'text-[#191C1E]' }} tabular-nums">
                                Rp {{ number_format((float) $tagihan->denda_keterlambatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-3 flex items-center justify-between rounded-xl bg-[#F2F4F6] px-4 py-3.5">
                    <span class="text-sm font-bold text-[#191C1E]">Total Tagihan</span>
                    <span class="font-mono text-lg font-bold text-[#003A3E] tabular-nums">
                        Rp {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </section>

        <section aria-labelledby="aksi-pembayaran-heading" class="lg:col-span-5">
            @if ($tagihan->isLunas() && $tagihan->pembayaran)
                <div class="stitch-card p-6 space-y-5">
                    <div class="rounded-2xl bg-[#DCFCE7] p-4 text-[#14532D]">
                        <h2 id="aksi-pembayaran-heading" class="font-headline text-lg font-bold">Tagihan Sudah Lunas</h2>
                        <p class="mt-1 text-xs leading-relaxed">
                            Pembayaran tercatat resmi. Unduh dokumen e-TBPKP hitam-putih siap cetak dalam format PDF.
                        </p>
                    </div>

                    <dl class="divide-y divide-[#ECEEF0] text-sm">
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-[#404849]">Nomor e-TBPKP</dt>
                            <dd class="font-mono text-xs font-bold text-[#003A3E] tabular-nums">{{ $tagihan->pembayaran->no_etbpkp }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-[#404849]">Kode Transaksi</dt>
                            <dd class="font-mono text-xs font-semibold text-[#191C1E] tabular-nums">{{ $tagihan->pembayaran->kode_transaksi }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-[#404849]">Metode Bayar</dt>
                            <dd class="font-semibold text-[#191C1E]">{{ $tagihan->pembayaran->metode_pembayaran }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-[#404849]">Tanggal Bayar</dt>
                            <dd class="font-mono text-xs font-semibold text-[#191C1E]">{{ $tagihan->pembayaran->tanggal_bayar?->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-[#404849]">Nominal Dibayar</dt>
                            <dd class="font-mono text-sm font-bold text-[#15803D] tabular-nums">
                                Rp {{ number_format((float) $tagihan->pembayaran->nominal_dibayar, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>

                    <a href="{{ route('wp.pembayaran.etbpkp', $tagihan->pembayaran) }}" class="civic-btn-primary w-full">
                        Unduh e-TBPKP (PDF)
                    </a>
                </div>
            @else
                <div class="stitch-card p-6 space-y-4">
                    <h2 id="aksi-pembayaran-heading" class="sr-only">Pelunasan Tagihan</h2>

                    <div class="stitch-panel p-5">
                        <p class="text-xs font-medium text-[#404849]">Total yang Harus Dibayar</p>
                        <strong class="mt-1 block font-mono text-2xl font-bold text-[#003A3E] sm:text-3xl tabular-nums">
                            Rp {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div id="midtrans-status-box" role="status" class="hidden rounded-xl px-4 py-3 text-xs font-semibold"></div>

                    <button
                        type="button"
                        data-midtrans-pay
                        data-token-url="{{ route('wp.tagihan.midtrans.token', $tagihan) }}"
                        data-sync-url="{{ route('wp.tagihan.midtrans.sync', $tagihan) }}"
                        class="civic-btn-primary w-full"
                    >
                        Bayar via Midtrans Snap (Sandbox)
                    </button>

                    @if (!empty($tagihan->midtrans_order_id))
                        <div class="stitch-panel p-4 space-y-3 text-xs">
                            <p class="font-semibold text-[#191C1E]">Order Midtrans Terakhir</p>
                            <dl class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-[#404849]">Order ID</dt>
                                    <dd class="font-mono font-bold text-[#191C1E]">{{ $tagihan->midtrans_order_id }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-[#404849]">Status</dt>
                                    <dd class="font-mono font-bold text-[#B45309]">{{ strtolower((string) ($tagihan->midtrans_status ?? 'pending')) }}</dd>
                                </div>
                            </dl>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <form method="POST" action="{{ route('wp.tagihan.midtrans.sync', $tagihan) }}" class="flex-1" data-loading-submit>
                                    @csrf
                                    <button type="submit" data-loading-text="Memeriksa..." class="civic-btn-tonal w-full text-xs">
                                        Periksa Status Midtrans
                                    </button>
                                </form>
                                @if (!empty($tagihan->midtrans_redirect_url))
                                    <a href="{{ $tagihan->midtrans_redirect_url }}" target="_blank" rel="noopener" class="civic-btn-secondary flex-1 text-xs">
                                        Buka Halaman Midtrans
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <details class="stitch-panel p-4">
                        <summary class="text-xs font-semibold text-[#191C1E]">
                            Simulasi Pelunasan Instan (Offline)
                        </summary>
                        <form method="POST" action="{{ route('wp.tagihan.bayar', $tagihan) }}" class="mt-3 space-y-3" data-loading-submit>
                            @csrf
                            <div>
                                <label for="metode_pembayaran" class="block text-xs font-semibold text-[#191C1E]">Metode Pembayaran *</label>
                                <select id="metode_pembayaran" name="metode_pembayaran" required class="civic-input mt-1 bg-white">
                                    <option value="Virtual Account Bank" @selected(old('metode_pembayaran') === 'Virtual Account Bank')>Virtual Account Bank</option>
                                    <option value="QRIS Simulasi" @selected(old('metode_pembayaran') === 'QRIS Simulasi')>QRIS Simulasi</option>
                                    <option value="Loket Samsat" @selected(old('metode_pembayaran') === 'Loket Samsat')>Loket Samsat</option>
                                </select>
                                @error('metode_pembayaran')
                                    <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" data-loading-text="Memproses pembayaran..." class="civic-btn-secondary w-full text-xs">
                                Konfirmasi Pelunasan Offline
                            </button>
                        </form>
                    </details>

                    @if (!empty(config('services.midtrans.client_key')))
                        @php
                            $snapScriptUrl = config('services.midtrans.is_production')
                                ? 'https://app.midtrans.com/snap/snap.js'
                                : 'https://app.sandbox.midtrans.com/snap/snap.js';
                        @endphp
                        <script src="{{ $snapScriptUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}" defer></script>
                    @endif
                </div>
            @endif
        </section>
    </div>
@endsection
