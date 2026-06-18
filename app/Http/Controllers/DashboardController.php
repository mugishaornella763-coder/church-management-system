<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Event;
use App\Models\Member;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with aggregated reports.
     */
    public function index(): View
    {
        $totalMembers = Member::count();
        $totalDonations = Donation::sum('amount');
        $donationCount = Donation::count();
        $totalEvents = Event::count();

        $upcomingEvents = Event::where('date', '>=', today())
            ->orderBy('date')
            ->take(5)
            ->get();

        $recentDonations = Donation::with('member')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentMembers = Member::withCount('donations')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $topDonors = Member::has('donations')
            ->withSum('donations', 'amount')
            ->orderBy('donations_sum_amount', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMembers',
            'totalDonations',
            'donationCount',
            'totalEvents',
            'upcomingEvents',
            'recentDonations',
            'recentMembers',
            'topDonors'
        ));
    }
}
