<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        $res = config('gayorasa.resources');
        $featured = [];
        $counts = [];
        $limits = ['destinations' => 6];

        foreach (['culinary', 'cultures', 'destinations', 'crafts'] as $key) {
            $model = $res[$key]['model'];
            $take = $limits[$key] ?? 4;
            $items = $model::with('category')->featured()->latest()->take($take)->get();
            $featured[$key] = $items->isNotEmpty() ? $items : $model::with('category')->latest()->take($take)->get();
            $counts[$key] = $model::count();
        }

        $marquee = collect($featured)->flatMap(fn ($c) => $c->pluck('name'))->unique()->values();
        $articles = Article::with('category')->orderByDesc('published_at')->take(3)->get();
        $events = Event::whereDate('start_date', '>=', today())->orderBy('start_date')->take(4)->get();
        if ($events->isEmpty()) {
            $events = Event::orderByDesc('start_date')->take(4)->get();
        }

        return view('home', compact('featured', 'counts', 'marquee', 'articles', 'events', 'res'));
    }
}
