<?php

namespace App\Services;

/**
 * Renders QR codes as data-URI PNGs.
 *
 * Uses endroid/qr-code when installed (recommended); otherwise falls back to
 * Google Charts' QR endpoint (public network). The service is a thin wrapper
 * so the call sites never need to know which renderer is active.
 */
class QrCodeService
{
    /**
     * Render an array payload (or string) as a QR PNG data URI.
     */
    public function dataUri(array|string $payload, int $size = 256): string
    {
        $text = is_array($payload) ? json_encode($payload) : $payload;

        if (class_exists(\Endroid\QrCode\QrCode::class)) {
            $qr = new \Endroid\QrCode\QrCode($text, size: $size, margin: 6);
            $writer = new \Endroid\QrCode\Writer\PngWriter();
            $result = $writer->write($qr);

            return $result->getDataUri();
        }

        // Fallback: Google Charts QR API
        return 'https://chart.googleapis.com/chart?cht=qr&chs=' . $size . 'x' . $size
            . '&chl=' . rawurlencode($text);
    }
}
