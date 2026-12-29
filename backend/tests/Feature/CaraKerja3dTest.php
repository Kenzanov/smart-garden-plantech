<?php

namespace Tests\Feature;

use Tests\TestCase;

class CaraKerja3dTest extends TestCase
{
    public function test_landing_cara_kerja_tanpa_animasi_3d_dan_tanpa_placeholder_image(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('id="cara-kerja-3d"', false);
        $response->assertDontSee('data-cara-kerja-canvas', false);
        $response->assertSee('Sensor Membaca Tanah', false);
        $response->assertSee('data-cara-kerja-step="0"', false);
        $response->assertSee('aria-current="step"', false);

        $content = $response->getContent();
        $sectionStart = strpos($content, 'id="cara-kerja"');
        $sectionEnd = strpos($content, 'id="faq"', $sectionStart ?: 0);

        $this->assertNotFalse($sectionStart);
        $this->assertNotFalse($sectionEnd);

        $caraKerjaSection = substr($content, $sectionStart, $sectionEnd - $sectionStart);

        $this->assertStringNotContainsString('<img', $caraKerjaSection);
        $this->assertStringNotContainsString('images/dashboard.jpg', $content);
    }
}
