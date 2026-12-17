<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_landing_hero_buttons_use_standard_pill_classes(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('class="btn btn-primary btn-lg"', false);
    }

    public function test_landing_loads_favicon_tags_and_files_exist(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $content = $response->getContent();

        $this->assertStringContainsString('rel="icon" href="'.asset('favicon.ico').'" sizes="48x48"', $content);
        $this->assertStringContainsString('rel="icon" href="'.asset('favicon.svg').'" type="image/svg+xml"', $content);
        $this->assertStringContainsString('rel="apple-touch-icon" href="'.asset('apple-touch-icon.png').'"', $content);
        $this->assertStringContainsString('name="theme-color" content="#07503f"', $content);

        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertFileExists(public_path('apple-touch-icon.png'));
    }
}
