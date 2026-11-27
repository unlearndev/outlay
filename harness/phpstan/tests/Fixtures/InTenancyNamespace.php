<?php

namespace App\Tenancy;

use Harness\PHPStan\Tests\Fixtures\Invoice;

/**
 * App\Tenancy is where tenant-limited queries are built, so it may query directly.
 */
class FixtureTenantScope
{
    public function run(): void
    {
        Invoice::query()->get();
        Invoice::where('team_id', 1)->get();
    }
}
