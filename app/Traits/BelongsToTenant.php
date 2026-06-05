<?php

namespace App\Traits;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Session;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant()
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (Session::has('tenant_id')) {
                $builder->where('tenant_id', Session::get('tenant_id'));
            }
        });

        static::creating(function ($model) {
            if (Session::has('tenant_id') && ! $model->tenant_id) {
                $model->tenant_id = Session::get('tenant_id');
            }
        });
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
