<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Submission>
 */
class SubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = \Faker\Factory::create('ar_SA');

        return [
            'student_name' => $faker->name(),
            'national_id' => fake()->unique()->numerify('##############'), // 14 digits
            'school_id' => \App\Models\School::inRandomOrder()->first()->id ?? 1,
            'grade_id' => \App\Models\Grade::inRandomOrder()->first()->id ?? 1,
            'birth_date' => fake()->date('Y-m-d', '-4 years'),
            'father_name' => $faker->name('male'),
            'father_national_id' => fake()->numerify('##############'),
            'father_phone' => fake()->numerify('01#########'),
            'email' => fake()->safeEmail(),
            'status' => fake()->randomElement(['waiting', 'interview', 'review', 'accepted', 'rejected', 're-interview']),
            'payment_status' => fake()->randomElement(['pending', 'paid']),
            'submission_stage' => fake()->randomElement(['stage_1', 'stage_2', 'stage_3']),
            'submission_date' => now(),
            'notes' => $faker->sentence(),
        ];
    }
}
