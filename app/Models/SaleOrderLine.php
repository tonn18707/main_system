<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleOrderLine extends Model
{
    protected $table = 'PB_SALEORDER_LINE';

    protected $fillable = [
        'SO_ID',
        'ITEMID',
        'ITEM_NAME',
        'QTY',
        'UNITPRICE',
        'TOTALPRICE',
        // เพิ่มตามจริงได้เลย
    ];

    // ความสัมพันธ์กลับไปยังคำสั่งซื้อหลัก
    public function order()
    {
        return $this->belongsTo(SaleOrder::class, 'SO_ID', 'SO_ID');
    }
}
