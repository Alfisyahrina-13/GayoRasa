<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    protected function resolve(string $section): array
    {
        foreach (config('gayorasa.resources') as $key => $c) {
            if (($c['path'] ?? null) === $section) {
                return $c + ['key' => $key];
            }
        }
        abort(404);
    }

    public function index(Request $request, string $section)
    {
        $c = $this->resolve($section);
        $model = $c['model'];
        [$col, $dir] = $c['order'] ?? ['created_at', 'desc'];

        $items = $model::query()
            ->with($c['with'] ?? [])
            ->search($request->query('q'))
            ->when($request->filled('category') && ! empty($c['category']),
                fn ($q) => $q->where('category_id', $request->query('category')))
            ->orderBy($col, $dir)
            ->paginate(9)
            ->withQueryString();

        $categories = ! empty($c['category'])
            ? Category::where('type', $c['category'])->orderBy('name')->get()
            : collect();

        return view('public.index', compact('c', 'items', 'categories'));
    }

    public function show(string $section, string $slug)
    {
        $c = $this->resolve($section);
        $model = $c['model'];

        $item = $model::with($c['with'] ?? [])->where('slug', $slug)->firstOrFail();

        $related = $model::where('id', '!=', $item->id)
            ->when(! empty($c['category']), fn ($q) => $q->where('category_id', $item->category_id))
            ->latest()->take(3)->get();

        return view('public.show', compact('c', 'item', 'related'));
    }
}
