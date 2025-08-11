<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Models\MasterDataLokasi;
use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;

class LocationAccessService
{
    /**
     * Get accessible location IDs for the current user
     */
    public function getAccessibleLocationIds(): array
    {
        $user = Auth::user();
        
        if (!$user) {
            return [];
        }

        // Get locations from user's roles (with locations relationship loaded)
        $locationIds = [];
        $userRoleIds = $user->roles->pluck('id')->toArray();
        $userRoles = Role::with('locations')->whereIn('id', $userRoleIds)->get();
        
        foreach ($userRoles as $role) {
            $roleLocationIds = $role->locations->pluck('id')->toArray();
            $locationIds = array_merge($locationIds, $roleLocationIds);
        }

        return array_unique($locationIds);
    }

    /**
     * Get accessible locations for the current user
     */
    public function getAccessibleLocations()
    {
        $locationIds = $this->getAccessibleLocationIds();
        
        if (empty($locationIds)) {
            return collect();
        }

        return MasterDataLokasi::whereIn('id', $locationIds)->orderBy('lokasi_nama')->get();
    }

    /**
     * Check if user has access to a specific location
     */
    public function hasAccessToLocation($locationId): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Check if any of user's roles have access to this location
        $userRoleIds = $user->roles->pluck('id')->toArray();
        $userRoles = Role::with('locations')->whereIn('id', $userRoleIds)->get();
        
        foreach ($userRoles as $role) {
            if ($role->hasLocationAccess($locationId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Apply location filter to a query builder
     */
    public function applyLocationFilter(Builder $query, string $locationColumn = 'lokasi_id'): Builder
    {
        $user = Auth::user();
        
        if (!$user) {
            return $query->whereRaw('1 = 0'); // No access if not authenticated
        }

        $accessibleLocationIds = $this->getAccessibleLocationIds();
        
        if (empty($accessibleLocationIds)) {
            return $query->whereRaw('1 = 0'); // No access if no locations assigned
        }

        return $query->whereIn($locationColumn, $accessibleLocationIds);
    }

    /**
     * Apply location filter for cross-location tables (with sending and receiving locations)
     */
    public function applyCrossLocationFilter(Builder $query, string $sendingColumn = 'sending_lokasi_id', string $receivingColumn = 'receiving_lokasi_id'): Builder
    {
        $user = Auth::user();
        
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        $accessibleLocationIds = $this->getAccessibleLocationIds();
        
        if (empty($accessibleLocationIds)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function ($q) use ($accessibleLocationIds, $sendingColumn, $receivingColumn) {
            $q->whereIn($sendingColumn, $accessibleLocationIds)
              ->orWhereIn($receivingColumn, $accessibleLocationIds);
        });
    }

    /**
     * Get location options for forms (filtered by user access)
     */
    public function getLocationOptions(): array
    {
        $locations = $this->getAccessibleLocations();
        
        return $locations->pluck('lokasi_nama', 'id')->toArray();
    }

    /**
     * Get location options with additional info for forms
     */
    public function getLocationOptionsWithInfo(): array
    {
        $locations = $this->getAccessibleLocations();
        
        $options = [];
        foreach ($locations as $location) {
            $label = $location->lokasi_nama;
            if ($location->lokasi_kota) {
                $label .= ' (' . $location->lokasi_kota . ')';
            }
            $options[$location->id] = $label;
        }
        
        return $options;
    }
}
