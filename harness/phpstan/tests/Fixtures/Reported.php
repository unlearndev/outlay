<?php

namespace Harness\PHPStan\Tests\Fixtures;

class Reported
{
    /**
     * @param  class-string<Invoice>  $model
     */
    public function run(string $model, Invoice $invoice, string $method): void
    {
        Invoice::query()->get();
        Invoice::where('status', 'paid')->get();
        Invoice::find(1);
        Invoice::all();
        Invoice::findOrFail(1);
        Invoice::count();
        CreditNote::where('status', 'open')->get();
        $model::query();
        $invoice::where('id', 1);
        Invoice::$method();
        Invoice::overdue();
    }
}
