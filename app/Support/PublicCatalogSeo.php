<?php
namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

final class PublicCatalogSeo
{
    private static function products(): Builder
    {
        return Product::published()
            ->where('price_on_request', true)->whereNull('price_gnf')
            ->whereNotNull('published_at')->whereNotNull('technical_verified_at')
            ->whereNotNull('commercial_verified_at')->whereNotNull('media_rights_verified_at')
            ->whereNotNull('seo_title')->whereNotNull('seo_description')
            ->whereHas('images');
    }

    public static function active(): bool
    {
        return config('seo.quote_catalog_indexing') === true && !CatalogPreview::enabled()
            && config('app.env') === 'production' && self::products()->exists();
    }

    public static function isIndexable(Request $request): bool
    {
        if (config('seo.quote_catalog_indexing') !== true || config('app.env') !== 'production'
            || !$request->isSecure() || $request->getHost() !== 'vigilus-guinee.com'
            || $request->getQueryString() !== null) {
            return false;
        }
        $name = $request->route()?->getName();
        if ($name === 'product.show') {
            $slug = $request->route('slug');
            return is_string($slug) && $request->getRequestUri() === route($name, ['slug'=>$slug], false)
                && self::products()->where('slug',$slug)->exists();
        }
        if ($name === 'category.show') {
            $category = $request->route('category');
            return $category instanceof Category && $category->is_active
                && $request->getRequestUri() === route($name, ['category'=>$category], false)
                && self::products()->where('category_id',$category->id)->exists();
        }
        return $name === 'catalog' && $request->getRequestUri() === route($name, [], false) && self::active();
    }

    public static function paths(): array
    {
        if (!self::active()) return [];
        $products = self::products()->with('category:id,slug')->orderBy('slug')->get(['id','slug','category_id']);
        $paths = [route('catalog', [], false)];
        foreach ($products->pluck('category')->filter()->unique('id')->sortBy('slug') as $category) {
            $paths[] = route('category.show', ['category'=>$category], false);
        }
        foreach ($products as $product) {
            $paths[] = route('product.show', ['slug'=>$product->slug], false);
        }
        return $paths;
    }
}
