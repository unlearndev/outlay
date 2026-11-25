<?php

use App\Enums\TeamRole;
use App\Models\Expense;
use App\Models\Team;

beforeEach(function () {
    $this->travelTo('2026-11-18 10:00');
    $this->team = Team::factory()->create(['slug' => 'northwind']);
    $this->owner = memberOf($this->team, TeamRole::Owner);
    $this->member = memberOf($this->team);
});

it('exports this month\'s approved expenses as a CSV', function () {
    Expense::factory()->onTeam($this->team, $this->member)->approved()->create([
        'merchant' => 'Great Western Railway',
        'amount' => 8_640,
        'spent_on' => '2026-11-03',
    ]);
    Expense::factory()->onTeam($this->team, $this->member)->create(['merchant' => 'Still waiting']);
    Expense::factory()->onTeam($this->team, $this->member)->approved()->create([
        'merchant' => 'Last month',
        'spent_on' => '2026-10-28',
    ]);

    $response = $this->actingAs($this->owner)->get(teamUrl('expenses.export', $this->team));

    $response->assertOk()->assertDownload('expenses-northwind-2026-11.csv');

    $csv = $response->streamedContent();

    expect($csv)->toContain('Great Western Railway')
        ->toContain('86.40')
        ->not->toContain('Still waiting')
        ->not->toContain('Last month');
});

it('only lets owners export', function () {
    $this->actingAs($this->member)
        ->get(teamUrl('expenses.export', $this->team))
        ->assertForbidden();

    $this->actingAs(memberOf($this->team, TeamRole::Admin))
        ->get(teamUrl('expenses.export', $this->team))
        ->assertForbidden();
});
