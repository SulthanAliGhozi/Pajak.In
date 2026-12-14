@if (isset($result) && $result !== null)
    @php
        $sourceBadge = $apiSource ?? $result->tarifSumber ?? 'fallback';
    @endphp
    <div class="stitch-card p-6 sm:p-7 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-status-badge :status="$sourceBadge" />
            <span class="text-xs font-semibold text-[#003A3E]">
                {{ !empty($result->regulationNote) ? $result->regulationNote : $result->provinsi }}
            </span>
        </div>

        <div class="stitch-panel p-5">
            <p class="text-xs font-medium text-[#404849]">Estimasi Total Tagihan</p>
            <p class="mt-1 font-mono text-2xl font-bold text-[#003A3E] sm:text-3xl tabular-nums">
                Rp {{ number_format($result->totalTagihan, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-xs text-[#404849]">
                Jatuh tempo efektif: <span class="font-semibold text-[#191C1E]">{{ $result->effectiveDueDate }}</span> (penyesuaian hari libur)
            </p>
        </div>

        <div>
            <h2 id="kalkulator-result-heading" class="font-headline text-base font-semibold text-[#191C1E]">Rincian Komponen</h2>
            <table class="mt-3 w-full text-sm">
                <caption class="sr-only">Rincian komponen pajak kendaraan bermotor</caption>
                <tbody class="divide-y divide-[#ECEEF0]">
                    <tr>
                        <th scope="row" class="py-2.5 pr-4 text-left font-normal text-[#404849]">NJKB Dasar</th>
                        <td class="py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-[#191C1E] tabular-nums">
                            Rp {{ number_format($result->njkb, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" class="py-2.5 pr-4 text-left font-normal text-[#404849]">
                            PKB Pokok ({{ number_format($result->tarifDasar * 100, 2, ',', '.') }}%)
                        </th>
                        <td class="py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-[#191C1E] tabular-nums">
                            Rp {{ number_format($result->pkbPokok, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" class="py-2.5 pr-4 text-left font-normal text-[#404849]">
                            Pajak Progresif (Ke-{{ $result->urutanKepemilikan }}, +{{ number_format($result->tarifProgresif * 100, 2, ',', '.') }}%)
                        </th>
                        <td class="py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-[#191C1E] tabular-nums">
                            Rp {{ number_format($result->pajakProgresif, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" class="py-2.5 pr-4 text-left font-normal text-[#404849]">
                            Opsen PKB ({{ number_format($result->opsenRate * 100, 0, ',', '.') }}%)
                        </th>
                        <td class="py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-[#191C1E] tabular-nums">
                            Rp {{ number_format($result->opsenPkb, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" class="py-2.5 pr-4 text-left font-normal text-[#404849]">SWDKLLJ</th>
                        <td class="py-2.5 text-right font-mono text-xs sm:text-sm font-bold text-[#191C1E] tabular-nums">
                            Rp {{ number_format($result->swdkllj, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" class="py-2.5 pr-4 text-left font-normal text-[#404849]">
                            Denda ({{ $result->bulanTerlambat }} bulan terlambat)
                        </th>
                        <td class="py-2.5 text-right font-mono text-xs sm:text-sm font-bold {{ $result->dendaKeterlambatan > 0 ? 'text-[#BA0035]' : 'text-[#191C1E]' }} tabular-nums">
                            Rp {{ number_format($result->dendaKeterlambatan, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-3 flex items-center justify-between rounded-xl bg-[#F2F4F6] px-4 py-3">
                <span class="text-sm font-bold text-[#191C1E]">Total Tagihan</span>
                <span class="font-mono text-base font-bold text-[#003A3E] tabular-nums">
                    Rp {{ number_format($result->totalTagihan, 0, ',', '.') }}
                </span>
            </div>
        </div>

        @guest
            <div class="rounded-2xl bg-[#DBE4E5]/70 p-4 space-y-3">
                <p class="text-xs leading-relaxed text-[#003A3E]">
                    Simpan kendaraan Anda dan bayar pajak resmi langsung hingga terbit e-TBPKP PDF.
                </p>
                <a href="{{ route('register') }}" class="civic-btn-primary w-full text-xs">
                    Daftar Wajib Pajak
                </a>
            </div>
        @endguest
    </div>
@else
    <div class="stitch-card p-6 sm:p-7">
        <h2 id="kalkulator-result-heading" class="font-headline text-xl font-semibold text-[#191C1E]">
            Hasil Simulasi Belum Dihitung
        </h2>
        <p class="mt-2 text-sm leading-relaxed text-[#404849]">
            Isi parameter kendaraan di sebelah kiri lalu klik <strong class="font-semibold text-[#191C1E]">Hitung Simulasi Pajak</strong>. Rincian PKB pokok, opsen daerah, pajak progresif, SWDKLLJ, dan denda akan muncul di sini.
        </p>
        <div class="mt-5 stitch-panel p-4 space-y-2 text-xs leading-relaxed text-[#404849]">
            <p class="font-semibold text-[#191C1E]">Catatan Perhitungan:</p>
            <p>1. Wajib pajak pribadi dikenakan tarif progresif mulai kepemilikan ke-2.</p>
            <p>2. Badan usaha memakai tarif rata provinsi tanpa tarif progresif.</p>
            <p>3. Jatuh tempo pada hari libur nasional atau akhir pekan digeser ke hari kerja berikutnya.</p>
        </div>
    </div>
@endif
