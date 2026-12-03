<?php

namespace Tests\Support;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

class Make
{
    public static function user(string $role = User::ROLE_CUSTOMER): User
    {
        return User::create([
            'name' => ucfirst($role) . ' ' . uniqid(),
            'email' => uniqid($role . '_') . '@example.test',
            'password' => 'password',
            'role' => $role,
        ]);
    }

    public static function ticket(float $price = 35000): Product
    {
        return Product::create([
            'name' => 'Tiket Uji ' . uniqid(),
            'type' => Product::TYPE_TICKET,
            'price' => $price,
            'is_active' => true,
        ]);
    }

    public static function package(float $price = 55000, int $min = 40): Product
    {
        return Product::create([
            'name' => 'Paket Uji ' . uniqid(),
            'type' => Product::TYPE_SCHOOL_PACKAGE,
            'price' => $price,
            'min_participants' => $min,
            'is_active' => true,
        ]);
    }

    public static function order(User $user, Product $product, int $qty = 2, string $status = Order::STATUS_PENDING_PAYMENT): Order
    {
        $order = Order::create([
            'order_code' => Order::generateCode(),
            'user_id' => $user->id,
            'order_type' => Order::TYPE_GENERAL,
            'visit_date' => now()->addDay()->toDateString(),
            'total_amount' => $product->price * $qty,
            'status' => $status,
            'expires_at' => now()->addDay(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $qty,
            'unit_price' => $product->price,
            'subtotal' => $product->price * $qty,
        ]);

        return $order;
    }
}
