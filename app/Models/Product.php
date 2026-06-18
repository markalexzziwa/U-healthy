<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'generic_name', 'manufacturer',
        'batch_number', 'expiry_date', 'price', 'quantity', 'sku'
    ];

    protected $casts = ['expiry_date' => 'date', 'price' => 'decimal:2'];

    public function category() { return $this->belongsTo(Category::class); }
    public function purchases() { return $this->hasMany(Purchase::class); }
    public function saleItems() { return $this->hasMany(SaleItem::class); }
    public function stockBatches() { return $this->hasMany(StockBatch::class); }
}
