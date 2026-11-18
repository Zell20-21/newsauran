<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AsesorPhotoController extends Controller
{
    /**
     * Serve uploaded komisi asesor images directly without requiring a public/storage symlink.
     */
    public function __invoke(string $filename): BinaryFileResponse
    {
        if (preg_match('/\A[A-Za-z0-9._-]+\.(?:jpe?g|png|webp)\z/i', $filename) !== 1 || str_contains($filename, '..')) {
            abort(404);
        }

        $relativePath = 'asesor/'.$filename;
        $disk = Storage::disk('public');

        if (! $disk->exists($relativePath)) {
            abort(404);
        }

        return response()->file($disk->path($relativePath), [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
        ]);
    }
}
