<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $customers = Customer::where('business_id', Auth::user()->business_id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('customers.index', compact('customers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        Customer::create([
            'business_id' => Auth::user()->business_id,
            'name'        => $request->name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'address'     => $request->address,
        ]);

        return redirect()->back();
    }

    public function edit($id)
    {
        $customer = Customer::where('business_id', Auth::user()->business_id)
                            ->findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::where('business_id', Auth::user()->business_id)
                            ->findOrFail($id);

        $customer->update($request->only(['name', 'email', 'phone', 'address']));

        return redirect()->route('app.customers.index');
    }

    public function destroy($id)
    {
        $customer = Customer::where('business_id', Auth::user()->business_id)
                            ->findOrFail($id);

        $customer->delete();

        return redirect()->back();
    }
}
