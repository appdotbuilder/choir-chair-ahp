<?php

namespace Database\Factories;

use App\Models\Criterion;
use App\Models\CriteriaComparison;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CriteriaComparison>
 */
class CriteriaComparisonFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\CriteriaComparison>
     */
    protected $model = CriteriaComparison::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'criterion_a_id' => Criterion::factory(),
            'criterion_b_id' => Criterion::factory(),
            'comparison_value' => fake()->randomFloat(2, 0.11, 9),
        ];
    }
}