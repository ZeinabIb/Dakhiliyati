<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Models\Card;
use Illuminate\Support\Facades\Auth;

class DigitalCardController extends FrontendController
{
    /**
     * Show digital card request page.
     */
    public function request()
    {
        $user = Auth::user();
        $card = $user->card;
        
        // If user has a card, show management options instead of request form
        if ($card) {
            return view('frontend.digital-card.request', compact('user', 'card'));
        }
        
        return view('frontend.digital-card.request', compact('user'));
    }

    /**
     * Store digital card request.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Check if user already has a card
        $existingCard = $user->card;
        if ($existingCard) {
            return redirect()->route('frontend.digital-card.show')
                ->with('info', 'You already have a digital card.');
        }

        $validated = $request->validate([
            'pickup_option' => 'required|in:appointment,anytime',
            'appointment_date' => 'required_if:pickup_option,appointment|nullable|date|after:today',
            'appointment_time' => 'required_if:pickup_option,appointment|nullable|string',
        ]);

        // Generate card number (16 digits formatted)
        $cardNumber = Card::generateCardNumber();
        
        // Generate CVV (3 digits)
        $cvv = Card::generateCVV();

        // Set default dates (card valid for 1 year from request)
        $dateOfRequest = now();
        $endDate = now()->addYear();

        // Create card immediately (card is given directly)
        $card = Card::create([
            'user_id' => $user->id,
            'card_number' => $cardNumber,
            'amount' => 0.00, // Initial balance is 0
            'date_of_request' => $dateOfRequest,
            'end_date' => $endDate,
            'cvv' => $cvv,
        ]);

        // Redirect to show card details immediately
        if ($validated['pickup_option'] === 'appointment' && isset($validated['appointment_date'])) {
            $appointmentDate = date('M d, Y', strtotime($validated['appointment_date']));
            $appointmentTime = $validated['appointment_time'] ?? 'TBD';
            return redirect()->route('frontend.digital-card.show')
                ->with('success', "Your digital card has been created! Your appointment is scheduled for {$appointmentDate} at {$appointmentTime}. You can pick up your physical card at that time.");
        } else {
            return redirect()->route('frontend.digital-card.show')
                ->with('success', 'Your digital card has been created! You can pick up your physical card anytime during business hours (wait in line).');
        }
    }

    /**
     * Display user's card information.
     */
    public function show()
    {
        $user = Auth::user();
        $card = $user->card;

        if (!$card) {
            return redirect()->route('frontend.digital-card.request')
                ->with('info', 'You do not have a card yet. Please request one.');
        }

        return view('frontend.digital-card.show', compact('card'));
    }

    /**
     * Freeze the card.
     */
    public function freeze()
    {
        $user = Auth::user();
        $card = $user->card;

        if (!$card) {
            return back()->withErrors(['error' => 'You do not have a card.']);
        }

        if ($card->isFrozen()) {
            return back()->with('info', 'Card is already frozen.');
        }

        if ($card->freeze()) {
            return back()->with('success', 'Card has been frozen successfully.');
        }

        return back()->withErrors(['error' => 'Failed to freeze card.']);
    }

    /**
     * Unfreeze the card.
     */
    public function unfreeze()
    {
        $user = Auth::user();
        $card = $user->card;

        if (!$card) {
            return back()->withErrors(['error' => 'You do not have a card.']);
        }

        if ($card->isActive()) {
            return back()->with('info', 'Card is already active.');
        }

        if ($card->unfreeze()) {
            return back()->with('success', 'Card has been unfrozen successfully.');
        }

        return back()->withErrors(['error' => 'Failed to unfreeze card.']);
    }
}

