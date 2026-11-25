<?php

use App\Enums\TeamRole;
use App\Models\Expense;
use App\Models\Team;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->travelTo('2026-11-18 10:00');
    $this->team = Team::factory()->create();
    $this->admin = memberOf($this->team, TeamRole::Admin);
    $this->member = memberOf($this->team);
    $this->colleague = memberOf($this->team);
});

it('shows members only their own expenses', function () {
    Expense::factory()->onTeam($this->team, $this->member)->create(['merchant' => 'Mine']);
    Expense::factory()->onTeam($this->team, $this->colleague)->create(['merchant' => 'Theirs']);

    $this->actingAs($this->member)
        ->get(teamUrl('expenses.index', $this->team))
        ->assertInertia(fn (Assert $page) => $page
            ->component('expenses/Index')
            ->has('expenses', 1)
            ->where('expenses.0.merchant', 'Mine'));
});

it('shows admins every expense on the team', function () {
    Expense::factory()->onTeam($this->team, $this->member)->create();
    Expense::factory()->onTeam($this->team, $this->colleague)->create();

    $this->actingAs($this->admin)
        ->get(teamUrl('expenses.index', $this->team))
        ->assertInertia(fn (Assert $page) => $page->has('expenses', 2));
});

it('searches by merchant and description', function () {
    Expense::factory()->onTeam($this->team, $this->member)->create(['merchant' => 'Costa Coffee', 'description' => 'Client meeting']);
    Expense::factory()->onTeam($this->team, $this->member)->create(['merchant' => 'Uber', 'description' => 'Coffee run']);
    Expense::factory()->onTeam($this->team, $this->member)->create(['merchant' => 'Figma', 'description' => 'Licence']);

    $this->actingAs($this->admin)
        ->get(teamUrl('expenses.index', $this->team, ['search' => 'coffee']))
        ->assertInertia(fn (Assert $page) => $page->has('expenses', 2));
});
