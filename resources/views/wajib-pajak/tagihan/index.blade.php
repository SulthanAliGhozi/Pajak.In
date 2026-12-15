@extends('layouts.app')

@section('title', 'Daftar Tagihan Pajak')

@section('content')
    @php
        $items = $tagihanList ?? collect();
    @endphp

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Daftar Tagihan Pajak</h1>
            <p class="mt-1 text-sm text-slate-600">
                Periksa rincian PKB tahunan, selesaikan pembayaran, dan unduh e-TBPKP untuk tagihan lunas.
            </p>
        </div>
        <a href="{{ route('wp.kendaraan.index') }}"
           class="inline-flex items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-3.5 py-2 rounded-lg transition shrink-0">
            Lihat Kendaraan Saya
        </a>
    </div>

    @if ($items->isEmpty())
        <x-empty-state
            title="Belum ada tagihan pajak"
            description="Tagihan diterbitkan otomatis setelah pengajuan kendaraan Anda disetujui petugas verifikator."
            :action-href="route('wp.kendaraan.index')"
            action-label="Cek Status Kendaraan"
        />
    @else
        <div class="space-y-3 md:hidden">
            @foreach ($items as $t)
                <article class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-mono text-base font-bold text-slate-900">{{ $t->kendaraan?->plat_nomor ?? '-' }}</p>
                            <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $t->kendaraan?->merek }} {{ $t->kendaraan?->model_kendaraan }}</p>
                        </div>
                        <x-status-badge :status="$t->status" />
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs">
                        <div>
                            <dt class="text-slate-500">Tahun Pajak</dt>
                            <dd class="mt-0.5 font-mono font-semibold text-slate-900">{{ $t->tahun_pajak }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Jatuh Tempo</dt>
                            <dd class="mt-0.5 font-mono font-semibold text-slate-900">{{ $t->jatuh_tempo?->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Denda</dt>
                            <dd class="mt-0.5 font-mono font-bold text-slate-900 tabular-nums">Rp {{ number_format((float) $t->denda_keterlambatan, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Total Tagihan</dt>
                            <dd class="mt-0.5 font-mono font-bold text-slate-900 tabular-nums">Rp {{ number_format((float) $t->total_tagihan, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ route('wp.tagihan.show', $t) }}"
                           class="inline-flex flex-1 items-center justify-center {{ $t->isLunas() ? 'border border-slate-300 bg-white hover:bg-slate-50 text-slate-700' : 'bg-emerald-700 hover:bg-emerald-800 text-white shadow-sm' }} font-semibold px-3.5 py-2 rounded-lg text-xs transition">
                            {{ $t->isLunas() ? 'Lihat Rincian' : 'Bayar Tagihan' }}
                        </a>
                        @if ($t->isLunas() && $t->pembayaran)
                            <a href="{{ route('wp.pembayaran.etbpkp', $t->pembayaran) }}"
                               class="inline-flex flex-1 items-center justify-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-3.5 py-2 rounded-lg shadow-sm text-xs transition">
                                Unduh e-TBPKP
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
                            <th scope="col" class="px-5 py-3.5">Kendaraan</th>
                            <th scope="col" class="px-5 py-3.5">Tahun / Tempo</th>
                            <th scope="col" class="px-5 py-3.5">PKB &amp; SWDKLLJ</th>
                            <th scope="col" class="px-5 py-3.5">Denda</th>
                            <th scope="col" class="px-5 py-3.5">Total Tagihan</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($items as $t)
                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    <p class="font-mono text-sm font-bold text-slate-900">{{ $t->kendaraan?->plat_nomor ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $t->kendaraan?->merek }} {{ $t->kendaraan?->model_kendaraan }}</p>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-900">Tahun {{ $t->tahun_pajak }}</p>
                                    <p class="font-mono text-xs text-slate-500">Tempo {{ $t->jatuh_tempo?->format('d/m/Y') }}</p>
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                    PKB+Opsen Rp {{ number_format((float) $t->pkb_pokok + (float) $t->pajak_progresif + (float) $t->opsen_pkb, 0, ',', '.') }}<br>
                                    SWDKLLJ Rp {{ number_format((float) $t->swdkllj, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 font-mono text-xs tabular-nums whitespace-nowrap {{ (float) $t->denda_keterlambatan > 0 ? 'font-bold text-red-600' : 'text-slate-600' }}">
                                    Rp {{ number_format((float) $t->denda_keterlambatan, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 font-mono text-sm font-bold text-slate-900 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float) $t->total_tagihan, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$t->status" />
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('wp.tagihan.show', $t) }}"
                                           class="inline-flex items-center {{ $t->isLunas() ? 'border border-slate-300 bg-white hover:bg-slate-50 text-slate-700' : 'bg-emerald-700 hover:bg-emerald-800 text-white shadow-sm' }} font-semibold px-3.5 py-2 rounded-lg text-xs transition">
                                            {{ $t->isLunas() ? 'Detail' : 'Bayar' }}
                                        </a>
                                        @if ($t->isLunas() && $t->pembayaran)
                                            <a href="{{ route('wp.pembayaran.etbpkp', $t->pembayaran) }}"
                                               class="inline-flex items-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-3.5 py-2 rounded-lg shadow-sm text-xs transition">
                                                e-TBPKP PDF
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
