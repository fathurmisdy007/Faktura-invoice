<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;

class AdminBusinessController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $businesses = Business::withCount([
            'users',
            'customers',
            'invoices'
        ])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('name', 'like', '%' . $q . '%');
            })
            ->latest()
            ->get();

        return view('admin.businesses.index', compact('businesses', 'q'));
    }
}
