<?php

use App\Enums\ExpenseCategory;
use App\Enums\ExpenseStatus;
use App\Models\Expense;
use App\Models\Team;

beforeEach(function () {
    $this->travelTo('2026-11-18 10:00');
    $this->team = Team::factory()->create();
    $this->member = memberOf($this->team);
});

it('lets a member submit an expense', function () {
    $this->actingAs($this->member)
        ->post(teamUrl('expenses.store', $this->team), [
            'merchant' => 'Great Western Railway',
            'description' => 'Train to Bristol',
            'category' => ExpenseCategory::Travel->value,
            'amount' => '86.40',
            'spent_on' => '2026-11-17',
        ])
        ->assertRedirect(teamUrl('expenses.index', $this->team));

    $expense = Expense::sole();

    expect($expense->team_id)->toBe($this->team->id)
        ->and($expense->user_id)->toBe($this->member->id)
        ->and($expense->amount)->toBe(8640)
        ->and($expense->status)->toBe(ExpenseStatus::Submitted);
});

it('rejects an amount of zero', function () {
    $this->actingAs($this->member)
        ->post(teamUrl('expenses.store', $this->team), [
            'merchant' => 'Pret A Manger',
            'category' => ExpenseCategory::Meals->value,
            'amount' => '0',
            'spent_on' => '2026-11-17',
        ])
        ->assertSessionHasErrors('amount');

    expect(Expense::count())->toBe(0);
});

it('rejects a date in the future', function () {
    $this->actingAs($this->member)
        ->post(teamUrl('expenses.store', $this->team), [
            'merchant' => 'Pret A Manger',
            'category' => ExpenseCategory::Meals->value,
            'amount' => '12.50',
            'spent_on' => '2026-11-19',
        ])
        ->assertSessionHasErrors('spent_on');
});
