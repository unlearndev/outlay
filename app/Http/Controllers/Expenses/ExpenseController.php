<?php

namespace App\Http\Controllers\Expenses;

use App\Enums\ExpenseCategory;
use App\Enums\ExpenseStatus;
use App\Enums\TeamPermission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Expenses\StoreExpenseRequest;
use App\Models\Expense;
use App\Support\Money;
use App\Tenancy\TenantQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExpenseController extends Controller
{
    public function index(Request $request, TenantQuery $tenant): Response
    {
        $team = $tenant->team();
        $user = $this->user($request);
        $canReview = $user->hasTeamPermission($team, TeamPermission::ApproveExpenses);
        $search = trim($request->string('search')->value());
        $status = ExpenseStatus::tryFrom($request->string('status')->value());

        $expenses = $tenant->for(Expense::class)
            ->with('user')
            ->when(! $canReview, fn ($query) => $query->whereBelongsTo($user))
            ->when($status, fn ($query, $status) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('merchant', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")))
            ->orderByDesc('spent_on')
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return Inertia::render('expenses/Index', [
            'expenses' => $expenses->map(fn (Expense $expense) => [
                'id' => $expense->id,
                'merchant' => $expense->merchant,
                'description' => $expense->description,
                'category' => $expense->category->label(),
                'amount' => Money::display($expense->amount),
                'spentOn' => $expense->spent_on->toDateString(),
                'status' => $expense->status->value,
                'submittedBy' => $expense->user->name,
                'canReview' => $canReview
                    && $expense->status === ExpenseStatus::Submitted
                    && $expense->user_id !== $user->id,
            ]),
            'filters' => [
                'search' => $search,
                'status' => $status?->value,
            ],
            'canExport' => $user->hasTeamPermission($team, TeamPermission::ExportExpenses),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('expenses/Create', [
            'categories' => ExpenseCategory::options(),
        ]);
    }

    public function store(StoreExpenseRequest $request, TenantQuery $tenant): RedirectResponse
    {
        $expense = new Expense([
            'merchant' => $request->validated('merchant'),
            'description' => $request->validated('description'),
            'category' => $request->validated('category'),
            'amount' => $request->amountInPence(),
            'spent_on' => $request->validated('spent_on'),
        ]);

        $expense->team()->associate($tenant->team());
        $expense->user()->associate($this->user($request));
        $expense->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Expense submitted.')]);

        return to_route('expenses.index');
    }
}
