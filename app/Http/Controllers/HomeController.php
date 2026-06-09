<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        $articles = Article::orderBy('created_at', 'desc')->limit(3)->get();
        $events = Event::orderBy('date', 'desc')->limit(3)->get();
        return view('home', compact('articles', 'events'));
    }
}

