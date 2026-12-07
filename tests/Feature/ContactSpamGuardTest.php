<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Support\SpamGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactSpamGuardTest extends TestCase
{
    use RefreshDatabase;

    private function form(array $overrides = []): array
    {
        return array_merge([
            'name'    => 'Awa Ouédraogo',
            'email'   => 'awa@example.bf',
            'subject' => 'Demande d’information',
            'message' => 'Bonjour, je souhaite en savoir plus sur vos projets.',
            'type'    => 'information',
            SpamGuard::STAMP => Crypt::encryptString((string) now()->subSeconds(20)->timestamp),
        ], $overrides);
    }

    public function test_contact_form_contains_the_hidden_fields(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('name="' . SpamGuard::HONEYPOT . '"', false)
            ->assertSee('name="' . SpamGuard::STAMP . '"', false);
    }

    public function test_a_real_visitor_message_is_saved(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), $this->form())->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'awa@example.bf']);
    }

    public function test_robot_submissions_are_dropped_silently(): void
    {
        Mail::fake();
        // the per-minute limit would kick in before all the cases are tried
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        $robots = [
            'honeypot'         => [SpamGuard::HONEYPOT => 'https://spam.example'],
            'no stamp'         => [SpamGuard::STAMP => null],
            'forged stamp'     => [SpamGuard::STAMP => 'not-encrypted'],
            'too fast'         => [SpamGuard::STAMP => Crypt::encryptString((string) now()->timestamp)],
            'link in name'     => ['name' => '* * * SCAM SERVICE 24/7: https://myxa.cc/ * * *'],
            'disposable email' => ['email' => 'bgg~671lbkbz0p7mt7ywd@fextemp.com'],
        ];

        foreach ($robots as $case => $fields) {
            $this->post(route('contact.store'), $this->form($fields))
                ->assertRedirect()
                ->assertSessionHas('success');
            $this->assertSame(0, ContactMessage::count(), "Spam saved: $case");
        }

        $this->post(route('english.contact.store'), $this->form([SpamGuard::HONEYPOT => 'x']))
            ->assertRedirect(route('english.contact'));
        $this->assertSame(0, ContactMessage::count());

        Mail::assertNothingSent();
    }
}
