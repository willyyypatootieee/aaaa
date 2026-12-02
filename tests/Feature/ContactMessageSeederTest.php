<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Database\Seeders\ContactMessageSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ContactMessageSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeder_creates_unread_sample_messages_without_duplicates(): void
    {
        $this->seed(ContactMessageSeeder::class);

        $this->seed(ContactMessageSeeder::class);

        $this->assertDatabaseCount('contact_messages', 3);
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'budi@example.com',
            'subject' => 'Diskusi proyek backend Laravel',
            'read_at' => null,
        ]);
    }

    public function test_seeder_preserves_existing_messages_and_read_status(): void
    {
        $existingMessage = ContactMessage::factory()->create();
        $this->seed(ContactMessageSeeder::class);
        $sampleMessage = ContactMessage::where('email', 'budi@example.com')->firstOrFail();
        $sampleMessage->message = 'Pesan yang sudah diperbarui.';
        $sampleMessage->read_at = '2026-12-02 10:00:00';
        $sampleMessage->save();

        $this->seed(ContactMessageSeeder::class);

        $this->assertDatabaseCount('contact_messages', 4);
        $this->assertDatabaseHas('contact_messages', [
            'id' => $existingMessage->id,
            'message' => $existingMessage->message,
        ]);
        $this->assertDatabaseHas('contact_messages', [
            'id' => $sampleMessage->id,
            'message' => 'Pesan yang sudah diperbarui.',
            'read_at' => '2026-12-02 10:00:00',
        ]);
    }
}
