<?php

namespace App\Traits;

use App\Models\MasterDataLokasi;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasLocations
{
    /**
     * Get the locations that belong to this role.
     */
    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(MasterDataLokasi::class, 'role_locations', 'role_id', 'location_id');
    }

    /**
     * Assign locations to this role.
     */
    public function assignLocations($locationIds)
    {
        return $this->locations()->sync($locationIds);
    }

    /**
     * Remove locations from this role.
     */
    public function removeLocations($locationIds)
    {
        return $this->locations()->detach($locationIds);
    }

    /**
     * Check if role has access to a specific location.
     */
    public function hasLocationAccess($locationId)
    {
        return $this->locations()->where('master_data_lokasi.id', $locationId)->exists();
    }
}
