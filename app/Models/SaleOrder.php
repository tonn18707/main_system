<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class SaleOrder extends Model
{
    protected $table = 'PB_SALEORDER';
    protected $fillable = [
        'SO_ID',
        'SO_DATE',
        'PACKING_DATE',
        'ORDER_TYPE',
        'SHIPPING',
        // '',
        'TRACKING_NO',

        'CUS_FRIST_NAME',
        'CUS_LAST_NAME',

        'CUS_ADDRESS',
        'CREATEDATE',

        'SHIPPING_RECEIVE_DATE',
        'SHIPPING_STATUS',
        'SHIPPING_STATUS_DATE',
        'SHIPPING_BY',

    ];

    public function lines()
{
    return $this->hasMany(SaleOrderLine::class, 'SO_ID', 'SO_ID');
}

}
