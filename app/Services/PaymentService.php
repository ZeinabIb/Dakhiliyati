<?php

namespace App\Services;

use App\Models\Card;
use App\Models\User;
use Exception;

class PaymentService
{
    /**
     * Process payment for a document request using user's card.
     *
     * @param User $user
     * @param float $amount
     * @return array
     * @throws Exception
     */
    public function processDocumentPayment(User $user, float $amount): array
    {
        // Get user's card
        $card = $user->card;

        if (!$card) {
            return [
                'success' => false,
                'message' => 'User does not have a card. Please request a card first.',
            ];
        }

        // Check if card is frozen
        if ($card->isFrozen()) {
            return [
                'success' => false,
                'message' => 'Card is frozen. Please unfreeze your card to make payments.',
            ];
        }

        // Check if card is expired
        if ($card->isExpired()) {
            return [
                'success' => false,
                'message' => 'Card has expired. Please renew your card.',
            ];
        }

        // Check if card has sufficient balance
        if (!$card->hasSufficientBalance($amount)) {
            return [
                'success' => false,
                'message' => 'Insufficient balance. Current balance: ' . number_format($card->amount, 2),
            ];
        }

        // Deduct amount from card
        if ($card->deduct($amount)) {
            return [
                'success' => true,
                'message' => 'Payment processed successfully.',
                'card' => $card,
                'remaining_balance' => $card->amount,
            ];
        }

        return [
            'success' => false,
            'message' => 'Payment processing failed. Please try again.',
        ];
    }

    /**
     * Get the fee for a document type.
     * This can be customized based on document type.
     *
     * @param string $documentType
     * @return float
     */
    public function getDocumentFee(string $documentType): float
    {
        // Default fees - can be moved to database or config file
        $fees = [
            'birth_certificate' => 5.00,
            'marriage_certificate' => 10.00,
            'death_certificate' => 5.00,
            'id_copy' => 3.00,
            'residence_certificate' => 7.00,
            'criminal_record' => 15.00,
            'other' => 5.00,
        ];

        return $fees[$documentType] ?? 5.00;
    }

    /**
     * Check if user can pay for a document.
     *
     * @param User $user
     * @param float $amount
     * @return array
     */
    public function canPay(User $user, float $amount): array
    {
        $card = $user->card;

        if (!$card) {
            return [
                'can_pay' => false,
                'message' => 'User does not have a card.',
            ];
        }

        if ($card->isFrozen()) {
            return [
                'can_pay' => false,
                'message' => 'Card is frozen. Please unfreeze your card to make payments.',
            ];
        }

        if ($card->isExpired()) {
            return [
                'can_pay' => false,
                'message' => 'Card has expired.',
            ];
        }

        if (!$card->hasSufficientBalance($amount)) {
            return [
                'can_pay' => false,
                'message' => 'Insufficient balance.',
                'current_balance' => $card->amount,
                'required' => $amount,
            ];
        }

        return [
            'can_pay' => true,
            'message' => 'Payment can be processed.',
            'current_balance' => $card->amount,
        ];
    }
}

