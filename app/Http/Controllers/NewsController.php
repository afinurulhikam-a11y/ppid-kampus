<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::published()->with('user');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        $news = $query->latest('published_at')->paginate(12);

        return view('publikasi.berita', [
            'news' => $news,
            'title' => 'Berita PPID'
        ]);
    }

    public function show($locale, $id)
    {
        $news = News::published()->findOrFail($id);
        
        // Get related news (same category or latest 3)
        $relatedNews = News::published()
            ->where('id', '!=', $id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('publikasi.berita-detail', [
            'news' => $news,
            'relatedNews' => $relatedNews,
            'title' => $news->title
        ]);
    }
}
