<?php

// Example usage of the e-commerce models
// This file demonstrates how to use the models we created

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

// Example 1: Creating a category
$category = Category::create([
    'name' => 'Gaming Keyboards',
    'description' => 'High-performance mechanical keyboards for gaming',
    'slug' => 'gaming-keyboards',
    'is_active' => true,
]);

// Example 2: Creating a product
$product = Product::create([
    'name' => 'Razer BlackWidow V3',
    'description' => 'Mechanical gaming keyboard with Razer Green switches',
    'price' => 129.99,
    'sku' => 'RBW-V3-001',
    'stock_quantity' => 50,
    'image' => 'razer-blackwidow-v3.jpg',
    'is_active' => true,
    'category_id' => $category->id,
]);

// Example 3: Creating a user (if not exists)
$user = User::firstOrCreate(
    ['email' => 'customer@example.com'],
    [
        'name' => 'John Doe',
        'password' => bcrypt('password123'),
    ]
);

// Example 4: Creating an order
$order = Order::create([
    'user_id' => $user->id,
    'order_number' => 'ORD-' . time(),
    'status' => 'pending',
    'total_amount' => 129.99,
    'shipping_address' => [
        'street' => '123 Main St',
        'city' => 'New York',
        'state' => 'NY',
        'zip' => '10001',
        'country' => 'USA',
    ],
    'billing_address' => [
        'street' => '123 Main St',
        'city' => 'New York',
        'state' => 'NY',
        'zip' => '10001',
        'country' => 'USA',
    ],
    'payment_method' => 'credit_card',
    'payment_status' => 'pending',
]);

// Example 5: Creating order items
$orderItem = OrderItem::create([
    'order_id' => $order->id,
    'product_id' => $product->id,
    'quantity' => 1,
    'unit_price' => 129.99,
    'total_price' => 129.99,
]);

// Example 6: Using model relationships and methods
echo "Product: " . $product->name . "\n";
echo "Price: " . $product->formatted_price . "\n";
echo "Excerpt: " . $product->getExcerpt(50) . "\n";
echo "In Stock: " . ($product->isInStock() ? 'Yes' : 'No') . "\n";
echo "Category: " . $product->category->name . "\n";

// Example 7: Using scopes
$activeProducts = Product::active()->get();
$inStockProducts = Product::inStock()->get();
$userOrders = Order::forUser($user->id)->get();

echo "Active products count: " . $activeProducts->count() . "\n";
echo "In stock products count: " . $inStockProducts->count() . "\n";
echo "User orders count: " . $userOrders->count() . "\n";

