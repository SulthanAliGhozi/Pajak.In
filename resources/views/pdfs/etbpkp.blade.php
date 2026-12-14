<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>e-TBPKP {{ $pembayaran->no_etbpkp }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 13mm 15mm 13mm 15mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9pt;
            line-height: 1.38;
            color: #111111;
            margin: 0;
            padding: 0;
            background-color: #FFFFFF;
        }
        .mono {
            font-family: DejaVu Sans Mono, monospace;
        }
        .serif {
            font-family: DejaVu Serif, serif;
        }

        /* Kop Dokumen Resmi Hitam-Putih */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .kop-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }
        .kop-portal {
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #111111;
            margin: 0 0 2px 0;
        }
        .kop-sub {
            font-size: 8pt;
            color: #444444;
            margin: 0;
        }
        .kop-form-box {
            border: 1px solid #111111;
            padding: 4px 8px;
            text-align: center;
            font-size: 7.5pt;
            line-height: 1.3;
        }
        .kop-form-code {
            font-family: DejaVu Sans Mono, monospace;
            font-weight: bold;
            font-size: 9pt;
            display: block;
            margin-top: 1px;
        }
        .double-rule {
            border-top: 2.2pt solid #111111;
            border-bottom: 0.75pt solid #111111;
            height: 2.5pt;
            margin: 8px 0 12px 0;
        }

        .doc-title-block {
            text-align: center;
            margin-bottom: 12px;
        }
        .doc-title {
            font-family: DejaVu Serif, serif;
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 0.03em;
            margin: 0;
            color: #000000;
        }
        .doc-subtitle {
            font-size: 8.5pt;
            color: #444444;
            margin: 3px 0 0 0;
        }

        /* Strip Metadata 4 Kolom */
        .meta-strip {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border: 1px solid #111111;
        }
        .meta-strip td {
            border: 1px solid #111111;
            padding: 6px 8px;
            vertical-align: top;
            width: 25%;
        }
        .meta-label {
            font-size: 7pt;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #444444;
            margin: 0 0 2px 0;
        }
        .meta-value {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 8.5pt;
            font-weight: bold;
            color: #000000;
            margin: 0;
        }

        /* Dua Kolom Arsip (Wajib Pajak & Kendaraan) */
        .two-col {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .two-col > tbody > tr > td {
            border: 1px solid #111111;
            padding: 0;
            vertical-align: top;
            width: 50%;
        }
        .col-head {
            background-color: #F2F2F0;
            border-bottom: 1px solid #111111;
            padding: 5px 9px;
            font-size: 8pt;
            font-weight: bold;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #000000;
        }
        .kv-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kv-table td {
            border: none;
            border-bottom: 0.5pt solid #D4D4D0;
            padding: 5px 9px;
            font-size: 8.5pt;
            vertical-align: top;
        }
        .kv-table tr:last-child td {
            border-bottom: none;
        }
        .kv-key {
            width: 39%;
            color: #444444;
        }
        .kv-val {
            width: 61%;
            color: #000000;
            font-weight: normal;
        }
        .plate-box {
            display: inline-block;
            border: 1.5pt solid #111111;
            padding: 2px 8px;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 10pt;
            font-weight: bold;
            letter-spacing: 0.06em;
            color: #000000;
        }

        /* Bagian C: Tabel Keuangan Resmi */
        .section-heading {
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #000000;
            margin: 0 0 6px 0;
        }
        .ledger-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 11px;
            border: 1px solid #111111;
        }
        .ledger-table th {
            background-color: #F2F2F0;
            border: 1px solid #111111;
            padding: 5.5px 8px;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            text-align: left;
            color: #000000;
        }
        .ledger-table td {
            border-left: 1px solid #111111;
            border-right: 1px solid #111111;
            border-bottom: 0.5pt solid #CCCCCC;
            padding: 5.5px 8px;
            font-size: 8.8pt;
            vertical-align: top;
        }
        .ledger-table th.num,
        .ledger-table td.num {
            text-align: right;
            font-family: DejaVu Sans Mono, monospace;
            white-space: nowrap;
        }
        .ledger-table th.center,
        .ledger-table td.center {
            text-align: center;
            font-family: DejaVu Sans Mono, monospace;
        }
        .ledger-total td {
            border-top: 1.5pt solid #111111;
            border-bottom: 1.5pt solid #111111;
            background-color: #F2F2F0;
            font-weight: bold;
            font-size: 10pt;
            padding: 8px;
            color: #000000;
        }
        .ledger-method td {
            border-top: 1px solid #111111;
            border-bottom: 1px solid #111111;
            padding: 6px 8px;
            font-size: 8.5pt;
            color: #222222;
        }

        /* Blok Pengesahan & Cap LUNAS */
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        .footer-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }
        .legal-note {
            font-size: 8pt;
            line-height: 1.5;
            color: #333333;
            padding-right: 18px;
        }
        .hash-line {
            margin-top: 8px;
            padding: 5px 8px;
            border: 0.75pt solid #999999;
            background-color: #FAFAFA;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 7.5pt;
            color: #111111;
        }
        .stamp-outer {
            border: 2pt solid #111111;
            padding: 3px;
            width: 190px;
            margin-left: auto;
        }
        .stamp-inner {
            border: 0.75pt solid #111111;
            padding: 8px 10px;
            text-align: center;
        }
        .stamp-kicker {
            font-size: 7pt;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #333333;
            margin: 0;
        }
        .stamp-status {
            font-family: DejaVu Serif, serif;
            font-size: 15pt;
            font-weight: bold;
            letter-spacing: 0.14em;
            color: #000000;
            margin: 3px 0;
            border-top: 0.75pt solid #111111;
            border-bottom: 0.75pt solid #111111;
            padding: 3px 0;
        }
        .stamp-meta {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 7pt;
            color: #222222;
            margin: 4px 0 0 0;
            line-height: 1.35;
        }
        .print-foot {
            margin-top: 14px;
            padding-top: 6px;
            border-top: 0.5pt solid #999999;
            font-size: 7.5pt;
            color: #555555;
        }
    </style>
