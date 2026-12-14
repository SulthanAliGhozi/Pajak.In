<aside class="space-y-6 lg:col-span-5">
    @if (isset($previewCalculation) && $previewCalculation !== null)
        <section aria-labelledby="pratinjau-tagihan-heading" class="stitch-card p-6">
            <h2 id="pratinjau-tagihan-heading" class="font-headline text-lg font-bold text-[#191C1E]">Pratinjau Tagihan Jika Disetujui</h2>
            <p class="mt-0.5 text-xs text-[#404849]">{{ $previewCalculation->ruleName }}</p>

            <dl class="mt-4 divide-y divide-[#ECEEF0] text-sm">
                <div class="flex justify-between py-2.5">
                    <dt class="text-[#404849]">PKB Pokok + Progresif</dt>
                    <dd class="font-mono text-xs font-bold text-[#191C1E] tabular-nums">
                        Rp {{ number_format($previewCalculation->pkbPokok + $previewCalculation->pajakProgresif, 0, ',', '.') }}
                    </dd>
                </div>
                <div class="flex justify-between py-2.5">
                    <dt class="text-[#404849]">Opsen PKB ({{ number_format($previewCalculation->opsenRate * 100, 0, ',', '.') }}%)</dt>
                    <dd class="font-mono text-xs font-bold text-[#191C1E] tabular-nums">
                        Rp {{ number_format($previewCalculation->opsenPkb, 0, ',', '.') }}
                    </dd>
                </div>
                <div class="flex justify-between py-2.5">
                    <dt class="text-[#404849]">SWDKLLJ</dt>
                    <dd class="font-mono text-xs font-bold text-[#191C1E] tabular-nums">Rp {{ number_format($previewCalculation->swdkllj, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between py-2.5">
                    <dt class="text-[#404849]">Denda ({{ $previewCalculation->bulanTerlambat }} bln)</dt>
                    <dd class="font-mono text-xs font-bold text-[#191C1E] tabular-nums">Rp {{ number_format($previewCalculation->dendaKeterlambatan, 0, ',', '.') }}</dd>
                </div>
            </dl>
            <div class="mt-3 flex items-center justify-between border-t border-[#BFC8C9] pt-3">
                <span class="text-sm font-bold text-[#191C1E]">Total Estimasi Tagihan</span>
                <span class="font-mono text-lg font-bold text-[#003A3E] tabular-nums">
                    Rp {{ number_format($previewCalculation->totalTagihan, 0, ',', '.') }}
                </span>
            </div>
        </section>
    @endif

    <section aria-labelledby="keputusan-approve-heading" class="stitch-card p-6">
        <h2 id="keputusan-approve-heading" class="font-headline text-lg font-bold text-[#191C1E]">Setujui Pengajuan</h2>
        <p class="mt-1 text-xs text-[#404849]">
            Sesuaikan nilai NJKB final bila perlu sebelum menerbitkan tagihan resmi.
        </p>

        <form method="POST" action="{{ route('petugas.verifikasi.approve', $kendaraan) }}" class="mt-4 space-y-4" data-loading-submit>
            @csrf
            <div>
                <div class="flex items-center justify-between gap-2">
                    <label for="njkb-approve-input" class="block text-xs font-semibold text-[#191C1E]">NJKB Final (Rp) *</label>
                    @if ($refNjkbValue > 0)
                        <button type="button" data-apply-njkb="{{ (int) $refNjkbValue }}" class="text-xs font-semibold text-[#003A3E] hover:underline underline-offset-4">
                            Pakai Referensi
                        </button>
                    @endif
                </div>
                <input
                    id="njkb-approve-input"
                    name="njkb"
                    type="number"
                    min="100000"
                    step="100000"
                    required
                    value="{{ old('njkb', (int) $kendaraan->njkb) }}"
                    class="civic-input mt-1.5 font-mono tabular-nums"
                >
                @error('njkb')
                    <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="catatan_approve" class="block text-xs font-semibold text-[#191C1E]">Catatan Petugas (Opsional)</label>
                <textarea
                    id="catatan_approve"
                    name="catatan_petugas"
                    rows="2"
                    placeholder="Contoh: Berkas KTP dan STNK sesuai."
                    class="civic-input mt-1.5"
                >{{ old('catatan_petugas') }}</textarea>
            </div>

            <button type="submit" data-loading-text="Menyetujui & menerbitkan tagihan..." class="civic-btn-primary w-full">
                Setujui &amp; Terbitkan Tagihan
            </button>
        </form>
    </section>

    <section aria-labelledby="keputusan-reject-heading" class="stitch-card p-6">
        <h2 id="keputusan-reject-heading" class="font-headline text-lg font-bold text-[#BA1A1A]">Tolak Pengajuan</h2>
        <p class="mt-1 text-xs text-[#404849]">
            Sertakan alasan penolakan yang jelas agar wajib pajak mengetahui berkas yang perlu diperbaiki.
        </p>

        <form method="POST" action="{{ route('petugas.verifikasi.reject', $kendaraan) }}" class="mt-4 space-y-4" data-loading-submit>
            @csrf
            <div>
                <label for="catatan_reject" class="block text-xs font-semibold text-[#191C1E]">Alasan Penolakan (Wajib) *</label>
                <textarea
                    id="catatan_reject"
                    name="catatan_petugas"
                    rows="3"
                    required
                    placeholder="Jelaskan berkas yang perlu diperbaiki Wajib Pajak..."
                    class="civic-input mt-1.5"
                ></textarea>
                @error('catatan_petugas')
                    <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" data-loading-text="Menolak pengajuan..." class="civic-btn-danger w-full">
                Tolak Pengajuan Kendaraan
            </button>
        </form>
    </section>
</aside>
