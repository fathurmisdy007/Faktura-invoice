<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $business = auth()->user()->business;

        $invoices = $business->invoices()->get();

        // KPI
        $totalInvoices = $invoices->count();

        $paidInvoices = $invoices
            ->where('computed_status', 'paid')
            ->count();

        $unpaidInvoices = $invoices
            ->whereIn('computed_status', ['unpaid','overdue'])
            ->count();

        $totalRevenue = $invoices
            ->where('computed_status','paid')
            ->sum('total_amount');

        // Revenue per bulan
        $monthlyRevenue = $business->invoices()
            ->where('status','paid')
            ->selectRaw('MONTH(issue_date) as month, SUM(total_amount) as total')
            ->groupBy('month')
            ->pluck('total','month');

        // Status Chart
        $statusData = [
            'paid' => $invoices->where('computed_status','paid')->count(),
            'unpaid' => $invoices->where('computed_status','unpaid')->count(),
            'overdue' => $invoices->where('computed_status','overdue')->count(),
        ];

        // Recent
        $recentInvoices = $invoices
            ->sortByDesc('created_at')
            ->take(5);

        return view('user.dashboard', compact(
            'totalInvoices',
            'paidInvoices',
            'unpaidInvoices',
            'totalRevenue',
            'monthlyRevenue',
            'statusData',
            'recentInvoices'
        ));
    }
}