</head>
<body>
    @php
        $verifyHash = strtoupper(substr(hash('sha256', implode('|', [
            $pembayaran->no_etbpkp,
            $pembayaran->kode_transaksi,
            $kendaraan->plat_nomor,
            (string) $pembayaran->nominal_dibayar,
            $pembayaran->tanggal_bayar->format('Y-m-d H:i:s'),
        ])), 0, 16));
        $jenisLabel = $kendaraan->jenis_kendaraan === 'mobil' ? 'Mobil' : 'Sepeda Motor';
        $entitasLabel = ($profile?->jenis_entitas ?? 'pribadi') === 'usaha' ? 'Badan Usaha' : 'Wajib Pajak Pribadi';
    @endphp

    <table class="kop-table">
        <tr>
            <td style="width: 72%;">
                <p class="kop-portal">PAJAK.IN &middot; SISTEM INFORMASI PAJAK KENDARAAN BERMOTOR</p>
                <p class="kop-sub">Pendaftaran Kendaraan, Verifikasi Berkas, dan Pelunasan PKB Tahunan</p>
            </td>
            <td style="width: 28%; text-align: right;">
                <div class="kop-form-box">
                    DOKUMEN ELEKTRONIK
                    <span class="kop-form-code">e-TBPKP</span>
                </div>
            </td>
        </tr>
    </table>

    <div class="double-rule"></div>

    <div class="doc-title-block">
        <p class="doc-title">TANDA BUKTI PELUNASAN KEWAJIBAN PEMBAYARAN</p>
        <p class="doc-subtitle">Pajak Kendaraan Bermotor (PKB), Opsen PKB, dan SWDKLLJ</p>
    </div>

    <table class="meta-strip">
        <tr>
            <td>
                <p class="meta-label">Nomor e-TBPKP</p>
                <p class="meta-value">{{ $pembayaran->no_etbpkp }}</p>
            </td>
            <td>
                <p class="meta-label">Kode Transaksi</p>
                <p class="meta-value">{{ $pembayaran->kode_transaksi }}</p>
            </td>
            <td>
                <p class="meta-label">Tanggal &amp; Waktu Bayar</p>
                <p class="meta-value">{{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }} WIB</p>
            </td>
            <td>
                <p class="meta-label">Tahun Pajak</p>
                <p class="meta-value">{{ $tagihan->tahun_pajak }} (LUNAS)</p>
            </td>
        </tr>
    </table>

    <table class="two-col">
        <tbody>
            <tr>
                <td>
                    <div class="col-head">A. Identitas Wajib Pajak</div>
                    <table class="kv-table">
                        <tr>
                            <td class="kv-key">Nama Pemilik</td>
                            <td class="kv-val"><strong>{{ $wajibPajak->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="kv-key">Jenis Entitas</td>
                            <td class="kv-val">{{ $entitasLabel }}</td>
                        </tr>
                        <tr>
                            <td class="kv-key">NIK / NPWP</td>
                            <td class="kv-val mono">{{ $profile?->nik_npwp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="kv-key">Provinsi</td>
                            <td class="kv-val">{{ $kendaraan->provinsi }}</td>
                        </tr>
                        <tr>
                            <td class="kv-key">Alamat</td>
                            <td class="kv-val">{{ $profile?->alamat ?? '-' }}{{ !empty($profile?->kota) ? ', ' . $profile->kota : '' }}</td>
                        </tr>
                    </table>
                </td>
                <td>
                    <div class="col-head">B. Identitas Kendaraan Bermotor</div>
                    <table class="kv-table">
                        <tr>
                            <td class="kv-key">Nomor Polisi</td>
                            <td class="kv-val"><span class="plate-box">{{ $kendaraan->plat_nomor }}</span></td>
                        </tr>
                        <tr>
                            <td class="kv-key">Jenis / Merek</td>
                            <td class="kv-val">{{ $jenisLabel }} / {{ $kendaraan->merek }} {{ $kendaraan->model_kendaraan }}</td>
                        </tr>
                        <tr>
                            <td class="kv-key">Tahun / Isi Silinder</td>
                            <td class="kv-val mono">{{ $kendaraan->tahun_pembuatan }} / {{ $kendaraan->kapasitas_cc }} cc</td>
                        </tr>
                        <tr>
                            <td class="kv-key">NJKB / Urutan</td>
                            <td class="kv-val mono">Rp {{ number_format((float) $kendaraan->njkb, 0, ',', '.') }} (Ke-{{ $kendaraan->urutan_kepemilikan }})</td>
                        </tr>
                        <tr>
                            <td class="kv-key">Jatuh Tempo STNK</td>
                            <td class="kv-val mono">{{ $tagihan->jatuh_tempo->format('d/m/Y') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

    <p class="section-heading">C. Rincian Pelunasan Kewajiban Pembayaran</p>
    <table class="ledger-table">
        <thead>
            <tr>
                <th class="center" style="width: 6%;">No</th>
                <th style="width: 34%;">Komponen Pajak</th>
                <th style="width: 38%;">Keterangan</th>
                <th class="num" style="width: 22%;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="center">01</td>
                <td>PKB Pokok</td>
                <td>Tarif daerah {{ $kendaraan->provinsi }}</td>
                <td class="num">Rp {{ number_format((float) $tagihan->pkb_pokok, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="center">02</td>
                <td>Pajak Progresif</td>
                <td>Kepemilikan kendaraan ke-{{ $kendaraan->urutan_kepemilikan }}</td>
                <td class="num">Rp {{ number_format((float) $tagihan->pajak_progresif, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="center">03</td>
                <td>Opsen PKB Kabupaten/Kota</td>
                <td>UU HKPD No. 1 Tahun 2022</td>
                <td class="num">Rp {{ number_format((float) $tagihan->opsen_pkb, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="center">04</td>
                <td>SWDKLLJ</td>
                <td>Sumbangan wajib {{ strtolower($jenisLabel) }}</td>
                <td class="num">Rp {{ number_format((float) $tagihan->swdkllj, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="center">05</td>
                <td>Denda Keterlambatan</td>
                <td>{{ (float) $tagihan->denda_keterlambatan > 0 ? 'Sanksi administrasi keterlambatan' : 'Tepat waktu / tidak ada denda' }}</td>
                <td class="num">Rp {{ number_format((float) $tagihan->denda_keterlambatan, 0, ',', '.') }}</td>
            </tr>
            <tr class="ledger-total">
                <td colspan="3">TOTAL DIBAYAR (LUNAS)</td>
                <td class="num">Rp {{ number_format((float) $pembayaran->nominal_dibayar, 0, ',', '.') }}</td>
            </tr>
            <tr class="ledger-method">
                <td colspan="4">
                    <strong>Kanal / Metode Pembayaran:</strong> {{ $pembayaran->metode_pembayaran }}
                    @if (!empty($tagihan->regulation_note))
                        &nbsp;&middot;&nbsp; <strong>Acuan:</strong> {{ $tagihan->regulation_note }}
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td style="width: 64%;">
                <div class="legal-note">
                    <strong>Keterangan Pengesahan Elektronik:</strong><br>
                    Dokumen e-TBPKP ini diterbitkan secara elektronik oleh sistem Pajak.In setelah pelunasan tercatat lunas dan tidak memerlukan tanda tangan basah. Simpan lembar ini sebagai arsip bukti pelunasan PKB tahunan.
                </div>
                <div class="hash-line">
                    KODE VERIFIKASI: {{ $verifyHash }} &middot; CETAK: {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                </div>
            </td>
            <td style="width: 36%; text-align: right;">
                <div class="stamp-outer">
                    <div class="stamp-inner">
                        <p class="stamp-kicker">PENGESAHAN SISTEM PAJAK.IN</p>
                        <p class="stamp-status">LUNAS</p>
                        <p class="stamp-meta">
                            {{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }} WIB<br>
                            {{ $pembayaran->no_etbpkp }}
                        </p>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <div class="print-foot">
        Pajak.In &middot; Arsip Bukti Pembayaran PKB &middot; {{ $kendaraan->plat_nomor }} &middot; {{ $pembayaran->kode_transaksi }}
    </div>
</body>
</html>
