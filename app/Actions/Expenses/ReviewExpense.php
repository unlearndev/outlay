<?php

namespace App\Actions\Expenses;

use App\Enums\ExpenseStatus;
use App\Enums\TeamPermission;
use App\Enums\TeamRole;
use App\Models\Expense;
use App\Models\Team;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;

final class ReviewExpense
{
    /**
     * Admins can approve claims up to and including £500. Above that, it needs an owner.
     */
    public const int ADMIN_APPROVAL_LIMIT = 50_000;

    public function approve(Expense $expense, User $reviewer, Team $team): void
    {
        $this->ensureCanReview($expense, $reviewer, $team);

        if ($expense->amount > self::ADMIN_APPROVAL_LIMIT && $reviewer->teamRole($team) !== TeamRole::Owner) {
            throw ValidationException::withMessages([
                'expense' => __('Expenses over £500 need an owner to approve them.'),
            ]);
        }

        $this->record($expense, $reviewer, ExpenseStatus::Approved);
    }

    public function reject(Expense $expense, User $reviewer, Team $team): void
    {
        $this->ensureCanReview($expense, $reviewer, $team);

        $this->record($expense, $reviewer, ExpenseStatus::Rejected);
    }

    private function ensureCanReview(Expense $expense, User $reviewer, Team $team): void
    {
        if (! $reviewer->hasTeamPermission($team, TeamPermission::ApproveExpenses)) {
            throw new AuthorizationException(__('You can\'t review expenses on this team.'));
        }

        if ($expense->user_id === $reviewer->id) {
            throw ValidationException::withMessages([
                'expense' => __('You can\'t review your own expense.'),
            ]);
        }

        if ($expense->status !== ExpenseStatus::Submitted) {
            throw ValidationException::withMessages([
                'expense' => __('This expense has already been reviewed.'),
            ]);
        }
    }

    private function record(Expense $expense, User $reviewer, ExpenseStatus $status): void
    {
        $expense->forceFill([
            'status' => $status,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ])->save();
    }
}
