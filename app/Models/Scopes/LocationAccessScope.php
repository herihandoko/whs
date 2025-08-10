<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use App\Services\LocationAccessService;

class LocationAccessScope implements Scope
{
    protected $locationColumn;
    protected $locationService;

    public function __construct(string $locationColumn = 'lokasi_id')
    {
        $this->locationColumn = $locationColumn;
        $this->locationService = new LocationAccessService();
    }

    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model)
    {
        $this->locationService->applyLocationFilter($builder, $this->locationColumn);
    }
}
