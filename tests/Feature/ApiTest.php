<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use LazilyRefreshDatabase;

    public static function protectedEndpoints(): array
    {
        return [
            ['GET', 'skills'], ['POST', 'skills'], ['GET', 'skills/1'], ['PATCH', 'skills/1'], ['DELETE', 'skills/1'],
            ['GET', 'experiences'], ['POST', 'experiences'], ['GET', 'experiences/1'], ['PATCH', 'experiences/1'], ['DELETE', 'experiences/1'],
            ['GET', 'messages'], ['GET', 'messages/1'], ['PATCH', 'messages/1'], ['DELETE', 'messages/1'],
            ['GET', 'profile'], ['PATCH', 'profile'],
        ];
    }

    #[DataProvider('protectedEndpoints')]
    public function test_api_returns_401_for_guests_and_403_for_non_admins(string $method, string $path): void
    {
        if (str_starts_with($path, 'skills/')) {
            Skill::factory()->create(['id' => 1]);
        } elseif (str_starts_with($path, 'experiences/')) {
            Experience::factory()->create(['id' => 1]);
        } elseif (str_starts_with($path, 'messages/')) {
            ContactMessage::factory()->create(['id' => 1]);
        }

        $this->json($method, '/api/v1/'.$path)->assertUnauthorized();

        $this->actingAs(User::factory()->create());
        $this->json($method, '/api/v1/'.$path)->assertForbidden();
    }

    public function test_admin_can_manage_skills_through_json_api(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $data = ['name' => 'PHP', 'level' => 'Mahir', 'description' => 'Backend development'];

        $response = $this->postJson('/api/v1/skills', $data)->assertCreated()->assertJsonPath('data.name', 'PHP');
        $id = $response->json('data.id');
        $this->getJson('/api/v1/skills')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson('/api/v1/skills/'.$id)->assertOk()->assertJsonPath('data.description', $data['description']);
        $this->patchJson('/api/v1/skills/'.$id, ['name' => 'Laravel'])->assertOk()->assertJsonPath('data.name', 'Laravel');
        $this->assertDatabaseHas('skills', [...$data, 'id' => $id, 'name' => 'Laravel']);
        $this->deleteJson('/api/v1/skills/'.$id)->assertNoContent();
        $this->assertDatabaseCount('skills', 0);
    }

    public function test_admin_can_manage_experiences_through_json_api(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $data = ['title' => 'Engineer', 'year' => '2026', 'description' => 'Developing APIs'];

        $id = $this->postJson('/api/v1/experiences', $data)->assertCreated()->json('data.id');
        $this->getJson('/api/v1/experiences')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson('/api/v1/experiences/'.$id)->assertOk()->assertJsonPath('data.title', 'Engineer');
        $this->patchJson('/api/v1/experiences/'.$id, ['year' => null])->assertOk()->assertJsonPath('data.year', null);
        $this->assertDatabaseHas('experiences', [...$data, 'id' => $id, 'year' => null]);
        $this->deleteJson('/api/v1/experiences/'.$id)->assertNoContent();
        $this->assertDatabaseCount('experiences', 0);
    }

    public function test_invalid_writes_return_422_and_missing_resources_return_404(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $skill = Skill::factory()->create();
        $experience = Experience::factory()->create();

        $this->postJson('/api/v1/skills', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'level', 'description']);
        $this->patchJson('/api/v1/skills/'.$skill->id, ['level' => 'unknown'])->assertUnprocessable();
        $this->postJson('/api/v1/experiences', [])->assertUnprocessable()->assertJsonValidationErrors(['title', 'description']);
        $this->patchJson('/api/v1/experiences/'.$experience->id, ['title' => null])->assertUnprocessable();
        $this->assertDatabaseHas('skills', ['id' => $skill->id, 'level' => $skill->level]);
        $this->assertDatabaseHas('experiences', ['id' => $experience->id, 'title' => $experience->title]);
        $this->getJson('/api/v1/skills/999999')->assertNotFound();
        $this->getJson('/api/v1/experiences/999999')->assertNotFound();
        $this->getJson('/api/v1/messages/999999')->assertNotFound();
    }

    public function test_message_reads_are_safe_and_read_status_is_explicitly_updated(): void
    {
        $this->freezeTime();
        $this->actingAs(User::factory()->admin()->create());
        $message = ContactMessage::factory()->create();
        $url = '/api/v1/messages/'.$message->id;

        $this->getJson('/api/v1/messages')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson($url)->assertOk()->assertJsonPath('data.read_at', null);
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'read_at' => null]);
        $this->patchJson($url, ['is_read' => true])->assertOk();
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'read_at' => now()]);
        $this->patchJson($url, ['is_read' => false])->assertOk()->assertJsonPath('data.read_at', null);
        $this->patchJson($url, ['is_read' => 'invalid'])->assertUnprocessable();
        $this->deleteJson($url)->assertNoContent();
        $this->assertModelMissing($message);
    }

    public function test_profile_api_supports_urls_and_uploaded_images(): void
    {
        Storage::fake('profile_photos');
        $this->actingAs(User::factory()->admin()->create());

        $this->getJson('/api/v1/profile')->assertOk()->assertJsonStructure(['data' => ['photo_url']]);
        $this->patchJson('/api/v1/profile', ['photo_url' => 'https://example.com/photo.jpg'])
            ->assertOk()->assertJsonPath('data.photo_url', 'https://example.com/photo.jpg');
        $photo = UploadedFile::fake()->image('photo.png');
        $this->post('/api/v1/profile', ['_method' => 'PATCH', 'photo' => $photo], ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('data.photo_url', url('/profile-photo/'.$photo->hashName()));
        Storage::disk('profile_photos')->assertExists($photo->hashName());
        $this->assertDatabaseCount('profiles', 1);
        $this->patchJson('/api/v1/profile', ['photo_url' => 'javascript:alert(1)'])->assertUnprocessable();
    }
}
