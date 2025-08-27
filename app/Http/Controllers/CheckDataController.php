<?php

namespace App\Http\Controllers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Jobs\ImportBigDataJob;

class CheckDataController extends Controller
{

    public function index(){
        $monthlyCountsBIG = DB::connection('BIGDATA')->table('dbo.PB_SALEORDER')
        ->selectRaw("YEAR(PACKING_DATE) as year, MONTH(PACKING_DATE) as month, COUNT(*) as total")
        ->whereBetween('PACKING_DATE', ['2022-01-01', '2025-12-31'])
        ->groupBy(DB::raw('YEAR(PACKING_DATE)'), DB::raw('MONTH(PACKING_DATE)'))
        ->orderByRaw('YEAR(PACKING_DATE), MONTH(PACKING_DATE)')
        ->get();

        $monthlyCountsCRM = DB::table('dbo.View_crm_PB_SALEORDER as so')
        ->join('dbo.View_crm_PB_SALEORDER_LINE as line', 'so.SO_ID', '=', 'line.SO_ID')
        ->selectRaw("YEAR(PACKING_DATE) as year, MONTH(PACKING_DATE) as month, COUNT(*) as total")
        ->whereBetween('PACKING_DATE', ['2022-01-01', '2025-12-31'])
        ->groupBy(DB::raw('YEAR(PACKING_DATE)'), DB::raw('MONTH(PACKING_DATE)'))
        // ->orderBy('line.ITEMID')
        ->orderByRaw('YEAR(PACKING_DATE), MONTH(PACKING_DATE)')
        ->get();


        return view('dataDB', [
            'success' => "ดึงข้อมูลสำเร็จแล้ว",
            'monthlyCountsBIG' => $monthlyCountsBIG,
            'monthlyCountsCRM' => $monthlyCountsCRM
    ]);
    }

}
