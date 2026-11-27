<?php

namespace App\Http\Controllers\Expenses;

use App\Enums\ExpenseStatus;
use App\Enums\TeamPermission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Expenses\ExportExpensesRequest;
use App\Models\Expense;
use App\Support\Money;
use App\Tenancy\TenantQuery;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportExpensesController extends Controller
{
    /**
     * Download approved expenses as a CSV, for the team's owner.
     *
     * Owners can pick the period and a category. With no period chosen,
     * the export covers this month, as before.
     */
    public function __invoke(ExportExpensesRequest $request, TenantQuery $tenant): StreamedResponse
    {
        $user = $this->user($request);
        $team = $user->currentTeam;

        abort_unless($team !== null && $user->hasTeamPermission($team, TeamPermission::ExportExpenses), 403);

        $expenses = $tenant->for(Expense::class)
            ->with('user')
            ->where('status', ExpenseStatus::Approved)
            ->whereBetween('spent_on', [$request->from(), $request->to()])
            ->when($request->category(), fn ($query, $category) => $query->where('category', $category->value()))
            ->orderBy('spent_on')
            ->get();

        return response()->streamDownload(function () use ($expenses) {
            $csv = fopen('php://output', 'w');

            if ($csv === false) {
                return;
            }

            fputcsv($csv, ['Date', 'Merchant', 'Description', 'Category', 'Submitted by', 'Amount'], escape: '');

            $total = 0;
            foreach ($expenses as $expense) {
                $total += $expense->amount;
                fputcsv($csv, [
                    $expense->spent_on->toDateString(),
                    $expense->merchant,
                    $expense->description,
                    $expense->category->label(),
                    $expense->user->name,
                    number_format($expense->amount / 100, 2, '.', ''),
                ], escape: '');
            }

            if ($expenses->isNotEmpty()) {
                fputcsv($csv, ['Total', '', '', '', '', Money::format($total)], escape: '');
            }

            fclose($csv);
        }, $request->filename($team->slug), ['Content-Type' => 'text/csv']);
    }
}
