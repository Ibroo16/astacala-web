<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $counts = Card::selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('dashboard', [
            'counts'     => $counts,
            'totalCards' => $counts->sum(),
            'myCards'    => $request->user()->cards()->count(),
            'totalUsers' => User::count(),
            'latest'     => Card::with('user')->latest()->take(6)->get(),
        ]);
    }
}
