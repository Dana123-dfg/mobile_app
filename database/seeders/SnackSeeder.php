<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Snack;
class SnackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $snacks = [
          
            ['name'=>'French Fries','description'=>'Cooking your frozen French fries in the air fryer is just as easy as baking them, but they come out tasting like they were fried! No heating up your whole kitchen, no greasy mess to clean up, and no leaving your house to get hot, crispy fries at the drive-through!','image'=>'https://airfried.com/wp-content/uploads/2021/02/air-fried-frozen-fries.jpg','duration'=>"5-10min",'price'=>5.20],
            ['name'=>'Chicken Nuggets','description'=>'Chicken nuggets are a real kid-pleaser! Adults will enjoy this recipe for a tasty appetizer, too! Serve warm, with your favorite dipping sauces if desired.','image'=>'https://www.budgetbytes.com/wp-content/uploads/2023/08/Air-Fryer-Chicken-Nuggets-close.jpg','duration'=>"5-15min",'price'=>4.20],
            ['name'=>'Beef Burger','description'=>'There is nothing like sinking your teeth into a juicy, tender beef burger that is been grilled to perfection. Making mouthwatering burgers at home is easy and tastes better than anything you will order from a fast-food restaurant. You can make this great-tasting classic American recipe with just five ingredients including ground beef, spices, and mustard, or you can jazz up your beef burgers with various add-ons.','image'=>'https://staticcookist.akamaized.net/wp-content/uploads/sites/22/2021/09/beef-burger.jpg','duration'=>"5-10min",'price'=>6.20],
            ['name'=>'Croissant','description'=>'With so many wonderful bakeries in the city, Londoners like me are lucky enough to have some pretty amazing options on our doorstep. Fancy venturing a little further afield? France is your obvious answer, synonymous with the very best croissants in the world and only a couple of hours away. Doable in a day, definitely, and not so completely crazy if you’re really on a mission to find that perfect pastry.','image'=>'https://www.zojirushi.com/user/images/recipe/260.1.jpg','duration'=>"5-10min",'price'=>3.20],
            ['name'=>'Chicken Wings','description'=>'These wings (which would be perfect for Super Bowl Sunday) take on a distinctly Asian flavor profile thanks to a marinade featuring honey, soy sauce, ginger, and Chinese five-spice powder, likely one of the most aromatic spices in your pantry. (Be sure to pick up a fresh jar if you suspect yours is more than 6 months old.) ','image'=>'https://d21klxpge3tttg.cloudfront.net/wp-content/uploads/2020/01/featured-honey-soy-chicken-wings.jpg','duration'=>"5-10min",'price'=>2.20],
            ['name'=>'Fried Chicken','description'=>'Fried chicken is my favorite food, so it’s no surprise that I’ve tried dozens of recipes looking for the perfect batch. This recipe is the result of my mission to create my own foolproof rendition. &mdash;Audrey Alfaro, Rapid City, South Dakota','image'=>'https://cdn.shopify.com/s/files/1/0173/8181/8422/files/20250701141944-fried-20chicken.jpg?v=1751379586&width=1600&height=900','duration'=>"10-15min",'price'=>6.20],
            ['name'=>'Nom Ka Chai','description'=>'Nom Ka Chai, or Chive cake, is a Chinese-inspired cake made from glutinous rice flour, chopped chives, and herbs. People then fry the patties in big batches on pans to produce this between-meal snack. The food is a great combination of crispy outside and soft and sticky inside, making it quite interesting to bite. The sweet and spicy fish sauce is served as a dipping sauce to create a mouth-watering taste.','image'=>'https://d122axpxm39woi.cloudfront.net/images/guides/origin/63e8b89ba4592.png','duration'=>"5-10min",'price'=>1.20],
            ['name'=>'Banh Chev','description'=>'Banh Chev, also known as another version of Vietnamese Banh Xeo, is the next candidate on our list of Khmer snacks. It has a golden look and fried crispy texture outside, which is made from rice flour, turmeric powder and water. Inside is the stuffing of pork, pawn, mung bean, sprouts, and diced green onions. ','image'=>'https://d122axpxm39woi.cloudfront.net/images/guides/origin/63e8b805ae717.png','duration'=>"5-10min",'price'=>5.20],
            ['name'=>'Num Pang','description'=>'The next worth-trying snack is Num Pang, also known as the Cambodian sandwich. Num Pang vendors are almost everywhere, such as outside the market or next to office buildings. You can spot them by the baguette, a bread style that originated in France during the French colonial period, with trays of ingredients.','image'=>'https://d122axpxm39woi.cloudfront.net/images/guides/origin/63e8b72594744.png','duration'=>"5-10min",'price'=>5.20],
            ['name'=>'Nom Pao','description'=>'Nom Pao probably originated from China, where they are named baozi (the word "bao" literally means wrap). The soft white buns are stuffed with a salty filling, including meat and vegetables. Sometimes, hard-boiled quail eggs are put inside as well. There is also an unstuffed version for vegetarians.','image'=>'https://d122axpxm39woi.cloudfront.net/images/guides/origin/63e8b805ae71a.png','duration'=>"5-10min",'price'=>5.20],
            ['name'=>'Pong Tae Kon','description'=>'In Cambodia, the dish is served without any bowl but eaten directly from the shell. You need to crack on top of the shell to open the egg, drink its juicy water inside if you want, and add some salt, pepper and lemon juice so your rich source of protein is ready. Use a small spoon to serve yourself. We bet you cannot forget the taste for long','image'=>'https://d122axpxm39woi.cloudfront.net/images/guides/origin/63e8b72594749.png','duration'=>"5-10min",'price'=>5.20],
            
        ];

        foreach ($snacks as $f) Snack::create($f);
    }
}
