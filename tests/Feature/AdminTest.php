<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_cannot_access_admin_pages_or_mutate_data(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->post(route('admin.skills.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.messages.index'))->assertRedirect(route('login'));
        $this->assertDatabaseCount('skills', 0);
    }

    public function test_regular_users_cannot_access_admin(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
        $this->post(route('admin.experiences.store'), [])->assertForbidden();
    }

    public function test_admin_can_sign_in_and_log_out(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post(route('login.store'), ['username' => $admin->username, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->post(route('admin.logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_invalid_password_and_non_admin_credentials_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password'])->assertSessionHasErrors('username');
        $this->assertGuest();
        $admin = User::factory()->admin()->create();
        $this->post(route('login.store'), ['username' => $admin->username, 'password' => 'wrong'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $skill = Skill::factory()->create();
        $experience = Experience::factory()->create();

        foreach (['admin.dashboard', 'admin.skills.create', 'admin.experiences.create', 'admin.messages.index'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('admin.skills.edit', $skill))->assertOk()->assertSee($skill->name);
        $this->get(route('admin.experiences.edit', $experience))->assertOk()->assertSee($experience->title);
    }

    public function test_admin_can_create_edit_and_delete_skills(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $data = ['name' => 'Blade', 'level' => 'Mahir', 'description' => 'Template Laravel.'];

        $this->post(route('admin.skills.store'), $data)->assertRedirect();
        $this->assertDatabaseHas('skills', $data);
        $skill = Skill::firstOrFail();
        $this->put(route('admin.skills.update', $skill), [...$data, 'name' => 'PHP'])->assertRedirect();
        $this->assertDatabaseHas('skills', ['id' => $skill->id, 'name' => 'PHP']);
        $this->delete(route('admin.skills.destroy', $skill))->assertRedirect();
        $this->assertModelMissing($skill);
    }

    public function test_admin_can_create_edit_and_delete_experiences(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $data = ['title' => 'Proyek TekWeb', 'year' => '2026', 'description' => 'Membuat CV'];

        $this->post(route('admin.experiences.store'), $data)->assertRedirect();
        $this->assertDatabaseHas('experiences', $data);
        $experience = Experience::firstOrFail();
        $this->put(route('admin.experiences.update', $experience), [...$data, 'year' => '2027'])->assertRedirect();
        $this->assertDatabaseHas('experiences', ['id' => $experience->id, 'year' => '2027']);
        $this->delete(route('admin.experiences.destroy', $experience))->assertRedirect();
        $this->assertModelMissing($experience);
    }

    public function test_invalid_admin_forms_do_not_save_records(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('admin.skills.store'), ['level' => 'Unknown'])->assertSessionHasErrors(['name', 'level', 'description']);
        $this->post(route('admin.experiences.store'), [])->assertSessionHasErrors(['title', 'description']);
        $this->assertDatabaseCount('skills', 0);
        $this->assertDatabaseCount('experiences', 0);
    }

    public function test_opening_message_marks_it_read_and_admin_can_delete_it(): void
    {
        $this->freezeTime();
        $this->actingAs(User::factory()->admin()->create());
        $message = ContactMessage::factory()->create(['message' => '<script>bad()</script>']);

        $this->get(route('admin.messages.show', $message))->assertOk()->assertSee('&lt;script&gt;bad()&lt;/script&gt;', false)->assertDontSee('<script>bad()</script>', false);
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'read_at' => now()]);
        $this->delete(route('admin.messages.destroy', $message))->assertRedirect(route('admin.messages.index'));
        $this->assertModelMissing($message);
    }

    public function test_admin_command_creates_a_privileged_account(): void
    {
        $this->artisan('cv:admin', ['username' => 'owner', '--email' => 'owner@example.com'])
            ->expectsQuestion('Password (at least 12 characters)', 'a-long-secret-password')
            ->assertSuccessful();

        $this->assertDatabaseHas('users', ['username' => 'owner', 'is_admin' => true]);
    }
}
