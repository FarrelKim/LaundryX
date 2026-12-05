<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderOnlineDetail extends Model
{
    protected $table = 'order_online_details';
    protected $guarded = [];

    public function orderOnline(): BelongsTo
    {
        return $this->belongsTo(OrderOnline::class, 'id_order_online', 'id');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'id_paket', 'id');
    }
}
