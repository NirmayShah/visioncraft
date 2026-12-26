<?php

namespace Database\Seeders;

use App\Models\LensPackage;
use Illuminate\Database\Seeder;

class LensPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            ['name' => 'Frame Only', 'code' => 'frame-only', 'description' => 'Demo lenses included (no prescription).', 'price' => 0, 'requires_prescription' => false],
            ['name' => 'Single Vision', 'code' => 'single-vision', 'description' => 'Scratch-resistant anti-reflective prescription lenses.', 'price' => 29, 'requires_prescription' => true],
            ['name' => 'Blue-Light Shield', 'code' => 'blue-light', 'description' => 'Blocks harmful blue light from screens.', 'price' => 45, 'requires_prescription' => false],
            ['name' => 'Progressive Lenses', 'code' => 'progressive', 'description' => 'Seamless near, intermediate, and distance vision.', 'price' => 89, 'requires_prescription' => true],
        ];

        foreach ($packages as $pkg) {
            LensPackage::updateOrCreate(['code' => $pkg['code']], $pkg);
        }
    }
}
