<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Eyeglasses', 'slug' => 'eyeglasses', 'description' => 'Everyday prescription & optical frames crafted for comfort.'],
            ['name' => 'Sunglasses', 'slug' => 'sunglasses', 'description' => '100% UVA/UVB protective shades and polarized lenses.'],
            ['name' => 'Blue-Light Glasses', 'slug' => 'blue-light', 'description' => 'Screen-filtering lenses to reduce digital eye strain.'],
            ['name' => 'Computer Glasses', 'slug' => 'computer-glasses', 'description' => 'Anti-glare lenses tuned for extended desk work.'],
            ['name' => 'Reading Glasses', 'slug' => 'reading-glasses', 'description' => 'Lightweight magnified frames for effortless reading.'],
            ['name' => 'Kids Eyewear', 'slug' => 'kids', 'description' => 'Flexible, impact-resistant frames built for active kids.'],
        ];

        foreach ($types as $type) {
            Category::updateOrCreate(['slug' => $type['slug']], $type);
        }
    }
}
