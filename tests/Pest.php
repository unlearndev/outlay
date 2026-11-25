<?php

use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/**
 * A user who belongs to the team with the given role, with the team as their current team.
 */
function memberOf(Team $team, TeamRole $role = TeamRole::Member): User
{
    $user = User::factory()->create();

    $team->members()->attach($user, ['role' => $role->value]);
    $user->switchTeam($team);

    return $user;
}

/**
 * A URL for a route that sits under the team prefix.
 *
 * @param  array<string, mixed>  $parameters
 */
function teamUrl(string $name, Team $team, array $parameters = []): string
{
    return route($name, ['current_team' => $team->slug, ...$parameters]);
}
