<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';

    protected $fillable = [
        'invoice_number',
        'member_id',
        'billing_month',
        'package_price',
        'tax_amount',
        'total_amount',
        'status',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class)->withTrashed();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
