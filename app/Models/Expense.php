<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_no',
        'warehouse_id',
        'title',
        'amount',
        'date',
        'note'
    ];

    // Uhusiano: Matumizi yanatokea kwenye Ghala fulani
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    // Auto-generate Expense Number wakati wa kuunda matumizi mapya
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($expense) {
            $latest = self::latest()->first();
            $number = $latest ? ((int) substr($latest->expense_no, -4)) + 1 : 1;
            $expense->expense_no = 'EXP-' . date('Y') . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
        });
    }
}
