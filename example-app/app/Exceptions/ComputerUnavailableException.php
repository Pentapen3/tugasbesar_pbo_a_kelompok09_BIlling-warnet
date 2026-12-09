<?php

namespace App\Exceptions;

use RuntimeException;

class ComputerUnavailableException extends RuntimeException
{
    public function __construct(
        public readonly int $computerId,
        public readonly string $computerCode,
        string $message = ''
    ) {
        $finalMessage = $message !== ''
            ? $message
            : "Komputer {$this->computerCode} (ID: {$this->computerId}) sedang tidak tersedia.";

        parent::__construct($finalMessage);
    }

    public function contextData(): array
    {
        return [
            'computer_id' => $this->computerId,
            'computer_code' => $this->computerCode,
        ];
    }
}