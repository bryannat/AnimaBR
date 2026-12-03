<?php

namespace Tests\Feature;

use App\Models\CatalogEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogExternalLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_page_shows_safe_channel_and_social_links_when_configured(): void
    {
        $entry = CatalogEntry::create([
            'title' => 'Canal de teste',
            'slug' => 'canal-de-teste',
            'type' => 'channels',
            'summary' => 'Registro para teste dos links externos.',
            'official_url' => 'https://youtube.com/@canaldeteste',
            'social_url' => 'https://instagram.com/canaldeteste',
        ]);

        $this->get(route('detail', [$entry->type, $entry->slug]))
            ->assertOk()
            ->assertSee('Acessar canal')
            ->assertSee('Acessar rede social')
            ->assertSee('href="https://youtube.com/@canaldeteste"', false)
            ->assertSee('href="https://instagram.com/canaldeteste"', false)
            ->assertSee('rel="noopener noreferrer"', false);
    }

    public function test_admin_form_accepts_http_and_https_external_links(): void
    {
        $this->withSession(['animabr_admin' => true])
            ->get(route('admin.catalog'))
            ->assertOk()
            ->assertSee('name="official_url"', false)
            ->assertSee('name="social_url"', false);

        $this->withSession(['animabr_admin' => true])
            ->post(route('admin.catalog.store'), [
                'title' => 'Projeto com links',
                'type' => 'channels',
                'summary' => 'Descrição de teste.',
                'official_url' => 'https://youtube.com/@projeto',
                'social_url' => 'https://instagram.com/projeto',
            ])
            ->assertRedirect(route('admin.catalog'));

        $this->assertDatabaseHas('catalog_entries', [
            'title' => 'Projeto com links',
            'official_url' => 'https://youtube.com/@projeto',
            'social_url' => 'https://instagram.com/projeto',
        ]);
    }
}
