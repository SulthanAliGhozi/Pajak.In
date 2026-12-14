@extends('layouts.app')

@section('title', 'Ubah Data Kendaraan ' . $kendaraan->plat_nomor)

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">
                Perbarui Data <span class="plate-code">{{ $kendaraan->plat_nomor }}</span>
            </h1>
            <p class="mt-1 text-sm text-[#404849]">
                Menyimpan pembaruan akan mengembalikan status ke antrean pemeriksaan petugas.
            </p>
        </div>

        @if ($kendaraan->status_verifikasi === 'rejected' && $kendaraan->catatan_petugas)
            <div role="alert" class="mb-6 rounded-2xl bg-[#FFDAD6] p-4 sm:p-5 text-sm text-[#93000A]">
                <p class="font-bold">Catatan Penolakan Petugas</p>
                <p class="mt-1">{{ $kendaraan->catatan_petugas }}</p>
            </div>
        @endif

        <div class="stitch-card p-6 sm:p-8">
            <form method="POST" action="{{ route('wp.kendaraan.update', $kendaraan) }}" enctype="multipart/form-data" class="space-y-6" data-loading-submit>
                @csrf
                @method('PUT')

                @include('wajib-pajak.kendaraan._form', ['kendaraan' => $kendaraan])

                <div class="flex flex-col-reverse gap-3 border-t border-[#ECEEF0] pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('wp.kendaraan.show', $kendaraan) }}" class="civic-btn-secondary">
                        Batal
                    </a>
                    <button type="submit" data-loading-text="Menyimpan pembaruan..." class="civic-btn-primary">
                        Simpan Pembaruan Kendaraan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
