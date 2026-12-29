<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Widget;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Widget>
 */
class WidgetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Some values are left empty so "no value" filters can be tested
        $department = fake()->optional(0.8)->randomElement(array_keys(Widget::DEPARTMENTS));
        $createdAt = fake()->dateTimeBetween('-18 months');

        return [
            'user_id' => User::factory(),
            'code' => fake()->unique()->bothify(($department ?? 'NON') . '-#####'),
            'name' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(),
            'department' => $department,
            'status' => fake()->optional(0.8)->randomElement(array_keys(Widget::STATUS)),
            'is_active' => fake()->boolean(),
            'price' => fake()->optional(0.8)->numberBetween(500, 100000),
            'published_at' => fake()->optional(0.8)->dateTimeBetween($createdAt),
            'created_at' => $createdAt,
        ];
    }
}
