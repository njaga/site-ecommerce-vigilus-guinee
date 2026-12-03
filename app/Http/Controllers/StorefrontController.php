<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\CatalogPreview;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController
{
    public function home(): View
    {
        $priority = array_flip(['cameras-ip', 'enregistreurs-nvr', 'controle-dacces', 'alarmes']);
        $categories = Category::storefront()->orderBy('sort_order')->get()
            ->sortBy(fn (Category $category) => $priority[$category->slug] ?? count($priority));

        $limit = 4;
        $confirmedSales = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', Order::CONFIRMED)
            ->whereNotNull('order_items.product_id')
            ->selectRaw('order_items.product_id, SUM(order_items.quantity) AS units_sold')
            ->groupBy('order_items.product_id');

        $bestSellers = Product::published()->with(['category', 'images'])
            ->joinSub($confirmedSales, 'sales', 'sales.product_id', '=', 'products.id')
            ->select('products.*')
            ->orderByDesc('sales.units_sold')->orderBy('products.id')->limit($limit)->get();

        $featured = Product::published()->with(['category', 'images'])
            ->where('is_featured', true)->whereKeyNot($bestSellers->modelKeys())
            ->latest()->orderByDesc('id')->limit($limit)->get();

        if ($featured->count() < $limit) {
            $shown = [...$bestSellers->modelKeys(), ...$featured->modelKeys()];
            $categories->load([
                'products' => fn (HasMany $products) => $products->published()
                    ->whereKeyNot($shown)
                    ->with(['category', 'images'])
                    ->latest()->orderByDesc('id')->limit($limit - $featured->count()),
            ]);

            $candidates = $categories->flatMap->products;
            $newCategories = $candidates->unique('category_id')
                ->reject(fn (Product $product) => $featured->contains('category_id', $product->category_id));

            $featured = $featured->concat($newCategories)->concat($candidates)->unique('id')->take($limit);
        }

        $aisleDefinitions = config('storefront.aisles');
        $preferredSkus = array_merge(...array_column($aisleDefinitions, 'skus'));
        $parameters = implode(', ', array_fill(0, count($preferredSkus), '?'));
        $shown = [...$bestSellers->modelKeys(), ...$featured->modelKeys()];
        $aisleCategories = $categories->whereIn('slug', array_keys($aisleDefinitions))
            ->load([
                'products' => fn (HasMany $products) => $products->published()->whereKeyNot($shown)
                    ->with(['category', 'images'])
                    ->orderByRaw("CASE WHEN products.sku IN ({$parameters}) THEN 0 ELSE 1 END", $preferredSkus)
                    ->latest()->orderByDesc('id')->limit(3),
            ])->keyBy('slug');

        $aisles = collect($aisleDefinitions)->map(function (array $aisle, string $slug) use ($aisleCategories) {
            $category = $aisleCategories->get($slug);

            return $category && $category->products->isNotEmpty() ? [...$aisle, 'category' => $category] : null;
        })->filter();

        return view('store.home', [
            'categories' => $categories->take($limit),
            'bestSellers' => $bestSellers,
            'featured' => $featured,
            'aisles' => $aisles,
        ]);
    }

    public function catalog(Request $request, ?Category $category = null): View
    {
        abort_if($category && ! $category->is_active && ! CatalogPreview::enabled(), 404);

        $query = Product::published()->with(['category', 'images']);
        if ($category) {
            $query->where('category_id', $category->id);
        } elseif ($request->filled('categorie')) {
            $slug = substr((string) $request->query('categorie'), 0, 100);
            $selected = Category::storefront()->where('slug', $slug)->firstOrFail();
            $query->where('category_id', $selected->id);
        }

        $search = trim(substr((string) $request->query('q', ''), 0, 100));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('sku', 'like', '%'.$search.'%')
                    ->orWhere('short_description', 'like', '%'.$search.'%');
            });
        }

        if ($request->boolean('en_stock')) {
            $query->where('stock_qty', '>', 0);
        }

        switch ($request->query('tri')) {
            case 'prix-croissant':
                $query->orderByRaw('price_gnf IS NULL')->orderBy('price_gnf');
                break;
            case 'prix-decroissant':
                $query->orderByRaw('price_gnf IS NULL')->orderByDesc('price_gnf');
                break;
            case 'nom':
                $query->orderBy('name');
                break;
            default:
                $query->latest();
        }

        return view('store.catalog', [
            'category' => $category,
            'categories' => Category::storefront()->orderBy('sort_order')->get(),
            'products' => $query->paginate(CatalogPreview::enabled() ? 24 : 12)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function product(string $slug): View
    {
        $product = Product::published()->with(['category', 'images'])->where('slug', $slug)->firstOrFail();

        return view('store.product', [
            'product' => $product,
            'related' => Product::published()->with(['category', 'images'])
                ->where('category_id', $product->category_id)->whereKeyNot($product->id)
                ->limit(4)->get(),
        ]);
    }
}
