<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\MessageTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function businessId()
    {
        return Auth::user()->business_id;
    }

    private function authorizeInvoice(Invoice $invoice)
    {
        if ($invoice->business_id !== $this->businessId()) {
            abort(403);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

 public function index(Request $request)
{
    $user = auth()->user();

    $baseQuery = Invoice::where('business_id', $user->business_id)
        ->with('customer');

    // 🔎 FILTER STATUS
    if ($request->status) {
        if ($request->status === 'overdue') {
            $baseQuery->where('status', 'unpaid')
                      ->where('due_date', '<', now());
        } else {
            $baseQuery->where('status', $request->status);
        }
    }

    // 🔎 SEARCH
    if ($request->search) {
        $search = $request->search;

        $baseQuery->where(function ($query) use ($search) {
            $query->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        });
    }

    $invoices = $baseQuery
        ->latest()
        ->paginate(10)
        ->withQueryString();

    // Stats tetap global
    $statsQuery = Invoice::where('business_id', $user->business_id);

    $totalCount = (clone $statsQuery)->count();

    $paidCount = (clone $statsQuery)->where('status', 'paid')->count();

    $overdueCount = (clone $statsQuery)
        ->where('status', 'unpaid')
        ->where('due_date', '<', now())
        ->count();

    $revenue = (clone $statsQuery)
        ->where('status', 'paid')
        ->sum('total_amount');

    return view('invoices.index', compact(
        'invoices',
        'totalCount',
        'paidCount',
        'overdueCount',
        'revenue'
    ));
}
    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $customers = Customer::where('business_id', $this->businessId())
            ->orderBy('name')
            ->get();

        return view('invoices.create', compact('customers'));
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'issue_date'  => 'required|date',
            'due_date'    => 'required|date|after_or_equal:issue_date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $businessId = $this->businessId();

        $customer = Customer::where('business_id', $businessId)
            ->findOrFail($validated['customer_id']);

        DB::transaction(function () use ($validated, $businessId, $customer) {

            // Generate invoice number (lebih aman)
            $lastNumber = Invoice::where('business_id', $businessId)
                ->lockForUpdate()
                ->max(DB::raw("CAST(SUBSTRING(invoice_number, 5) AS UNSIGNED)"));

            $nextNumber = ($lastNumber ?? 0) + 1;

            $invoiceNumber = 'INV-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $total = collect($validated['items'])
                ->sum(fn($item) => $item['quantity'] * $item['price']);

            $invoice = Invoice::create([
                'business_id'   => $businessId,
                'customer_id'   => $customer->id,
                'invoice_number'=> $invoiceNumber,
                'issue_date'    => $validated['issue_date'],
                'due_date'      => $validated['due_date'],
                'total_amount'  => $total,
                'status'        => 'draft',
            ]);

            // Bulk insert items (lebih cepat)
            $items = collect($validated['items'])->map(function ($item) use ($invoice) {
                return [
                    'invoice_id' => $invoice->id,
                    'description'=> $item['description'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'subtotal'   => $item['quantity'] * $item['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->toArray();

            DB::table('invoice_items')->insert($items);
        });

        return redirect()
            ->route('app.invoices.index')
            ->with('success', 'Invoice berhasil dibuat.');
    }

    /*
    |--------------------------------------------------------------------------
    | Show
    |--------------------------------------------------------------------------
    */

    public function show(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $invoice->load('items', 'customer');

        return view('invoices.show', compact('invoice'));
    }

    /*
    |--------------------------------------------------------------------------
    | Send Invoice (draft → unpaid)
    |--------------------------------------------------------------------------
    */

    public function send(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        if ($invoice->status !== 'draft') {
            return back()->with('error', 'Invoice sudah dikirim.');
        }

        $invoice->update(['status' => 'unpaid']);

        return back()->with('success', 'Invoice berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | WhatsApp
    |--------------------------------------------------------------------------
    */

public function whatsapp(Invoice $invoice)
{
    $user = Auth::user();

    if ($invoice->business_id !== $user->business_id) {
        abort(403);
    }

    $customer = $invoice->customer;

    if (!$customer || !$customer->phone) {
        abort(500, 'Nomor customer belum diisi.');
    }

    $template = \App\Models\MessageTemplate::where(
        'business_id',
        $user->business_id
    )->first();

   if (!$template || empty($template->template)) {
    return redirect()
        ->route('app.settings.template.edit')
        ->with('error', 'Silakan buat template pesan terlebih dahulu.');
}

    $message = $template->template;

    $message = str_replace('{customer}', $customer->name, $message);
    $message = str_replace('{invoice_number}', $invoice->invoice_number, $message);
    $message = str_replace('{total}', number_format($invoice->total_amount, 0, ',', '.'), $message);
    $message = str_replace('{due_date}', \Carbon\Carbon::parse($invoice->due_date)->format('d M Y'), $message);

    $phone = preg_replace('/[^0-9]/', '', $customer->phone);

    if (substr($phone, 0, 1) === '0') {
        $phone = '62' . substr($phone, 1);
    }

    $waUrl = 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);

    return redirect()->away($waUrl);
}

public function markAsPaid(Invoice $invoice)
{
    $user = auth()->user();

    if ($invoice->business_id !== $user->business_id) {
        abort(403);
    }

    if ($invoice->status === 'paid') {
        return back();
    }

    $invoice->update([
        'status' => 'paid',
        'paid_at' => now(),
    ]);

    return redirect()->route('app.invoices.index')
        ->with('success', 'Invoice berhasil ditandai sebagai lunas.');
}

public function markPaid(Request $request, Invoice $invoice)
{
    $user = auth()->user();

    if ($invoice->business_id !== $user->business_id) {
        abort(403);
    }

    if ($invoice->status === 'paid') {
        return redirect()->back()
            ->with('success', 'Invoice sudah berstatus lunas.');
    }

    $request->validate([
        'payment_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    $bank = \App\Models\BankSetting::where(
        'business_id',
        $user->business_id
    )->first();

    $path = $request->hasFile('payment_proof')
        ? $request->file('payment_proof')->store('payment_proofs', 'public')
        : null;

    $paymentMethod = $bank
        ? $bank->bank_name . ' - ' . $bank->account_number . ' (' . $bank->account_holder . ')'
        : 'Manual payment';

    $invoice->update([
        'status' => 'paid',
        'paid_at' => now(),
        'payment_method' => $paymentMethod,
        'payment_proof' => $path ?? $invoice->payment_proof,
    ]);

    return redirect()->back()
        ->with('success', 'Invoice berhasil ditandai lunas.');
}

}
