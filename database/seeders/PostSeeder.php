<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use Faker\Factory as Faker;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 1000; $i++) {
            Post::create([
                'title'         => $faker->sentence(),
                'description'   => $faker->paragraph(4),
                'view_count'    => $faker->numberBetween(0, 5000),
                'status'        => $faker->randomElement(['draft', 'published']),
                'options'       => $faker->randomElements(
                    ['option_a', 'option_b', 'option_c', 'option_d'], 
                    rand(1, 3)
                ),
                'category'      => $faker->randomElement(['Tech', 'Sport', 'News', 'Life', 'Other']),
                'tags'          => $faker->randomElements(['laravel', 'vue', 'php', 'js', 'css', 'api'], rand(1, 3)),
                'color'         => $faker->hexColor(),
                'publish_date'  => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
                'event_time'    => $faker->dateTime(),
                'image'         => $faker->imageUrl(640, 480, 'nature', true),
                'latitude'      => $faker->latitude(-90, 90),
                'longitude'     => $faker->longitude(-180, 180),
            ]);
        }
    }
}
