<?php

namespace Tests\Feature;

use App\Models\Berita;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentSanitizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_page_does_not_render_injected_scripts(): void
    {
        Berita::create([
            'title' => 'Kerja Bakti',
            'slug' => 'kerja-bakti',
            'content' => '<p>Warga bergotong royong.</p><script>window.hacked = true</script><img src="x" onerror="alert(1)">',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get(route('publik.berita.show', 'kerja-bakti'));

        $response->assertOk();
        $response->assertSee('Warga bergotong royong.');
        $response->assertDontSee('window.hacked', false);
        $response->assertDontSee('onerror', false);
    }
}
