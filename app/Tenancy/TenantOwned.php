<?php

namespace App\Tenancy;

/**
 * Marks a model whose records belong to a single team.
 *
 * Records of a tenant-owned model must only be read or changed through
 * TenantQuery, so every query is limited to the current team.
 */
interface TenantOwned {}
