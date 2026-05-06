<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Администратор',
            'phone' => '+7 999 000-00-01',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::updateOrCreate(['email' => 'manager@example.com'], [
            'name' => 'Менеджер',
            'phone' => '+7 999 000-00-02',
            'role' => 'manager',
            'password' => Hash::make('password'),
        ]);

        User::updateOrCreate(['email' => 'buyer@example.com'], [
            'name' => 'Покупатель',
            'phone' => '+7 999 000-00-03',
            'role' => 'buyer',
            'password' => Hash::make('password'),
        ]);

        $categories = collect([
            ['name' => 'Эфирные масла', 'slug' => 'essential-oils', 'description' => 'Натуральные эфирные масла для ароматерапии и косметического применения.'],
            ['name' => 'Базовые масла', 'slug' => 'base-oils', 'description' => 'Базовые масла для массажа, ухода и смешивания с эфирными маслами.'],
            ['name' => 'Аксессуары', 'slug' => 'accessories', 'description' => 'Аромалампы, флаконы, пипетки и сопутствующие товары.'],
        ])->map(fn ($data) => Category::updateOrCreate(['slug' => $data['slug']], $data + ['is_active' => true]));

        $essential = $categories->firstWhere('slug', 'essential-oils');
        $base = $categories->firstWhere('slug', 'base-oils');
        $accessory = $categories->firstWhere('slug', 'accessories');

        $products = [
            [
                'category_id' => $essential->id,
                'external_id' => '1C-EO-LAV-10',
                'name' => 'Эфирное масло лаванды 10 мл',
                'slug' => 'efirnoe-maslo-lavandy-10-ml',
                'botanical_name' => 'Lavandula angustifolia',
                'description' => 'Мягкое цветочное масло для расслабляющей ароматерапии, ухода за кожей и ароматизации пространства.',
                'extraction_method' => 'Паровая дистилляция',
                'country_of_origin' => 'Франция',
                'volume_ml' => 10,
                'price' => 520,
                'stock_quantity' => 18,
                'attributes' => [
                    'Аромат' => 'Цветочный, травянистый, мягкий',
                    'Рекомендации' => 'Аромалампа, диффузор, косметические смеси после разведения',
                    'Противопоказания' => 'Индивидуальная непереносимость, беременность — после консультации специалиста',
                ],
            ],
            [
                'category_id' => $essential->id,
                'external_id' => '1C-EO-TEA-10',
                'name' => 'Эфирное масло чайного дерева 10 мл',
                'slug' => 'efirnoe-maslo-chainogo-dereva-10-ml',
                'botanical_name' => 'Melaleuca alternifolia',
                'description' => 'Свежий травяной аромат, часто используется в уходовых смесях и для ароматизации воздуха.',
                'extraction_method' => 'Паровая дистилляция',
                'country_of_origin' => 'Австралия',
                'volume_ml' => 10,
                'price' => 480,
                'stock_quantity' => 21,
                'attributes' => [
                    'Аромат' => 'Свежий, терпкий, травяной',
                    'Рекомендации' => 'Диффузор, уходовые смеси, бытовая ароматизация',
                    'Противопоказания' => 'Не использовать в чистом виде на коже',
                ],
            ],
            [
                'category_id' => $essential->id,
                'external_id' => '1C-EO-ORG-10',
                'name' => 'Эфирное масло апельсина 10 мл',
                'slug' => 'efirnoe-maslo-apelsina-10-ml',
                'botanical_name' => 'Citrus sinensis',
                'description' => 'Яркий цитрусовый аромат для создания бодрящей атмосферы и ароматических композиций.',
                'extraction_method' => 'Холодный отжим',
                'country_of_origin' => 'Италия',
                'volume_ml' => 10,
                'price' => 350,
                'stock_quantity' => 35,
                'attributes' => [
                    'Аромат' => 'Сладкий, цитрусовый, свежий',
                    'Рекомендации' => 'Диффузор, аромалампа, мыловарение',
                    'Противопоказания' => 'Фототоксичность, не наносить перед выходом на солнце',
                ],
            ],
            [
                'category_id' => $base->id,
                'external_id' => '1C-BO-JOJ-50',
                'name' => 'Масло жожоба 50 мл',
                'slug' => 'maslo-zhozhoba-50-ml',
                'botanical_name' => 'Simmondsia chinensis',
                'description' => 'Базовое масло для ухода за кожей и волосами, подходит для смешивания с эфирными маслами.',
                'extraction_method' => 'Холодный отжим',
                'country_of_origin' => 'Аргентина',
                'volume_ml' => 50,
                'price' => 690,
                'stock_quantity' => 14,
                'attributes' => [
                    'Тип' => 'Базовое масло',
                    'Рекомендации' => 'Косметические смеси, массаж, уход за волосами',
                    'Противопоказания' => 'Индивидуальная непереносимость',
                ],
            ],
            [
                'category_id' => $accessory->id,
                'external_id' => '1C-ACC-DIFF-01',
                'name' => 'Керамическая аромалампа',
                'slug' => 'keramicheskaya-aromalampa',
                'botanical_name' => null,
                'description' => 'Компактная аромалампа для использования с эфирными маслами в домашних условиях.',
                'extraction_method' => null,
                'country_of_origin' => 'Россия',
                'volume_ml' => 0,
                'price' => 850,
                'stock_quantity' => 9,
                'attributes' => [
                    'Материал' => 'Керамика',
                    'Комплектация' => 'Аромалампа без свечи',
                    'Уход' => 'Промывать чашу после каждого использования',
                ],
            ],
        ];

        foreach ($products as $productData) {
            $attributes = $productData['attributes'];
            unset($productData['attributes']);
            $productData['is_active'] = true;
            $productData['last_synced_at'] = now();

            $product = Product::updateOrCreate(['external_id' => $productData['external_id']], $productData);
            ProductImage::updateOrCreate([
                'product_id' => $product->id,
                'is_main' => true,
            ], [
                'path' => '/images/products/placeholder.svg',
                'alt' => $product->name,
                'sort_order' => 1,
            ]);

            $sort = 1;
            foreach ($attributes as $name => $value) {
                ProductAttribute::updateOrCreate([
                    'product_id' => $product->id,
                    'name' => $name,
                ], [
                    'value' => $value,
                    'sort_order' => $sort++,
                ]);
            }
        }
    }
}
