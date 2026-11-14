<?php

namespace Database\Factories;

use App\Models\Analysis;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Analysis>
 */
class AnalysisFactory extends Factory
{
    protected $model = Analysis::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'image_path' => 'analyses/'.fake()->uuid().'.jpg',
            'severity' => fake()->optional()->randomElement(['Low', 'Medium', 'Hard']),
            'detections' => [
                [
                    'category' => fake()->randomElement(['mud', 'dust', 'bird_droppings', 'water_spots']),
                    'location' => fake()->randomElement(['hood', 'door', 'bumper', 'roof', 'wheel']),
                ],
            ],
            'confidence' => fake()->optional()->randomFloat(4, 0.5, 0.99),
            'status' => fake()->randomElement(['pending', 'processing', 'completed', 'failed']),
        ];
    }
}
