<?php

namespace Tests\Unit;

use App\Support\SafeHtml;
use Tests\TestCase;

class SafeHtmlTest extends TestCase
{
    public function test_it_removes_scripts_and_event_handlers(): void
    {
        $html = SafeHtml::clean('<p onclick="alert(1)">Halo</p><script>alert(1)</script><img src="x" onerror="alert(1)">');

        $this->assertStringContainsString('Halo', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('onclick', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }

    public function test_it_removes_javascript_links_and_iframes(): void
    {
        $html = SafeHtml::clean('<a href="javascript:alert(1)">klik</a><iframe src="https://evil.example"></iframe>');

        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('<iframe', $html);
    }

    public function test_it_keeps_editor_formatting(): void
    {
        $html = SafeHtml::clean('<h2>Judul</h2><p><strong>Tebal</strong> dan <a href="https://desa.id">tautan</a></p><ul><li>satu</li></ul><figure class="image"><img src="/storage/a.jpg" alt="foto"><figcaption>Keterangan</figcaption></figure>');

        foreach (['<h2>Judul</h2>', '<strong>Tebal</strong>', 'href="https://desa.id"', '<li>satu</li>', 'alt="foto"', '<figcaption>Keterangan</figcaption>'] as $expected) {
            $this->assertStringContainsString($expected, $html);
        }
    }

    public function test_maps_embed_accepts_only_google_maps(): void
    {
        $google = SafeHtml::mapsEmbed('<iframe src="https://www.google.com/maps/embed?pb=!1m18" width="600" onload="alert(1)"></iframe>');
        $this->assertStringContainsString('src="https://www.google.com/maps/embed?pb=!1m18"', $google);
        $this->assertStringNotContainsString('onload', $google);

        $this->assertSame('', SafeHtml::mapsEmbed('<iframe src="https://evil.example/maps/embed"></iframe>'));
        $this->assertSame('', SafeHtml::mapsEmbed('<script>alert(1)</script>'));
        $this->assertSame('', SafeHtml::mapsEmbed('javascript:alert(1)'));
    }
}
