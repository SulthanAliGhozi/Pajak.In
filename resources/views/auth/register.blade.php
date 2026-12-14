@extends('layouts.public')

@section('title', 'Registrasi Wajib Pajak')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:py-12">
        <x-alert-banner />

        <div class="stitch-card p-6 sm:p-8">
            <div>
                <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">Registrasi Wajib Pajak</h1>
                <p class="mt-1.5 text-sm leading-relaxed text-[#404849]">
                    Buat akun Wajib Pajak pribadi atau badan usaha untuk mendaftarkan kendaraan dan melunasi pajak PKB.
                </p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-8" data-loading-submit>
                @csrf

                <fieldset class="space-y-4">
                    <legend class="flex w-full items-center gap-2.5 border-b border-[#ECEEF0] pb-2.5">
                        <span class="font-mono text-xs font-bold text-[#003A3E]">01</span>
                        <span class="font-headline text-base font-semibold text-[#191C1E]">Kredensial Masuk</span>
                    </legend>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-[#191C1E]">Nama Lengkap / Badan Usaha *</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                required
                                value="{{ old('name') }}"
                                placeholder="Nama sesuai KTP atau Akta Usaha"
                                class="civic-input mt-1.5"
                            >
                            @error('name')
                                <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-[#191C1E]">Alamat Email *</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                required
                                value="{{ old('email') }}"
                                placeholder="email@contoh.id"
                                class="civic-input mt-1.5"
                            >
                            @error('email')
                                <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-[#191C1E]">Kata Sandi *</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                required
                                placeholder="Minimal 8 karakter"
                                class="civic-input mt-1.5"
                            >
                            @error('password')
                                <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-[#191C1E]">Konfirmasi Kata Sandi *</label>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                required
                                placeholder="Ulangi kata sandi"
                                class="civic-input mt-1.5"
                            >
                        </div>
                    </div>
                </fieldset>

                <fieldset class="space-y-4">
                    <legend class="flex w-full items-center gap-2.5 border-b border-[#ECEEF0] pb-2.5">
                        <span class="font-mono text-xs font-bold text-[#003A3E]">02</span>
                        <span class="font-headline text-base font-semibold text-[#191C1E]">Identitas Wajib Pajak</span>
                    </legend>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="jenis_entitas" class="block text-xs font-semibold text-[#191C1E]">Jenis Entitas *</label>
                            <select id="jenis_entitas" name="jenis_entitas" required class="civic-input mt-1.5">
                                <option value="pribadi" @selected(old('jenis_entitas', 'pribadi') === 'pribadi')>Pribadi (Perorangan)</option>
                                <option value="usaha" @selected(old('jenis_entitas') === 'usaha')>Badan Usaha / Perusahaan</option>
                            </select>
                            @error('jenis_entitas')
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
                                value="{{ old('nik_npwp') }}"
                                placeholder="16 digit NIK atau 15 digit NPWP"
                                class="civic-input mt-1.5 font-mono tabular-nums"
                            >
                            @error('nik_npwp')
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
                                    @endphp
                                    <option value="{{ $provName }}" @selected(strtoupper((string) old('provinsi')) === strtoupper($provName))>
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
                                value="{{ old('kota') }}"
                                placeholder="Contoh: KOTA BANDUNG"
                                class="civic-input mt-1.5"
                            >
                            @error('kota')
                                <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="no_telepon" class="block text-xs font-semibold text-[#191C1E]">Nomor Telepon Aktif *</label>
                        <input
                            id="no_telepon"
                            name="no_telepon"
                            type="tel"
                            maxlength="25"
                            required
                            value="{{ old('no_telepon') }}"
                            placeholder="Contoh: 081234567890"
                            class="civic-input mt-1.5 font-mono tabular-nums"
                        >
                        @error('no_telepon')
                            <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat" class="block text-xs font-semibold text-[#191C1E]">Alamat Domisili / Kantor *</label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            required
                            placeholder="Jalan, nomor, kecamatan, dan kode pos"
                            class="civic-input mt-1.5"
                        >{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                        @enderror
                    </div>
                </fieldset>

                <div class="flex flex-col-reverse gap-3 border-t border-[#ECEEF0] pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('login') }}" class="text-center text-sm font-semibold text-[#003A3E] hover:underline underline-offset-4">
                        Sudah punya akun? Masuk
                    </a>
                    <button type="submit" data-loading-text="Mendaftarkan akun..." class="civic-btn-primary">
                        Daftar Akun Wajib Pajak
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
