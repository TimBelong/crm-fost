<?php

namespace App\Services;

class PdfSaver
{
    public static function save(string $originalName, string $base64): string
    {
        $dir = storage_path('app/pdfs');
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        $bytes = base64_decode($base64, true);
        if ($bytes === false || $bytes === '') {
            throw new \RuntimeException('Invalid base64');
        }

        $safe = preg_replace('/[^A-Za-z0-9._-]+/', '_', $originalName) ?: 'attachment.pdf';
        if (!str_ends_with(strtolower($safe), '.pdf')) {
            $safe .= '.pdf';
        }

        $hash8 = substr(hash('sha256', $bytes), 0, 8);
        $final = date('Ymd_His')."_{$hash8}_".$safe;
        $path = storage_path('app/pdfs/'.$final);

        file_put_contents($path, $bytes);
        return 'pdfs/'.$final;
    }
}
