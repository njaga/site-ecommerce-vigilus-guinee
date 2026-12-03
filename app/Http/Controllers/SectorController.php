<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class SectorController
{
    public function index(): View
    {
        return view('store.sectors.index', ['sectors' => config('sectors')]);
    }

    public function show(string $sector): View
    {
        $sectors = config('sectors');
        $entry = $sectors[$sector] ?? null;
        abort_if($entry === null, 404);

        $availableCategories = Category::storefront()
            ->whereIn('slug', $entry['categories'])
            ->get()
            ->keyBy('slug');

        return view('store.sectors.show', [
            'slug' => $sector,
            'sector' => $entry,
            'categories' => collect($entry['categories'])->map(fn ($slug) => $availableCategories->get($slug))->filter(),
        ]);
    }
}
