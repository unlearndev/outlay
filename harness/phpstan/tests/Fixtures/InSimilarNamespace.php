<?php

namespace App\TenancyReports;

use Harness\PHPStan\Tests\Fixtures\Invoice as Bill;

/**
 * Only App\Tenancy itself is exempt, not a namespace that shares its prefix.
 * The model is imported under an alias; the message still names the model.
 */
class FixtureReport
{
    public function run(): void
    {
        Bill::query()->get();
    }
}
