<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ComputerUnavailableException;
use App\Exceptions\InsufficientBalanceException;
use App\Exceptions\InvalidReservationTimeException;
use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ReservationRepositoryInterface;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private readonly ReservationRepositoryInterface $reservationRepository,
        private readonly ReservationService $reservationService,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->reservationRepository->allWithRelations(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'computer_id' => ['required', 'integer', 'exists:computers,id'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'pricing_type' => ['nullable', 'string', 'in:HOURLY,PACKAGE,MEMBER'],
        ]);

        try {
            $reservation = $this->reservationService->createReservation($validated);

            return response()->json([
                'message' => 'Reservasi berhasil dibuat.',
                'data' => $reservation,
            ], 201);
        } catch (InvalidReservationTimeException|ComputerUnavailableException|InsufficientBalanceException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'error_code' => class_basename($e),
                'meta' => $e->contextData(),
            ], 422);
        }
    }
}