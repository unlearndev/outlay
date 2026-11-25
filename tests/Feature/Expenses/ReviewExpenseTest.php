<?php

use App\Enums\ExpenseStatus;
use App\Enums\TeamRole;
use App\Models\Expense;
use App\Models\Team;

beforeEach(function () {
    $this->team = Team::factory()->create();
    $this->owner = memberOf($this->team, TeamRole::Owner);
    $this->admin = memberOf($this->team, TeamRole::Admin);
    $this->member = memberOf($this->team);
});

it('lets an admin approve a colleague\'s expense', function () {
    $expense = Expense::factory()->onTeam($this->team, $this->member)->create(['amount' => 12_000]);

    $this->actingAs($this->admin)
        ->post(teamUrl('expenses.approve', $this->team, ['expense' => $expense->id]))
        ->assertSessionHasNoErrors();

    expect($expense->fresh()->status)->toBe(ExpenseStatus::Approved)
        ->and($expense->fresh()->reviewed_by)->toBe($this->admin->id);
});

it('lets an admin reject a colleague\'s expense', function () {
    $expense = Expense::factory()->onTeam($this->team, $this->member)->create();

    $this->actingAs($this->admin)
        ->post(teamUrl('expenses.reject', $this->team, ['expense' => $expense->id]))
        ->assertSessionHasNoErrors();

    expect($expense->fresh()->status)->toBe(ExpenseStatus::Rejected);
});

it('stops anyone approving their own expense', function () {
    $expense = Expense::factory()->onTeam($this->team, $this->admin)->create(['amount' => 2_000]);

    $this->actingAs($this->admin)
        ->post(teamUrl('expenses.approve', $this->team, ['expense' => $expense->id]))
        ->assertSessionHasErrors('expense');

    expect($expense->fresh()->status)->toBe(ExpenseStatus::Submitted);
});

it('needs an owner to approve anything over £500', function () {
    $expense = Expense::factory()->onTeam($this->team, $this->member)->create(['amount' => 64_800]);

    $this->actingAs($this->admin)
        ->post(teamUrl('expenses.approve', $this->team, ['expense' => $expense->id]))
        ->assertSessionHasErrors('expense');

    $this->actingAs($this->owner)
        ->post(teamUrl('expenses.approve', $this->team, ['expense' => $expense->id]))
        ->assertSessionHasNoErrors();

    expect($expense->fresh()->status)->toBe(ExpenseStatus::Approved);
});

it('does not let members review expenses', function () {
    $expense = Expense::factory()->onTeam($this->team, $this->admin)->create();

    $this->actingAs($this->member)
        ->post(teamUrl('expenses.approve', $this->team, ['expense' => $expense->id]))
        ->assertForbidden();
});
