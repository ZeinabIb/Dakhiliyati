<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Card;
use App\Models\User;

class CardController extends AdminController
{
    /**
     * Display a listing of all cards.
     */
    public function index()
    {
        $cards = Card::with('user')->latest()->paginate(15);
        return view('admin.cards.index', compact('cards'));
    }

    /**
     * Show the form for creating a new card.
     */
    public function create()
    {
        $users = User::whereHas('roles', function ($query) {
            $query->where('slug', 'citizen');
        })->get();
        
        return view('admin.cards.create', compact('users'));
    }

    /**
     * Store a newly created card in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'card_number' => 'nullable|string|unique:cards,card_number',
            'amount' => 'nullable|numeric|min:0',
            'date_of_request' => 'required|date',
            'end_date' => 'required|date|after:date_of_request',
        ]);

        // Check if user already has a card
        $existingCard = Card::where('user_id', $validated['user_id'])->first();
        if ($existingCard) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['user_id' => 'This user already has a card.']);
        }

        // Generate card number if not provided
        if (empty($validated['card_number'])) {
            $validated['card_number'] = Card::generateCardNumber();
        }

        // Set default amount if not provided
        if (!isset($validated['amount'])) {
            $validated['amount'] = 0.00;
        }

        $card = Card::create($validated);

        return redirect()->route('admin.cards.index')
            ->with('success', 'Card created successfully.');
    }

    /**
     * Display the specified card.
     */
    public function show(Card $card)
    {
        $card->load('user');
        return view('admin.cards.show', compact('card'));
    }

    /**
     * Show the form for editing the specified card.
     */
    public function edit(Card $card)
    {
        $card->load('user');
        return view('admin.cards.edit', compact('card'));
    }

    /**
     * Update the specified card in storage.
     */
    public function update(Request $request, Card $card)
    {
        $validated = $request->validate([
            'card_number' => 'required|string|unique:cards,card_number,' . $card->id,
            'amount' => 'required|numeric|min:0',
            'date_of_request' => 'required|date',
            'end_date' => 'required|date|after:date_of_request',
        ]);

        $card->update($validated);

        return redirect()->route('admin.cards.index')
            ->with('success', 'Card updated successfully.');
    }

    /**
     * Remove the specified card from storage.
     */
    public function destroy(Card $card)
    {
        $card->delete();

        return redirect()->route('admin.cards.index')
            ->with('success', 'Card deleted successfully.');
    }

    /**
     * Add amount to card balance.
     */
    public function addBalance(Request $request, Card $card)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:100000',
        ]);

        $oldBalance = $card->amount;
        $card->add($validated['amount']);
        $newBalance = $card->amount;

        \Log::info('Admin added money to card', [
            'card_id' => $card->id,
            'user_id' => $card->user_id,
            'amount_added' => $validated['amount'],
            'old_balance' => $oldBalance,
            'new_balance' => $newBalance,
            'admin_id' => auth()->id(),
        ]);

        return redirect()->back()
            ->with('success', 'Balance added successfully. New balance: $' . number_format($newBalance, 2));
    }

    /**
     * Get card by user ID.
     */
    public function getByUser(User $user)
    {
        $card = Card::where('user_id', $user->id)->first();
        
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'No card found for this user.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'card' => $card->load('user'),
        ]);
    }
}
