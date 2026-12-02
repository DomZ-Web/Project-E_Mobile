<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class BrandFlagshipSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            // SAMSUNG
            [
                'brand' => 'Samsung',
                'name' => 'Samsung Galaxy S25 Ultra',
                'price' => 1299.00,
                'stock' => 20,
                'description' => 'Snapdragon 8 Elite for Galaxy, 200MP quad-telephoto camera, built-in S Pen, and Titanium frame.',
                'image' => 'image/banners/samsung-banner.jpg',
                'variants' => [
                    ['color' => 'Titanium Silverblue', 'storage' => '256GB', 'price' => 1299.00, 'stock' => 8],
                    ['color' => 'Titanium Black', 'storage' => '512GB', 'price' => 1419.00, 'stock' => 7],
                    ['color' => 'Titanium Gray', 'storage' => '1TB', 'price' => 1659.00, 'stock' => 5],
                ],
            ],
            [
                'brand' => 'Samsung',
                'name' => 'Samsung Galaxy S24 Ultra',
                'price' => 1099.00,
                'stock' => 15,
                'description' => '6.8-inch QHD+ Dynamic AMOLED 2X anti-reflective display, Galaxy AI, and 5x optical zoom.',
                'image' => 'image/banners/samsung-banner.jpg',
                'variants' => [
                    ['color' => 'Titanium Violet', 'storage' => '256GB', 'price' => 1099.00, 'stock' => 8],
                    ['color' => 'Titanium Black', 'storage' => '512GB', 'price' => 1219.00, 'stock' => 7],
                ],
            ],
            [
                'brand' => 'Samsung',
                'name' => 'Samsung Galaxy Z Fold 6',
                'price' => 1799.00,
                'stock' => 10,
                'description' => '7.6-inch foldable Dynamic AMOLED main screen, ultra-light dual-rail hinge, and multi-window productivity.',
                'image' => 'image/banners/samsung-banner.jpg',
                'variants' => [
                    ['color' => 'Silver Shadow', 'storage' => '256GB', 'price' => 1799.00, 'stock' => 5],
                    ['color' => 'Navy', 'storage' => '512GB', 'price' => 1919.00, 'stock' => 5],
                ],
            ],

            // VIVO
            [
                'brand' => 'Vivo',
                'name' => 'Vivo X200 Pro',
                'price' => 999.00,
                'stock' => 18,
                'description' => 'ZEISS 200MP APO Telephoto camera, Dimensity 9400 flagship chip, and 6000mAh BlueVolt battery.',
                'image' => 'image/banners/vivo-banner.jpg',
                'variants' => [
                    ['color' => 'Cosmos Black', 'storage' => '256GB', 'price' => 999.00, 'stock' => 9],
                    ['color' => 'Titanium Grey', 'storage' => '512GB', 'price' => 1099.00, 'stock' => 9],
                ],
            ],
            [
                'brand' => 'Vivo',
                'name' => 'Vivo X100 Ultra',
                'price' => 949.00,
                'stock' => 12,
                'description' => '1-inch LYT-900 main sensor with ZEISS T* coating and 80W FlashCharge.',
                'image' => 'image/banners/vivo-banner.jpg',
                'variants' => [
                    ['color' => 'Titanium', 'storage' => '256GB', 'price' => 949.00, 'stock' => 6],
                    ['color' => 'Space Grey', 'storage' => '512GB', 'price' => 1049.00, 'stock' => 6],
                ],
            ],
            [
                'brand' => 'Vivo',
                'name' => 'Vivo X Fold3 Pro',
                'price' => 1399.00,
                'stock' => 8,
                'description' => 'Ultra-slim carbon-fiber hinge foldable with dual ultrasonic fingerprint scanners and ZEISS imaging.',
                'image' => 'image/banners/vivo-banner.jpg',
                'variants' => [
                    ['color' => 'Eclipse Black', 'storage' => '512GB', 'price' => 1399.00, 'stock' => 8],
                ],
            ],

            // OPPO
            [
                'brand' => 'OPPO',
                'name' => 'OPPO Find X8 Pro',
                'price' => 1049.00,
                'stock' => 16,
                'description' => 'Hasselblad Master Camera System with dual periscope telephoto lenses and Quick Button camera control.',
                'image' => 'image/banners/oppo-banner.jpg',
                'variants' => [
                    ['color' => 'Space Black', 'storage' => '256GB', 'price' => 1049.00, 'stock' => 8],
                    ['color' => 'Pearl White', 'storage' => '512GB', 'price' => 1149.00, 'stock' => 8],
                ],
            ],
            [
                'brand' => 'OPPO',
                'name' => 'OPPO Find X7 Ultra',
                'price' => 929.00,
                'stock' => 12,
                'description' => 'Quad main-camera setup tuned by Hasselblad with vegan leather two-tone finish and 100W SUPERVOOC.',
                'image' => 'image/banners/oppo-banner.jpg',
                'variants' => [
                    ['color' => 'Ocean Blue', 'storage' => '256GB', 'price' => 929.00, 'stock' => 6],
                    ['color' => 'Sepia Brown', 'storage' => '512GB', 'price' => 1029.00, 'stock' => 6],
                ],
            ],
            [
                'brand' => 'OPPO',
                'name' => 'OPPO Find N3',
                'price' => 1499.00,
                'stock' => 9,
                'description' => 'Boundless View multitasking foldable with flagship periscope camera and Alert Slider.',
                'image' => 'image/banners/oppo-banner.jpg',
                'variants' => [
                    ['color' => 'Classic Black', 'storage' => '512GB', 'price' => 1499.00, 'stock' => 5],
                    ['color' => 'Champagne Gold', 'storage' => '512GB', 'price' => 1499.00, 'stock' => 4],
                ],
            ],

            // GOOGLE PIXEL
            [
                'brand' => 'Google Pixel',
                'name' => 'Google Pixel 9 Pro XL',
                'price' => 1099.00,
                'stock' => 18,
                'description' => 'Google Tensor G4, 6.8-inch Super Actua display, 42MP autofocus selfie camera, and Gemini built in.',
                'image' => 'image/banners/googlepixel-banner.jpg',
                'variants' => [
                    ['color' => 'Obsidian', 'storage' => '256GB', 'price' => 1099.00, 'stock' => 6],
                    ['color' => 'Hazel', 'storage' => '512GB', 'price' => 1219.00, 'stock' => 6],
                    ['color' => 'Porcelain', 'storage' => '1TB', 'price' => 1449.00, 'stock' => 6],
                ],
            ],
            [
                'brand' => 'Google Pixel',
                'name' => 'Google Pixel 9 Pro',
                'price' => 999.00,
                'stock' => 16,
                'description' => 'Compact 6.3-inch pro-level Pixel with 5x telephoto lens, 16GB RAM, and 7 years of OS updates.',
                'image' => 'image/banners/googlepixel-banner.jpg',
                'variants' => [
                    ['color' => 'Rose Quartz', 'storage' => '128GB', 'price' => 999.00, 'stock' => 8],
                    ['color' => 'Obsidian', 'storage' => '256GB', 'price' => 1099.00, 'stock' => 8],
                ],
            ],
            [
                'brand' => 'Google Pixel',
                'name' => 'Google Pixel 8 Pro',
                'price' => 799.00,
                'stock' => 14,
                'description' => 'Tensor G3, Pro Controls camera suite, Magic Editor, and temperature sensor.',
                'image' => 'image/banners/googlepixel-banner.jpg',
                'variants' => [
                    ['color' => 'Bay Blue', 'storage' => '128GB', 'price' => 799.00, 'stock' => 7],
                    ['color' => 'Obsidian', 'storage' => '256GB', 'price' => 859.00, 'stock' => 7],
                ],
            ],

            // XIAOMI
            [
                'brand' => 'Xiaomi',
                'name' => 'Xiaomi 15 Ultra',
                'price' => 1199.00,
                'stock' => 16,
                'description' => 'Leica Summilux optical lens, 200MP ultra-telephoto, Snapdragon 8 Elite, and Xiaomi HyperOS 2.',
                'image' => 'image/banners/xiaomi-banner.jpg',
                'variants' => [
                    ['color' => 'Silver Chrome', 'storage' => '512GB', 'price' => 1199.00, 'stock' => 8],
                    ['color' => 'Black', 'storage' => '1TB', 'price' => 1349.00, 'stock' => 8],
                ],
            ],
            [
                'brand' => 'Xiaomi',
                'name' => 'Xiaomi 14 Ultra',
                'price' => 999.00,
                'stock' => 14,
                'description' => '1-inch variable-aperture Leica main camera, WQHD+ All-Around Liquid Display, and 90W HyperCharge.',
                'image' => 'image/banners/xiaomi-banner.jpg',
                'variants' => [
                    ['color' => 'Black', 'storage' => '512GB', 'price' => 999.00, 'stock' => 7],
                    ['color' => 'White', 'storage' => '512GB', 'price' => 999.00, 'stock' => 7],
                ],
            ],
            [
                'brand' => 'Xiaomi',
                'name' => 'Xiaomi 14T Pro',
                'price' => 699.00,
                'stock' => 20,
                'description' => '144Hz AI display, Leica Light Fusion 900 sensor, and 120W HyperCharge.',
                'image' => 'image/banners/xiaomi-banner.jpg',
                'variants' => [
                    ['color' => 'Titan Gray', 'storage' => '256GB', 'price' => 699.00, 'stock' => 10],
                    ['color' => 'Titan Black', 'storage' => '512GB', 'price' => 769.00, 'stock' => 10],
                ],
            ],
        ];

        foreach ($catalog as $item) {
            $variants = $item['variants'];
            unset($item['variants']);

            $product = Product::updateOrCreate(
                ['name' => $item['name']],
                $item
            );

           foreach ($variants as $v) {
                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'color' => $v['color'],
                        'storage' => $v['storage'],
                    ],
                    [
                        'image' => $item['image'],
                    ]
                );
            }
        }
    }
}