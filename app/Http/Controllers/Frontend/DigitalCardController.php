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
        
        return view('frontend.digital-card.request', compact('card'));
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
            return redirect()->route('frontend.digital-card.request')
                ->with('error', 'You already have a card.');
        }

        $validated = $request->validate([
            'date_of_request' => 'required|date',
            'end_date' => 'required|date|after:date_of_request',
        ]);

        // Generate card number
        $cardNumber = Card::generateCardNumber();

        // Create card with default amount of 0
        $card = Card::create([
            'user_id' => $user->id,
            'card_number' => $cardNumber,
            'amount' => 0.00,
            'date_of_request' => $validated['date_of_request'],
            'end_date' => $validated['end_date'],
        ]);

        return redirect()->route('frontend.digital-card.request')
            ->with('success', 'Card request submitted successfully. Your card number is: ' . $cardNumber);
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
}

