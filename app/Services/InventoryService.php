<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Sparepart;
use App\Models\MasterDataLokasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Check stock availability in HO for given sparepart IDs
     */
    public function checkStockInHO($sparepartIds)
    {
        $hoLokasiId = $this->getHOLokasiId();
        
        return Inventory::whereIn('sparepart_id', $sparepartIds)
            ->where('lokasi_id', $hoLokasiId)
            ->where('quantity', '>', 0)
            ->with(['sparepart'])
            ->get();
    }

    /**
     * Check if all spareparts in Order List are available in HO
     */
    public function checkOrderListStockInHO($orderList)
    {
        $sparepartIds = $orderList->details->pluck('sparepart_id')->filter();
        
        if ($sparepartIds->isEmpty()) {
            return false;
        }
        
        $availableStock = $this->checkStockInHO($sparepartIds);
        
        // Check if all required spareparts are available
        $requiredSpareparts = $sparepartIds->count();
        $availableSpareparts = $availableStock->count();
        
        return $requiredSpareparts === $availableSpareparts;
    }

    /**
     * Get current stock for a sparepart in a specific location
     */
    public function getCurrentStock($sparepartId, $lokasiId = null)
    {
        if (!$lokasiId) {
            $lokasiId = Auth::user()->id_lokasi;
        }
        
        $inventory = Inventory::where('sparepart_id', $sparepartId)
            ->where('lokasi_id', $lokasiId)
            ->first();
        
        return $inventory ? $inventory->quantity : 0;
    }

    /**
     * Get stock information for a sparepart in a specific location
     */
    public function getStockInLocation($sparepartId, $lokasiId)
    {
        return Inventory::where('sparepart_id', $sparepartId)
            ->where('lokasi_id', $lokasiId)
            ->first();
    }

    /**
     * Add stock to inventory
     */
    public function addStock($sparepartId, $lokasiId, $quantity, $minStock = null, $maxStock = null)
    {
        $inventory = Inventory::firstOrCreate([
            'sparepart_id' => $sparepartId,
            'lokasi_id' => $lokasiId
        ], [
            'quantity' => 0,
            'min_stock' => $minStock ?? 0,
            'max_stock' => $maxStock,
            'created_by' => Auth::id()
        ]);
        
        return $inventory->addStock($quantity);
    }

    /**
     * Reduce stock from inventory
     */
    public function reduceStock($sparepartId, $lokasiId, $quantity)
    {
        $inventory = Inventory::where('sparepart_id', $sparepartId)
            ->where('lokasi_id', $lokasiId)
            ->first();
        
        if (!$inventory) {
            throw new \Exception("No inventory record found for sparepart {$sparepartId} in location {$lokasiId}");
        }
        
        return $inventory->reduceStock($quantity);
    }

    /**
     * Set stock quantity
     */
    public function setStock($sparepartId, $lokasiId, $quantity, $minStock = null, $maxStock = null)
    {
        $inventory = Inventory::firstOrCreate([
            'sparepart_id' => $sparepartId,
            'lokasi_id' => $lokasiId
        ], [
            'quantity' => 0,
            'min_stock' => $minStock ?? 0,
            'max_stock' => $maxStock,
            'created_by' => Auth::id()
        ]);
        
        return $inventory->setStock($quantity);
    }

    /**
     * Transfer stock between locations
     */
    public function transferStock($sparepartId, $fromLokasiId, $toLokasiId, $quantity)
    {
        DB::transaction(function () use ($sparepartId, $fromLokasiId, $toLokasiId, $quantity) {
            // Reduce from source location
            $this->reduceStock($sparepartId, $fromLokasiId, $quantity);
            
            // Add to destination location
            $this->addStock($sparepartId, $toLokasiId, $quantity);
        });
    }

    /**
     * Get HO location ID
     */
    public function getHOLokasiId()
    {
        $hoLokasi = MasterDataLokasi::where('lokasi_initial', 'HO')->first();
        
        if (!$hoLokasi) {
            throw new \Exception('HO location not found');
        }
        
        return $hoLokasi->id;
    }

    /**
     * Get inventory summary for a location
     */
    public function getInventorySummary($lokasiId = null)
    {
        if (!$lokasiId) {
            $lokasiId = Auth::user()->id_lokasi;
        }
        
        $query = Inventory::with(['sparepart'])
            ->where('lokasi_id', $lokasiId);
        
        return [
            'total_items' => $query->count(),
            'in_stock' => $query->clone()->inStock()->count(),
            'low_stock' => $query->clone()->lowStock()->count(),
            'out_of_stock' => $query->clone()->outOfStock()->count(),
            'total_value' => $query->clone()->inStock()->get()->sum(function($item) {
                return $item->quantity * ($item->sparepart->harga ?? 0);
            })
        ];
    }

    /**
     * Get low stock alerts
     */
    public function getLowStockAlerts($lokasiId = null)
    {
        if (!$lokasiId) {
            $lokasiId = Auth::user()->id_lokasi;
        }
        
        return Inventory::with(['sparepart'])
            ->where('lokasi_id', $lokasiId)
            ->lowStock()
            ->get();
    }

    /**
     * Get out of stock items
     */
    public function getOutOfStockItems($lokasiId = null)
    {
        if (!$lokasiId) {
            $lokasiId = Auth::user()->id_lokasi;
        }
        
        return Inventory::with(['sparepart'])
            ->where('lokasi_id', $lokasiId)
            ->outOfStock()
            ->get();
    }

    /**
     * Initialize inventory for all spareparts in a location
     */
    public function initializeInventory($lokasiId)
    {
        $spareparts = Sparepart::all(); // Now all spareparts are global
        
        foreach ($spareparts as $sparepart) {
            Inventory::firstOrCreate([
                'sparepart_id' => $sparepart->id,
                'lokasi_id' => $lokasiId
            ], [
                'quantity' => 0,
                'min_stock' => $sparepart->peringatan_stock ?? 0,
                'created_by' => Auth::id()
            ]);
        }
    }
} 