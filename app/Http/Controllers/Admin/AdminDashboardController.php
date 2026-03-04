<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalBusinesses = Business::count();
        $totalUsers      = User::count();
        $totalInvoices   = Invoice::count();
        $totalCustomers  = Customer::count();

        $businesses = Business::withCount([
            'users',
            'customers',
            'invoices'
        ])->latest()->get();

        $revenues = Invoice::where('status', 'paid')
            ->selectRaw('YEAR(issue_date) as year, MONTH(issue_date) as month, SUM(total_amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->pluck('total');

        if ($revenues->count() < 6) {
            $revenues = collect(array_pad($revenues->toArray(), 6, 0));
        } elseif ($revenues->count() > 6) {
            $revenues = $revenues->take(-6)->values();
        }

        $topBusiness = Business::query()
            ->leftJoin('invoices', function ($join) {
                $join->on('invoices.business_id', '=', 'businesses.id')
                    ->where('invoices.status', '=', 'paid');
            })
            ->select('businesses.id', 'businesses.name', DB::raw('COALESCE(SUM(invoices.total_amount), 0) as revenue'))
            ->groupBy('businesses.id', 'businesses.name')
            ->orderByDesc('revenue')
            ->first();

        return view('admin.dashboard', compact(
            'totalBusinesses',
            'totalUsers',
            'totalInvoices',
            'totalCustomers',
            'businesses',
            'revenues',
            'topBusiness'
        ));
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'businesses' => Business::count(),
            'users' => User::count(),
            'invoices' => Invoice::count(),
            'customers' => Customer::count(),
        ]);
    }
}
