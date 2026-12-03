<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\BlogPost;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiteController
{
    public function about(): View
    {
        $aboutCategories = Category::storefront()
            ->whereIn('slug', ['cameras-ip', 'controle-dacces', 'detection-incendie'])
            ->get()
            ->keyBy('slug');

        return view('store.about', compact('aboutCategories'));
    }

    public function robots(): Response
    {
        if (app()->environment('production') && request()->isSecure() && request()->getHost() === 'vigilus-guinee.com' && config('seo.institutional_routes')) {
            $rules = [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /connexion',
                'Disallow: /deconnexion',
                'Disallow: /commande',
                'Disallow: /suivi-commande',
                'Disallow: /recherche/suggestions',
                'Sitemap: https://vigilus-guinee.com/sitemap.xml',
            ];

            return response(implode(chr(10), $rules).chr(10), 200)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        if (! config('seo.default_indexable')) {
            return response("User-agent: *\nDisallow: /\n", 200)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        return response(implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /connexion',
            'Disallow: /deconnexion',
            'Disallow: /panier',
            'Disallow: /commande',
            'Disallow: /suivi-commande',
            'Disallow: /recherche/',
            'Disallow: /*?q=',
            'Disallow: /*?tri=',
            'Sitemap: '.route('sitemap'),
            '',
        ]))->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        if (app()->environment('production') && request()->isSecure() && request()->getHost() === 'vigilus-guinee.com' && ($routes = config('seo.institutional_routes'))) {
            $xml = '<?xml version="1.0" encoding="UTF-8"?>'.chr(10);
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.chr(10);
            foreach ($routes as $name => $path) {
                if (route($name, [], false) === $path) {
                    $url = 'https://vigilus-guinee.com'.$path;
                    $xml .= '  <url><loc>'.htmlspecialchars($url, ENT_XML1, 'UTF-8').'</loc></url>'.chr(10);
                }
            }

            foreach (\App\Support\PublicCatalogSeo::paths() as $path) {
                $xml .= '  <url><loc>'.htmlspecialchars('https://vigilus-guinee.com'.$path, ENT_XML1, 'UTF-8').'</loc></url>'.chr(10);
            }

            return response($xml.'</urlset>'.chr(10), 200)
                ->header('Content-Type', 'application/xml; charset=UTF-8');
        }

        if (! config('seo.default_indexable')) {
            return response(
                '<?xml version="1.0" encoding="UTF-8"?>'
                    .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>',
                200,
            )->header('Content-Type', 'application/xml; charset=UTF-8')
             ->header('X-Robots-Tag', 'noindex, nofollow');
        }

        $urls = [
            [route('home'), now()],
            [route('about'), now()],
            [route('contact'), now()],
            [route('training.index'), now()],
            [route('catalog'), now()],
            [route('sectors.index'), null],
            [route('solution.videosurveillance'), now()],
        ];

        foreach (array_keys(config('sectors')) as $sector) {
            $urls[] = [route('sectors.show', $sector), null];
        }

        foreach (Category::where('is_active', true)->whereHas('products', fn ($q) => $q->where('is_active', true))->get() as $category) {
            $urls[] = [route('category.show', $category), $category->updated_at];
        }

        foreach (BlogPost::published()->get() as $post) {
            $urls[] = [route('blog.show', $post->slug), $post->updated_at];
        }

        foreach (Product::published()->get() as $product) {
            $urls[] = [route('product.show', $product->slug), $product->updated_at];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as [$url, $updatedAt]) {
            $xml .= '<url><loc>'.htmlspecialchars($url, ENT_XML1, 'UTF-8').'</loc>';
            if ($updatedAt) {
                $xml .= '<lastmod>'.$updatedAt->toDateString().'</lastmod>';
            }
            $xml .= '</url>'."\n";
        }
        $xml .= '</urlset>';

        return response($xml)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
