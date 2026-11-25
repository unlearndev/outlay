<?php

namespace Database\Factories;

use App\Enums\ExpenseCategory;
use App\Enums\ExpenseStatus;
use App\Models\Expense;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),
            'user_id' => User::factory(),
            'merchant' => fake()->company(),
            'description' => fake()->sentence(4),
            'category' => fake()->randomElement(ExpenseCategory::cases()),
            'amount' => fake()->numberBetween(500, 40_000),
            'spent_on' => now()->startOfMonth()->addDays(fake()->numberBetween(0, 9)),
            'status' => ExpenseStatus::Submitted,
        ];
    }

    /**
     * Put the expense on a team, submitted by one of its members.
     */
    public function onTeam(Team $team, ?User $user = null): static
    {
        return $this->state(fn () => [
            'team_id' => $team->id,
            'user_id' => $user->id ?? $team->members()->firstOrFail()->id,
        ]);
    }

    public function approved(?User $reviewer = null): static
    {
        return $this->state(fn () => [
            'status' => ExpenseStatus::Approved,
            'reviewed_by' => $reviewer?->id,
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(?User $reviewer = null): static
    {
        return $this->state(fn () => [
            'status' => ExpenseStatus::Rejected,
            'reviewed_by' => $reviewer?->id,
            'reviewed_at' => now(),
        ]);
    }
}
