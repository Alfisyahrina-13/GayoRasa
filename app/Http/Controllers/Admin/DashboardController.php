<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $res = config('gayorasa.resources');
        $stats = [];
        $recent = collect();

        foreach ($res as $key => $c) {
            $model = $c['model'];
            $stats[$key] = ['label' => $c['label'], 'count' => $model::count()];

            foreach ($model::latest()->take(3)->get() as $item) {
                $recent->push([
                    'type' => $c['label'],
                    'title' => $item->{$c['title']},
                    'at' => $item->created_at,
                    'url' => route('admin.resource.edit', [$key, $item->id]),
                ]);
            }
        }

        $recent = $recent->sortByDesc('at')->take(8);

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
