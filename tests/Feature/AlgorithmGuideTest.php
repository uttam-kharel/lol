<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlgorithmGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_algorithm_guide_requires_auth(): void
    {
        $this->get('/pdf/algorithm-guide')->assertRedirect('/');
    }

    public function test_algorithm_guide_returns_valid_pdf_for_admin(): void
    {
        $user = User::first()
            ?? User::factory()->create([
                'username' => 'superadmin',
                'email' => 'superadmin@lis.local',
            ]);

        $response = $this->actingAs($user)->get('/pdf/algorithm-guide');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $response->assertHeader('Content-Disposition', 'inline; filename="algorithm-guide.pdf"');

        // PDF magic bytes + substantial size (11-page document)
        $body = $response->getContent();
        $this->assertStringStartsWith('%PDF-', $body);
        $this->assertGreaterThan(100000, strlen($body));
    }
}
