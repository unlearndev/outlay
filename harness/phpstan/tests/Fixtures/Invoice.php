<?php

namespace Harness\PHPStan\Tests\Fixtures;

use App\Tenancy\TenantOwned;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A tenant-owned model. It may query itself.
 */
class Invoice extends Model implements TenantOwned
{
    use HasFactory;

    /**
     * @return Builder<static>
     */
    public static function overdue(): Builder
    {
        return static::query()->where('due_on', '<', now());
    }

    public static function latestNumber(): mixed
    {
        return self::max('number');
    }
}
