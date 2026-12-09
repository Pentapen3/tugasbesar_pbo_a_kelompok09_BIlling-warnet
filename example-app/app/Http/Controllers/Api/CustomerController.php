<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Services\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customerRepository,
        private readonly CustomerService $customerService,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->customerRepository->all(),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json([
            'data' => $this->customerRepository->findWithReservations($id),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_member' => ['nullable', 'boolean'],
            'balance' => ['required', 'integer', 'min:0'],
        ]);

        $customer = $this->customerRepository->create([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'is_member' => $validated['is_member'] ?? false,
            'balance' => $validated['balance'],
        ]);

        return response()->json([
            'message' => 'Customer berhasil dibuat.',
            'data' => $customer,
        ], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->customerService->deleteCustomer($id);

        return response()->json([
            'message' => 'Customer berhasil dihapus dan komputer siap digunakan kembali.',
        ]);
    }
}