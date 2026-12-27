<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuoteRequest extends Model
{
    protected $fillable = [
        'reference', 'customer_name', 'company_name', 'email', 'phone', 'country', 'city',
        'message', 'status', 'admin_notes', 'quoted_amount', 'currency', 'processed_at',
    ];

    protected $casts = [
        'quoted_amount' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(QuoteRequestItem::class);
    }
}
