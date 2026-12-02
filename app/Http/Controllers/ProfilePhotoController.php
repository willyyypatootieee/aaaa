<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfilePhotoController extends Controller
{
    public function __invoke(string $filename): StreamedResponse
    {
        abort_unless(Storage::disk('profile_photos')->exists($filename), 404);

        return Storage::disk('profile_photos')->response($filename, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
