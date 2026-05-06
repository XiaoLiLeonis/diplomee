<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockHistory extends Model
{
    public $updated_at = false;

    protected $fillable = ['product_id', 'external_id', 'old_quantity', 'new_quantity', 'source'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
