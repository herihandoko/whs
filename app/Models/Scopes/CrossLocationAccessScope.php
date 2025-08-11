<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use App\Services\LocationAccessService;

class CrossLocationAccessScope implements Scope
{
    protected $sendingColumn;
    protected $receivingColumn;
    protected $locationService;

    public function __construct(string $sendingColumn = 'sending_lokasi_id', string $receivingColumn = 'receiving_lokasi_id')
    {
        $this->sendingColumn = $sendingColumn;
        $this->receivingColumn = $receivingColumn;
        $this->locationService = new LocationAccessService();
    }

    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model)
    {
        $this->locationService->applyCrossLocationFilter($builder, $this->sendingColumn, $this->receivingColumn);
    }
}
