<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $popularMenus = Menu::with('category')
            ->where('is_available', true)
            ->latest()
            ->take(8)
            ->get();

        return view('pages.home', compact('categories', 'popularMenus'));
    }

    public function menu()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $menus = Menu::with('category')
            ->where('is_available', true)
            ->orderByDesc('id')
            ->get();

        return view('pages.menu', compact('categories', 'menus'));
    }

    public function promo()
    {
        return view('pages.promo');
    }

    public function dashboard()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.home');
    }

    public function userHome()
    {
        return view('user.dashboard');
    }
}