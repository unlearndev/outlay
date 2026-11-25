<?php

namespace App\Http\Controllers\Expenses;

use App\Actions\Expenses\ReviewExpense;
use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Tenancy\TenantQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReviewExpenseController extends Controller
{
    public function approve(Request $request, TenantQuery $tenant, ReviewExpense $review, int $expense): RedirectResponse
    {
        $review->approve(
            $tenant->for(Expense::class)->findOrFail($expense),
            $this->user($request),
            $tenant->team(),
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Expense approved.')]);

        return back();
    }

    public function reject(Request $request, TenantQuery $tenant, ReviewExpense $review, int $expense): RedirectResponse
    {
        $review->reject(
            $tenant->for(Expense::class)->findOrFail($expense),
            $this->user($request),
            $tenant->team(),
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Expense rejected.')]);

        return back();
    }
}
