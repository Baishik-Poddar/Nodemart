<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class VendorScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $admin = Auth::guard('admin')->user();
        if (($admin->role ?? null) !== 'vendor') {
            return;
        }

        $vendorId = (int) ($admin->vendor_id ?: $admin->id);
        $builder->where($model->getTable() . '.vendor_id', $vendorId);
    }
}
