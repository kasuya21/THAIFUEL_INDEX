<?php

namespace App\Http\Controllers;

use App\Models\MarketNews;
use Illuminate\Http\Request;

class MarketNewsController extends Controller
{
    public function index()
    {
        $news = MarketNews::latest('published_at')->take(5)->get();
        return response()->json($news);
    }
}
