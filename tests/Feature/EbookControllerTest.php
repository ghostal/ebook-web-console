<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EbookControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_a_list_of_ebook_files_is_returned(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/api/ebooks');

        $response->assertStatus(200);

        $content = $response->json();

        $this->assertArrayHasKey('ebooks', $content);
    }
}
