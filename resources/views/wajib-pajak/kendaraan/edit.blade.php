@extends('layouts.app')

@section('title', 'Ubah Data Kendaraan ' . $kendaraan->plat_nomor)

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <h1 class="font-headline text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Perbarui Data <span class="font-mono text-emerald-700">{{ $kendaraan->plat_nomor }}</span>
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Menyimpan pembaruan akan mengembalikan status ke antrean pemeriksaan petugas.
            </p>
        </div>

        @if ($kendaraan->status_verifikasi === 'rejected' && $kendaraan->catatan_petugas)
            <div role="alert" class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 sm:p-5 text-sm text-red-900">
                <p class="font-bold">Catatan Penolakan Petugas</p>
                <p class="mt-1 text-red-700">{{ $kendaraan->catatan_petugas }}</p>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('wp.kendaraan.update', $kendaraan) }}" enctype="multipart/form-data" class="space-y-6" data-loading-submit>
                @csrf
                @method('PUT')

                @include('wajib-pajak.kendaraan._form', ['kendaraan' => $kendaraan])

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('wp.kendaraan.show', $kendaraan) }}" class="inline-flex items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-4 py-2 rounded-lg text-sm transition">
                        Batal
                    </a>
                    <button type="submit" data-loading-text="Menyimpan pembaruan..." class="inline-flex items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm text-sm transition">
                        Simpan Pembaruan Kendaraan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
