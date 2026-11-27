<?php

namespace Harness\PHPStan;

use PhpParser\Node;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Enforces "Tenant data" in AGENTS.md: tenant-owned models are only queried
 * through App\Tenancy\TenantQuery, never with a static call on the model.
 *
 * @implements Rule<StaticCall>
 */
final class NoDirectTenantQueryRule implements Rule
{
    private const TENANT_OWNED = 'App\Tenancy\TenantOwned';

    private const TENANCY_NAMESPACE = 'App\Tenancy\\';

    /** Static calls that don't query tenant data. */
    private const ALLOWED_METHODS = ['factory'];

    public function __construct(private ReflectionProvider $reflectionProvider) {}

    public function getNodeType(): string
    {
        return StaticCall::class;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->name instanceof Identifier && in_array($node->name->toLowerString(), self::ALLOWED_METHODS, true)) {
            return [];
        }

        if ($scope->getNamespace() !== null && str_starts_with($scope->getNamespace().'\\', self::TENANCY_NAMESPACE)) {
            return [];
        }

        if (! $this->reflectionProvider->hasClass(self::TENANT_OWNED)) {
            return [];
        }

        $errors = [];

        foreach ($this->calledClassNames($node, $scope) as $className) {
            if (! $this->reflectionProvider->hasClass($className)) {
                continue;
            }

            $class = $this->reflectionProvider->getClass($className);

            if (! $class->implementsInterface(self::TENANT_OWNED)) {
                continue;
            }

            if ($scope->isInClass() && $scope->getClassReflection()->getName() === $class->getName()) {
                continue;
            }

            $errors[] = $this->error($class->getName(), $node);
        }

        return $errors;
    }

    /**
     * @return list<string>
     */
    private function calledClassNames(StaticCall $node, Scope $scope): array
    {
        if ($node->class instanceof Name) {
            return [$scope->resolveName($node->class)];
        }

        // $model::query(), where $model holds a class-string or an instance.
        $type = $scope->getType($node->class);

        return array_values(array_unique([
            ...$type->getObjectClassNames(),
            ...$type->getClassStringObjectType()->getObjectClassNames(),
        ]));
    }

    private function error(string $className, StaticCall $node): IdentifierRuleError
    {
        $short = substr((string) strrchr('\\'.$className, '\\'), 1);
        $method = $node->name instanceof Identifier ? $node->name->toString() : null;

        return RuleErrorBuilder::message(sprintf(
            '%1$s::%2$s() queries tenant data directly: %1$s implements App\Tenancy\TenantOwned, so this query is not limited to the current team and can show one team another team\'s data. '
            .'Inject App\Tenancy\TenantQuery $tenant and write %3$s instead.',
            $short,
            $method ?? '...',
            $this->replacement($short, $method),
        ))
            ->identifier('tenancy.directQuery')
            ->tip('See "Tenant data" in AGENTS.md. Never filter by team_id by hand.')
            ->build();
    }

    /**
     * What to write instead, e.g. $tenant->for(Expense::class)->where(...).
     */
    private function replacement(string $short, ?string $method): string
    {
        $for = '$tenant->for('.$short.'::class)';

        return match ($method === null ? null : strtolower($method)) {
            'query' => $for,
            'all' => $for.'->get()',
            null => $for.'->...',
            default => $for.'->'.$method.'(...)',
        };
    }
}
