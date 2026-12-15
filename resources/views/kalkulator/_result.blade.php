@if (isset($result) && $result !== null)
    @php
        $sourceBadge = $apiSource ?? $result->tarifSumber ?? 'fallback';
    @endphp
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-7 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-status-badge :status="$sourceBadge" />
            <span class="text-xs font-semibold text-emerald-700">
                {{ !empty($result->regulationNote) ? $result->regulationNote : $result->provinsi }}
            </span>
        </div>

        <div class="rounded-xl border border-emerald-200 bg-emerald-50/80 p-5 text-emerald-900">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Estimasi Total Tagihan</p>
            <p class="mt-1 font-mono text-2xl font-bold sm:text-3xl tabular-nums">
                Rp {{ number_format($result->totalTagihan, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-xs text-emerald-800">
                Jatuh tempo efektif: <span class="font-semibold">{{ $result->effectiveDueDate }}</span> (penyesuaian hari libur)
            </p>
        </div>

        <div>
            <h2 id="kalkulator-result-heading" class="font-headline text-base font-semibold text-slate-900">Rincian Komponen</h2>
            <div class="mt-3 overflow-hidden rounded-xl border border-slate-200">
                <table class="w-full text-sm">
                    <caption class="sr-only">Rincian komponen pajak kendaraan bermotor</caption>
                    <thead class="bg-slate-100 border-b border-slate-200 text-slate-700 text-xs uppercase font-bold">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-left">Komponen</th>
                            <th scope="col" class="px-4 py-2.5 text-right">Estimasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-2.5 text-left font-normal text-slate-600">NJKB Dasar</th>
                            <td class="px-4 py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format($result->njkb, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-2.5 text-left font-normal text-slate-600">
                                PKB Pokok ({{ number_format($result->tarifDasar * 100, 2, ',', '.') }}%)
                            </th>
                            <td class="px-4 py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format($result->pkbPokok, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-2.5 text-left font-normal text-slate-600">
                                Pajak Progresif (Ke-{{ $result->urutanKepemilikan }}, +{{ number_format($result->tarifProgresif * 100, 2, ',', '.') }}%)
                            </th>
                            <td class="px-4 py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format($result->pajakProgresif, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-2.5 text-left font-normal text-slate-600">
                                Opsen PKB ({{ number_format($result->opsenRate * 100, 0, ',', '.') }}%)
                            </th>
                            <td class="px-4 py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format($result->opsenPkb, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-2.5 text-left font-normal text-slate-600">SWDKLLJ</th>
                            <td class="px-4 py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format($result->swdkllj, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <th scope="row" class="px-4 py-2.5 text-left font-normal text-slate-600">
                                Denda ({{ $result->bulanTerlambat }} bulan terlambat)
                            </th>
                            <td class="px-4 py-2.5 text-right font-mono text-xs sm:text-sm font-bold {{ $result->dendaKeterlambatan > 0 ? 'text-red-600' : 'text-slate-900' }} tabular-nums">
                                Rp {{ number_format($result->dendaKeterlambatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="flex items-center justify-between border-t border-slate-200 bg-slate-50 px-4 py-3">
                    <span class="text-sm font-bold text-slate-900">Total Tagihan</span>
                    <span class="font-mono text-base font-bold text-slate-900 tabular-nums">
                        Rp {{ number_format($result->totalTagihan, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        @guest
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 space-y-3">
                <p class="text-xs leading-relaxed text-emerald-900">
                    Simpan kendaraan Anda dan bayar pajak resmi langsung hingga terbit e-TBPKP PDF.
                </p>
                <a href="{{ route('register') }}"
                   class="inline-flex w-full items-center justify-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2 rounded-lg shadow-sm text-xs transition">
                    Daftar Wajib Pajak
                </a>
            </div>
        @endguest
    </div>
@else
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-7">
        <h2 id="kalkulator-result-heading" class="font-headline text-xl font-semibold text-slate-900">
            Hasil Simulasi Belum Dihitung
        </h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            Isi parameter kendaraan di sebelah kiri lalu klik <strong class="font-semibold text-slate-900">Hitung Simulasi Pajak</strong>. Rincian PKB pokok, opsen daerah, pajak progresif, SWDKLLJ, dan denda akan muncul di sini.
        </p>
        <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-2 text-xs leading-relaxed text-slate-600">
            <p class="font-semibold text-slate-900">Catatan Perhitungan:</p>
            <p>1. Wajib pajak pribadi dikenakan tarif progresif mulai kepemilikan ke-2.</p>
            <p>2. Badan usaha memakai tarif rata provinsi tanpa tarif progresif.</p>
            <p>3. Jatuh tempo pada hari libur nasional atau akhir pekan digeser ke hari kerja berikutnya.</p>
        </div>
    </div>
@endif
