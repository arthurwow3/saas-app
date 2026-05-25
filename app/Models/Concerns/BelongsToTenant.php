<?php

namespace App\Models\Concerns;

use App\Support\TenantContext;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::creating(function ($model): void {
            $tenantId = app(TenantContext::class)->id();

            if ($tenantId !== null && empty($model->tenant_id)) {
                $model->tenant_id = $tenantId;
            }
        });

        static::addGlobalScope('tenant', function ($query): void {
            $tenantId = app(TenantContext::class)->id();

            if ($tenantId !== null) {
                $query->where('tenant_id', $tenantId);
            }
        });
    }
}
