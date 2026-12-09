<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientBalanceException extends RuntimeException
{
    public function __construct(
        public readonly int $customerId,
        public readonly int $requiredAmount,
        public readonly int $currentBalance,
        string $message = ''
    ) {
        $shortage = max(0, $this->requiredAmount - $this->currentBalance);
        $finalMessage = $message !== ''
            ? $message
            : "Saldo pelanggan (ID: {$this->customerId}) kurang Rp{$shortage} (dibutuhkan Rp{$this->requiredAmount}, saldo Rp{$this->currentBalance}).";

        parent::__construct($finalMessage);
    }

    public function contextData(): array
    {
        return [
            'customer_id' => $this->customerId,
            'required_amount' => $this->requiredAmount,
            'current_balance' => $this->currentBalance,
            'shortage' => max(0, $this->requiredAmount - $this->currentBalance),
        ];
    }
}