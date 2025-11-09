<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
    protected $fillable = [
        'user_id',
        'card_number',
        'amount',
        'date_of_request',
        'end_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date_of_request' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the user that owns this card.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate a unique card number.
     */
    public static function generateCardNumber(): string
    {
        do {
            $cardNumber = 'CARD-' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (self::where('card_number', $cardNumber)->exists());

        return $cardNumber;
    }

    /**
     * Check if the card is expired.
     */
    public function isExpired(): bool
    {
        return $this->end_date < now();
    }

    /**
     * Check if the card has sufficient balance.
     */
    public function hasSufficientBalance(float $amount): bool
    {
        return $this->amount >= $amount;
    }

    /**
     * Deduct amount from card balance.
     */
    public function deduct(float $amount): bool
    {
        if ($this->hasSufficientBalance($amount)) {
            $this->amount -= $amount;
            return $this->save();
        }
        return false;
    }

    /**
     * Add amount to card balance.
     */
    public function add(float $amount): bool
    {
        $this->amount += $amount;
        return $this->save();
    }
}
