@extends('layouts.app')

@section('title', 'Daftarkan Kendaraan Baru')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <h1 class="font-headline text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Pendaftaran Kendaraan Baru</h1>
            <p class="mt-1 text-sm text-slate-600">
                Isi spesifikasi sepeda motor atau mobil dan unggah berkas KTP serta STNK untuk diverifikasi petugas.
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('wp.kendaraan.store') }}" enctype="multipart/form-data" class="space-y-6" data-loading-submit>
                @csrf

                @include('wajib-pajak.kendaraan._form', ['kendaraan' => null])

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('wp.kendaraan.index') }}" class="inline-flex items-center justify-center border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-4 py-2 rounded-lg text-sm transition">
                        Batal
                    </a>
                    <button type="submit" data-loading-text="Mengirim pengajuan..." class="inline-flex items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm text-sm transition">
                        Ajukan Verifikasi Kendaraan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
