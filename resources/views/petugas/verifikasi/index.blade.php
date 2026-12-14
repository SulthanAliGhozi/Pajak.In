@extends('layouts.app')

@section('title', 'Daftar Verifikasi Kendaraan')

@section('content')
    @php
        $items = $kendaraanList ?? collect();
        $activeFilter = $statusFilter ?? 'pending';
        $tabs = [
            'pending' => 'Menunggu Verifikasi',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'all' => 'Semua Status',
        ];
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">Daftar Verifikasi Kendaraan</h1>
            <p class="mt-1 text-sm text-[#404849]">
                Saring pengajuan berdasarkan status untuk meninjau berkas KTP/STNK atau melihat riwayat pemeriksaan.
            </p>
        </div>
        <a href="{{ route('petugas.dashboard') }}" class="civic-btn-secondary shrink-0">
            Kembali ke Antrean
        </a>
    </div>

    <nav aria-label="Filter status verifikasi" class="mb-6 flex flex-wrap gap-2">
        @foreach ($tabs as $key => $label)
            <a
                href="{{ route('petugas.verifikasi.index', ['status' => $key]) }}"
                class="inline-flex min-h-[44px] items-center rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $activeFilter === $key ? 'bg-[#003A3E] text-white' : 'border border-[#D8DADC] bg-white text-[#191C1E] hover:bg-[#ECEEF0]' }}"
                @if ($activeFilter === $key) aria-current="page" @endif
            >
                {{ $label }}
            </a>
        @endforeach
    </nav>

    @if ($items->isEmpty())
        <x-empty-state
            title="Tidak ada kendaraan pada filter ini"
            description="Belum ada pengajuan kendaraan dengan status yang dipilih. Coba pilih filter status lainnya."
            :action-href="route('petugas.verifikasi.index', ['status' => 'all'])"
            action-label="Tampilkan Semua Status"
        />
    @else
        <div class="space-y-3 md:hidden">
            @foreach ($items as $k)
                <article class="stitch-card p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="plate-code text-base">{{ $k->plat_nomor }}</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#191C1E]">{{ $k->merek }} {{ $k->model_kendaraan }}</p>
                            <p class="text-xs text-[#404849]">Pemilik: {{ $k->user?->name ?? '-' }}</p>
                        </div>
                        <x-status-badge :status="$k->status_verifikasi" />
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-[#F2F4F6] p-3.5 text-xs">
                        <div>
                            <dt class="text-[#404849]">Provinsi</dt>
                            <dd class="mt-0.5 font-semibold text-[#191C1E]">{{ $k->provinsi }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404849]">NJKB Diajukan</dt>
                            <dd class="mt-0.5 font-mono font-bold text-[#003A3E] tabular-nums">Rp {{ number_format((float) $k->njkb, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    <div class="mt-4">
                        <a href="{{ route('petugas.verifikasi.show', $k) }}" class="civic-btn-primary w-full text-xs">
                            Periksa Detail &amp; Berkas
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="hidden md:block stitch-card p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#BFC8C9] text-xs font-semibold text-[#404849]">
                            <th scope="col" class="px-4 py-3">Plat Nomor</th>
                            <th scope="col" class="px-4 py-3">Wajib Pajak</th>
                            <th scope="col" class="px-4 py-3">Spesifikasi</th>
                            <th scope="col" class="px-4 py-3">NJKB Diajukan</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ECEEF0]">
                        @foreach ($items as $k)
                            <tr class="transition-colors hover:bg-[#F2F4F6]">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="plate-code text-sm">{{ $k->plat_nomor }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-[#191C1E]">{{ $k->user?->name ?? '-' }}</p>
                                    <p class="text-xs text-[#404849]">
                                        {{ $k->user?->profile?->jenis_entitas === 'usaha' ? 'Badan Usaha' : 'Pribadi' }} &middot; {{ $k->provinsi }}
                                    </p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-[#191C1E]">{{ $k->merek }} {{ $k->model_kendaraan }}</p>
                                    <p class="text-xs text-[#404849]">{{ ucfirst($k->jenis_kendaraan) }} &middot; {{ $k->tahun_pembuatan }} &middot; {{ $k->kapasitas_cc }} cc</p>
                                </td>
                                <td class="px-4 py-4 font-mono text-xs font-bold text-[#191C1E] tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float) $k->njkb, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$k->status_verifikasi" />
                                </td>
                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('petugas.verifikasi.show', $k) }}" class="civic-btn-primary px-4 py-2 text-xs">
                                        Periksa Berkas
                                    </a>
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
