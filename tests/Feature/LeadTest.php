<?php

namespace Tests\Feature;

use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_it_stores_a_lead(): void
    {
        $this->postJson('/leads', [
            'name' => 'Ahmed',
            'organisation' => 'Workshop',
            'email' => 'ahmed@example.com',
            'phone' => '0500000000',
            'topic' => 'machine',
            'message' => 'Need a quote',
            'lang' => 'en',
            'source' => 'octomakes.com',
        ])->assertCreated()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('leads', [
            'email' => 'ahmed@example.com',
            'name' => 'Ahmed',
        ]);
    }

    public function test_honeypot_is_dropped(): void
    {
        $this->postJson('/leads', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'phone' => '0500000000',
            'org_cr' => '1234567890',
        ])->assertOk();

        $this->assertSame(0, Lead::query()->count());
    }
}
