<?php

namespace App\Http\Controllers;

use App\Models\Bug;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with bug statistics, charts, and activity.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $baseQuery = Bug::visibleTo($user);

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'Open')->count(),
            'in_progress' => (clone $baseQuery)->where('status', 'In Progress')->count(),
            'resolved' => (clone $baseQuery)->where('status', 'Resolved')->count(),
            'critical' => (clone $baseQuery)->where('priority', 'Critical')->count(),
        ];

        $recentBugs = (clone $baseQuery)->latest()->take(5)->get();
        $activities = (clone $baseQuery)->latest('updated_at')->take(5)->get();
        $chartData = (clone $baseQuery)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard', compact('stats', 'recentBugs', 'activities', 'chartData'));
    }
}
