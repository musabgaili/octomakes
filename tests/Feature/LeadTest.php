<?php

namespace Tests\Feature;

use App\Models\Lead;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        config(['app.inbox_password' => 'test-inbox-pass']);
    }

    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('leadForm', false);
    }

    public function test_it_stores_a_lead(): void
    {
        $this->from('/')->post('/leads', [
            'name' => 'Ahmed',
            'organisation' => 'Workshop',
            'email' => 'ahmed@example.com',
            'phone' => '0500000000',
            'topic' => 'machine',
            'message' => 'Need a quote',
            'lang' => 'en',
            'source' => 'octomakes.com',
            '_t' => (string) (now()->getTimestampMs() - 5000),
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'email' => 'ahmed@example.com',
            'name' => 'Ahmed',
            'is_spam' => 0,
        ]);
    }

    public function test_honeypot_is_saved_as_spam(): void
    {
        $this->from('/')->post('/leads', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'phone' => '0500000000',
            'hp_url' => 'https://spam.example',
            '_t' => (string) (now()->getTimestampMs() - 5000),
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'email' => 'bot@example.com',
            'is_spam' => 1,
            'spam_reason' => 'Honeypot field was filled',
        ]);
    }

    public function test_clock_skew_is_not_tagged_spam(): void
    {
        $this->from('/')->post('/leads', [
            'name' => 'Sara',
            'email' => 'sara@example.com',
            'phone' => '0555555555',
            'lang' => 'en',
            '_t' => (string) (now()->getTimestampMs() + 60_000),
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'email' => 'sara@example.com',
            'is_spam' => 0,
            'spam_reason' => null,
        ]);
    }

    public function test_inbox_needs_password(): void
    {
        $this->get('/inbox')->assertRedirect(route('inbox.login'));

        $this->from(route('inbox.login'))
            ->post(route('inbox.authenticate'), ['password' => 'nope'])
            ->assertSessionHasErrors('password');

        $this->from(route('inbox.login'))
            ->post(route('inbox.authenticate'), ['password' => 'test-inbox-pass'])
            ->assertRedirect(route('inbox'));

        $this->get('/inbox')->assertOk()->assertSee('Incoming leads');
    }

    public function test_lead_form_is_rate_limited(): void
    {
        $payload = [
            'name' => 'Rate',
            'email' => 'rate@example.com',
            'phone' => '0500000001',
            'lang' => 'en',
            '_t' => (string) (now()->getTimestampMs() - 5000),
        ];

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10']);

        for ($i = 0; $i < 5; $i++) {
            $payload['email'] = 'rate'.$i.'@example.com';
            $this->from('/')->post('/leads', $payload)->assertRedirect();
        }

        $payload['email'] = 'rate-blocked@example.com';
        $this->from('/')->post('/leads', $payload)
            ->assertRedirect('/#contact')
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('leads', ['email' => 'rate-blocked@example.com']);
    }
}
