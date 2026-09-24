<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'image' => fake()->boolean(60) ? $this->downloadImage() : null,
            'title' => fake()->sentence,
            'text' => fake()->realText(4000),
        ];
    }

    public function downloadImage(): string
    {
        $contents = file_get_contents('https://random-image-pepebigotes.vercel.app/api/random-image');
        $fileName = uniqid().'.jpg';
        $path = "posts/$fileName";

        Storage::put($path, $contents);

        return $path;
    }
}
