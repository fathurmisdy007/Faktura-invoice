<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;

class AdminBusinessController extends Controller
{
    public function index()
    {
        $businesses = Business::withCount([
            'users',
            'customers',
            'invoices'
        ])->latest()->get();

        return view('admin.businesses.index', compact('businesses'));
    }
}