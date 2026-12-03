<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\LaunchPreflight;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontDesignTest extends TestCase
{
    use RefreshDatabase;

    private function product(bool $quoteOnly = false): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'cameras-test'],
            ['name' => 'Caméras de test', 'is_active' => true, 'sort_order' => 1],
        );

        return Product::create([
            'category_id' => $category->id,
            'brand' => 'Dahua',
            'name' => 'Caméra Dahua fictive pour recette visuelle',
            'sku' => 'SKU-DESIGN-EXAMPLE-2026',
            'slug' => 'dahua-fictive-design',
            'short_description' => 'Une description de test, sans prétention commerciale.',
            'description' => 'Un descriptif fictif destiné uniquement aux tests de la nouvelle fiche.',
            'specifications' => ['Résolution fictive' => '4 MP', 'Réseau' => 'IP'],
            'price_gnf' => 275000,
            'price_on_request' => $quoteOnly,
            'stock_qty' => 5,
            'is_active' => true,
            'is_featured' => true,
        ]);
    }

    public function test_new_header_has_real_brand_asset_reference_and_mobile_navigation(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Vigilus Groupe SA — logo officiel')
            ->assertSee('class="mobile-menu md:hidden"', false)
            ->assertSee('aria-label="Menu mobile"', false)
            ->assertSee('Rechercher un produit Dahua')
            ->assertSee('Journal & conseils', false)
            ->assertSee('<h1>Équipements Dahua', false)
            ->assertSee('Réseau Vigilus')
            ->assertSee('Un projet à équiper ?');
    }

    public function test_featured_product_uses_its_real_associated_photo_not_fake_product_data(): void
    {
        $product = $this->product();
        $product->images()->create([
            'path' => 'products/photo-reference-fictive.jpg',
            'alt' => 'Photo de démonstration du produit',
            'sort_order' => 0,
        ]);

        $this->get(route('home'))->assertOk()
            ->assertSee('storage/products/photo-reference-fictive.jpg')
            ->assertSee('Photo de démonstration du produit')
            ->assertSee('Notre sélection');
    }

    public function test_home_prioritizes_featured_and_varies_the_published_products_in_the_selection(): void
    {
        config(['catalog.preview_enabled' => false]);

        $featured = $this->product();
        $otherCategory = Category::create(['name' => 'Réseaux', 'slug' => 'reseaux', 'is_active' => true]);
        $other = $featured->replicate()->fill([
            'category_id' => $otherCategory->id, 'sku' => 'HOME-RESEAU', 'slug' => 'home-reseau', 'is_featured' => false,
        ]);
        $other->save();
        $sameCategory = $featured->replicate()->fill([
            'sku' => 'HOME-CAMERA', 'slug' => 'home-camera', 'is_featured' => false,
        ]);
        $sameCategory->save();
        $draft = $featured->replicate()->fill([
            'sku' => 'HOME-DRAFT', 'slug' => 'home-draft', 'is_active' => false,
        ]);
        $draft->save();

        $this->get(route('home'))->assertOk()
            ->assertSeeInOrder(['Notre sélection', $featured->sku, $other->sku, $sameCategory->sku, 'Équipements par catégorie', 'Solutions par secteur'])
            ->assertDontSee($draft->sku);
    }

    public function test_home_best_sellers_use_only_confirmed_quantities(): void
    {
        config(['catalog.preview_enabled' => false]);

        $first = $this->product();
        $second = $first->replicate()->fill(['sku' => 'POPULAR-TWO', 'slug' => 'popular-two']);
        $second->save();
        $this->get(route('home'))->assertOk()->assertDontSee('Nos meilleures ventes');

        foreach ([Order::CONFIRMED => [7, 2], Order::CANCELLED => [1, 30]] as $status => $quantities) {
            $order = Order::create([
                'reference' => 'TEST-'.$status, 'customer_name' => 'Client de test',
                'customer_phone' => '+224600000000', 'city' => 'Conakry',
                'address' => 'Adresse de test', 'subtotal_gnf' => 0, 'status' => $status,
            ]);
            foreach ([$first, $second] as $index => $product) {
                $order->items()->create([
                    'product_id' => $product->id, 'sku_snapshot' => $product->sku,
                    'name_snapshot' => $product->name, 'unit_price_gnf' => 0,
                    'quantity' => $quantities[$index], 'subtotal_gnf' => 0,
                ]);
            }
        }

        $this->get(route('home'))->assertOk()->assertSeeInOrder(['Nos meilleures ventes', $first->sku, $second->sku]);
    }

    public function test_home_aisles_link_to_their_category_and_do_not_duplicate_selection_cards(): void
    {
        config(['catalog.preview_enabled' => false]);

        $featured = $this->product();
        $category = Category::create(['name' => 'Caméras IP', 'slug' => 'cameras-ip', 'is_active' => true]);

        foreach (range(1, 5) as $index) {
            $product = $featured->replicate()->fill([
                'sku' => 'AISLE-'.$index, 'slug' => 'aisle-'.$index, 'category_id' => $category->id,
                'is_featured' => false, 'price_on_request' => true,
            ]);
            $product->save();
        }

        $page = $this->get(route('home'))->assertOk()
            ->assertSee('Surveillez vos entrées et vos locaux')
            ->assertSee(route('category.show', $category))
            ->assertSee('Prix sur devis')
            ->assertDontSee('Connectez et alimentez vos équipements');

        $this->assertSame(1, substr_count($page->getContent(), 'id="card-reference-'.$featured->id.'"'));
        $this->assertSame(1, substr_count($page->getContent(), 'id="card-reference-'.$product->id.'"'));
    }

    public function test_empty_category_is_not_promoted_in_home_or_catalog_sidebar(): void
    {
        $empty = Category::create([
            'name' => 'Catégorie sans références',
            'slug' => 'categorie-vide-test',
            'is_active' => true,
        ]);

        $this->get(route('home'))->assertOk()
            ->assertDontSee($empty->name);
        $this->get(route('catalog'))->assertOk()
            ->assertDontSee($empty->name);

        $product = $this->product();
        $this->get(route('home'))->assertOk()
            ->assertSee($product->category->name);
    }

    public function test_catalog_has_collapsible_filters_and_canonical_noindex_behavior(): void
    {
        $this->get(route('catalog'))->assertOk()
            ->assertSee('class="catalog-filters"', false)
            ->assertSee('Filtres et tri')
            ->assertSee('Aucune référence pour cette sélection');

        $this->get(route('catalog', ['q' => 'Modele non existant']))
            ->assertOk()->assertSee('noindex,follow');

        $product = $this->product();
        $this->get(route('catalog'))->assertOk()
            ->assertSee($product->sku)->assertSee('product-card');
    }

    public function test_gallery_has_keyboard_buttons_accessible_labels_and_main_photo(): void
    {
        $product = $this->product();
        $product->images()->create([
            'path' => 'products/dahua-photo-1.jpg',
            'alt' => 'Vue principale de la caméra fictive',
            'sort_order' => 0,
        ]);
        $product->images()->create([
            'path' => 'products/dahua-photo-2.jpg',
            'alt' => 'Vue arrière de la caméra fictive',
            'sort_order' => 1,
        ]);

        $this->get(route('product.show', $product->slug))->assertOk()
            ->assertSee('data-product-gallery', false)
            ->assertSee('id="gallery-main-image"', false)
            ->assertSee('data-gallery-thumb', false)
            ->assertSee('aria-pressed="true"', false)
            ->assertSee('aria-pressed="false"', false)
            ->assertSee('Vue arrière de la caméra fictive')
            ->assertSee('Caractéristiques')
            ->assertSee('Ajouter au panier');
    }

    public function test_quote_only_price_never_appears_as_offer_even_with_stale_price_value(): void
    {
        $product = $this->product(quoteOnly: true);
        $this->get(route('product.show', $product->slug))->assertOk()
            ->assertSee('Prix sur devis')
            ->assertDontSee('275 000')
            ->assertDontSee('Ajouter au panier')
            ->assertDontSee('https://schema.org/InStock');
        $this->get(route('catalog'))->assertOk()->assertDontSee('275 000');
    }

    public function test_cart_remove_action_is_visible_and_works_without_javascript(): void
    {
        $product = $this->product();
        $this->withSession(['cart' => [$product->id => 2]])
            ->get(route('cart.index'))->assertOk()
            ->assertSee('Retirer')
            ->assertSee('aria-label="Retirer', false);

        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('cart.update'), [
                'product_id' => $product->id, 'quantity' => 0,
            ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('cart', []);
    }

    public function test_admin_sidebar_shows_clear_active_sections_only_to_authorized_users(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect(route('login'));

        $admin = User::create([
            'name' => 'Design Reviewer',
            'email' => 'design@example.test',
            'password' => 'test-password-long-123',
            'is_admin' => true,
        ]);
        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk()
            ->assertSee('admin-rail')
            ->assertSee('admin-rail-nav')
            ->assertSee('Produits')
            ->assertSee('Redirections')
            ->assertSee('Déconnexion')
            ->assertSee('noindex,nofollow');
    }

    public function test_launch_preflight_requires_local_approved_brand_asset(): void
    {
        config()->set('site.brand_logo_url', 'https://raw.githubusercontent.com/example/official.png');
        config()->set('site.hero_illustration_url', 'https://raw.githubusercontent.com/example/illustration.jpg');

        $checks = collect(app(LaunchPreflight::class)->checks());
        $this->assertFalse($checks->firstWhere('key', 'brand-logo')['passed']);
        $this->assertFalse($checks->firstWhere('key', 'hero-media')['passed']);
    }
}
