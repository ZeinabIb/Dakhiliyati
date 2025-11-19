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
        'cvv',
        'status',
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
     * Generate a unique 16-digit card number (formatted as XXXX XXXX XXXX XXXX).
     */
    public static function generateCardNumber(): string
    {
        do {
            // Generate 16-digit card number
            $cardNumber = str_pad(rand(0, 9999999999999999), 16, '0', STR_PAD_LEFT);
            // Format as XXXX XXXX XXXX XXXX
            $formattedNumber = substr($cardNumber, 0, 4) . ' ' . substr($cardNumber, 4, 4) . ' ' . substr($cardNumber, 8, 4) . ' ' . substr($cardNumber, 12, 4);
        } while (self::where('card_number', $formattedNumber)->exists());

        return $formattedNumber;
    }

    /**
     * Generate a 3-digit CVV.
     */
    public static function generateCVV(): string
    {
        return str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Get card expiry month (from end_date).
     */
    public function getExpiryMonth(): string
    {
        return $this->end_date ? str_pad($this->end_date->format('m'), 2, '0', STR_PAD_LEFT) : '00';
    }

    /**
     * Get card expiry year (2-digit from end_date).
     */
    public function getExpiryYear(): string
    {
        return $this->end_date ? $this->end_date->format('y') : '00';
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

    /**
     * Check if the card is frozen.
     */
    public function isFrozen(): bool
    {
        return $this->status === 'frozen';
    }

    /**
     * Check if the card is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Freeze the card.
     */
    public function freeze(): bool
    {
        $this->status = 'frozen';
        return $this->save();
    }

    /**
     * Unfreeze the card.
     */
    public function unfreeze(): bool
    {
        $this->status = 'active';
        return $this->save();
    }

    /**
     * Cancel the card.
     */
    public function cancel(): bool
    {
        $this->status = 'cancelled';
        return $this->save();
    }
}
