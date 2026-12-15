@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">
                Kelola Pengguna
            </h1>
            <p class="mt-1 text-sm text-[#404849]">
                Daftar akun Wajib Pajak dan Petugas Samsat yang terdaftar di sistem.
            </p>
        </div>
        <span class="rounded-full bg-[#DBE4E5] px-3.5 py-1.5 font-mono text-xs font-bold text-[#003A3E]">
            Total: {{ $users->total() }} Akun
        </span>
    </div>

    {{-- Filter & Pencarian --}}
    <section class="stitch-card mb-6 p-5">
        <form method="GET" action="{{ route('petugas.kelola-pengguna.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
            <div class="sm:col-span-6">
                <label for="q" class="block text-xs font-semibold text-[#191C1E]">Cari Nama atau Email</label>
                <input
                    id="q"
                    name="q"
                    type="text"
                    value="{{ $search }}"
                    placeholder="Ketik nama atau alamat email..."
                    class="civic-input mt-1.5"
                >
            </div>
            <div class="sm:col-span-3">
                <label for="role" class="block text-xs font-semibold text-[#191C1E]">Filter Role</label>
                <select id="role" name="role" class="civic-input mt-1.5">
                    <option value="">Semua Role</option>
                    <option value="wajib_pajak" @selected($role === 'wajib_pajak')>Wajib Pajak</option>
                    <option value="petugas" @selected($role === 'petugas')>Petugas Samsat</option>
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-3">
                <button type="submit" class="civic-btn-primary w-full">Filter</button>
                @if ($search !== '' || $role !== '')
                    <a href="{{ route('petugas.kelola-pengguna.index') }}" class="civic-btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </section>

    {{-- Tabel Pengguna --}}
    <section class="stitch-card overflow-hidden">
        @if ($users->isEmpty())
            <div class="p-10 text-center">
                <p class="font-headline text-base font-bold text-[#191C1E]">Pengguna tidak ditemukan</p>
                <p class="mt-1 text-sm text-[#404849]">Coba ubah kata kunci pencarian atau filter role.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#ECEEF0] bg-[#F2F4F6] text-xs font-bold uppercase tracking-wider text-[#404849]">
                        <tr>
                            <th class="px-5 py-3.5">Pengguna</th>
                            <th class="px-5 py-3.5">Role</th>
                            <th class="px-5 py-3.5">Aset Kendaraan</th>
                            <th class="px-5 py-3.5">Terdaftar</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ECEEF0]">
                        @foreach ($users as $item)
                            <tr class="transition-colors hover:bg-[#F8F9FB]">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-[#191C1E]">
                                        {{ $item->name }}
                                        @if ($item->id === auth()->id())
                                            <span class="ml-1.5 rounded-full bg-[#DBE4E5] px-2 py-0.5 font-mono text-[10px] font-bold text-[#003A3E]">ANDA</span>
                                        @endif
                                    </p>
                                    <p class="font-mono text-xs text-[#404849]">{{ $item->email }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($item->role === 'petugas')
                                        <span class="inline-flex rounded-full bg-[#003A3E] px-2.5 py-1 font-mono text-xs font-semibold text-white">
                                            Petugas
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-[#F2F4F6] px-2.5 py-1 font-mono text-xs font-semibold text-[#191C1E]">
                                            Wajib Pajak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 font-mono text-xs font-semibold text-[#191C1E] tabular-nums">
                                    {{ $item->kendaraan_count ?? 0 }} Unit
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-[#404849]">
                                    {{ $item->created_at?->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('petugas.kelola-pengguna.show', $item) }}" class="civic-btn-secondary !min-h-[36px] !px-3.5 !py-1.5 text-xs">
                                            Lihat Detail
                                        </a>
                                        @if ($item->id !== auth()->id())
                                            <button type="button"
                                                    data-delete-user-trigger
                                                    data-delete-url="{{ route('petugas.kelola-pengguna.destroy', $item) }}"
                                                    data-user-name="{{ $item->name }}"
                                                    class="civic-btn-danger !min-h-[36px] !px-3.5 !py-1.5 text-xs">
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-[#ECEEF0] px-5 py-4">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </section>

    {{-- Popup Konfirmasi Hapus Pengguna --}}
    <dialog id="delete-user-modal"
            aria-labelledby="delete-user-modal-title"
            aria-describedby="delete-user-modal-desc"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border-0 bg-transparent p-0 text-left shadow-xl backdrop:bg-slate-900/50 backdrop:backdrop-blur-xs">
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <div class="flex items-start gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 id="delete-user-modal-title" class="font-headline text-lg font-bold text-slate-900">
                        Hapus Akun Pengguna
                    </h2>
                    <p id="delete-user-modal-desc" class="mt-1.5 text-sm leading-relaxed text-slate-600">
                        Apakah Anda yakin ingin menghapus akun <strong id="delete-user-modal-name" class="text-slate-900"></strong>? Seluruh data kendaraan dan tagihannya akan ikut terhapus.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
                <button type="button"
                        data-modal-close
                        class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-300">
                    Batal
                </button>
                <form id="delete-user-form" method="POST" action="" data-loading-submit class="w-full sm:w-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            data-loading-text="Menghapus..."
                            class="inline-flex min-h-[42px] w-full items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 sm:w-auto">
                        Ya, Hapus Pengguna
                    </button>
                </form>
            </div>
        </div>
    </dialog>
@endsection