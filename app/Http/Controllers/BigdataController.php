<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use App\Models\SaleOrder;
use Illuminate\Http\Request;

class BigdataController extends BaseController
{
    public function  GetTableFirstLoad(Request $request)
    {
        // if (true) {
           $products = SaleOrder::with(['lines' => function ($query) {
        $query->select([
            'SO_ID',
            'ITEMID',
            'ITEM_NAME',
            'QTY',
            'UNITPRICE',
            'TOTALPRICE'
        ]);
    }])
    ->select([
        'SO_ID',
        'SO_DATE',
        'PACKING_DATE',
        'ORDER_TYPE',
        'SHIPPING',
        'TRACKING_NO',
        'CUS_FRIST_NAME',
        'CUS_LAST_NAME',
        'CUS_ADDRESS',
        'CREATEDATE',
        'SHIPPING_RECEIVE_DATE',
        'SHIPPING_STATUS',
        'SHIPPING_STATUS_DATE',
        'SHIPPING_BY'
    ])
    ->limit(200)
    ->get();

    dd($products);
            return response()->json($products);
        // }
    }


    public function  SearchTable() {}
}
