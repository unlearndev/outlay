<?php

namespace Database\Seeders;

use App\Enums\ExpenseCategory;
use App\Enums\ExpenseStatus;
use App\Enums\TeamRole;
use App\Models\Expense;
use App\Models\Team;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

/**
 * Two companies with synthetic data. Every password is "password".
 *
 * Northwind Studio is the team we demo with. Acme Analytics is another
 * tenant on the same database: none of its records should ever reach Northwind.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $northwind = Team::factory()->create(['name' => 'Northwind Studio', 'slug' => 'northwind']);
        $priya = $this->member($northwind, 'Priya Shah', 'priya@northwind.test', TeamRole::Owner);
        $tom = $this->member($northwind, 'Tom Becker', 'tom@northwind.test', TeamRole::Admin);
        $sam = $this->member($northwind, 'Sam Ito', 'sam@northwind.test', TeamRole::Member);

        $acme = Team::factory()->create(['name' => 'Acme Analytics', 'slug' => 'acme']);
        $jordan = $this->member($acme, 'Jordan Reyes', 'jordan@acme.test', TeamRole::Owner);
        $lee = $this->member($acme, 'Lee Okafor', 'lee@acme.test', TeamRole::Member);

        $this->expenses($northwind, $tom, [
            [$sam, 'Great Western Railway', 'Train to the Bristol client workshop', ExpenseCategory::Travel, 8_640, 2, ExpenseStatus::Approved],
            [$sam, 'Pret A Manger', 'Lunch with the Hallam team', ExpenseCategory::Meals, 2_315, 3, ExpenseStatus::Approved],
            [$tom, 'Figma', 'Professional plan, November', ExpenseCategory::Software, 1_500, 1, ExpenseStatus::Approved],
            [$sam, 'Apple', 'USB-C hub for the meeting room', ExpenseCategory::Equipment, 7_900, 4, ExpenseStatus::Approved],
            [$priya, 'Premier Inn', 'Bristol, one night', ExpenseCategory::Travel, 11_200, 2, ExpenseStatus::Approved],
            [$sam, 'Uber', 'Station to client office', ExpenseCategory::Travel, 1_840, 5, ExpenseStatus::Approved],
            [$sam, 'Dishoom', 'Team lunch after the launch', ExpenseCategory::Meals, 14_350, 6, ExpenseStatus::Submitted],
            [$sam, 'Amazon', 'Whiteboard markers and sticky notes', ExpenseCategory::Other, 2_699, 7, ExpenseStatus::Submitted],
            [$tom, 'Linear', 'Annual plan', ExpenseCategory::Software, 64_800, 8, ExpenseStatus::Submitted],
            [$sam, 'Costa Coffee', 'Coffee with a candidate', ExpenseCategory::Meals, 890, 8, ExpenseStatus::Submitted],
            [$sam, 'Currys', 'Second monitor', ExpenseCategory::Equipment, 18_999, 5, ExpenseStatus::Rejected],
        ]);

        $this->expenses($acme, $jordan, [
            [$lee, 'British Airways', 'Flight to the Lisbon offsite', ExpenseCategory::Travel, 38_200, 2, ExpenseStatus::Approved],
            [$lee, 'Hotel Avenida', 'Lisbon offsite, three nights', ExpenseCategory::Travel, 54_600, 3, ExpenseStatus::Approved],
            [$jordan, 'Lambda Cloud', 'GPU credits for the churn model', ExpenseCategory::Software, 92_000, 4, ExpenseStatus::Approved],
            [$lee, 'Costa Coffee', 'Coffee supplies for the office', ExpenseCategory::Meals, 4_250, 5, ExpenseStatus::Approved],
            [$lee, 'Tesco', 'Snacks for the analytics review', ExpenseCategory::Meals, 1_975, 6, ExpenseStatus::Submitted],
        ]);
    }

    private function member(Team $team, string $name, string $email, TeamRole $role): User
    {
        $user = User::factory()->create(['name' => $name, 'email' => $email]);

        $team->members()->attach($user, ['role' => $role->value]);
        $user->switchTeam($team);

        return $user;
    }

    /**
     * @param  list<array{User, string, string, ExpenseCategory, int, int, ExpenseStatus}>  $rows
     */
    private function expenses(Team $team, User $reviewer, array $rows): void
    {
        foreach ($rows as [$user, $merchant, $description, $category, $amount, $day, $status]) {
            $expense = new Expense([
                'user_id' => $user->id,
                'merchant' => $merchant,
                'description' => $description,
                'category' => $category,
                'amount' => $amount,
                'spent_on' => $this->thisMonth($day),
            ]);

            $expense->team()->associate($team);
            $expense->forceFill([
                'status' => $status,
                'reviewed_by' => $status === ExpenseStatus::Submitted ? null : $reviewer->id,
                'reviewed_at' => $status === ExpenseStatus::Submitted ? null : now(),
            ]);
            $expense->save();
        }
    }

    /**
     * A day this month, never in the future, so the seed data looks the same whenever it runs.
     */
    private function thisMonth(int $day): CarbonImmutable
    {
        return now()->startOfMonth()->addDays($day - 1)->min(now()->startOfDay());
    }
}
