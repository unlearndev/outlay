<?php

use App\Enums\TeamRole;
use App\Models\Expense;
use App\Models\Team;
use Inertia\Testing\AssertableInertia as Assert;

it('summarises the team\'s spending this month', function () {
    $this->travelTo('2026-11-18 10:00');
    $team = Team::factory()->create();
    $owner = memberOf($team, TeamRole::Owner);

    Expense::factory()->onTeam($team, $owner)->approved()->create(['amount' => 8_640, 'spent_on' => '2026-11-03']);
    Expense::factory()->onTeam($team, $owner)->approved()->create(['amount' => 1_360, 'spent_on' => '2026-11-10']);
    Expense::factory()->onTeam($team, $owner)->create();

    $this->actingAs($owner)
        ->get(teamUrl('dashboard', $team))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('summary.approvedThisMonth', '£100.00')
            ->where('summary.approvedCount', 2)
            ->where('summary.awaitingApproval', 1));
});
