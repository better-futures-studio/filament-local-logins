<?php

namespace BetterFuturesStudio\FilamentLocalLogins\Tests\Fixtures;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'email' => fake()->unique()->safeEmail(),
            'password' => bcrypt('password'),
        ];
    }

    public function withoutPanelAccess(): static
    {
        return $this->state(['can_access_panel' => false]);
    }
}
