<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalArticles = Article::count();

        return view('admin.dashboard', compact('totalUsers', 'totalArticles'));
    }
}
