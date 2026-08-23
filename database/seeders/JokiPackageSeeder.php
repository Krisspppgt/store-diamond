<?php

namespace Database\Seeders;

use App\Models\JokiPackage;
use Illuminate\Database\Seeder;

class JokiPackageSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Joki Push MMR Hero Rising Star', 'star_range' => 'MMR Hero', 'options' => [
                ['label' => '1x Match', 'price' => 20089],
                ['label' => '5x Match', 'price' => 100089],
                ['label' => '10x Match', 'price' => 180089],
            ]],
            ['name' => 'Joki Rank', 'star_range' => 'Grandmaster - Immortal', 'options' => [
                ['label' => 'Grandmaster ke Epic', 'price' => 50000],
                ['label' => 'Epic ke Legend', 'price' => 80000],
                ['label' => 'Legend ke Mythic', 'price' => 120000],
            ]],
        ];

        foreach ($data as $item) {
            $package = JokiPackage::create([
                'name' => $item['name'],
                'star_range' => $item['star_range'],
                'is_active' => true,
            ]);
            foreach ($item['options'] as $i => $opt) {
                $package->options()->create([
                    'label' => $opt['label'],
                    'price' => $opt['price'],
                    'sort_order' => $i,
                    'is_active' => true,
                ]);
            }
        }
    }
}