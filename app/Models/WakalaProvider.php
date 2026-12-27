<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WakalaProvider extends Model
{
    protected $fillable = ['name', 'agent_number', 'current_float', 'current_cash'];

    public function transactions()
    {
        return $this->hasMany(WakalaTransaction::class, 'provider_id');
    }
}
