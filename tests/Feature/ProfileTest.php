<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_cv_uses_bundled_photo_by_default(): void
    {
        config(['portfolio.photo' => null]);

        $this->get(route('home'))->assertOk()->assertSee(asset('images/profile.png'));
    }

    public function test_admin_can_replace_profile_photo_without_creating_duplicate_profiles(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('URL foto profil (HTTPS)');
        $this->put(route('admin.profile.update'), ['photo_url' => 'https://example.com/first.png'])
            ->assertRedirect(route('admin.dashboard'));

        $this->put(route('admin.profile.update'), ['photo_url' => 'https://example.com/new.png'])
            ->assertRedirect(route('admin.dashboard'))->assertSessionHas('success');

        $this->assertDatabaseCount('profiles', 1);
        $this->assertDatabaseHas('profiles', ['id' => 1, 'photo_url' => 'https://example.com/new.png']);
        $this->get(route('home'))->assertOk()->assertSee('https://example.com/new.png');
    }

    public function test_guests_cannot_change_profile_photo(): void
    {
        $this->put(route('admin.profile.update'), ['photo_url' => 'https://example.com/photo.png'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('profiles', 0);
    }

    public function test_regular_users_cannot_change_profile_photo(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put(route('admin.profile.update'), ['photo_url' => 'https://example.com/photo.png'])
            ->assertForbidden();

        $this->assertDatabaseCount('profiles', 0);
    }

    #[DataProvider('invalidPhotoUrls')]
    public function test_invalid_photo_urls_are_rejected(mixed $photoUrl): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->put(route('admin.profile.update'), ['photo_url' => $photoUrl])
            ->assertSessionHasErrors('photo_url');

        $this->assertDatabaseCount('profiles', 0);
    }

    public static function invalidPhotoUrls(): array
    {
        return [
            'missing' => [null],
            'insecure HTTP' => ['http://example.com/photo.png'],
            'script' => ['javascript:alert(1)'],
            'not a string' => [['https://example.com/photo.png']],
            'too long' => ['https://example.com/'.str_repeat('a', 2048)],
        ];
    }

    public function test_admin_can_upload_png_and_jpg_photos_and_serve_them_publicly(): void
    {
        Storage::fake('profile_photos');
        $this->actingAs(User::factory()->admin()->create());

        foreach (['png', 'jpg'] as $extension) {
            $photo = UploadedFile::fake()->image('portrait.'.$extension, 100, 100);
            $this->put(route('admin.profile.update'), ['photo' => $photo])
                ->assertRedirect(route('admin.dashboard'))->assertSessionHasNoErrors();

            $path = $photo->hashName();
            Storage::disk('profile_photos')->assertExists($path);
            $this->assertDatabaseHas('profiles', [
                'id' => 1,
                'photo_url' => '/profile-photo/'.$path,
            ]);
            $this->get(route('profile.photo', ['filename' => $path]))->assertOk()
                ->assertHeader('X-Content-Type-Options', 'nosniff');
            $this->get(route('home'))->assertOk()->assertSee('/profile-photo/'.$path);
        }

        $this->assertDatabaseCount('profiles', 1);
    }

    public function test_invalid_uploads_and_conflicting_sources_are_rejected(): void
    {
        Storage::fake('profile_photos');
        $this->actingAs(User::factory()->admin()->create());

        $this->put(route('admin.profile.update'), ['photo' => UploadedFile::fake()->create('bad.jpg', 10, 'text/plain')])
            ->assertSessionHasErrors('photo');
        $this->put(route('admin.profile.update'), ['photo' => UploadedFile::fake()->image('big.png')->size(2049)])
            ->assertSessionHasErrors('photo');
        $this->put(route('admin.profile.update'), ['photo' => UploadedFile::fake()->image('bad.gif')])
            ->assertSessionHasErrors('photo');
        $this->put(route('admin.profile.update'), [
            'photo' => UploadedFile::fake()->image('photo.png'),
            'photo_url' => 'https://example.com/photo.png',
        ])->assertSessionHasErrors(['photo', 'photo_url']);

        $this->assertDatabaseCount('profiles', 0);
        Storage::disk('profile_photos')->assertEmpty();
    }

    public function test_missing_uploaded_photo_returns_404(): void
    {
        Storage::fake('profile_photos');

        $this->get(route('profile.photo', ['filename' => 'missing.png']))->assertNotFound();
    }
}
