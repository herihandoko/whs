<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderList;
use App\Models\PurchaseOrder;
use App\Models\Inventory;
use App\Models\PermohonanBarang;
use App\Models\Sparepart;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        try {
            // Get current user's location
            $userLocation = auth()->user()->id_lokasi ?? null;
            
            // Debug: Log user location
            \Log::info('Dashboard accessed by user: ' . auth()->user()->name . ' (ID: ' . auth()->user()->id . ') with location: ' . $userLocation);

            // Dashboard Statistics
            $stats = $this->getDashboardStats($userLocation);
            
            // Recent Data
            $recentData = $this->getRecentData($userLocation);
            
            // Chart Data
            $chartData = $this->getChartData($userLocation);

            return view('home', compact('stats', 'recentData', 'chartData', 'userLocation'));
        } catch (\Exception $e) {
            \Log::error('Error in dashboard: ' . $e->getMessage());
            // If there's an error, return a simple dashboard
            return $this->getSimpleDashboard();
        }
    }

    private function getSimpleDashboard()
    {
        $stats = [
            'orderList' => (object) ['total' => 0, 'draft' => 0, 'outstanding_po' => 0],
            'purchaseOrder' => (object) ['total' => 0, 'pending_approval' => 0, 'total_value' => 0],
            'inventory' => (object) ['total_items' => 0, 'low_stock' => 0, 'out_of_stock' => 0],
            'workOrder' => (object) ['total' => 0, 'draft' => 0, 'approved' => 0],
            'users' => 0
        ];

        $recentData = [
            'orderLists' => collect(),
            'purchaseOrders' => collect(),
            'lowStockItems' => collect(),
            'workOrders' => collect()
        ];

        $chartData = [
            'orderListTrend' => collect(),
            'poValueTrend' => collect(),
            'statusDistribution' => [
                'orderList' => collect(),
                'purchaseOrder' => collect(),
                'workOrder' => collect()
            ]
        ];

        return view('home', compact('stats', 'recentData', 'chartData'));
    }

    private function getDashboardStats($userLocation)
    {
        try {
            // Order List Stats
            $orderListStats = OrderList::when($userLocation, function($query) use ($userLocation) {
                return $query->where('lokasi_id', $userLocation);
            })->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "draft" THEN 1 ELSE 0 END) as draft,
                SUM(CASE WHEN status = "processed_to_po" THEN 1 ELSE 0 END) as processed_to_po,
                SUM(CASE WHEN status = "outstanding_po" THEN 1 ELSE 0 END) as outstanding_po,
                SUM(CASE WHEN status = "closed" THEN 1 ELSE 0 END) as closed,
                SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled
            ')->first();

            // Purchase Order Stats
            $poStats = PurchaseOrder::when($userLocation, function($query) use ($userLocation) {
                return $query->where('lokasi_id', $userLocation);
            })->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "draft" THEN 1 ELSE 0 END) as draft,
                SUM(CASE WHEN status = "pending_approval" THEN 1 ELSE 0 END) as pending_approval,
                SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = "processed" THEN 1 ELSE 0 END) as processed,
                SUM(CASE WHEN status = "closed" THEN 1 ELSE 0 END) as closed,
                COALESCE(SUM(total_amount), 0) as total_value
            ')->first();

            // Inventory Stats
            $inventoryStats = Inventory::when($userLocation, function($query) use ($userLocation) {
                return $query->where('lokasi_id', $userLocation);
            })->selectRaw('
                COUNT(*) as total_items,
                SUM(CASE WHEN quantity <= min_stock THEN 1 ELSE 0 END) as low_stock,
                SUM(CASE WHEN quantity = 0 THEN 1 ELSE 0 END) as out_of_stock,
                COALESCE(SUM(quantity), 0) as total_quantity
            ')->first();

            // Work Order Stats
            $workOrderStats = PermohonanBarang::when($userLocation, function($query) use ($userLocation) {
                return $query->where('lokasi_id', $userLocation);
            })->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "draft" THEN 1 ELSE 0 END) as draft,
                SUM(CASE WHEN status = "submitted" THEN 1 ELSE 0 END) as submitted,
                SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = "closed" THEN 1 ELSE 0 END) as closed
            ')->first();

            // User Stats
            $userStats = User::when($userLocation, function($query) use ($userLocation) {
                return $query->where('id_lokasi', $userLocation);
            })->count();

            return [
                'orderList' => $orderListStats ?? (object) ['total' => 0, 'draft' => 0, 'outstanding_po' => 0],
                'purchaseOrder' => $poStats ?? (object) ['total' => 0, 'pending_approval' => 0, 'total_value' => 0],
                'inventory' => $inventoryStats ?? (object) ['total_items' => 0, 'low_stock' => 0, 'out_of_stock' => 0],
                'workOrder' => $workOrderStats ?? (object) ['total' => 0, 'draft' => 0, 'approved' => 0],
                'users' => $userStats ?? 0
            ];
        } catch (\Exception $e) {
            return [
                'orderList' => (object) ['total' => 0, 'draft' => 0, 'outstanding_po' => 0],
                'purchaseOrder' => (object) ['total' => 0, 'pending_approval' => 0, 'total_value' => 0],
                'inventory' => (object) ['total_items' => 0, 'low_stock' => 0, 'out_of_stock' => 0],
                'workOrder' => (object) ['total' => 0, 'draft' => 0, 'approved' => 0],
                'users' => 0
            ];
        }
    }

    private function getRecentData($userLocation)
    {
        try {
            // Recent Order Lists
            $recentOrderLists = OrderList::with(['lokasi', 'creator'])
                ->when($userLocation, function($query) use ($userLocation) {
                    return $query->where('lokasi_id', $userLocation);
                })
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // Recent Purchase Orders
            $recentPurchaseOrders = PurchaseOrder::with(['lokasi', 'supplier', 'creator'])
                ->when($userLocation, function($query) use ($userLocation) {
                    return $query->where('lokasi_id', $userLocation);
                })
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // Low Stock Items - Fixed relationship loading
            $lowStockItems = Inventory::with(['sparepart', 'lokasi'])
                ->when($userLocation, function($query) use ($userLocation) {
                    return $query->where('lokasi_id', $userLocation);
                })
                ->whereRaw('quantity <= min_stock')
                ->orderBy('quantity', 'asc')
                ->limit(5)
                ->get()
                ->map(function($item) {
                    // Ensure sparepart data is loaded
                    if (!$item->sparepart) {
                        $item->sparepart = Sparepart::find($item->sparepart_id);
                    }
                    // Ensure lokasi data is loaded
                    if (!$item->lokasi) {
                        $item->lokasi = \App\Models\MasterDataLokasi::find($item->lokasi_id);
                    }
                    return $item;
                });

            // Recent Work Orders
            $recentWorkOrders = PermohonanBarang::with(['lokasi', 'creator'])
                ->when($userLocation, function($query) use ($userLocation) {
                    return $query->where('lokasi_id', $userLocation);
                })
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return [
                'orderLists' => $recentOrderLists,
                'purchaseOrders' => $recentPurchaseOrders,
                'lowStockItems' => $lowStockItems,
                'workOrders' => $recentWorkOrders
            ];
        } catch (\Exception $e) {
            return [
                'orderLists' => collect(),
                'purchaseOrders' => collect(),
                'lowStockItems' => collect(),
                'workOrders' => collect()
            ];
        }
    }

    private function getChartData($userLocation)
    {
        try {
            // Order List Trend (Last 6 months) - Fixed to show all months
            $orderListTrend = OrderList::when($userLocation, function($query) use ($userLocation) {
                return $query->where('lokasi_id', $userLocation);
            })
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

            // Fill missing months with 0
            $orderListTrend = $this->fillMissingMonths($orderListTrend);

            // Purchase Order Value Trend
            $poValueTrend = PurchaseOrder::when($userLocation, function($query) use ($userLocation) {
                return $query->where('lokasi_id', $userLocation);
            })
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COALESCE(SUM(total_amount), 0) as total_value')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

            // Status Distribution - Get all statuses including empty ones
            $statusDistribution = [
                'orderList' => OrderList::when($userLocation, function($query) use ($userLocation) {
                    return $query->where('lokasi_id', $userLocation);
                })->selectRaw('status, COUNT(*) as count')->groupBy('status')->get(),
                'purchaseOrder' => PurchaseOrder::when($userLocation, function($query) use ($userLocation) {
                    return $query->where('lokasi_id', $userLocation);
                })->selectRaw('status, COUNT(*) as count')->groupBy('status')->get(),
                'workOrder' => PermohonanBarang::when($userLocation, function($query) use ($userLocation) {
                    return $query->where('lokasi_id', $userLocation);
                })->selectRaw('status, COUNT(*) as count')->groupBy('status')->get()
            ];

            return [
                'orderListTrend' => $orderListTrend,
                'poValueTrend' => $poValueTrend,
                'statusDistribution' => $statusDistribution
            ];
        } catch (\Exception $e) {
            \Log::error('Error in getChartData: ' . $e->getMessage());
            return [
                'orderListTrend' => collect(),
                'poValueTrend' => collect(),
                'statusDistribution' => [
                    'orderList' => collect(),
                    'purchaseOrder' => collect(),
                    'workOrder' => collect()
                ]
            ];
        }
    }

    private function fillMissingMonths($data)
    {
        $last6Months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $last6Months[] = [
                'month' => $date->month,
                'year' => $date->year,
                'count' => 0
            ];
        }

        // Fill with actual data
        foreach ($data as $item) {
            foreach ($last6Months as &$month) {
                if ($month['month'] == $item->month && $month['year'] == $item->year) {
                    $month['count'] = $item->count;
                    break;
                }
            }
        }

        return collect($last6Months);
    }
}
