<?php

namespace Tests\Feature;

use App\Models\CatalogEntry;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChannelCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_channel_catalog_contains_more_channels_and_animation_styles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(23, CatalogEntry::where('type', 'channels')->count());
        foreach (['channels', 'series', 'films', 'shorts', 'classics', 'comics', 'manga', 'dubbers', 'studios', 'creators', 'timeline'] as $type) {
            $this->assertGreaterThan(0, CatalogEntry::where('type', $type)->count(), "Expected seed entries for {$type}.");
        }

        $response = $this->get('/categoria/channels');

        $response->assertOk()
            ->assertSee('Canais brasileiros para conhecer')
            ->assertSee('Turma da Batatinha')
            ->assertSee('Cidade Lareli')
            ->assertSee('Circo de Dekka')
            ->assertSee('Brubs')
            ->assertSee('Eyz')
            ->assertSee('Blazezita')
            ->assertSee('Birdo Studio')
            ->assertSee('Animação 3D')
            ->assertSee('Animação 2D');
    }
}
