<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    /**
     * Display a listing of donations.
     */
    public function index(): View
    {
        $donations = Donation::with('member')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalAmount = Donation::sum('amount');
        $totalDonations = Donation::count();

        return view('donations.index', compact('donations', 'totalAmount', 'totalDonations'));
    }

    /**
     * Show the form for creating a new donation.
     */
    public function create(): View
    {
        $members = Member::orderBy('name')->get();
        return view('donations.create', compact('members'));
    }

    /**
     * Store a newly created donation in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,member_id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
        ]);

        Donation::create($validated);

        return redirect()->route('donations.index')
            ->with('success', 'Donation recorded successfully.');
    }

    /**
     * Show the form for editing the specified donation.
     */
    public function edit(Donation $donation): View
    {
        $members = Member::orderBy('name')->get();
        return view('donations.edit', compact('donation', 'members'));
    }

    /**
     * Update the specified donation in storage.
     */
    public function update(Request $request, Donation $donation): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,member_id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
        ]);

        $donation->update($validated);

        return redirect()->route('donations.index')
            ->with('success', 'Donation updated successfully.');
    }

    /**
     * Remove the specified donation from storage.
     */
    public function destroy(Donation $donation): RedirectResponse
    {
        $donation->delete();

        return redirect()->route('donations.index')
            ->with('success', 'Donation deleted successfully.');
    }
}
