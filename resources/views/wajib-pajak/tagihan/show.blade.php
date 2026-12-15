@extends('layouts.app')

@section('title', 'Detail Tagihan & Pembayaran ' . ($tagihan->kendaraan?->plat_nomor ?? ''))

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-headline text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Detail Tagihan &amp; Pembayaran
                </h1>
                <x-status-badge :status="$tagihan->status" />
            </div>
            <p class="mt-1 text-sm text-slate-600">
                Tahun Pajak {{ $tagihan->tahun_pajak }} &middot; {{ $tagihan->kendaraan?->plat_nomor }} ({{ $tagihan->kendaraan?->merek }} {{ $tagihan->kendaraan?->model_kendaraan }})
            </p>
        </div>
        <a href="{{ route('wp.tagihan.index') }}"
           class="inline-flex items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-3.5 py-2 rounded-lg text-sm transition shrink-0">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        <section aria-labelledby="rincian-tagihan-heading" class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-7 lg:col-span-7 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                @if (!empty($tagihan->tarif_sumber))
                    <x-status-badge :status="$tagihan->tarif_sumber" />
                @else
                    <h2 id="rincian-tagihan-heading" class="font-headline text-base font-bold text-slate-900">Rincian Tagihan</h2>
                @endif
                @if (!empty($tagihan->regulation_note))
                    <span class="text-xs font-semibold text-emerald-700">{{ $tagihan->regulation_note }}</span>
                @endif
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-mono text-sm font-bold text-slate-900">{{ $tagihan->kendaraan?->plat_nomor }}</p>
                    <p class="mt-0.5 text-xs text-slate-600">
                        {{ $tagihan->kendaraan?->merek }} {{ $tagihan->kendaraan?->model_kendaraan }} &middot;
                        {{ $tagihan->kendaraan?->jenis_kendaraan === 'mobil' ? 'Mobil' : 'Sepeda Motor' }} ({{ $tagihan->kendaraan?->tahun_pembuatan }})
                    </p>
                </div>
                <div class="text-xs text-slate-600 sm:text-right">
                    <p class="font-mono font-semibold text-slate-900">NJKB: Rp {{ number_format((float) ($tagihan->kendaraan?->njkb ?? 0), 0, ',', '.') }}</p>
                    <p class="mt-0.5">Jatuh tempo {{ $tagihan->jatuh_tempo?->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl border border-slate-200">
                <h2 id="rincian-tagihan-heading" class="sr-only">Rincian Komponen Tagihan</h2>
                <table class="w-full text-sm">
                    <caption class="sr-only">Rincian tagihan pajak kendaraan bermotor</caption>
                    <thead class="bg-slate-100 border-b border-slate-200 text-slate-700 text-xs uppercase font-bold">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left">Komponen Pajak</th>
                            <th scope="col" class="px-4 py-3 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-3 text-left font-normal text-slate-600">PKB Pokok</th>
                            <td class="px-4 py-3 text-right font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $tagihan->pkb_pokok, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-3 text-left font-normal text-slate-600">
                                Pajak Progresif (Ke-{{ $tagihan->kendaraan?->urutan_kepemilikan ?? 1 }})
                            </th>
                            <td class="px-4 py-3 text-right font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $tagihan->pajak_progresif, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-3 text-left font-normal text-slate-600">Opsen PKB Kab/Kota</th>
                            <td class="px-4 py-3 text-right font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $tagihan->opsen_pkb, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-3 text-left font-normal text-slate-600">SWDKLLJ</th>
                            <td class="px-4 py-3 text-right font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $tagihan->swdkllj, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-3 text-left font-normal text-slate-600">Denda Keterlambatan</th>
                            <td class="px-4 py-3 text-right font-mono text-xs sm:text-sm font-bold {{ (float) $tagihan->denda_keterlambatan > 0 ? 'text-red-600' : 'text-slate-900' }} tabular-nums">
                                Rp {{ number_format((float) $tagihan->denda_keterlambatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="flex items-center justify-between border-t border-slate-200 bg-slate-50 px-4 py-3.5">
                    <span class="text-sm font-bold text-slate-900">Total Tagihan</span>
                    <span class="font-mono text-lg font-bold text-slate-900 tabular-nums">
                        Rp {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </section>

        <section aria-labelledby="aksi-pembayaran-heading" class="lg:col-span-5">
            @if ($tagihan->isLunas() && $tagihan->pembayaran)
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 space-y-5">
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                        <h2 id="aksi-pembayaran-heading" class="font-headline text-lg font-bold">Tagihan Sudah Lunas</h2>
                        <p class="mt-1 text-xs leading-relaxed text-emerald-800">
                            Pembayaran tercatat resmi. Unduh dokumen e-TBPKP hitam-putih siap cetak dalam format PDF.
                        </p>
                    </div>

                    <dl class="divide-y divide-slate-200 text-sm">
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-600">Nomor e-TBPKP</dt>
                            <dd class="font-mono text-xs font-bold text-slate-900 tabular-nums">{{ $tagihan->pembayaran->no_etbpkp }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-600">Kode Transaksi</dt>
                            <dd class="font-mono text-xs font-semibold text-slate-900 tabular-nums">{{ $tagihan->pembayaran->kode_transaksi }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-600">Metode Bayar</dt>
                            <dd class="font-semibold text-slate-900">{{ $tagihan->pembayaran->metode_pembayaran }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-600">Tanggal Bayar</dt>
                            <dd class="font-mono text-xs font-semibold text-slate-900">{{ $tagihan->pembayaran->tanggal_bayar?->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-600">Nominal Dibayar</dt>
                            <dd class="font-mono text-sm font-bold text-emerald-700 tabular-nums">
                                Rp {{ number_format((float) $tagihan->pembayaran->nominal_dibayar, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>

                    <a href="{{ route('wp.pembayaran.etbpkp', $tagihan->pembayaran) }}"
                       class="inline-flex w-full items-center justify-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm text-sm transition">
                        Unduh e-TBPKP (PDF)
                    </a>
                </div>
            @else
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 space-y-4">
                    <h2 id="aksi-pembayaran-heading" class="sr-only">Pelunasan Tagihan</h2>

                    <div class="rounded-xl border border-rose-200 bg-rose-50/80 p-5 text-rose-900">
                        <p class="text-xs font-semibold uppercase tracking-wide text-rose-700">Total yang Harus Dibayar</p>
                        <strong class="mt-1 block font-mono text-2xl font-bold sm:text-3xl tabular-nums">
                            Rp {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div id="midtrans-status-box" role="status" class="hidden rounded-xl px-4 py-3 text-xs font-semibold"></div>

                    <button
                        type="button"
                        data-midtrans-pay
                        data-token-url="{{ route('wp.tagihan.midtrans.token', $tagihan) }}"
                        data-sync-url="{{ route('wp.tagihan.midtrans.sync', $tagihan) }}"
                        class="inline-flex w-full items-center justify-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm text-sm transition"
                    >
                        Bayar via Midtrans Snap (Sandbox)
                    </button>

                    @if (!empty($tagihan->midtrans_order_id))
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3 text-xs">
                            <p class="font-semibold text-slate-900">Order Midtrans Terakhir</p>
                            <dl class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-slate-600">Order ID</dt>
                                    <dd class="font-mono font-bold text-slate-900">{{ $tagihan->midtrans_order_id }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-slate-600">Status</dt>
                                    <dd class="font-mono font-bold text-amber-700">{{ strtolower((string) ($tagihan->midtrans_status ?? 'pending')) }}</dd>
                                </div>
                            </dl>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <form method="POST" action="{{ route('wp.tagihan.midtrans.sync', $tagihan) }}" class="flex-1" data-loading-submit>
                                    @csrf
                                    <button type="submit" data-loading-text="Memeriksa..."
                                            class="inline-flex w-full items-center justify-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-3.5 py-2 rounded-lg shadow-sm text-xs transition">
                                        Periksa Status Midtrans
                                    </button>
                                </form>
                                @if (!empty($tagihan->midtrans_redirect_url))
                                    <a href="{{ $tagihan->midtrans_redirect_url }}" target="_blank" rel="noopener"
                                       class="inline-flex flex-1 items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-3.5 py-2 rounded-lg text-xs transition">
                                        Buka Halaman Midtrans
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <details class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <summary class="text-xs font-semibold text-slate-900">
                            Simulasi Pelunasan Instan (Offline)
                        </summary>
                        <form method="POST" action="{{ route('wp.tagihan.bayar', $tagihan) }}" class="mt-3 space-y-3" data-loading-submit>
                            @csrf
                            <div>
                                <label for="metode_pembayaran" class="block text-xs font-semibold text-slate-900">Metode Pembayaran *</label>
                                <select id="metode_pembayaran" name="metode_pembayaran" required class="civic-input mt-1 bg-white">
                                    <option value="Virtual Account Bank" @selected(old('metode_pembayaran') === 'Virtual Account Bank')>Virtual Account Bank</option>
                                    <option value="QRIS Simulasi" @selected(old('metode_pembayaran') === 'QRIS Simulasi')>QRIS Simulasi</option>
                                    <option value="Loket Samsat" @selected(old('metode_pembayaran') === 'Loket Samsat')>Loket Samsat</option>
                                </select>
                                @error('metode_pembayaran')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" data-loading-text="Memproses pembayaran..."
                                    class="inline-flex w-full items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-3.5 py-2 rounded-lg text-xs transition">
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
