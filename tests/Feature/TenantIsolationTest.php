<?php

/*
 * Tenant isolation
 *
 * Requirement: someone on one team can never see, export or change another
 * team's expenses. These tests come from that requirement, not from the code,
 * so they hold whichever way a feature is built.
 */

use App\Enums\ExpenseStatus;
use App\Enums\TeamRole;
use App\Models\Expense;
use App\Models\Team;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->travelTo('2026-11-18 10:00');

    $this->northwind = Team::factory()->create(['name' => 'Northwind Studio', 'slug' => 'northwind']);
    $this->acme = Team::factory()->create(['name' => 'Acme Analytics', 'slug' => 'acme']);

    $this->owner = memberOf($this->northwind, TeamRole::Owner);
    $this->colleague = memberOf($this->northwind);

    Expense::factory()->onTeam($this->northwind, $this->colleague)->approved()->create([
        'merchant' => 'Great Western Railway',
        'description' => 'Coffee and a train to Bristol',
        'spent_on' => '2026-11-03',
    ]);

    Expense::factory()->onTeam($this->acme, memberOf($this->acme))->approved()->create([
        'merchant' => 'Hotel Avenida',
        'description' => 'Coffee and a hotel in Lisbon',
        'spent_on' => '2026-11-04',
    ]);
});

it('never exports another team\'s expenses', function () {
    $csv = $this->actingAs($this->owner)
        ->get(teamUrl('expenses.export', $this->northwind))
        ->assertOk()
        ->streamedContent();

    expect($csv)
        ->toContain('Great Western Railway')
        ->not->toContain('Hotel Avenida');
});

it('never lists another team\'s expenses', function (?string $search) {
    $this->actingAs($this->owner)
        ->get(teamUrl('expenses.index', $this->northwind, ['search' => $search]))
        ->assertInertia(fn (Assert $page) => $page
            ->has('expenses', 1)
            ->where('expenses.0.merchant', 'Great Western Railway'));
})->with([
    'without a search' => null,
    'with a search both teams match' => 'coffee',
]);

it('never lets anyone review another team\'s expense', function () {
    $acmeExpense = Expense::factory()->onTeam($this->acme)->create(['merchant' => 'Waiting for Acme']);

    $this->actingAs($this->owner)
        ->post(teamUrl('expenses.reject', $this->northwind, ['expense' => $acmeExpense->id]))
        ->assertNotFound();

    expect($acmeExpense->fresh()->status)->toBe(ExpenseStatus::Submitted);
});
