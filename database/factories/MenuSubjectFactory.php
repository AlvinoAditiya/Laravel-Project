<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MenuSubject>
 */
class MenuSubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Matematika',
                'Bahasa Indonesia',
                'Bahasa Jawa',
                'Sejarah',
                'Informatika',
            ]),
            'description' => fake()->randomElement([
                'Pelajaran yang membahas angka, rumus, dan cara berpikir logis.',
                'Mempelajari cara berbicara dan menulis bahasa Indonesia dengan baik.',
                'Belajar mengenal bahasa dan budaya Jawa dalam kehidupan sehari-hari.',
                'Membahas peristiwa dan tokoh penting dalam perjalanan sejarah bangsa.',
                'Belajar tentang komputer, teknologi, dan dasar-dasar pemrograman.',
            ]),
        ];
    }
}
