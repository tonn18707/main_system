<?php

namespace App\Http\Controllers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class telesaleController extends Controller
{

    public function telesale(Request $request)
    {

// dd($request);

        $minselect= $request->query('minSelect');
        $maxselect= $request->query('maxSelect');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        // dd('startDate'.$startDate , 'endDate'.$endDate);
        $page = $request->query('page', 'ALL');
        $totalAll =  $packAll =  $unpackAll = $remainingAll = $packPercentage =
            $unpackPercentage = $remainingPercentage = 0;

        $records =  DB::connection('PB_FULFILLMENT')->table('dbo.PB_SALEORDER')
            // ->join('dbo.PB_SALEORDER_LINE as line', 'line.SO_ID', '=', 'header.SO_ID')
            ->whereBetween('PACKING_DATE', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
            ->whereBetween('REV_NO', [
                $minselect,
                $maxselect
            ])
            // ->where('PACK_SET','like','%รวม Set%')
            ->select('SO_ID', 'ORDER_TYPE', 'STATUS', 'SHIPPING')
            ->orderBy('PACKING_DATE', 'desc')
            ->get()
            ->transform(function ($item) {
                $item->SHIPPING_SHORT = strtoupper(trim(str_replace(' Express', '', $item->SHIPPING)));
                $item->ORDER_TYPE_SHORT = strtoupper(trim($item->ORDER_TYPE));
                return $item;
            });

        //    $total = count($records);
        //    dd($total);

        if ($page == 'ALL') {
            $shippingCompaniesALL = [
                'SPX' => ['TIKTOK', 'SHOPEE', 'LAZADA', 'CRM' , 'AMAZE'],
                'LEX' => ['TIKTOK', 'SHOPEE', 'LAZADA', 'CRM' , 'AMAZE'],
                'J&T' => ['TIKTOK', 'SHOPEE', 'LAZADA', 'CRM' , 'AMAZE'],
                'FLASH' => ['TIKTOK', 'SHOPEE', 'LAZADA', 'CRM' , 'AMAZE'],
                'DHL' => ['TIKTOK', 'SHOPEE', 'LAZADA', 'CRM' , 'AMAZE'],
                'BEST' => ['TIKTOK', 'SHOPEE', 'LAZADA', 'CRM' , 'AMAZE'],
                'KERRY' => ['TIKTOK', 'SHOPEE', 'LAZADA', 'CRM' , 'AMAZE'],
                'NOVA' => ['TIKTOK', 'SHOPEE', 'LAZADA', 'CRM' , 'AMAZE'],
            ];
            $shippingDataALL = [];
            $orTherShipping = [];
            foreach ($shippingCompaniesALL as $company => $orderTypes) {

                $filtered = $records->filter(function ($item) use ($company) {
                    return $item->SHIPPING_SHORT === $company;
                });

                // กรอง ORDER_TYPE_SHORT ถ้ามีค่าที่ต้องการ
                if (!empty($orderTypes)) {
                    $filtered = $filtered->filter(function ($item) use ($orderTypes) {
                        return in_array($item->ORDER_TYPE_SHORT, $orderTypes);
                    });
                }



                $total = $filtered->where('STATUS', '!=', 'C')->count();
                // ->where('SHIPPING','like',$shippingCompanies)
                //->where('STATUS', 'N') // เงื่อนไขเพิ่ม เช่น STATUS ต้องเป็น 'N'
                // ->count();
                $pack = $filtered->where('STATUS', 'P')->count();
                $unpack = $filtered->where('STATUS', 'N')->count();
                $remaining = $total - $pack;
                $remaining_SO_IDs = $filtered->where('STATUS');


                $shippingDataALL[$company] = [
                    'total' => $total,
                    'packed' => $pack,
                    'unpacked' => $unpack,
                    'remaining' => $remaining
                ];
            }
            // ตรวจสอบขนส่งที่ไม่อยู่ใน $shippingCompaniesALL
            $otherShipping = $records->pluck('SHIPPING_SHORT')->unique()->filter(function ($shipping) use ($shippingCompaniesALL) {
                return !array_key_exists($shipping, $shippingCompaniesALL);
            });

            // เก็บข้อมูลของขนส่งที่ไม่อยู่ใน $shippingCompaniesALL
            foreach ($otherShipping as $shipping) {
                $filtered = $records->filter(function ($item) use ($shipping) {
                    return $item->SHIPPING_SHORT === $shipping;
                });

                $total = $filtered->where('STATUS', '!=', 'C')->count();
                $pack = $filtered->where('STATUS', 'P')->count();
                $unpack = $filtered->where('STATUS', 'N')->count();
                $remaining = $total - $pack;

                // เก็บข้อมูลของขนส่งอื่นๆ ที่ไม่มีใน $shippingCompaniesALL
                $orTherShipping[$shipping] = [
                    'total' => $total,
                    'packed' => $pack,
                    'unpacked' => $unpack,
                    'remaining' => $remaining,
                ];
            }

            $SaleschannelsALL = [
                'TIKTOK',
                'SHOPEE',
                'LAZADA',
                'CRM',
                'AMAZE',
            ];
            $SaleschannelsdataALL = [];

            foreach ($SaleschannelsALL as $company) {

                $filtered = $records->where('ORDER_TYPE_SHORT', $company);

                $total =  $filtered->where('STATUS', '!=', 'C')->count();
                $pack = $filtered->where('STATUS', 'P')->count();
                $unpack = $filtered->where('STATUS', 'N')->count();
                $remaining = $total - $pack;
                $remaining_SO_IDs = $filtered->where('STATUS');


                $totalAll += $total;
                $packAll += $pack;
                $unpackAll += $unpack;
                $remainingAll += $remaining;
                $packPercentage = $total > 0 ? round(($pack / $total) * 100) : 0;
                $unpackPercentage = $total > 0 ? round(($unpack / $total) * 100) : 0;
                $remainingPercentage = $total > 0 ? round(($remaining / $total) * 100) : 0;

                $SaleschannelsdataALL[$company] = [
                    'total' => $total,
                    'packed' => $pack,
                    'unpacked' => $unpack,
                    'remaining' => $remaining,
                    'remaining_SO_IDs' => $remaining_SO_IDs
                ];
                $SaleschannelsdataALL['Total'] = [
                    'total' => $totalAll,
                    'packed' => $packAll,
                    // 'unpacked' => $unpackAll,
                    // 'remaining' => $remainingAll,
                    'remaining' => $remainingAll,
                    'packPercentage' => $packPercentage,
                    // 'unpackPercentage' => $totalAll > 0 ? ($unpackAll / $totalAll) * 100 : 0,
                    'remainingPercentage' =>  $remainingPercentage
                ];
            }
            return view('index_marketing', compact('shippingDataALL', 'SaleschannelsdataALL', 'orTherShipping', 'page'));
        }


        if ($page == 'MP') {
            $shippingCompaniesMP = [
                'SPX' => ['TIKTOK', 'SHOPEE', 'LAZADA','AMAZE'],
                'LEX' => ['TIKTOK', 'SHOPEE', 'LAZADA','AMAZE'],
                'J&T' => ['TIKTOK', 'SHOPEE', 'LAZADA','AMAZE'],
                'FLASH' => ['TIKTOK', 'SHOPEE', 'LAZADA','AMAZE'],
                'DHL' => ['TIKTOK', 'SHOPEE', 'LAZADA','AMAZE'],
                'BEST' => ['TIKTOK', 'SHOPEE', 'LAZADA','AMAZE'],
                'KERRY' => ['TIKTOK', 'SHOPEE', 'LAZADA','AMAZE'],
                'NOVA' => ['TIKTOK', 'SHOPEE', 'LAZADA','AMAZE'],
            ];
            $shippingDataMP = [];

            foreach ($shippingCompaniesMP as $company => $orderTypes) {

                $filtered = $records->filter(function ($item) use ($company) {
                    return $item->SHIPPING_SHORT === $company;
                });

                // กรอง ORDER_TYPE_SHORT ถ้ามีค่าที่ต้องการ
                if (!empty($orderTypes)) {
                    $filtered = $filtered->filter(function ($item) use ($orderTypes) {
                        return in_array($item->ORDER_TYPE_SHORT, $orderTypes);
                    });
                }



                $total = $filtered->where('STATUS', '!=', 'C')->count();
                // ->where('SHIPPING','like',$shippingCompanies)
                //->where('STATUS', 'N') // เงื่อนไขเพิ่ม เช่น STATUS ต้องเป็น 'N'
                // ->count();
                $pack = $filtered->where('STATUS', 'P')->count();
                $unpack = $filtered->where('STATUS', 'N')->count();
                $remaining = $total - $pack;
                $remaining_SO_IDs = $filtered->where('STATUS');


                $shippingDataMP[$company] = [
                    'total' => $total,
                    'packed' => $pack,
                    'unpacked' => $unpack,
                    'remaining' => $remaining
                ];
            }
            $orTherShipping = [];
            // ตรวจสอบขนส่งที่ไม่อยู่ใน $shippingCompaniesALL
            $otherShipping = $records->pluck('SHIPPING_SHORT')->unique()->filter(function ($shipping) use ($shippingCompaniesMP) {
                return !array_key_exists($shipping, $shippingCompaniesMP);
            });

            // เก็บข้อมูลของขนส่งที่ไม่อยู่ใน $shippingCompaniesALL
            foreach ($otherShipping as $shipping) {
                $filtered = $records->filter(function ($item) use ($shipping) {
                    return $item->SHIPPING_SHORT === $shipping;
                });

                $total = $filtered->where('STATUS', '!=', 'C')->count();
                $pack = $filtered->where('STATUS', 'P')->count();
                $unpack = $filtered->where('STATUS', 'N')->count();
                $remaining = $total - $pack;

                // เก็บข้อมูลของขนส่งอื่นๆ ที่ไม่มีใน $shippingCompaniesALL
                $orTherShipping[$shipping] = [
                    'total' => $total,
                    'packed' => $pack,
                    'unpacked' => $unpack,
                    'remaining' => $remaining,
                ];
            }

            $SaleschannelsMP = [
                'TIKTOK',
                'SHOPEE',
                'LAZADA',
                'AMAZE',
            ];
            $SaleschannelsdataMP = [];
            foreach ($SaleschannelsMP as $company) {

                $filtered = $records->where('ORDER_TYPE_SHORT', $company);

                $total =  $filtered->where('STATUS', '!=', 'C')->where('ORDER_TYPE_SHORT', '!=', 'CRM')->count();
                $pack = $filtered->where('STATUS', 'P')->count();
                $unpack = $filtered->where('STATUS', 'N')->count();
                $remaining = $total - $pack;
                $remaining_SO_IDs = $filtered->where('STATUS');


                $totalAll += $total;
                $packAll += $pack;
                $unpackAll += $unpack;
                $remainingAll += $remaining;
                $packPercentage = $total > 0 ? round(($pack / $total) * 100) : 0;
                $unpackPercentage = $total > 0 ? round(($unpack / $total) * 100) : 0;
                $remainingPercentage = $total > 0 ? round(($remaining / $total) * 100) : 0;

                $SaleschannelsdataMP[$company] = [
                    'total' => $total,
                    'packed' => $pack,
                    'unpacked' => $unpack,
                    'remaining' => $remaining,
                    'remaining_SO_IDs' => $remaining_SO_IDs
                ];

                $SaleschannelsdataMP['Total'] = [
                    'totalAll' => $totalAll,
                    'packedAll' => $packAll,
                    // 'unpacked' => $unpackAll,
                    // 'remaining' => $remainingAll,
                    'remainingAll' => $remainingAll,
                    'packPercentageAll' => $packPercentage,
                    // 'unpackPercentage' => $totalAll > 0 ? ($unpackAll / $totalAll) * 100 : 0,
                    'remainingPercentageAll' =>  $remainingPercentage
                ];
            }
            return view('index_marketing', compact('shippingDataMP', 'SaleschannelsdataMP', 'orTherShipping','page'));
        }




        if ($page == 'CRM') {
            $shippingCompaniesCRM = [
                'SPX' => 'CRM',
                'LEX' => 'CRM',
                'J&T' => 'CRM',
                'FLASH' => 'CRM',
                'DHL' => 'CRM',
                'BEST' => 'CRM',
                'KERRY' => 'CRM',
                'NOVA' => 'CRM',
            ];

            $shippingDataCRM = [];

            foreach ($shippingCompaniesCRM as $company => $orderTypes) {

                $filtered = $records->filter(function ($item) use ($company) {
                    return $item->SHIPPING_SHORT === $company;
                });

                // กรอง ORDER_TYPE_SHORT ถ้ามีค่าที่ต้องการ
                if (!empty($orderTypes)) {
                    $filtered = $filtered->filter(function ($item) use ($orderTypes) {
                        return $item->ORDER_TYPE_SHORT === $orderTypes;
                    });
                }


                $total = $filtered->where('STATUS', '!=', 'C')->count();
                // ->where('SHIPPING','like',$shippingCompanies)
                //->where('STATUS', 'N') // เงื่อนไขเพิ่ม เช่น STATUS ต้องเป็น 'N'
                // ->count();
                $pack = $filtered->where('STATUS', 'P')->count();
                $unpack = $filtered->where('STATUS', 'N')->count();
                $remaining = $total - $pack;
                $remaining_SO_IDs = $filtered->where('STATUS');


                $shippingDataCRM[$company] = [
                    'total' => $total,
                    'packed' => $pack,
                    'unpacked' => $unpack,
                    'remaining' => $remaining
                ];
            }

            $orTherShipping = [];
            // ตรวจสอบขนส่งที่ไม่อยู่ใน $shippingCompaniesALL
            $otherShipping = $records->pluck('SHIPPING_SHORT')->unique()->filter(function ($shipping) use ($shippingCompaniesCRM) {
                return !array_key_exists($shipping, $shippingCompaniesCRM);
            });

            // เก็บข้อมูลของขนส่งที่ไม่อยู่ใน $shippingCompaniesALL
            foreach ($otherShipping as $shipping) {
                $filtered = $records->filter(function ($item) use ($shipping) {
                    return $item->SHIPPING_SHORT === $shipping;
                });

                $total = $filtered->where('STATUS', '!=', 'C')->count();
                $pack = $filtered->where('STATUS', 'P')->count();
                $unpack = $filtered->where('STATUS', 'N')->count();
                $remaining = $total - $pack;

                // เก็บข้อมูลของขนส่งอื่นๆ ที่ไม่มีใน $shippingCompaniesALL
                $orTherShipping[$shipping] = [
                    'total' => $total,
                    'packed' => $pack,
                    'unpacked' => $unpack,
                    'remaining' => $remaining,
                ];
            }


            $SaleschannelsCRM =  ['CRM'];


            // $SaleschannelsdataALL = [];
            // $SaleschannelsdataCRM =[];
            $totalAll = 0;
            $packAll = 0;
            $unpackAll = 0;
            $remainingAll = 0;

            foreach ($SaleschannelsCRM as $company) {

                $filtered = $records->where('ORDER_TYPE_SHORT', $company);

                $total =  $filtered->where('STATUS', '!=', 'C')->count();
                $pack = $filtered->where('STATUS', 'P')->count();
                $unpack = $filtered->where('STATUS', 'N')->count();
                $remaining = $total - $pack;
                $remaining_SO_IDs = $filtered->where('STATUS');


                $totalAll += $total;
                $packAll += $pack;
                $unpackAll += $unpack;
                $remainingAll += $remaining;
                $packPercentage = $total > 0 ? round(($pack / $total) * 100) : 0;
                $unpackPercentage = $total > 0 ? round(($unpack / $total) * 100) : 0;
                $remainingPercentage = $total > 0 ? round(($remaining / $total) * 100) : 0;

                $SaleschannelsdataCRM[$company] = [
                    'total' => $total,
                    'packed' => $pack,
                    'unpacked' => $unpack,
                    'remaining' => $remaining,
                    'remaining_SO_IDs' => $remaining_SO_IDs
                ];
                $SaleschannelsdataCRM['Total'] = [
                    'total' => $totalAll,
                    'packed' => $packAll,
                    // 'unpacked' => $unpackAll,
                    // 'remaining' => $remainingAll,
                    'remaining' => $remainingAll,
                    'packPercentage' => $packPercentage,
                    // 'unpackPercentage' => $totalAll > 0 ? ($unpackAll / $totalAll) * 100 : 0,
                    'remainingPercentage' =>  $remainingPercentage
                ];
            }
            return view('index_marketing', compact('shippingDataCRM', 'SaleschannelsdataCRM','orTherShipping', 'page'));
        }

    }
}
