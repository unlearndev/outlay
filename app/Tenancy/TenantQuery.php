<?php

namespace App\Tenancy;

use App\Models\Team;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use LogicException;

/**
 * The approved way to query tenant-owned records.
 *
 * Every query it starts is limited to the current team: the team in the
 * URL, which EnsureTeamMembership has already checked the user belongs to.
 *
 *     $tenant->for(Expense::class)->where('status', 'approved')->get();
 */
final readonly class TenantQuery
{
    public function __construct(private Request $request) {}

    public function team(): Team
    {
        $team = $this->request->user()?->currentTeam;

        if (! $team instanceof Team) {
            throw new LogicException('TenantQuery needs a signed-in user with a current team.');
        }

        return $team;
    }

    /**
     * Start a query for a tenant-owned model, limited to the current team.
     *
     * @template TModel of Model&TenantOwned
     *
     * @param  class-string<TModel>  $model
     * @return Builder<TModel>
     */
    public function for(string $model): Builder
    {
        return $model::query()->whereBelongsTo($this->team(), 'team');
    }
}
