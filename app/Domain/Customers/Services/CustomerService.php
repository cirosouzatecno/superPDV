<?php

namespace App\Domain\Customers\Services;

use App\Models\Customer;

class CustomerService
{
    public function upsert(array $payload): Customer
    {
        return Customer::updateOrCreate(
            ['document' => $payload['document'] ?? null],
            $payload
        );
    }
}
