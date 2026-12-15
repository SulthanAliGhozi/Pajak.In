@extends('layouts.app')

@section('title', 'Detail Pengguna - ' . $user->name)

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">{{ $user->name }}</h1>
                <span class="rounded-full {{ $user->role === 'petugas' ? 'bg-[#003A3E] text-white' : 'bg-[#DBE4E5] text-[#003A3E]' }} px-3 py-1 font-mono text-xs font-bold uppercase">
                    {{ str_replace('_', ' ', $user->role) }}
                </span>
            </div>
            <p class="mt-1 font-mono text-sm text-[#404849]">{{ $user->email }}</p>
        </div>

        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('petugas.kelola-pengguna.index') }}" class="civic-btn-secondary">
                Kembali ke Daftar
            </a>
            @if ($user->id !== auth()->id())
                <button type="button"
                        data-delete-user-trigger
                        data-delete-url="{{ route('petugas.kelola-pengguna.destroy', $user) }}"
                        data-user-name="{{ $user->name }}"
                        class="civic-btn-danger">
                    Hapus Pengguna
                </button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        <section class="stitch-card p-6 lg:col-span-5">
            <h2 class="font-headline text-lg font-bold text-[#191C1E]">Informasi Akun</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="stitch-panel p-3.5">
                    <dt class="text-xs text-[#404849]">Alamat Email</dt>
                    <dd class="mt-0.5 font-mono font-semibold text-[#191C1E]">{{ $user->email }}</dd>
                </div>
                <div class="stitch-panel p-3.5">
                    <dt class="text-xs text-[#404849]">NIK / NPWP</dt>
                    <dd class="mt-0.5 font-mono font-semibold text-[#191C1E]">{{ $user->nik ?? $user->npwp ?? '-' }}</dd>
                </div>
                <div class="stitch-panel p-3.5">
                    <dt class="text-xs text-[#404849]">Tanggal Bergabung</dt>
                    <dd class="mt-0.5 font-mono font-semibold text-[#191C1E]">{{ $user->created_at?->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </section>

        <section class="stitch-card p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-lg font-bold text-[#191C1E]">Kendaraan Terdaftar</h2>
                <span class="font-mono text-xs font-bold text-[#003A3E]">{{ $user->kendaraan->count() }} Unit</span>
            </div>

            @if ($user->kendaraan->isEmpty())
                <p class="mt-4 text-sm text-[#404849]">Pengguna ini belum mendaftarkan kendaraan apa pun.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach ($user->kendaraan as $k)
                        <div class="stitch-panel flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <span class="plate-code text-sm">{{ $k->plat_nomor }}</span>
                                    <x-status-badge :status="$k->status_verifikasi" />
                                </div>
                                <p class="mt-1 text-xs text-[#404849]">
                                    {{ $k->merek }} {{ $k->model_kendaraan }} ({{ $k->tahun_pembuatan }}) &middot; {{ $k->provinsi }}
                                </p>
                            </div>
                            <span class="font-mono text-xs font-bold text-[#003A3E] tabular-nums">
                                Rp {{ number_format((float) $k->njkb, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection