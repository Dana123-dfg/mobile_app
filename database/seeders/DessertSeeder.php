<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dessert;

class DessertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $desserts = [
            ['name'=>'Num Chak Kachan','description'=>'It is a delicious Cambodian dessert that is soft, smooth, and easy to eat. This Num Chak Kachan is very refreshing during the hot season and helps to make you more energetic in some activities in Cambodia. Basic ingredients include rice flour, tapioca flour, water, coconut cream, palm sugar, and food coloring. The food coloring helps make the cake is layers bright and colorful','image'=>'https://www.asiakingtravel.com/cuploads/files/dessert-cambodia-2.jpg','duration'=>"5-10min",'price'=>5.50],
            ['name'=>'Nom Kong','description'=>'Nom Kong is the type of donut many people choose to buy for breakfast. It is a cake made of rice flour, sweetened with jaggery, and sprinkled with sesame seeds. The cake is also suitable for those who prefer sweeter because of the sugar glaze on the cake.','image'=>'https://www.asiakingtravel.com/cuploads/files/dessert-cambodia-5.jpg','duration'=>"5-10min",'price'=>5.50],
            ['name'=>'Sankhya Lapov','description'=>'Another tasty Cambodian dessert is pumpkin custard, called Sankhya Lapov. It features a small steamed pumpkin filled with creamy custard. This custard includes coconut milk or cream, palm sugar, eggs, and a pinch of salt. Other than the post-time of the meal, people also consume this dish during special occasions.','image'=>'https://www.tasteatlas.com/images/dishes/0791dc9b6f494ee09a196d8e82ccc49e.jpg?mw=1300','duration'=>"5-10min",'price'=>3.50],
            ['name'=>'Nom Lort ','description'=>'Nom Lort is another favorite treat which is typically served with a sweet topping of jaggery and coconut milk creating a delightful balance of sweetness and creaminess. The dessert has a pudding-like consistency, created by pressing the rice flour mixture through a strainer to shape it into long, flat strands resembling small noodles.','image'=>'https://www.asiakingtravel.com/cuploads/files/dessert-cambodia-7.jpg','duration'=>"2-5min",'price'=>2.50],
            ['name'=>'Tub Tim Grob','description'=>'Tub Tim Grob is also a favorite Khmer dessert in Cambodia. It is known for its refreshing and colorful presentation, often enjoyed in hot weather. The main ingredient of this sweet treat is crispy chestnuts wrapped in red-dyed tapioca starch. This is what makes them look like beautiful rubies mixed in cold coconut milk. ','image'=>'https://www.asiakingtravel.com/cuploads/files/dessert-cambodia-8.jpg','duration'=>"3-6min",'price'=>4.50],
            ['name'=>'Ice Cream','description'=>'One to try this summer - our strawberry ice cream recipe is so easy to make and there is no ice cream machine required! It comes together in about half an hour, then simply needs to set in the freezer. Serve in decorated waffle cones - we have used chocolate and nuts on ours!','image'=>'https://realfood.tesco.com/media/images/1400x9191-IceCream-009-6810b2bb-3fb1-420e-9e49-290624665203-0-1400x919.jpg','duration'=>"5-10min",'price'=>2.50],
            ['name'=>'Chocolate Cake','description'=>'One of the oldest and most beloved cakes of all time, chocolate cakes never fail to lure you with their irresistible aroma. A delectable chocolate cake is easily a crowd-pleaser and perfect for every occasion. Any anniversary or birthday celebration with the cake not only feels complete but also happens. And if it is a chocolate cake, the celebration level reaches the next heights. If you are also a chocolate lover and cannot get enough of this sinful dessert.','image'=>'https://media.istockphoto.com/id/1326149453/photo/dark-chocolate-cake-slice.jpg?s=612x612&w=0&k=20&c=KaZDGCl6ROSRiQfXNUd_AinfvWlv8K5bvPBSqPUXJfA=','duration'=>"5-10min",'price'=>8.50],
            ['name'=>'Donut','description'=>'Doughnuts, for me, represent absolute perfection. Don’t get me wrong: Pie is my number one; cake is near the top of my list; and I’ve never met a cookie I didn’t like. But doughnuts…there isn’t much in this world that’s better than a good—no, a GREAT—doughnut. Sure, they can be doused in sugary glaze and topped generously with sprinkles, but the dough itself isn’t too sweet‚it’s just yeasty and light and fluffy and perfect. It’s the ideal canvas for endless variations to suit your whims.','image'=>'https://storage.googleapis.com/bakingworld-web-production/uploads/media/content_banner/banner-donat-viral-1732075282679.jpg','duration'=>"5-10min",'price'=>2.50],
            
        ];

        foreach ($desserts as $f) Dessert::create($f);
    }
}
