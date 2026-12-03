<?php

namespace App\Support;

use App\Models\Category;
use Illuminate\Support\Str;

class CategoryVisuals
{
    /**
     * Representative product photographs and thematic fallbacks for category links.
     *
     * @return array{url:string,source:string,label:string}
     */
    public function for(Category $category): array
    {
        $visual = config('visuals.category_images')[$category->slug] ?? null;

        if ($visual) {
            return [
                'url' => asset("images/categories/{$category->slug}.webp"),
                ...$visual,
            ];
        }

        $name = Str::lower(Str::ascii($category->name.' '.$category->slug));
        foreach (config('visuals.category_rules') as $rule) {
            foreach ($rule['matches'] as $word) {
                if (str_contains($name, $word)) {
                    return $rule['visual'];
                }
            }
        }

        return config('visuals.default_category');
    }
}
