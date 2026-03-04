<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::with('business')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery->where('name', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%')
                        ->orWhereHas('business', function ($businessQuery) use ($q) {
                            $businessQuery->where('name', 'like', '%' . $q . '%');
                        });
                });
            })
            ->latest()
            ->get();

        return view('admin.users.index', compact('users', 'q'));
    }
}
