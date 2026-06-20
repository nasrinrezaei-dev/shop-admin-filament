<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id'  => Customer::factory(),
            'order_number' => Order::generateOrderNumber(),
            'status'       => 'pending',
            'total_amount' => fake()->randomFloat(2, 20, 1000),
            'notes'        => null,
        ];
    }
}
