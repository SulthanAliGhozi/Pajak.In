@extends('layouts.app')

@section('title', 'Daftar Tagihan Pajak')

@section('content')
    @php
        $items = $tagihanList ?? collect();
    @endphp

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">Daftar Tagihan Pajak</h1>
            <p class="mt-1 text-sm text-[#404849]">
                Periksa rincian PKB tahunan, selesaikan pembayaran, dan unduh e-TBPKP untuk tagihan lunas.
            </p>
        </div>
        <a href="{{ route('wp.kendaraan.index') }}" class="civic-btn-secondary shrink-0">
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
                <article class="stitch-card p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="plate-code text-base">{{ $t->kendaraan?->plat_nomor ?? '-' }}</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#191C1E]">{{ $t->kendaraan?->merek }} {{ $t->kendaraan?->model_kendaraan }}</p>
                        </div>
                        <x-status-badge :status="$t->status" />
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-[#F2F4F6] p-3.5 text-xs">
                        <div>
                            <dt class="text-[#404849]">Tahun Pajak</dt>
                            <dd class="mt-0.5 font-mono font-semibold text-[#191C1E]">{{ $t->tahun_pajak }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404849]">Jatuh Tempo</dt>
                            <dd class="mt-0.5 font-mono font-semibold text-[#191C1E]">{{ $t->jatuh_tempo?->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404849]">Denda</dt>
                            <dd class="mt-0.5 font-mono font-bold text-[#191C1E] tabular-nums">Rp {{ number_format((float) $t->denda_keterlambatan, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404849]">Total Tagihan</dt>
                            <dd class="mt-0.5 font-mono font-bold text-[#003A3E] tabular-nums">Rp {{ number_format((float) $t->total_tagihan, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ route('wp.tagihan.show', $t) }}" class="civic-btn-primary flex-1 text-xs">
                            {{ $t->isLunas() ? 'Lihat Rincian' : 'Bayar Tagihan' }}
                        </a>
                        @if ($t->isLunas() && $t->pembayaran)
                            <a href="{{ route('wp.pembayaran.etbpkp', $t->pembayaran) }}" class="civic-btn-secondary flex-1 text-xs">
                                Unduh e-TBPKP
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
                            <th scope="col" class="px-4 py-3">Kendaraan</th>
                            <th scope="col" class="px-4 py-3">Tahun / Tempo</th>
                            <th scope="col" class="px-4 py-3">PKB &amp; SWDKLLJ</th>
                            <th scope="col" class="px-4 py-3">Denda</th>
                            <th scope="col" class="px-4 py-3">Total Tagihan</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ECEEF0]">
                        @foreach ($items as $t)
                            <tr class="transition-colors hover:bg-[#F2F4F6]">
                                <td class="px-4 py-4">
                                    <p class="plate-code text-sm">{{ $t->kendaraan?->plat_nomor ?? '-' }}</p>
                                    <p class="text-xs text-[#404849]">{{ $t->kendaraan?->merek }} {{ $t->kendaraan?->model_kendaraan }}</p>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-[#191C1E]">Tahun {{ $t->tahun_pajak }}</p>
                                    <p class="font-mono text-xs text-[#404849]">Tempo {{ $t->jatuh_tempo?->format('d/m/Y') }}</p>
                                </td>
                                <td class="px-4 py-4 font-mono text-xs text-[#404849] tabular-nums whitespace-nowrap">
                                    PKB+Opsen Rp {{ number_format((float) $t->pkb_pokok + (float) $t->pajak_progresif + (float) $t->opsen_pkb, 0, ',', '.') }}<br>
                                    SWDKLLJ Rp {{ number_format((float) $t->swdkllj, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 font-mono text-xs tabular-nums whitespace-nowrap {{ (float) $t->denda_keterlambatan > 0 ? 'font-bold text-[#BA0035]' : 'text-[#404849]' }}">
                                    Rp {{ number_format((float) $t->denda_keterlambatan, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 font-mono text-sm font-bold text-[#003A3E] tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float) $t->total_tagihan, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$t->status" />
                                </td>
                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('wp.tagihan.show', $t) }}" class="{{ $t->isLunas() ? 'civic-btn-secondary' : 'civic-btn-primary' }} px-4 py-2 text-xs">
                                            {{ $t->isLunas() ? 'Detail' : 'Bayar' }}
                                        </a>
                                        @if ($t->isLunas() && $t->pembayaran)
                                            <a href="{{ route('wp.pembayaran.etbpkp', $t->pembayaran) }}" class="civic-btn-primary px-4 py-2 text-xs">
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
