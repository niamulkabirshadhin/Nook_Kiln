<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Mugs & Cups' => [
                ['Morning Mug', 2400, '#b5835a', 14, true, 'A sturdy 350 ml mug with a thumb rest and a speckled oatmeal glaze. Sits nicely in a cold hand.'],
                ['Espresso Cup Set', 3800, '#8c6f5a', 8, false, 'Two small cups with matching saucers, thrown thin so the coffee stays hot. Dishwasher safe.'],
                ['Tall Tea Tumbler', 2200, '#a3b18a', 11, true, 'Handle-less tumbler for tea or water. Celadon green glaze that pools darker at the base.'],
                ['Handled Latte Bowl', 2800, '#d4a373', 6, false, 'Wide and shallow, good for milky coffee or soup. Holds about 400 ml.'],
            ],
            'Bowls & Plates' => [
                ['Everyday Bowl', 2600, '#e0c3a0', 20, true, 'Our most-used shape: deep enough for noodles, wide enough for cereal. Cream glaze with an iron rim.'],
                ['Stoneware Dinner Plate', 3200, '#9c7a5b', 12, false, 'A 26 cm plate with a slightly raised edge. Each one is a little different.'],
                ['Small Dipping Dish', 1200, '#c08552', 25, false, 'Tiny dish for soy sauce, olive oil or salt. Stacks well.'],
                ['Serving Bowl', 5400, '#6b705c', 5, true, 'Large 28 cm bowl for salads and pasta. Deep green glaze, glossy inside.'],
            ],
            'Vases & Planters' => [
                ['Bud Vase', 2000, '#cb997e', 16, false, 'Narrow neck, round belly. Made for one or two stems.'],
                ['Tall Floor Vase', 8800, '#7f5539', 3, true, 'Around 45 cm high, glazed in a dark matte brown. Heavy, so it will not tip over easily.'],
                ['Hand-pinched Planter', 3600, '#b7b7a4', 9, false, 'Pinched by hand with a drainage hole and a matching saucer. Fits a 10 cm pot.'],
                ['Ribbed Table Vase', 4200, '#ddbea9', 7, false, 'Finger-ribbed surface in a soft sand glaze. Waterproof inside.'],
            ],
        ];

        foreach ($catalog as $categoryName => $products) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );

            foreach ($products as [$name, $price, $color, $stock, $featured, $description]) {
                Product::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => $description,
                        'price_cents' => $price,
                        'color' => $color,
                        'stock' => $stock,
                        'featured' => $featured,
                    ]
                );
            }
        }
    }
}
