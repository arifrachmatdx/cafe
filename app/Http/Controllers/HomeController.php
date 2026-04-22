<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function menu()
    {
        return view('pages.menu');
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