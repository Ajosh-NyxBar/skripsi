<?php

namespace App\Services;

use App\Models\QrCode;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeGenerator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;

/**
 * QR Code Service
 * K26-K29: Secure QR Code generation dengan enkripsi
 */
class QRCodeService
{
    /**
     * K29: Generate cryptographically secure random code
     * K26-K27: Encrypt QR data
     */
    public function generateQRCode(string $type, \DateTime $tanggalBerlaku, int $maxUsage = 1): QrCode
    {
        // K29: Generate secure random code
        $code = $this->generateSecureCode();

        // Prepare data to encrypt
        $data = [
            'code' => $code,
            'type' => $type,
            'tanggal' => $tanggalBerlaku->format('Y-m-d'),
            'generated_at' => now()->toISOString(),
            'max_usage' => $maxUsage,
        ];

        // K26, K27: Encrypt data
        $encryptedData = Crypt::encryptString(json_encode($data));

        // Set validity times based on type
        $berlakuDari = $tanggalBerlaku->setTime(0, 0, 0);
        $berlakuSampai = clone $berlakuDari;
        
        if ($type === 'absensi_masuk') {
            $berlakuDari->setTime(6, 0, 0);
            $berlakuSampai->setTime(8, 0, 0);
        } elseif ($type === 'absensi_keluar') {
            $berlakuDari->setTime(14, 0, 0);
            $berlakuSampai->setTime(16, 0, 0);
        }

        // Create QR Code record
        $qrCode = QrCode::create([
            'code' => $code,
            'type' => $type,
            'tanggal_berlaku' => $tanggalBerlaku,
            'berlaku_dari' => $berlakuDari,
            'berlaku_sampai' => $berlakuSampai,
            'encrypted_data' => $encryptedData,
            'is_active' => true,
            'max_usage' => $maxUsage,
            'used_count' => 0,
            'created_by' => auth()->id(),
        ]);

        // K33: Log QR generation
        ActivityLogService::log('create', 'qr_code', 'generate_qr',
            "QR Code generated for {$type} on {$tanggalBerlaku->format('Y-m-d')}",
            null, ['qr_code_id' => $qrCode->id, 'type' => $type]);

        return $qrCode;
    }

    /**
     * K29: Generate cryptographically secure random code
     */
    private function generateSecureCode(): string
    {
        // K29: Use cryptographically secure random generator
        return hash('sha256', Str::random(64) . microtime(true) . random_bytes(32));
    }

    /**
     * Generate QR Code image
     */
    public function generateQRImage(QrCode $qrCode): string
    {
        // Generate QR code with encrypted data
        $qrImage = QrCodeGenerator::format('png')
            ->size(300)
            ->margin(1)
            ->errorCorrection('H')
            ->generate($qrCode->code);

        return base64_encode($qrImage);
    }

    /**
     * K12, K18: Validate QR Code
     */
    public function validateQRCode(string $code): array
    {
        $qrCode = QrCode::where('code', $code)
            ->where('is_active', true)
            ->first();

        // K18: Verify token correctness
        if (!$qrCode) {
            ActivityLogService::log('access', 'qr_code', 'invalid_qr_scan',
                'Invalid QR code scanned', null, ['code' => substr($code, 0, 10) . '...'], 'medium');
            
            return [
                'valid' => false,
                'message' => 'QR Code tidak valid atau sudah tidak aktif.',
            ];
        }

        // K11: Check expiration
        $now = now();
        if ($now < $qrCode->berlaku_dari || $now > $qrCode->berlaku_sampai) {
            return [
                'valid' => false,
                'message' => 'QR Code sudah kadaluarsa atau belum berlaku.',
                'berlaku_dari' => $qrCode->berlaku_dari,
                'berlaku_sampai' => $qrCode->berlaku_sampai,
            ];
        }

        // K14: Check usage limit
        if ($qrCode->used_count >= $qrCode->max_usage) {
            return [
                'valid' => false,
                'message' => 'QR Code sudah mencapai batas maksimal penggunaan.',
            ];
        }

        // K27: Decrypt and verify data integrity
        try {
            $decryptedData = json_decode(Crypt::decryptString($qrCode->encrypted_data), true);
            
            // Verify data integrity
            if ($decryptedData['code'] !== $code) {
                throw new \Exception('Data integrity check failed');
            }

        } catch (\Exception $e) {
            ActivityLogService::log('security', 'qr_code', 'qr_decryption_failed',
                'QR Code decryption failed', null, null, 'high');
            
            return [
                'valid' => false,
                'message' => 'QR Code tidak dapat diverifikasi.',
            ];
        }

        return [
            'valid' => true,
            'qr_code' => $qrCode,
            'data' => $decryptedData,
            'message' => 'QR Code valid.',
        ];
    }

    /**
     * K14: Increment usage count
     */
    public function incrementUsage(QrCode $qrCode): void
    {
        $qrCode->increment('used_count');

        // Deactivate if max usage reached
        if ($qrCode->used_count >= $qrCode->max_usage) {
            $qrCode->update(['is_active' => false]);
        }
    }

    /**
     * Deactivate expired QR codes
     */
    public function deactivateExpiredQRCodes(): int
    {
        $count = QrCode::where('is_active', true)
            ->where('berlaku_sampai', '<', now())
            ->update(['is_active' => false]);

        if ($count > 0) {
            ActivityLogService::log('system', 'qr_code', 'deactivate_expired',
                "{$count} expired QR codes deactivated");
        }

        return $count;
    }
}
