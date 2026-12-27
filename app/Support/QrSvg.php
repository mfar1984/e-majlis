<?php

namespace App\Support;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;

class QrSvg
{
    /**
     * Data laluan SVG untuk kod QR, satu unit bagi setiap modul.
     *
     * @return array{size: int, path: string}
     */
    public static function make(string $content): array
    {
        $matrix = Encoder::encode($content, ErrorCorrectionLevel::M())->getMatrix();
        $path = '';

        for ($y = 0; $y < $matrix->getHeight(); $y++) {
            for ($x = 0; $x < $matrix->getWidth(); $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $path .= "M{$x} {$y}h1v1h-1z";
                }
            }
        }

        return ['size' => $matrix->getWidth(), 'path' => $path];
    }
}
