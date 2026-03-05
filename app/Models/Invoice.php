<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
    'business_id',
    'customer_id',
    'invoice_number',
    'issue_date',
    'due_date',
    'total_amount',
    'status',
    'paid_at',
    'payment_method',
    'payment_note',
    'payment_proof'
];

    protected $casts = [
        'issue_date' => 'date',
        'due_date'   => 'date',
        'paid_at'    => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | COMPUTED STATUS
    |--------------------------------------------------------------------------
    */

    public function getComputedStatusAttribute()
    {
        if ($this->status === 'paid') {
            return 'paid';
        }

        if ($this->status === 'draft') {
            return 'draft';
        }

        if (in_array($this->status, ['unpaid', 'sent'], true) && $this->due_date->isPast()) {
            return 'overdue';
        }

        if (in_array($this->status, ['unpaid', 'sent'], true)) {
            return 'unpaid';
        }

        return $this->status;
    }
}
