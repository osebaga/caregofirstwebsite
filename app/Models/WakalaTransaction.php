<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WakalaTransaction extends Model
{
    protected $fillable = ['provider_id', 'transaction_id', 'transaction_type','float_provider', 'amount', 'expected_commission', 'description', 'user_id'];

    public function provider()
    {
        return $this->belongsTo(WakalaProvider::class, 'provider_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
