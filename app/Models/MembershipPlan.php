<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipPlan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'membership_plans';

    protected $fillable = [
        'name',
        'description',
        'monthly_price',
    ];
}
