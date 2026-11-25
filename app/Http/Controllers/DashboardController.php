<?php

namespace App\Http\Controllers;

use App\Enums\ExpenseCategory;
use App\Enums\ExpenseStatus;
use App\Models\Expense;
use App\Models\TeamInvitation;
use App\Support\Money;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $this->user($request);
        $email = strtolower($user->email);

        $pendingInvitations = TeamInvitation::query()
            ->with(['inviter', 'team'])
            ->whereRaw('LOWER(email) = ?', [$email])
            ->whereNull('accepted_at')
            ->where(fn ($query) => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>=', now()))
            ->latest()
            ->get()
            ->map(fn (TeamInvitation $invitation) => [
                'code' => $invitation->code,
                'inviterName' => $invitation->inviter->name,
                'team' => [
                    'name' => $invitation->team->name,
                    'slug' => $invitation->team->slug,
                ],
            ]);

        $thisMonth = [now()->startOfMonth(), now()->endOfMonth()];

        $approvedThisMonth = Expense::query()
            ->where('team_id', $user->current_team_id)
            ->where('status', ExpenseStatus::Approved)
            ->whereBetween('spent_on', $thisMonth)
            ->get(['category', 'amount']);

        $awaitingApproval = Expense::query()
            ->where('team_id', $user->current_team_id)
            ->where('status', ExpenseStatus::Submitted)
            ->count();

        return Inertia::render('Dashboard', [
            'pendingInvitations' => $pendingInvitations,
            'summary' => [
                'approvedThisMonth' => Money::format((int) $approvedThisMonth->sum('amount')),
                'approvedCount' => $approvedThisMonth->count(),
                'awaitingApproval' => $awaitingApproval,
                'byCategory' => collect(ExpenseCategory::cases())
                    ->map(fn (ExpenseCategory $category) => [
                        'category' => $category->label(),
                        'amount' => Money::format((int) $approvedThisMonth
                            ->where('category', $category)
                            ->sum('amount')),
                    ])
                    ->values(),
            ],
        ]);
    }
}
