<?php

namespace App\Http\Controllers\Api\V1\Customers;

use App\Domain\Customers\Services\CustomerService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(private readonly CustomerService $customers)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'document' => ['required', 'string'],
            'name' => ['required', 'string'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string'],
            'birthdate' => ['nullable', 'date'],
        ]);

        $customer = $this->customers->upsert($data);

        return response()->json(['data' => $customer], 201);
    }
}
