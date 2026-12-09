<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ComputerRepositoryInterface;
use Illuminate\Http\JsonResponse;

class ComputerController extends Controller
{
    public function __construct(
        private readonly ComputerRepositoryInterface $computerRepository
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->computerRepository->all(),
        ]);
    }
}