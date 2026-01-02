<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course; // تأكد إن عندك الموديل Course

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'name' => 'Laravel Apis',
                'slug' => 'laravel-apis',
                'description' => 'Laravel Apis Description',
                'price' => 2000,
                'stripe_price_id' => 'price_1Skm78I2k3R0924Rufvieuf3',
            ],
            [
                'name' => 'Laravel Realtime',
                'slug' => 'laravel-realtime',
                'description' => 'Laravel Realtime Description',
                'price' => 3000,
                'stripe_price_id' => 'price_1Skm7ZI2k3R0924RHI0p1NYE',
            ],
            [
                'name' => 'Livewire',
                'slug' => 'livewire',
                'description' => 'Livewire Description',
                'price' => 4000,
                'stripe_price_id' => 'price_1Skm85I2k3R0924R0dGfVa6s',
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['slug' => $course['slug']],
                $course
            );
        }
    }
}
