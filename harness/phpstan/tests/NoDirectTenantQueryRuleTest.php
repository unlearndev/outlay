<?php

namespace Harness\PHPStan\Tests;

use Harness\PHPStan\NoDirectTenantQueryRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoDirectTenantQueryRule>
 */
final class NoDirectTenantQueryRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoDirectTenantQueryRule($this->createReflectionProvider());
    }

    public function test_it_reports_static_calls_on_tenant_owned_models(): void
    {
        $this->analyse([__DIR__.'/Fixtures/Reported.php'], [
            [$this->message('Invoice', 'query', '$tenant->for(Invoice::class)'), 12],
            [$this->message('Invoice', 'where', '$tenant->for(Invoice::class)->where(...)'), 13],
            [$this->message('Invoice', 'find', '$tenant->for(Invoice::class)->find(...)'), 14],
            [$this->message('Invoice', 'all', '$tenant->for(Invoice::class)->get()'), 15],
            [$this->message('Invoice', 'findOrFail', '$tenant->for(Invoice::class)->findOrFail(...)'), 16],
            [$this->message('Invoice', 'count', '$tenant->for(Invoice::class)->count(...)'), 17],
            [$this->message('CreditNote', 'where', '$tenant->for(CreditNote::class)->where(...)'), 18],
            [$this->message('Invoice', 'query', '$tenant->for(Invoice::class)'), 19],
            [$this->message('Invoice', 'where', '$tenant->for(Invoice::class)->where(...)'), 20],
            [$this->message('Invoice', '...', '$tenant->for(Invoice::class)->...'), 21],
            [$this->message('Invoice', 'overdue', '$tenant->for(Invoice::class)->overdue(...)'), 22],
        ]);
    }

    public function test_it_reports_namespaces_that_only_share_the_tenancy_prefix(): void
    {
        $this->analyse([__DIR__.'/Fixtures/InSimilarNamespace.php'], [
            [$this->message('Invoice', 'query', '$tenant->for(Invoice::class)'), 15],
        ]);
    }

    public function test_it_allows_factories_other_models_and_tenant_query(): void
    {
        $this->analyse([__DIR__.'/Fixtures/NotReported.php'], []);
    }

    public function test_it_allows_a_model_to_query_itself(): void
    {
        $this->analyse([__DIR__.'/Fixtures/Invoice.php', __DIR__.'/Fixtures/CreditNote.php'], []);
    }

    public function test_it_allows_direct_queries_inside_app_tenancy(): void
    {
        $this->analyse([__DIR__.'/Fixtures/InTenancyNamespace.php'], []);
    }

    public function test_the_message_names_the_fix_and_carries_the_identifier(): void
    {
        $errors = $this->gatherAnalyserErrors([__DIR__.'/Fixtures/InSimilarNamespace.php']);

        $this->assertCount(1, $errors);
        $this->assertSame('tenancy.directQuery', $errors[0]->getIdentifier());
        $this->assertStringContainsString('$tenant->for(Invoice::class)', $errors[0]->getMessage());
        $this->assertStringContainsString('another team', $errors[0]->getMessage());
    }

    private function message(string $model, string $method, string $replacement): string
    {
        return sprintf(
            "%1\$s::%2\$s() queries tenant data directly: %1\$s implements App\\Tenancy\\TenantOwned, so this query is not limited to the current team and can show one team another team's data. "
            .'Inject App\Tenancy\TenantQuery $tenant and write %3$s instead.'
            ."\n    💡 See \"Tenant data\" in AGENTS.md. Never filter by team_id by hand.",
            $model,
            $method,
            $replacement,
        );
    }
}
