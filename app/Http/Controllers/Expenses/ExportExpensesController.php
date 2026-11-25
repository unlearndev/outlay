<?php

namespace App\Http\Controllers\Expenses;

use App\Enums\ExpenseStatus;
use App\Enums\TeamPermission;
use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Tenancy\TenantQuery;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportExpensesController extends Controller
{
    /**
     * Download this month's approved expenses as a CSV, for the team's owner.
     */
    public function __invoke(Request $request, TenantQuery $tenant): StreamedResponse
    {
        $team = $tenant->team();

        abort_unless($this->user($request)->hasTeamPermission($team, TeamPermission::ExportExpenses), 403);

        $from = now()->startOfMonth();
        $to = now()->endOfMonth();

        $expenses = $tenant->for(Expense::class)
            ->with('user')
            ->where('status', ExpenseStatus::Approved)
            ->whereBetween('spent_on', [$from, $to])
            ->orderBy('spent_on')
            ->get();

        return response()->streamDownload(function () use ($expenses) {
            $csv = fopen('php://output', 'w');

            if ($csv === false) {
                return;
            }

            fputcsv($csv, ['Date', 'Merchant', 'Description', 'Category', 'Submitted by', 'Amount'], escape: '');

            foreach ($expenses as $expense) {
                fputcsv($csv, [
                    $expense->spent_on->toDateString(),
                    $expense->merchant,
                    $expense->description,
                    $expense->category->label(),
                    $expense->user->name,
                    number_format($expense->amount / 100, 2, '.', ''),
                ], escape: '');
            }

            fclose($csv);
        }, "expenses-{$team->slug}-{$from->format('Y-m')}.csv", ['Content-Type' => 'text/csv']);
    }
}
