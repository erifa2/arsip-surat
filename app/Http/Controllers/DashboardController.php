<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Redirect user role to letters page
        if ($user->role === 'user') {
            return redirect()->route('user.letters.index');
        }
        
        // Dashboard data for admin and staff only
        $totalLetters = Letter::count();
        $incomingLetters = Letter::incoming()->count();
        $outgoingLetters = Letter::outgoing()->count();
        $totalCategories = Category::count();
        $totalUsers = User::count();
        
        // Data untuk chart
        $monthlyData = Letter::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();
            
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $monthlyData[$i] ?? 0;
        }
        
        $recentLetters = Letter::with(['category', 'creator'])
            ->latest()
            ->take(5)
            ->get();
            
        return view('dashboard', compact(
            'totalLetters', 'incomingLetters', 'outgoingLetters',
            'totalCategories', 'totalUsers', 'chartData', 'recentLetters'
        ));
    }
}