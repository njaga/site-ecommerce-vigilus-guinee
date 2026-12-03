<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectorTest extends TestCase
{
    use RefreshDatabase;

    public function test_sectors_are_discoverable_and_each_has_a_project_cta(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee(asset('images/accueil/camera-de-surveillance.webp'))
            ->assertSee('Solutions par secteur')
            ->assertSee(route('sectors.index'));

        $index = $this->get(route('sectors.index'))->assertOk();
        foreach (config('sectors') as $slug => $sector) {
            $url = route('sectors.show', $slug);
            $index->assertSee($url);
            $this->get($url)->assertOk()
                ->assertSee($sector['name'])
                ->assertSee($sector['priorities'][0])
                ->assertSee(route('quote.create'));
            $this->assertFileExists(public_path($sector['image']));
        }

        $this->get('/secteurs/inconnu')->assertNotFound();
    }

    public function test_open_sitemap_includes_the_sector_index_and_detail_pages(): void
    {
        config(['seo.default_indexable' => true]);

        $this->get(route('sitemap'))->assertOk()
            ->assertSee(route('sectors.index'))
            ->assertSee(route('sectors.show', 'industrie-logistique'));
    }
}
