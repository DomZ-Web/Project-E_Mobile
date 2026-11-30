<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'email' => 'sal123@gmail.com',
            'password' => Hash::make('1234'),
            'is_staff' => true,
        ]);

        $products = [
            ['name' => 'iPhone 17 Pro Max', 'price' => 1100, 'stock' => 24, 'image' => 'products/Apple-iPhone-17-Pro-Max-removebg-preview.png', 'description' => 'The iPhone 17 Pro Max combines cutting-edge technology with user-friendly features.'],
            ['name' => 'iPhone 17', 'price' => 980, 'stock' => 11, 'image' => 'products/17-removebg-preview.png', 'description' => 'Designed with contoured edges, thinner borders, and Ceramic Shield 2.'],
            ['name' => 'iPhone 17 Air', 'price' => 900, 'stock' => 9, 'image' => 'products/iPhone_Air.png', 'description' => "Apple's thinnest and lightest iPhone yet, featuring a 6.5-inch Super Retina XDR display."],
            ['name' => 'iPhone 16 Pro Max', 'price' => 1000, 'stock' => 10, 'image' => 'products/16_pm-removebg-preview.png', 'description' => 'Equipped with a 6.9-inch Super Retina XDR display and A18 Pro chip.'],
            ['name' => 'iPhone 16 Pro', 'price' => 920, 'stock' => 10, 'image' => 'products/16_pro-removebg-preview.png', 'description' => 'Powered by the A18 Pro chip, offering enhanced performance and efficiency.'],
            ['name' => 'iPhone 16', 'price' => 890, 'stock' => 10, 'image' => 'products/iphone16.png', 'description' => 'Features rounded corners that follow a curved design within a standard rectangle.'],
            ['name' => 'iPhone 15 Pro Max', 'price' => 950, 'stock' => 23, 'image' => 'products/15pm-removebg-preview.png', 'description' => 'Combines a titanium design with a 6.7-inch OLED display.'],
            ['name' => 'iPhone 15 Pro', 'price' => 820, 'stock' => 9, 'image' => 'products/15_pro-removebg-preview.png', 'description' => 'Flagship titanium smartphone with Pro camera system.'],
            ['name' => 'iPhone 15', 'price' => 700, 'stock' => 19, 'image' => 'products/15-removebg-preview_1.png', 'description' => 'Features a 6.1-inch OLED display and Dynamic Island.'],
            ['name' => 'iPhone 14 Pro Max', 'price' => 750, 'stock' => 10, 'image' => 'products/14_pm-removebg-preview.png', 'description' => '6.7-inch Super Retina XDR display with Always-On technology and Dynamic Island.'],
            ['name' => 'iPhone 14 Pro', 'price' => 680, 'stock' => 10, 'image' => 'products/14ppro-removebg-preview.png', 'description' => 'Flagship smartphone with ProMotion display and 48MP main camera.'],
            ['name' => 'iPhone 14', 'price' => 630, 'stock' => 16, 'image' => 'products/14-removebg-preview.png', 'description' => '6.1-inch Super Retina XDR display with all-day battery life.'],
        ];

        foreach ($products as $p) {
            $product = Product::create($p);
            foreach (['Black', 'Silver', 'Gold'] as $color) {
                foreach (['128GB', '256GB', '512GB'] as $storage) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'color' => $color,
                        'storage' => $storage,
                    ]);
                }
            }
        }
    }
}