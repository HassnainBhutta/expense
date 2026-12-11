<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalCategories = $user->categories()->count();
        $incomeCategories = $user->categories()->where('type', 'income')->count();
        $expenseCategories = $user->categories()->where('type', 'expense')->count();
        $recentCategories = $user->categories()->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalCategories',
            'incomeCategories',
            'expenseCategories',
            'recentCategories'
        ));
    }
}
