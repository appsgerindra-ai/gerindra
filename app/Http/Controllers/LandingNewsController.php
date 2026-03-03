<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = \App\Models\LandingNews::latest('published_at');

        if (request('search')) {
            $query->where('title', 'like', '%' . request('search') . '%');
        }

        if (request('status') !== null && request('status') !== '') {
            $query->where('is_active', request('status'));
        }

        $news = $query->paginate(10)->appends(request()->query());
        $activeCount = \App\Models\LandingNews::where('is_active', true)->count();
        $thisMonthCount = \App\Models\LandingNews::whereMonth('published_at', now()->month)
            ->whereYear('published_at', now()->year)
            ->count();

        return view('landing.news.index', compact('news', 'activeCount', 'thisMonthCount'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('landing.news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|max:2048',
            'content' => 'required',
        ]);

        $data = $request->except('image');
        $data['slug'] = \Illuminate\Support\Str::slug($request->title) . '-' . uniqid();
        $data['published_at'] = now();
        $data['author'] = auth()->user()->name;

        if ($request->hasFile('image')) {
             $path = $request->file('image')->store('landing/news', 'public');
             $data['image_path'] = '/storage/' . $path;
        }

        \App\Models\LandingNews::create($data);
        return redirect()->route('landing-news.index')->with('success', 'Berita berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(\App\Models\LandingNews $landing_news)
    {
        return view('landing.news.show', compact('landing_news'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\LandingNews $landing_news)
    {
        return view('landing.news.edit', compact('landing_news'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\Illuminate\Http\Request $request, \App\Models\LandingNews $landing_news)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|max:2048',
            'content' => 'required',
        ]);

        $data = $request->except(['image', '_token', '_method']);
        $data['slug'] = \Illuminate\Support\Str::slug($request->title);

        if ($request->hasFile('image')) {
             $path = $request->file('image')->store('landing/news', 'public');
             $data['image_path'] = '/storage/' . $path;
        }

        $landing_news->update($data);
        return redirect()->route('landing-news.index')->with('success', 'Berita berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\LandingNews $landing_news)
    {
        $landing_news->delete();
        return redirect()->route('landing-news.index')->with('success', 'Berita berhasil dihapus');
    }
}
