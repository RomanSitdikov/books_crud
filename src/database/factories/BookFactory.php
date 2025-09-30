<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BookFactory extends Factory
{
    public function definition(): array
    {
        $filename = (string) Str::uuid() . '.jpg';

        $imageContents = file_get_contents("https://picsum.photos/300/400");

        Storage::disk('public')->put("books/{$filename}", $imageContents);

        return [
            'title' => $this->faker->sentence(3),
            'short_description' => $this->faker->paragraph(),
            'published_at' => $this->faker->dateTimeBetween('-10 years', 'now'),
            'image_path' => "storage/books/{$filename}",
        ];
    }
}
