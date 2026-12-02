<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

#[Fillable(['photo_url'])]
class Profile extends Model
{
    public const int PRIMARY_ID = 1;

    public static function updatePhoto(?string $photoUrl, ?UploadedFile $photo): self
    {
        if ($photo !== null) {
            $path = $photo->store('', 'profile_photos');
            $photoUrl = route('profile.photo', ['filename' => $path], false);
        }

        return static::updateOrCreate(['id' => self::PRIMARY_ID], ['photo_url' => $photoUrl]);
    }

    public static function photoUrl(): string
    {
        return (static::find(self::PRIMARY_ID) ?? new static)->resolvedPhotoUrl();
    }

    public function resolvedPhotoUrl(): string
    {
        $photoUrl = $this->photo_url ?? config('portfolio.photo') ?? asset('images/profile.png');

        return str_starts_with($photoUrl, '/') ? url($photoUrl) : $photoUrl;
    }
}
