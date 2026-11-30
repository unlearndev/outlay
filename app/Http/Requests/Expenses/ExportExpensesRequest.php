<?php

namespace App\Http\Requests\Expenses;

use App\Enums\ExpenseCategory;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportExpensesRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'category' => ['nullable', Rule::enum(ExpenseCategory::class)],
        ];
    }

    /**
     * The first day of the export. Defaults to the start of this month.
     */
    public function from(): CarbonInterface
    {
        return $this->date('from')?->startOfDay() ?? now()->startOfMonth();
    }

    /**
     * The last day of the export. Defaults to the end of this month.
     */
    public function to(): CarbonInterface
    {
        return $this->date('to')?->endOfDay() ?? now()->endOfMonth();
    }

    public function category(): ?ExpenseCategory
    {
        return $this->enum('category', ExpenseCategory::class);
    }

    /**
     * Keep the original monthly file name when no dates are chosen.
     */
    public function filename(string $team): string
    {
        if (! $this->filled('from') && ! $this->filled('to')) {
            return "expenses-{$team}-{$this->from()->format('Y-m')}.csv";
        }

        return "expenses-{$team}-{$this->from()->toDateString()}-to-{$this->to()->toDateString()}.csv";
    }
}
