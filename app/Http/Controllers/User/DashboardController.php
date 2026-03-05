<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()?->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $business = auth()->user()->business;

        if (!$business) {
            return view('user.dashboard', [
                'totalInvoices' => 0,
                'paidInvoices' => 0,
                'unpaidInvoices' => 0,
                'overdueInvoices' => 0,
                'totalRevenue' => 0,
                'dailyRevenue' => collect(),
                'statusData' => ['paid' => 0, 'unpaid' => 0, 'overdue' => 0],
                'recentInvoices' => collect(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        $totalInvoices = $business->invoices()->count();

        $paidInvoices = $business->invoices()
            ->where('status', 'paid')
            ->count();

        // Unpaid aktif: belum jatuh tempo
        $unpaidInvoices = $business->invoices()
            ->where(function ($query) {
                $query->whereIn('status', ['unpaid', 'sent'])
                    ->whereDate('due_date', '>=', now()->toDateString());
            })
            ->count();

        // Overdue: lewat jatuh tempo walau status masih unpaid/sent, atau status explicit overdue
        $overdueInvoices = $business->invoices()
            ->where(function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->whereIn('status', ['unpaid', 'sent'])
                        ->whereDate('due_date', '<', now()->toDateString());
                })->orWhere('status', 'overdue');
            })
            ->count();

        $totalRevenue = $business->invoices()
            ->where('status', 'paid')
            ->sum('total_amount');


        /*
        |--------------------------------------------------------------------------
        | Revenue Chart (PER HARI)
        |--------------------------------------------------------------------------
        */

        $dailyRevenue = $business->invoices()
            ->where('status', 'paid')
            ->selectRaw('DATE(issue_date) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');


        /*
        |--------------------------------------------------------------------------
        | Status Chart
        |--------------------------------------------------------------------------
        */

        $statusData = [
            'paid' => $paidInvoices,
            'unpaid' => $unpaidInvoices,
            'overdue' => $overdueInvoices,
        ];


        /*
        |--------------------------------------------------------------------------
        | Recent Invoices
        |--------------------------------------------------------------------------
        */

        $recentInvoices = $business->invoices()
            ->with('customer')
            ->latest()
            ->take(5)
            ->get();


        return view('user.dashboard', [
            'totalInvoices' => $totalInvoices,
            'paidInvoices' => $paidInvoices,
            'unpaidInvoices' => $unpaidInvoices,
            'overdueInvoices' => $overdueInvoices,
            'totalRevenue' => $totalRevenue,
            'dailyRevenue' => $dailyRevenue,
            'statusData' => $statusData,
            'recentInvoices' => $recentInvoices
        ]);
    }
}
