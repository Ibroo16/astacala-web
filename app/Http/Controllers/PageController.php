<?php

namespace App\Http\Controllers;

/** Halaman publik: Peta Jalur & Cara Bermain */
class PageController extends Controller
{
    public function map()
    {
        return view('pages.peta');
    }

    public function guide()
    {
        return view('pages.cara-bermain', [
            'apk' => self::download(config('jejak.apk_file'), config('jejak.apk_url')),
            'pdf' => self::download(config('jejak.guide_pdf')),
        ]);
    }

    /** Info file unduhan: url + ukuran (null kalau file belum ada) */
    private static function download(string $file, ?string $externalUrl = null): ?array
    {
        if ($externalUrl) {
            return ['url' => $externalUrl, 'size' => null];
        }
        $path = public_path($file);
        if (! is_file($path)) {
            return null;
        }
        $mb = filesize($path) / 1048576;

        return ['url' => asset($file), 'size' => $mb >= 1 ? number_format($mb, $mb >= 10 ? 0 : 1, ',', '.') . ' MB' : max(1, round($mb * 1024)) . ' KB'];
    }
}
