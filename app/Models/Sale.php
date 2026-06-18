<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'customer_name', 'sale_date', 'total_amount', 'invoice_number'];

    protected $casts = ['sale_date' => 'datetime', 'total_amount' => 'decimal:2'];

    protected static function booted()
    {
        static::creating(function ($sale) {
            $sale->invoice_number = 'INV-' . strtoupper(uniqid());
        });
    }

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(SaleItem::class); }
}
