<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\Criterion;
use App\Models\Evaluation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Evaluation>
 */
class EvaluationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\Evaluation>
     */
    protected $model = Evaluation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'criterion_id' => Criterion::factory(),
            'candidate_a_id' => Candidate::factory(),
            'candidate_b_id' => Candidate::factory(),
            'comparison_value' => fake()->randomFloat(2, 0.11, 9),
        ];
    }
}