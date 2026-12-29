@extends('layouts.app')

@section('title', 'Profil Wajib Pajak')

@section('content')
    <div>
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-headline text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Profil Wajib Pajak</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Perbarui identitas kepemilikan, wilayah provinsi, dan alamat korespondensi.
                </p>
            </div>
            @if (!empty($regionSource))
                <x-status-badge :status="$regionSource" :label="$regionSource === 'api' ? 'Sumber Wilayah: API' : 'Sumber Wilayah: Lokal'" />
            @endif
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 lg:col-span-8">
                <form method="POST" action="{{ route('wp.profil.update') }}" class="space-y-5" data-loading-submit>
                @csrf
                @method('PUT')

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-medium text-slate-500">Email Akun Terdaftar</p>
                    <p class="mt-0.5 text-sm font-semibold text-slate-900">{{ $user->email }}</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-[#191C1E]">Nama Lengkap / Badan Usaha *</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            value="{{ old('name', $user->name) }}"
                            class="civic-input mt-1.5"
                        >
                        @error('name')
                            <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nik_npwp" class="block text-xs font-semibold text-[#191C1E]">NIK / NPWP *</label>
                        <input
                            id="nik_npwp"
                            name="nik_npwp"
                            type="text"
                            maxlength="20"
                            required
                            value="{{ old('nik_npwp', $profile?->nik_npwp) }}"
                            class="civic-input mt-1.5 font-mono tabular-nums"
                        >
                        @error('nik_npwp')
                            <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="jenis_entitas" class="block text-xs font-semibold text-[#191C1E]">Jenis Entitas *</label>
                        <select id="jenis_entitas" name="jenis_entitas" required class="civic-input mt-1.5">
                            <option value="pribadi" @selected(old('jenis_entitas', $profile?->jenis_entitas) === 'pribadi')>Pribadi (Tarif Progresif)</option>
                            <option value="usaha" @selected(old('jenis_entitas', $profile?->jenis_entitas) === 'usaha')>Badan Usaha (Tarif Rata)</option>
                        </select>
                        @error('jenis_entitas')
                            <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_telepon" class="block text-xs font-semibold text-[#191C1E]">Nomor Telepon *</label>
                        <input
                            id="no_telepon"
                            name="no_telepon"
                            type="tel"
                            maxlength="25"
                            required
                            value="{{ old('no_telepon', $profile?->no_telepon) }}"
                            class="civic-input mt-1.5 font-mono tabular-nums"
                        >
                        @error('no_telepon')
                            <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="provinsi" class="block text-xs font-semibold text-[#191C1E]">Provinsi *</label>
                        <select id="provinsi" name="provinsi" required class="civic-input mt-1.5">
                            <option value="">Pilih provinsi</option>
                            @foreach ($provinces ?? [] as $prov)
                                @php
                                    $provName = is_array($prov) ? ($prov['name'] ?? '') : (string) $prov;
                                    $selectedProv = old('provinsi', $profile?->provinsi);
                                @endphp
                                <option value="{{ $provName }}" @selected(strtoupper((string) $selectedProv) === strtoupper($provName))>
                                    {{ $provName }}
                                </option>
                            @endforeach
                        </select>
                        @error('provinsi')
                            <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kota" class="block text-xs font-semibold text-[#191C1E]">Kota / Kabupaten *</label>
                        <input
                            id="kota"
                            name="kota"
                            type="text"
                            required
                            value="{{ old('kota', $profile?->kota) }}"
                            class="civic-input mt-1.5"
                        >
                        @error('kota')
                            <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-semibold text-[#191C1E]">Alamat Lengkap *</label>
                    <textarea id="alamat" name="alamat" rows="3" required class="civic-input mt-1.5">{{ old('alamat', $profile?->alamat) }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('wp.dashboard') }}" class="inline-flex items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-4 py-2 rounded-lg text-sm transition">
                        Kembali ke Ringkasan
                    </a>
                    <button type="submit" data-loading-text="Menyimpan profil..." class="inline-flex items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm text-sm transition">
                        Simpan Perubahan Profil
                    </button>
                </div>
                </form>
            </div>

            <section aria-labelledby="delete-account-heading" class="rounded-xl border border-red-200 bg-white p-6 shadow-sm sm:p-7 lg:col-span-4">
                <div class="flex flex-col gap-1">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-red-700">Zona Berbahaya</span>
                    <h2 id="delete-account-heading" class="font-headline text-lg font-bold text-slate-900">
                        Hapus Akun Permanen
                    </h2>
                    <p class="mt-1 text-sm leading-relaxed text-slate-600">
                        Setelah akun dihapus, seluruh data profil, kendaraan, berkas unggahan, dan riwayat tagihan pajak akan dihapus secara permanen dan tidak dapat dipulihkan.
                    </p>
                </div>

                <form id="delete-self-form" method="POST" action="{{ route('wp.profil.destroy') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('DELETE')

                    <div>
                        <label for="delete_password" class="block text-xs font-semibold text-slate-900">
                            Konfirmasi Kata Sandi *
                        </label>
                        <input
                            id="delete_password"
                            name="password"
                            type="password"
                            required
                            placeholder="Masukkan kata sandi saat ini"
                            class="civic-input mt-1.5"
                        >
                        <p id="delete_password_error" class="mt-1 hidden text-xs font-medium text-red-700"></p>
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-1">
                        <button type="button"
                                data-modal-open="delete-self-modal"
                                data-validate-form="delete-self-form"
                                data-check-password-url="{{ route('wp.profil.check-password') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-800">
                            Hapus Akun Saya Permanen
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <dialog id="delete-self-modal"
                    aria-labelledby="delete-self-modal-title"
                    aria-describedby="delete-self-modal-desc"
                    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border-0 bg-transparent p-0 text-left shadow-xl backdrop:bg-slate-900/50 backdrop:backdrop-blur-xs">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 id="delete-self-modal-title" class="font-headline text-lg font-bold text-slate-900">
                                Konfirmasi Hapus Akun
                            </h2>
                            <p id="delete-self-modal-desc" class="mt-1.5 text-sm leading-relaxed text-slate-600">
                                Tindakan ini permanen. Semua data kendaraan dan tagihan pajak Anda akan ikut terhapus dan tidak bisa dikembalikan.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
                        <button type="button"
                                data-modal-close
                                class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-300">
                            Batal
                        </button>
                        <button type="submit"
                                form="delete-self-form"
                                data-loading-text="Menghapus akun..."
                                class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                            Ya, Hapus Akun
                        </button>
                    </div>
                </div>
            </dialog>
    </div>
@endsection
