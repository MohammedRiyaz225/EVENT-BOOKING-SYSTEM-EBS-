<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function home()
    {
        $featuredEvents = Event::where('is_active', true)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date', 'asc')
            ->take(3)
            ->get();

        return view('home', compact('featuredEvents'));
    }

    public function index(Request $request)
    {
        $query = Event::where('is_active', true)->where('date', '>=', now()->toDateString());

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $events = $query->orderBy('date')->paginate(9);
        $categories = Event::distinct()->pluck('category');

        return view('events.index', compact('events', 'categories'));
    }

    public function show($id)
    {
        $event = Event::with(['reviews.user'])->findOrFail($id);
        return view('events.show', compact('event'));
    }
}
