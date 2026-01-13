<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Drink;

class DrinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drinks = [
            ['name'=>'Sprite','description'=>'330ml','image'=>'https://www.coca-cola.com/content/dam/onexp/kh/en/brands/sprite/kh-en-sprite.png','price'=>1.50],
            ['name'=>'Champion','description'=>'330ml','image'=>'https://www.championgroup.com.kh/wp-content/uploads/2025/05/champion-ice-768x768.webp','price'=>1.50],
            ['name'=>'Sting','description'=>'330ml','image'=>'https://www.samyaksupermart.com/cdn/shop/files/40113908_5-sting-energy-drink.webp?v=1745482961','price'=>1.50],
            ['name'=>'Coca Cola','description'=>'330ml','image'=>'https://www.coca-cola.com/content/dam/onexp/kh/en/brands/coca-cola/coca-cola-original-taste.png','price'=>1.50],
            ['name'=>'Fanta','description'=>'330ml','image'=>'https://www.coca-cola.com/content/dam/onexp/kh/en/brands/fanta/kh-en-fanta-orange.png','price'=>1.50],
            ['name'=>'Exprez','description'=>'330ml','image'=>'https://www.monde-selection.com/wp-content/uploads/2024/05/1041890-768x768.png','price'=>2.00],
            ['name'=>'Cambodia Beer','description'=>'330ml','image'=>'https://www.khmerbeverages.com/wp-content/uploads/2025/01/Alcohol-Cambodia-Brand-Section.png','price'=>2.50],
            ['name'=>'Dragon Beer','description'=>'330ml','image'=>'https://www.monde-selection.com/wp-content/uploads/2025/05/1044733.png','price'=>2.50],
            ['name'=>'ABC Beer','description'=>'330ml','image'=>'https://static.wixstatic.com/media/6e3cc1_f1dfd6c49e33433592996d3c00cd5f28~mv2.png/v1/fit/w_500,h_500,q_90/file.png','price'=>3.50],
            ['name'=>'Hanuman Beer','description'=>'330ml','image'=>'https://thepizzacompany-cambodia.com/wp-content/uploads/TCC_Hanuman-250.png','price'=>3.50],
           
        ];

        foreach ($drinks as $f) Drink::create($f);
    }
}
