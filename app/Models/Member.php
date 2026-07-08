<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'members';

    protected $fillable = [
        'name',
        'phone',
        'address',
        'join_date',
        'subscription_end_date',
        'membership_plan_id',
        'status',
    ];

    protected $casts = [
        'join_date' => 'date',
        'subscription_end_date' => 'date',
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class)->orderBy('id', 'desc');
    }

    public function membershipPlan()
    {
        return $this->belongsTo(MembershipPlan::class)->withTrashed();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
