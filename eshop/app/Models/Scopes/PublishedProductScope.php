<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class PublishedProductScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (Auth::guard('admin')->check()) {
            return;
        }

        $builder->where($model->getTable() . '.status', 1);
    }
}
