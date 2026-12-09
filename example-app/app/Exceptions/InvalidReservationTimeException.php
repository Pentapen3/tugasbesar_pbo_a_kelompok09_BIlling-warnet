<?php

namespace App\Exceptions;

use InvalidArgumentException;

class InvalidReservationTimeException extends InvalidArgumentException
{
    public function __construct(
        public readonly string $startTime,
        public readonly string $endTime,
        string $message = ''
    ) {
        $finalMessage = $message !== ''
            ? $message
            : "Rentang waktu tidak valid: start_time ({$this->startTime}) harus lebih awal dari end_time ({$this->endTime}).";

        parent::__construct($finalMessage);
    }

    public function contextData(): array
    {
        return [
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
        ];
    }
}