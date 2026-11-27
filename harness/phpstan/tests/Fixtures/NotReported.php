<?php

namespace Harness\PHPStan\Tests\Fixtures;

use App\Tenancy\TenantQuery;

class NotReported
{
    public function run(TenantQuery $tenant): void
    {
        Invoice::factory()->create();
        CreditNote::factory()->count(3)->make();
        $tenant->for(Invoice::class)->where('status', 'paid')->get();
        Note::query()->get();
        Note::where('id', 1)->first();
        $class = Invoice::class;
    }
}
