<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DeliveryOrder;
use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\MasterDataLokasi;
use Carbon\Carbon;

class DashboardAnalyticsController extends Controller
{
    public function index()
    {
        // Get current month and year
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        // Get date range for filtering
        $startDate = request('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = request('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Cross-Location Transfer Statistics
        $crossLocationStats = $this->getCrossLocationStats($startDate, $endDate);
        
        // Monthly Transfer Trends
        $monthlyTrends = $this->getMonthlyTransferTrends($currentYear);
        
        // Top Transfer Routes
        $topRoutes = $this->getTopTransferRoutes($startDate, $endDate);
        
        // Location Performance
        $locationPerformance = $this->getLocationPerformance($startDate, $endDate);
        
        // Recent Cross-Location Activities
        $recentActivities = $this->getRecentCrossLocationActivities();
        
        // Transfer Status Distribution
        $statusDistribution = $this->getTransferStatusDistribution($startDate, $endDate);

        return view('dashboard-analytics.index', compact(
            'crossLocationStats',
            'monthlyTrends',
            'topRoutes',
            'locationPerformance',
            'recentActivities',
            'statusDistribution',
            'startDate',
            'endDate'
        ));
    }

    private function getCrossLocationStats($startDate, $endDate)
    {
        // Total cross-location transfers
        $totalTransfers = DeliveryOrder::whereNotNull('sending_lokasi_id')
            ->whereNotNull('receiving_lokasi_id')
            ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Completed transfers
        $completedTransfers = DeliveryOrder::whereNotNull('sending_lokasi_id')
            ->whereNotNull('receiving_lokasi_id')
            ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'))
            ->where('status', 'received')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Pending transfers
        $pendingTransfers = DeliveryOrder::whereNotNull('sending_lokasi_id')
            ->whereNotNull('receiving_lokasi_id')
            ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'))
            ->whereIn('status', ['draft', 'submitted', 'approved', 'in_transit', 'delivered'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Total value of transfers
        $totalValue = DeliveryOrder::whereNotNull('sending_lokasi_id')
            ->whereNotNull('receiving_lokasi_id')
            ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        return [
            'total_transfers' => $totalTransfers,
            'completed_transfers' => $completedTransfers,
            'pending_transfers' => $pendingTransfers,
            'completion_rate' => $totalTransfers > 0 ? round(($completedTransfers / $totalTransfers) * 100, 2) : 0,
            'total_value' => $totalValue,
            'avg_value' => $totalTransfers > 0 ? round($totalValue / $totalTransfers, 2) : 0
        ];
    }

    private function getMonthlyTransferTrends($year)
    {
        $trends = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
            $endOfMonth = Carbon::create($year, $month, 1)->endOfMonth();
            
            $count = DeliveryOrder::whereNotNull('sending_lokasi_id')
                ->whereNotNull('receiving_lokasi_id')
                ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'))
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->count();
            
            $trends[] = [
                'month' => Carbon::create($year, $month, 1)->format('M'),
                'count' => $count
            ];
        }
        
        return $trends;
    }

    private function getTopTransferRoutes($startDate, $endDate)
    {
        return DeliveryOrder::select(
                'sending_lokasi_id',
                'receiving_lokasi_id',
                DB::raw('COUNT(*) as transfer_count'),
                DB::raw('SUM(total_amount) as total_value')
            )
            ->whereNotNull('sending_lokasi_id')
            ->whereNotNull('receiving_lokasi_id')
            ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['sendingLokasi', 'receivingLokasi'])
            ->groupBy('sending_lokasi_id', 'receiving_lokasi_id')
            ->orderBy('transfer_count', 'desc')
            ->limit(10)
            ->get();
    }

    private function getLocationPerformance($startDate, $endDate)
    {
        $locations = MasterDataLokasi::all();
        $performance = [];

        foreach ($locations as $location) {
            // As sending location
            $sentCount = DeliveryOrder::where('sending_lokasi_id', $location->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();

            // As receiving location
            $receivedCount = DeliveryOrder::where('receiving_lokasi_id', $location->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();

            // Completed transfers
            $completedCount = DeliveryOrder::where('receiving_lokasi_id', $location->id)
                ->where('status', 'received')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();

            $performance[] = [
                'location' => $location,
                'sent_count' => $sentCount,
                'received_count' => $receivedCount,
                'completed_count' => $completedCount,
                'completion_rate' => $receivedCount > 0 ? round(($completedCount / $receivedCount) * 100, 2) : 0
            ];
        }

        return collect($performance)->sortByDesc('received_count')->values();
    }

    private function getRecentCrossLocationActivities()
    {
        return DeliveryOrder::whereNotNull('sending_lokasi_id')
            ->whereNotNull('receiving_lokasi_id')
            ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'))
            ->with(['sendingLokasi', 'receivingLokasi', 'purchaseOrder', 'supplier'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    private function getTransferStatusDistribution($startDate, $endDate)
    {
        return DeliveryOrder::select('status', DB::raw('COUNT(*) as count'))
            ->whereNotNull('sending_lokasi_id')
            ->whereNotNull('receiving_lokasi_id')
            ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->status => $item->count];
            });
    }

    public function getChartData()
    {
        $startDate = request('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = request('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Daily transfer data for line chart
        $dailyData = DeliveryOrder::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->whereNotNull('sending_lokasi_id')
            ->whereNotNull('receiving_lokasi_id')
            ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'daily_data' => $dailyData,
            'status_distribution' => $this->getTransferStatusDistribution($startDate, $endDate)
        ]);
    }
}
