<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BerkasKendaraan;
use App\Models\Kendaraan;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\WajibPajakProfile;
use App\Services\LocalFallbackTaxClient;
use App\Services\TaxCalculatorService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('local')->deleteDirectory('berkas');

        $calculator = new TaxCalculatorService(new LocalFallbackTaxClient());

        $petugasList = [
            $this->createPetugas('Raka Pratama (Petugas Samsat)', 'petugas@pajakin.local'),
            $this->createPetugas('Sari Wulandari (Petugas Verifikator)', 'petugas2@pajakin.local'),
        ];

        $wajibPajakMap = [];
        foreach (SampleVehicleDataset::wajibPajakAccounts() as $account) {
            $wajibPajakMap[$account['key']] = $this->createWajibPajak($account);
        }

        foreach (SampleVehicleDataset::vehicles() as $spec) {
            $verifierId = $spec['verifier'] !== null ? $petugasList[$spec['verifier']]->id : null;
            $dueDate = $spec['due_months'] < 0
                ? now()->subMonths(abs((int) $spec['due_months']))->toDateString()
                : now()->addMonths((int) $spec['due_months'])->toDateString();

            $kendaraan = Kendaraan::query()->create([
                'user_id' => $wajibPajakMap[$spec['owner']]->id,
                'verified_by' => $verifierId,
                'jenis_kendaraan' => $spec['jenis_kendaraan'],
                'plat_nomor' => $spec['plat_nomor'],
                'merek' => $spec['merek'],
                'model_kendaraan' => $spec['model_kendaraan'],
                'tahun_pembuatan' => $spec['tahun_pembuatan'],
                'kapasitas_cc' => $spec['kapasitas_cc'],
                'njkb' => $spec['njkb'],
                'provinsi' => $spec['provinsi'],
                'jatuh_tempo_stnk' => $dueDate,
                'urutan_kepemilikan' => $spec['urutan_kepemilikan'],
                'status_verifikasi' => $spec['status_verifikasi'],
                'catatan_petugas' => $spec['catatan_petugas'],
                'verified_at' => $spec['verified_days_ago'] !== null
                    ? now()->subDays((int) $spec['verified_days_ago'])
                    : null,
            ]);

            $this->seedVehicleDocuments($kendaraan);

            if ($kendaraan->isApproved()) {
                $tagihan = $calculator->generateAndSaveTagihan($kendaraan);
                if (is_array($spec['paid'])) {
                    Pembayaran::query()->create([
                        'tagihan_id' => $tagihan->id,
                        'kode_transaksi' => $spec['paid']['kode'],
                        'no_etbpkp' => $spec['paid']['etbpkp'],
                        'metode_pembayaran' => $spec['paid']['metode'],
                        'nominal_dibayar' => $tagihan->total_tagihan,
                        'tanggal_bayar' => now()->subDays((int) $spec['paid']['days_ago']),
                    ]);
                    $tagihan->tandaiLunas();
                }
            }
        }
    }

    private function createPetugas(string $name, string $email): User
    {
        return User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'petugas',
            'email_verified_at' => now(),
        ]);
    }

    /**
     * @param array<string, mixed> $account
     */
    private function createWajibPajak(array $account): User
    {
        $user = User::query()->create([
            'name' => $account['name'],
            'email' => $account['email'],
            'password' => Hash::make('password123'),
            'role' => 'wajib_pajak',
            'email_verified_at' => now(),
        ]);

        WajibPajakProfile::query()->create([
            'user_id' => $user->id,
            'nik_npwp' => $account['nik_npwp'],
            'jenis_entitas' => $account['jenis_entitas'],
            'provinsi' => $account['provinsi'],
            'kota' => $account['kota'],
            'alamat' => $account['alamat'],
            'no_telepon' => $account['no_telepon'],
        ]);

        return $user;
    }

    public function seedVehicleDocuments(Kendaraan $kendaraan): void
    {
        $kendaraan->loadMissing('user.profile');

        $disk = Storage::disk('local');
        $pngContent = $this->generateDemoKtpPng($kendaraan);
        $pdfContent = $this->generateDemoStnkPdf($kendaraan);

        $ktpPath = "berkas/{$kendaraan->id}/ktp-sample.png";
        $stnkPath = "berkas/{$kendaraan->id}/stnk-sample.pdf";

        $disk->put($ktpPath, $pngContent);
        $disk->put($stnkPath, $pdfContent);

        BerkasKendaraan::query()->updateOrCreate(
            ['kendaraan_id' => $kendaraan->id, 'jenis_berkas' => 'ktp'],
            [
                'file_path' => $ktpPath,
                'original_name' => 'ktp-pemilik.png',
                'mime_type' => 'image/png',
                'size_bytes' => strlen($pngContent),
                'uploaded_at' => now(),
            ],
        );

        BerkasKendaraan::query()->updateOrCreate(
            ['kendaraan_id' => $kendaraan->id, 'jenis_berkas' => 'stnk'],
            [
                'file_path' => $stnkPath,
                'original_name' => 'stnk-kendaraan.pdf',
                'mime_type' => 'application/pdf',
                'size_bytes' => strlen($pdfContent),
                'uploaded_at' => now(),
            ],
        );
    }

    private function generateDemoKtpPng(Kendaraan $kendaraan): string
    {
        $user = $kendaraan->user;
        $profile = $user?->profile;
        $name = (string) ($user?->name ?? 'Wajib Pajak Demo');
        $nik = (string) ($profile?->nik_npwp ?? '0000000000000000');
        $entitas = ($profile?->jenis_entitas ?? 'pribadi') === 'usaha'
            ? 'Wajib Pajak Badan Usaha'
            : 'Wajib Pajak Pribadi';
        $provinsi = strtoupper((string) ($profile?->provinsi ?? $kendaraan->provinsi));
        $kota = strtoupper((string) ($profile?->kota ?? '-'));
        $alamat = (string) ($profile?->alamat ?? '-');
        $kodeDok = sprintf('SIMULASI-KTP-%02d', $kendaraan->id);

        $w = 1120;
        $h = 560;
        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, true);
        imagesavealpha($img, true);

        $white = imagecolorallocate($img, 255, 255, 255);
        $dark = imagecolorallocate($img, 17, 24, 39);
        $teal = imagecolorallocate($img, 0, 58, 62);
        $slate = imagecolorallocate($img, 71, 85, 105);
        $muted = imagecolorallocate($img, 100, 116, 139);
        $line = imagecolorallocate($img, 226, 232, 240);
        $panel = imagecolorallocate($img, 248, 250, 252);
        $badgeBg = imagecolorallocate($img, 254, 243, 199);
        $badgeTxt = imagecolorallocate($img, 120, 53, 15);
        $border = imagecolorallocate($img, 203, 213, 225);
        $wmColor = imagecolorallocatealpha($img, 185, 28, 28, 108);

        imagefilledrectangle($img, 0, 0, $w, $h, $white);
        imagefilledrectangle($img, 0, 0, $w, 96, $dark);
        imagefilledrectangle($img, 0, $h - 46, $w, $h, $panel);
        imageline($img, 0, $h - 46, $w, $h - 46, $line);

        // Right placeholder photo panel
        imagefilledrectangle($img, 845, 128, 1082, 480, $panel);
        imagerectangle($img, 845, 128, 1082, 480, $border);
        imagefilledellipse($img, 963, 252, 116, 116, $teal);

        [$fontRegular, $fontBold] = $this->resolveTtfFonts();

        $drawText = function (int $size, int $x, int $y, int $color, string $text, bool $bold = false, int $angle = 0) use ($img, $fontRegular, $fontBold): void {
            $font = $bold ? $fontBold : $fontRegular;
            if ($font !== null) {
                imagettftext($img, $size, $angle, $x, $y, $color, $font, $text);
            } else {
                imagestring($img, $bold ? 5 : 4, $x, max(4, $y - 12), $text, $color);
            }
        };

        $drawCentered = function (int $size, int $cx, int $y, int $color, string $text, bool $bold = false) use ($img, $fontRegular, $fontBold): void {
            $font = $bold ? $fontBold : $fontRegular;
            if ($font !== null) {
                $box = imagettfbbox($size, 0, $font, $text);
                $tw = $box[2] - $box[0];
                imagettftext($img, $size, 0, (int) ($cx - $tw / 2), $y, $color, $font, $text);
            } else {
                $tw = imagefontwidth($bold ? 5 : 4) * strlen($text);
                imagestring($img, $bold ? 5 : 4, (int) ($cx - $tw / 2), max(4, $y - 12), $text, $color);
            }
        };

        // Header
        $drawText(19, 36, 44, $white, 'CONTOH DATA IDENTITAS (SIMULASI KTP)', true);
        $drawText(11, 36, 72, $border, 'Dokumen Mockup Khusus Uji Coba Aplikasi Pajak.In', false);

        imagefilledrectangle($img, 816, 28, 1086, 68, $badgeBg);
        imagerectangle($img, 816, 28, 1086, 68, $badgeTxt);
        $drawCentered(10, 951, 53, $badgeTxt, 'DATA DUMMY / BUKAN ASLI', true);

        // Table rows
        $rows = [
            ['NIK / NPWP (Simulasi)', $nik, $dark],
            ['Nama Lengkap', strtoupper($name), $dark],
            ['Jenis Entitas', $entitas, $dark],
            ['Provinsi', $provinsi, $dark],
            ['Kota / Kabupaten', $kota, $dark],
            ['Alamat Domisili', mb_strimwidth($alamat, 0, 56, '...'), $dark],
            ['Status Dokumen', 'Contoh Presentasi Tugas Besar', $teal],
        ];
        $y = 160;
        foreach ($rows as $idx => [$lbl, $val, $vc]) {
            $drawText(12, 36, $y, $slate, $lbl, true);
            $drawText(13, 275, $y, $vc, $val, true);
            if ($idx < count($rows) - 1) {
                imageline($img, 36, $y + 18, 810, $y + 18, $line);
            }
            $y += 52;
        }

        // Initials inside circle
        $words = preg_split('/\s+/', trim($name)) ?: ['W', 'P'];
        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1] ?? $words[0], 0, 1));
        $drawCentered(30, 963, 266, $white, $initials, true);
        $drawCentered(12, 963, 344, $dark, mb_strimwidth($name, 0, 22, '...'), true);
        $drawCentered(10, 963, 372, $muted, 'Placeholder Foto', false);
        $drawCentered(10, 963, 390, $muted, '(Bukan KTP Resmi)', false);

        // Translucent diagonal watermark
        $drawText(34, 165, 420, $wmColor, 'CONTOH DUMMY', true, 16);
        $drawText(26, 200, 470, $wmColor, 'SIMULASI PRESENTASI', true, 16);

        // Footer
        $drawText(10, 36, $h - 18, $muted, 'Hanya untuk bahan presentasi & pengujian sistem Pajak.In', false);
        $drawText(10, 956, $h - 18, $muted, $kodeDok, true);

        imagerectangle($img, 0, 0, $w - 1, $h - 1, $border);

        ob_start();
        imagepng($img, null, 6);
        $bytes = (string) ob_get_clean();
        unset($img);

        return $bytes;
    }

    private function generateDemoStnkPdf(Kendaraan $kendaraan): string
    {
        $owner = htmlspecialchars((string) ($kendaraan->user?->name ?? 'Wajib Pajak Demo'), ENT_QUOTES, 'UTF-8');
        $alamat = htmlspecialchars((string) ($kendaraan->user?->profile?->alamat ?? '-'), ENT_QUOTES, 'UTF-8');
        $provinsi = htmlspecialchars(strtoupper($kendaraan->provinsi), ENT_QUOTES, 'UTF-8');
        $plat = htmlspecialchars(strtoupper($kendaraan->plat_nomor), ENT_QUOTES, 'UTF-8');
        $merekModel = htmlspecialchars(trim("{$kendaraan->merek} {$kendaraan->model_kendaraan}"), ENT_QUOTES, 'UTF-8');
        $jenisLabel = $kendaraan->jenis_kendaraan === 'mobil' ? 'Mobil' : 'Sepeda Motor';
        $badgeJenis = $kendaraan->jenis_kendaraan === 'mobil' ? 'MOBIL' : 'MOTOR';
        $tahun = (int) $kendaraan->tahun_pembuatan;
        $cc = (int) $kendaraan->kapasitas_cc;
        $njkb = number_format((float) $kendaraan->njkb, 0, ',', '.');
        $jatuhTempo = $kendaraan->jatuh_tempo_stnk?->format('d/m/Y') ?? '-';
        $urutan = (int) $kendaraan->urutan_kepemilikan;
        $kodeDok = sprintf('SIMULASI-STNK-%s-%02d', $badgeJenis === 'MOBIL' ? 'MBL' : 'MTR', $kendaraan->id);

        $html = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
  @page { margin: 18px; }
  body { font-family: Helvetica, Arial, sans-serif; color: #111827; margin: 0; font-size: 11.5px; }
  .card { border: 1.5px solid #cbd5e1; position: relative; background: #ffffff; }
  .header { background: #111827; color: #ffffff; padding: 16px 20px; }
  .header table { width: 100%; border-collapse: collapse; }
  .title { font-size: 15.5px; font-weight: bold; }
  .subtitle { font-size: 9.5px; color: #cbd5e1; margin-top: 3px; }
  .badge { background: #fef3c7; color: #78350f; border: 1px solid #d97706; padding: 6px 12px; font-size: 9px; font-weight: bold; text-align: center; }
  .content { padding: 20px 20px 18px; }
  .top-row { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
  .top-row td { border-bottom: 1.5px solid #111827; padding-bottom: 12px; }
  .label-sm { font-size: 8.5px; font-weight: bold; color: #475569; text-transform: uppercase; letter-spacing: 0.4px; }
  .plate { display: inline-block; border: 2px solid #111827; padding: 7px 16px; font-size: 17.5px; font-weight: bold; font-family: Courier, monospace; margin-top: 5px; }
  .due { font-size: 14.5px; font-weight: bold; color: #003a3e; margin-top: 6px; }
  .grid { width: 100%; border-collapse: collapse; margin-top: 8px; }
  .grid td { padding: 13px 6px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
  .grid tr:last-child td { border-bottom: none; }
  .lbl { color: #475569; font-weight: bold; width: 22%; }
  .val { color: #111827; font-weight: bold; width: 28%; }
  .wm { position: fixed; top: 41%; left: 10%; right: 10%; text-align: center; font-size: 27px; font-weight: bold; line-height: 1.35; color: rgba(185, 28, 28, 0.14); transform: rotate(-14deg); }
  .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 10px 20px; font-size: 9px; color: #64748b; }
  .footer table { width: 100%; border-collapse: collapse; }
</style>
</head>
<body>
<div class="card">
  <div class="wm">CONTOH DUMMY<br>SIMULASI PRESENTASI</div>
  <div class="header">
    <table>
      <tr>
        <td>
          <div class="title">CONTOH DATA KENDARAAN (SIMULASI STNK)</div>
          <div class="subtitle">Dokumen Mockup Khusus Uji Coba Aplikasi Pajak.In</div>
        </td>
        <td style="width: 185px; text-align: right;">
          <span class="badge">DUMMY {$badgeJenis} / BUKAN ASLI</span>
        </td>
      </tr>
    </table>
  </div>
  <div class="content">
    <table class="top-row">
      <tr>
        <td>
          <div class="label-sm">Nomor Registrasi (Plat Nomor)</div>
          <div class="plate">{$plat}</div>
        </td>
        <td style="text-align: right; vertical-align: bottom; padding-bottom: 12px;">
          <div class="label-sm">Berlaku / Jatuh Tempo STNK</div>
          <div class="due">{$jatuhTempo}</div>
        </td>
      </tr>
    </table>
    <table class="grid">
      <tr>
        <td class="lbl">Nama Pemilik</td>
        <td class="val">{$owner}</td>
        <td class="lbl">Merek / Tipe</td>
        <td class="val">{$merekModel}</td>
      </tr>
      <tr>
        <td class="lbl">Alamat</td>
        <td class="val">{$alamat}</td>
        <td class="lbl">Tahun Pembuatan</td>
        <td class="val">{$tahun}</td>
      </tr>
      <tr>
        <td class="lbl">Provinsi</td>
        <td class="val">{$provinsi}</td>
        <td class="lbl">Isi Silinder</td>
        <td class="val">{$cc} cc</td>
      </tr>
      <tr>
        <td class="lbl">Jenis</td>
        <td class="val">{$jenisLabel}</td>
        <td class="lbl">NJKB Tercatat</td>
        <td class="val">Rp {$njkb}</td>
      </tr>
      <tr>
        <td class="lbl">Kepemilikan</td>
        <td class="val">Kendaraan ke-{$urutan}</td>
        <td class="lbl">Status Berkas</td>
        <td class="val" style="color: #003a3e;">Contoh Uji Coba Tubes</td>
      </tr>
    </table>
  </div>
  <div class="footer">
    <table>
      <tr>
        <td>Hanya untuk bahan presentasi &amp; pengujian sistem Pajak.In</td>
        <td style="text-align: right; font-weight: bold;">{$kodeDok}</td>
      </tr>
    </table>
  </div>
</div>
</body>
</html>
HTML;

        return Pdf::loadHTML($html)->setPaper('a5', 'landscape')->output();
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function resolveTtfFonts(): array
    {
        $regularCandidates = [
            '/usr/share/fonts/liberation/LiberationSans-Regular.ttf',
            '/usr/share/fonts/TTF/DejaVuSans.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            'C:\\Windows\\Fonts\\arial.ttf',
            '/System/Library/Fonts/Supplemental/Arial.ttf',
        ];
        $boldCandidates = [
            '/usr/share/fonts/liberation/LiberationSans-Bold.ttf',
            '/usr/share/fonts/TTF/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            'C:\\Windows\\Fonts\\arialbd.ttf',
            '/System/Library/Fonts/Supplemental/Arial Bold.ttf',
        ];

        $regular = null;
        foreach ($regularCandidates as $path) {
            if (is_file($path)) {
                $regular = $path;
                break;
            }
        }

        $bold = null;
        foreach ($boldCandidates as $path) {
            if (is_file($path)) {
                $bold = $path;
                break;
            }
        }

        return [$regular, $bold ?? $regular];
    }
}
