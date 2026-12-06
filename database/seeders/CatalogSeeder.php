<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use App\Models\Fabric;
use App\Models\Size;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | KATEGORI Y2K
        |--------------------------------------------------------------------------
        */

        $categoryData = [
            'tops' => 'Tops',
            'denim' => 'Denim',
            'outerwear' => 'Outerwear',
            'dresses' => 'Dresses',
            'sets' => 'Sets',
        ];

        $categories = [];

        foreach ($categoryData as $slug => $name) {
            $category = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'collection' => 'all',
                ]
            );

            $categories[$slug] = $category->id;
        }

        /*
        |--------------------------------------------------------------------------
        | FOTO FASHION PEXELS
        |--------------------------------------------------------------------------
        */

        $photo = function ($id) {
            return "https://images.pexels.com/photos/{$id}/pexels-photo-{$id}.jpeg?auto=compress&cs=tinysrgb&w=1200";
        };

        /*
        |--------------------------------------------------------------------------
        | 20 Y2K OUTFITS
        |--------------------------------------------------------------------------
        */

        $products = [

            [
                'id' => 1,
                'name' => 'Baby Tee Reloaded',
                'category' => 'tops',
                'description' => 'Baby tee dengan siluet fitted dan sentuhan playful Y2K. Fit: Women.',
                'photo' => $photo(24287016),
                'price' => 450000,
                'meter' => 3.0,
            ],

            [
                'id' => 2,
                'name' => 'Low-Rise Wide Denim',
                'category' => 'denim',
                'description' => 'Celana denim wide-leg dengan nuansa low-rise dan effortless streetwear. Fit: Unisex.',
                'photo' => $photo(15565683),
                'price' => 300000,
                'meter' => 2.5,
            ],

            [
                'id' => 3,
                'name' => 'Varsity Club Jacket',
                'category' => 'outerwear',
                'description' => 'Jaket varsity dengan sporty silhouette dan nuansa retro campus. Fit: Unisex.',
                'photo' => $photo(27097137),
                'price' => 380000,
                'meter' => 2.0,
            ],

            [
                'id' => 4,
                'name' => 'Cargo Parachute Pants',
                'category' => 'denim',
                'description' => 'Celana cargo loose dengan utility pockets untuk tampilan urban. Fit: Unisex.',
                'photo' => $photo(5365474),
                'price' => 550000,
                'meter' => 2.5,
            ],

            [
                'id' => 5,
                'name' => 'After Hours Slip Dress',
                'category' => 'dresses',
                'description' => 'Dress dengan siluet sleek dan neckline tertutup untuk tampilan minimal Y2K. Fit: Women.',
                'photo' => $photo(6180763),
                'price' => 850000,
                'meter' => 4.0,
            ],

            [
                'id' => 6,
                'name' => 'Metallic Mini Moment',
                'category' => 'dresses',
                'description' => 'Mini dress dengan nuansa futuristic dan statement finish. Fit: Women.',
                'photo' => $photo(5046583),
                'price' => 625000,
                'meter' => 3.5,
            ],

            [
                'id' => 7,
                'name' => 'Halter Flare Set',
                'category' => 'sets',
                'description' => 'Setelan retro dengan atasan berpotongan sopan dan bawahan flare. Fit: Women.',
                'photo' => $photo(5242839),
                'price' => 725000,
                'meter' => 3.5,
            ],

            [
                'id' => 8,
                'name' => 'Graphic Baby Tee',
                'category' => 'tops',
                'description' => 'Graphic tee dengan tampilan playful yang mudah dipadukan dengan denim. Fit: Unisex.',
                'photo' => $photo(17110656),
                'price' => 425000,
                'meter' => 3.0,
            ],

            [
                'id' => 9,
                'name' => 'Mesh Layering Top',
                'category' => 'tops',
                'description' => 'Top layering dengan inner tertutup untuk tampilan edgy dan modern. Fit: Women.',
                'photo' => $photo(5646790),
                'price' => 675000,
                'meter' => 3.5,
            ],

            [
                'id' => 10,
                'name' => 'Denim Mini Energy',
                'category' => 'denim',
                'description' => 'Rok denim mini dengan nuansa playful street style. Fit: Women.',
                'photo' => $photo(3722257),
                'price' => 650000,
                'meter' => 2.5,
            ],

            [
                'id' => 11,
                'name' => 'Cropped Zip Hoodie',
                'category' => 'outerwear',
                'description' => 'Hoodie zipper dengan potongan cropped dan sporty styling. Fit: Unisex.',
                'photo' => $photo(9291844),
                'price' => 600000,
                'meter' => 2.5,
            ],

            [
                'id' => 12,
                'name' => 'Oversized Graphic Tee',
                'category' => 'tops',
                'description' => 'Kaos oversized dengan graphic statement untuk daily streetwear. Fit: Unisex.',
                'photo' => $photo(11931378),
                'price' => 475000,
                'meter' => 3.5,
            ],

            [
                'id' => 13,
                'name' => 'Utility Cargo Set',
                'category' => 'sets',
                'description' => 'Setelan bernuansa utility dengan siluet relaxed dan modern. Fit: Unisex.',
                'photo' => $photo(20826727),
                'price' => 425000,
                'meter' => 3.5,
            ],

            [
                'id' => 14,
                'name' => 'Ribbed Tank Reloaded',
                'category' => 'tops',
                'description' => 'Tank top ribbed dengan desain clean dan neckline normal untuk effortless styling. Fit: Unisex.',
                'photo' => $photo(2343738),
                'price' => 325000,
                'meter' => 2.0,
            ],

            [
                'id' => 15,
                'name' => 'Off-Shoulder Top',
                'category' => 'tops',
                'description' => 'Top retro dengan detail bahu terbuka secukupnya dan tampilan tetap stylish. Fit: Women.',
                'photo' => $photo(19243446),
                'price' => 395000,
                'meter' => 2.5,
            ],

            [
                'id' => 16,
                'name' => 'Denim Jacket Reloaded',
                'category' => 'outerwear',
                'description' => 'Jaket denim dengan relaxed fit untuk gaya throwback modern. Fit: Unisex.',
                'photo' => $photo(7418011),
                'price' => 350000,
                'meter' => 2.5,
            ],

            [
                'id' => 17,
                'name' => 'Wide-Leg Denim',
                'category' => 'denim',
                'description' => 'Celana denim loose dengan siluet wide-leg yang versatile. Fit: Unisex.',
                'photo' => $photo(36172532),
                'price' => 425000,
                'meter' => 2.5,
            ],

            [
                'id' => 18,
                'name' => 'Varsity Co-ord',
                'category' => 'sets',
                'description' => 'Setelan sporty dengan inspirasi varsity streetwear. Fit: Men.',
                'photo' => $photo(5535924),
                'price' => 575000,
                'meter' => 3.5,
            ],

            [
                'id' => 19,
                'name' => 'Track Pants Duo',
                'category' => 'sets',
                'description' => 'Setelan casual dengan nuansa sporty dan relaxed silhouette. Fit: Unisex.',
                'photo' => $photo(6311663),
                'price' => 525000,
                'meter' => 3.5,
            ],

            [
                'id' => 20,
                'name' => 'Moto Street Jacket',
                'category' => 'outerwear',
                'description' => 'Jaket streetwear dengan karakter bold dan edgy. Fit: Men.',
                'photo' => $photo(20054207),
                'price' => 625000,
                'meter' => 3.5,
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | SIMPAN PRODUK
        |--------------------------------------------------------------------------
        */

        foreach ($products as $product) {

            $attributes = [
                'category_id' => $categories[$product['category']],
                'name' => $product['name'],
                'description' => $product['description'],
                'image_path' => $product['photo'],
                'gallery_images' => [$product['photo']],
                'series' => 'Y2K Collection',
            ];

            // Produk lama: pertahankan harga dan kebutuhan bahan.
            if ($product['id'] <= 4) {
                $service = Service::find($product['id']);

                if ($service) {
                    $service->fill($attributes)->save();
                }

                continue;
            }

            // Produk lainnya diperbarui berdasarkan nama.
            Service::updateOrCreate(
                ['name' => $product['name']],
                array_merge($attributes, [
                    'price' => $product['price'],
                    'fabric_need_meter' => $product['meter'],
                    'available_colors' => [
                        'Black',
                        'White',
                        'Silver',
                        'Denim Blue',
                    ],
                    'standard_sizes' => [
                        'S', 'M', 'L', 'XL', 'XXL',
                    ],
                    'allow_custom_size' => true,
                ])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BAHAN
        |--------------------------------------------------------------------------
        */

        $fabrics = [
            ['Pink', '#be3a5f'],
            ['Hijau Sage', '#7a9e6b'],
            ['Krem', '#d9b99b'],
            ['Biru', '#4a5fa0'],
            ['Hitam', '#2a1a1f'],
        ];

        foreach ($fabrics as [$color, $hex]) {
            Fabric::firstOrCreate(
                [
                    'name' => 'Satin',
                    'color_name' => $color,
                ],
                [
                    'texture' => 'Halus mengkilap',
                    'color_hex' => $hex,
                    'price_per_meter' => 60000,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | UKURAN STANDAR
        |--------------------------------------------------------------------------
        */

        foreach (['S', 'M', 'L', 'XL', 'XXL'] as $size) {
            Size::firstOrCreate(
                [
                    'size_name' => $size,
                    'customer_id' => null,
                ],
                [
                    'dimensions_label' => "Ukuran standar {$size}",
                    'measurement_unit' => 'cm',
                ]
            );
        }
    }
}
