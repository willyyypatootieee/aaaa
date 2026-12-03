<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Skill;
use App\Providers\AppServiceProvider;
use Database\Seeders\ExperienceSeeder;
use Database\Seeders\ResumeSeeder;
use Database\Seeders\SkillSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Middleware\TrustProxies;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_sender_cards_show_escaped_messages_without_sender_identity(): void
    {
        $message = ContactMessage::factory()->create([
            'name' => 'Private Sender Identity',
            'email' => 'private-sender@example.test',
            'subject' => 'Confidential project subject',
            'message' => '<script>alert("hello")</script> Public message content',
        ]);

        $this->get(route('home'))->assertOk()
            ->assertSee('Pengunjung anonim')
            ->assertSee($message->created_at->format('d M Y'))
            ->assertDontSee($message->name)
            ->assertDontSee($message->email)
            ->assertDontSee($message->subject)
            ->assertSee($message->message)
            ->assertDontSee($message->message, false);
    }

    public function test_public_sender_list_shows_an_empty_state_without_messages(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Belum ada pesan. Jadilah pengirim pertama.');
    }

    public function test_skill_seeder_runs_independently_without_duplicates(): void
    {
        $this->seed(SkillSeeder::class);

        $this->seed(SkillSeeder::class);

        $this->assertDatabaseCount('skills', 5);
        $this->assertDatabaseHas('skills', ['name' => 'Bahasa Pemrograman']);
        $this->assertDatabaseCount('experiences', 0);
    }

    public function test_experience_seeder_runs_independently_without_duplicates(): void
    {
        $this->seed(ExperienceSeeder::class);

        $this->seed(ExperienceSeeder::class);

        $this->assertDatabaseCount('experiences', 8);
        $this->assertDatabaseHas('experiences', ['title' => 'Software Engineer | EigenCourse, Surabaya, Indonesia']);
        $this->assertDatabaseCount('skills', 0);
    }

    public function test_resume_seed_displays_professional_content_without_duplicates(): void
    {
        $this->seed(ResumeSeeder::class);
        $this->seed(ResumeSeeder::class);

        $this->get(route('home'))->assertOk()
            ->assertSee('Software Engineer | Pengembangan Backend &amp; Aplikasi Mobile', false)
            ->assertSee('EigenCourse')
            ->assertSee('ACost')
            ->assertSee('AWS re/Start Graduate');
        $this->assertDatabaseCount('skills', 5);
        $this->assertDatabaseCount('experiences', 8);
    }

    public function test_trusted_proxy_generates_https_form_urls(): void
    {
        config(['app.trust_proxy_headers' => true]);
        app(AppServiceProvider::class, ['app' => app()])->boot();

        try {
            $this->withHeaders(['X-Forwarded-Proto' => 'https'])
                ->get('http://cv.example.test/')
                ->assertOk()
                ->assertSee('action="https://cv.example.test/contact"', false);
        } finally {
            TrustProxies::flushState();
        }
    }

    public function test_public_cv_displays_database_content_and_escapes_html(): void
    {
        Skill::factory()->create(['name' => '<script>alert(1)</script>']);
        $experience = Experience::factory()->create();

        $this->get(route('home'))->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee($experience->title);
    }

    public function test_contact_message_is_saved_without_client_controlled_read_state(): void
    {
        $data = ContactMessage::factory()->make()->only(['name', 'email', 'subject', 'message']);

        $this->post(route('contact.store'), [...$data, 'read_at' => now()])->assertRedirect(route('home').'#kontak')->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [...$data, 'read_at' => null]);
    }

    public function test_invalid_contact_form_does_not_save_a_message(): void
    {
        $this->post(route('contact.store'), ['email' => 'not-an-email'])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_honeypot_rejects_bot_messages(): void
    {
        $data = ContactMessage::factory()->make()->only(['name', 'email', 'subject', 'message']);

        $this->post(route('contact.store'), [...$data, 'website' => 'spam'])->assertSessionHasErrors('website');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_submissions_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $this->post(route('contact.store'), [])->assertSessionHasErrors();
        }

        $this->post(route('contact.store'), [])->assertTooManyRequests();
    }
}
