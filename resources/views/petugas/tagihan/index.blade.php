@extends('layouts.app')

@section('title', 'Tagihan Semua Wajib Pajak')

@section('content')
    @php
        $items = $tagihanList ?? collect();
        $activeFilter = $statusFilter ?? 'all';
        $tabs = [
            'all' => 'Semua Tagihan',
            'belum_lunas' => 'Belum Lunas',
            'lunas' => 'Lunas',
        ];
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">Tagihan Semua Wajib Pajak</h1>
            <p class="mt-1 text-sm text-[#404849]">
                Pantau status pelunasan tagihan PKB dan unduh dokumen e-TBPKP untuk tagihan lunas.
            </p>
        </div>
        <a href="{{ route('petugas.dashboard') }}" class="civic-btn-secondary shrink-0">
            Kembali ke Antrean
        </a>
    </div>

    <nav aria-label="Filter status tagihan" class="mb-6 flex flex-wrap gap-2">
        @foreach ($tabs as $key => $label)
            <a
                href="{{ route('petugas.tagihan.index', ['status' => $key]) }}"
                class="inline-flex min-h-[44px] items-center rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $activeFilter === $key ? 'bg-[#003A3E] text-white' : 'border border-[#D8DADC] bg-white text-[#191C1E] hover:bg-[#ECEEF0]' }}"
                @if ($activeFilter === $key) aria-current="page" @endif
            >
                {{ $label }}
            </a>
        @endforeach
    </nav>

    @if ($items->isEmpty())
        <x-empty-state
            title="Tidak ada data tagihan pada filter ini"
            description="Belum ada tagihan pajak dengan status yang dipilih. Coba tampilkan semua status tagihan."
            :action-href="route('petugas.tagihan.index', ['status' => 'all'])"
            action-label="Tampilkan Semua Tagihan"
        />
    @else
        <div class="space-y-3 md:hidden">
            @foreach ($items as $t)
                <article class="stitch-card p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="plate-code text-base">{{ $t->kendaraan?->plat_nomor ?? '-' }}</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#191C1E]">{{ $t->kendaraan?->user?->name ?? '-' }}</p>
                        </div>
                        <x-status-badge :status="$t->status" />
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-[#F2F4F6] p-3.5 text-xs">
                        <div>
                            <dt class="text-[#404849]">Tahun / Tempo</dt>
                            <dd class="mt-0.5 font-mono font-semibold text-[#191C1E]">{{ $t->tahun_pajak }} ({{ $t->jatuh_tempo?->format('d/m/Y') }})</dd>
                        </div>
                        <div>
                            <dt class="text-[#404849]">Total Tagihan</dt>
                            <dd class="mt-0.5 font-mono font-bold text-[#003A3E] tabular-nums">Rp {{ number_format((float) $t->total_tagihan, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    @if ($t->isLunas() && $t->pembayaran)
                        <div class="mt-4">
                            <a href="{{ route('petugas.pembayaran.etbpkp', $t->pembayaran) }}" class="civic-btn-primary w-full text-xs">
                                Unduh e-TBPKP (PDF)
                            </a>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>

        <div class="hidden md:block stitch-card p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#BFC8C9] text-xs font-semibold text-[#404849]">
                            <th scope="col" class="px-4 py-3">Kendaraan</th>
                            <th scope="col" class="px-4 py-3">Wajib Pajak</th>
                            <th scope="col" class="px-4 py-3">Tahun / Tempo</th>
                            <th scope="col" class="px-4 py-3">Total Tagihan</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3 text-right">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ECEEF0]">
                        @foreach ($items as $t)
                            <tr class="transition-colors hover:bg-[#F2F4F6]">
                                <td class="px-4 py-4">
                                    <p class="plate-code text-sm">{{ $t->kendaraan?->plat_nomor ?? '-' }}</p>
                                    <p class="text-xs text-[#404849]">{{ $t->kendaraan?->merek }} {{ $t->kendaraan?->model_kendaraan }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-[#191C1E]">{{ $t->kendaraan?->user?->name ?? '-' }}</p>
                                    <p class="text-xs text-[#404849]">{{ $t->kendaraan?->provinsi }}</p>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-[#191C1E]">Tahun {{ $t->tahun_pajak }}</p>
                                    <p class="font-mono text-xs text-[#404849]">Tempo {{ $t->jatuh_tempo?->format('d/m/Y') }}</p>
                                </td>
                                <td class="px-4 py-4 font-mono text-sm font-bold text-[#003A3E] tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float) $t->total_tagihan, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$t->status" />
                                </td>
                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    @if ($t->isLunas() && $t->pembayaran)
                                        <a href="{{ route('petugas.pembayaran.etbpkp', $t->pembayaran) }}" class="civic-btn-primary px-4 py-2 text-xs">
                                            Unduh e-TBPKP
                                        </a>
                                    @else
                                        <span class="text-xs text-[#404849]">Menunggu bayar</span>
                                    @endif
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
