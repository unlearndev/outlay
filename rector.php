<?php

declare(strict_types=1);

use App\Support\Money;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\ValueObject\MethodCallRename;

/*
 * One rule only: Money::format() is deprecated, so every call becomes
 * Money::display(). `composer check:refactor` fails if an old call comes back.
 */
return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap/app.php',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    ->withConfiguredRule(RenameMethodRector::class, [
        new MethodCallRename(Money::class, 'format', 'display'),
    ]);
