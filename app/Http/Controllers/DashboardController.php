<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Payable (যা দিতে হবে) - All 'give' type transactions
        $totalPayable = Transaction::where('type', 'give')->sum('amount');

        // Total Receivable (যা পেতে হবে) - All 'receive' type transactions
        $totalReceivable = Transaction::where('type', 'receive')->sum('amount');

        // Total Customers
        $totalCustomers = Customer::count();

        // Total Transactions
        $totalTransactions = Transaction::count();

        // Calculate percentage change for receivable (last 30 days vs previous 30 days)
        $currentMonthReceivable = Transaction::where('type', 'receive')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->sum('amount');

        $previousMonthReceivable = Transaction::where('type', 'receive')
            ->whereBetween('transaction_date', [now()->subDays(60), now()->subDays(30)])
            ->sum('amount');

        $receivablePercentageChange = 0;
        if ($previousMonthReceivable > 0) {
            $receivablePercentageChange = round((($currentMonthReceivable - $previousMonthReceivable) / $previousMonthReceivable) * 100);
        } elseif ($currentMonthReceivable > 0) {
            $receivablePercentageChange = 100;
        }

        // Get recent transactions for additional insights
        $recentTransactions = Transaction::with('customer')
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Monthly transaction summary for last 6 months
        $monthlyData = $this->getMonthlyTransactionData();

        // Top 5 customers by transaction amount
        $topCustomers = Customer::withSum(['transactions as total_amount' => function ($query) {
            $query->where('type', 'receive');
        }], 'amount')
            ->orderBy('total_amount', 'desc')
            ->take(5)
            ->get();

        // Transaction type distribution
        $transactionDistribution = [
            'payable' => Transaction::where('type', 'give')->count(),
            'receivable' => Transaction::where('type', 'receive')->count(),
        ];

        // Net balance (receivable - payable)
        $netBalance = $totalReceivable - $totalPayable;

        return view('dashboard', compact(
            'totalPayable',
            'totalReceivable',
            'totalCustomers',
            'totalTransactions',
            'receivablePercentageChange',
            'recentTransactions',
            'monthlyData',
            'topCustomers',
            'transactionDistribution',
            'netBalance'
        ));
    }

    /**
     * Get monthly transaction data for last 6 months
     */
    private function getMonthlyTransactionData()
    {
        $sixMonthsAgo = now()->subMonths(6)->startOfMonth();

        $data = Transaction::select(
            DB::raw('DATE_FORMAT(transaction_date, "%Y-%m") as month'),
            DB::raw('SUM(CASE WHEN type = "give" THEN amount ELSE 0 END) as payable'),
            DB::raw('SUM(CASE WHEN type = "receive" THEN amount ELSE 0 END) as receivable')
        )
            ->where('transaction_date', '>=', $sixMonthsAgo)
            ->whereNotNull('transaction_date')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        // Format month names
        $formatted = $data->map(function ($item) {
            return [
                'month' => Carbon::createFromFormat('Y-m', $item->month)->format('M Y'),
                'payable' => $item->payable,
                'receivable' => $item->receivable,
            ];
        });

        return $formatted;
    }

    /**
     * Get chart data via API
     */
    public function getChartData()
    {
        $monthlyData = $this->getMonthlyTransactionData();

        return response()->json($monthlyData);
    }
}
