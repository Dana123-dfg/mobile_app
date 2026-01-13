<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PopularFood;
class PopularFoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $popularfoods = [
            ['name'=>'Amok Fish','description'=>'Our Cambodian fish amok recipe is traditional – an authentic steamed fish curry made to a classic recipe from an older generation of cooks who believe that if it’s not properly steamed, it’s not amok trei, a steamed fish curry. ‘Amok’ means to steam in banana leaves in Khmer and many Cambodians believe this refined dish is a Royal Khmer specialty dating back to the  Khmer Empire. Although the banana leaf packaging and firm-ish texture also made it easy for farmers to transport to the rice fields for lunch.','image'=>'https://i.pinimg.com/1200x/b1/61/26/b16126b63e2efa0dfc10be46bfaea99b.jpg','duration'=>"15-20min",'price'=>5.50],
            ['name'=>'Num Chak Kachan','description'=>'It is a delicious Cambodian dessert that is soft, smooth, and easy to eat. This Num Chak Kachan is very refreshing during the hot season and helps to make you more energetic in some activities in Cambodia. Basic ingredients include rice flour, tapioca flour, water, coconut cream, palm sugar, and food coloring. The food coloring helps make the cake is layers bright and colorful','image'=>'https://www.asiakingtravel.com/cuploads/files/dessert-cambodia-2.jpg','duration'=>"5-10min",'price'=>5.50],
            ['name'=>'Samlor Korko','description'=>'This traditional samlor korko recipe makes a Cambodian stirring pot soup – a rustic, unpretentious, nourishing stew-like soup, brimming with vegetables and fruit. Featuring Cambodia’s most quintessential ingredients, prahok and kroeung, it’s believed to be a very old dish, dating to the Khmer Empire. For many locals, this is Cambodia’s national dish.','image'=>'https://i.pinimg.com/736x/55/3b/0c/553b0cdad4655861edf2e2b12762f136.jpg','duration'=>"15-20min",'price'=>4.20],
            ['name'=>'Sankhya Lapov','description'=>'Another tasty Cambodian dessert is pumpkin custard, called Sankhya Lapov. It features a small steamed pumpkin filled with creamy custard. This custard includes coconut milk or cream, palm sugar, eggs, and a pinch of salt. Other than the post-time of the meal, people also consume this dish during special occasions.','image'=>'https://www.tasteatlas.com/images/dishes/0791dc9b6f494ee09a196d8e82ccc49e.jpg?mw=1300','duration'=>"5-10min",'price'=>3.50],
            ['name'=>'Pepper Crab','description'=>'Cambodia’s Kampot province is famous for its Kampot pepper crab in which whole fresh crabs are fried up with a garlicky sauce and topped with the famous Kampot green peppercorns. The sweet crab meat is complimented perfectly by the spice and crunch of the pepper for a dish that is delicious and as unique as the peppercorns themselves.','image'=>'https://res.cloudinary.com/rainforest-cruises/images/c_fill,g_auto/f_auto,q_auto/v1620068198/Traditional-Cambodian-Dishes-To-Eat-Kampot-Pepper-Crab/Traditional-Cambodian-Dishes-To-Eat-Kampot-Pepper-Crab.jpg','duration'=>"20-30min",'price'=>8.00],
            ['name'=>'Chicken Nuggets','description'=>'Chicken nuggets are a real kid-pleaser! Adults will enjoy this recipe for a tasty appetizer, too! Serve warm, with your favorite dipping sauces if desired.','image'=>'https://www.budgetbytes.com/wp-content/uploads/2023/08/Air-Fryer-Chicken-Nuggets-close.jpg','duration'=>"5-15min",'price'=>4.20],
           
        ];

        foreach ($popularfoods as $f) PopularFood::create($f);
    }
}
