<?php

namespace App\Http\Controllers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Jobs\ImportBigDataJob;
use GrahamCampbell\ResultType\Success;

class TranferDbController extends Controller
{

    public function index()
    {
        ini_set('max_execution_time', 21600);

        //   $test =  DB::connection('nova_crm')->table('dbo.View_crm_PB_SALEORDER as header')
        //     ->join('dbo.View_crm_PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
        //     ->whereYear('header.PACKING_DATE', 2024)
        //     ->whereMonth('header.PACKING_DATE', 12)
        //     // ->distinct()
        //     ->orderBy('header.PACKING_DATE', 'desc')
        //     ->get();

        //     $count = count($test);
        //     dd($count);
        //     exit();
        // for ($month = 6; $month >= 1; $month--) {
        // $record =
        // DB::table('dbo.PB_SALEORDER')
        //         ->whereBetween('PACKING_DATE', ['2025-07-01','2025-07-06'])
        // ->whereYear('PACKING_DATE', 2025)
        // ->whereMonth('PACKING_DATE', $month)
        // ->distinct()
        // ->orderBy('PACKING_DATE', 'desc')
        //     ->get();
        // $count = count($record);
        // dd($count);
        // exit();
        // $count = count($record);
        // dd($count);
        // ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
        //     $insertData = [];
        //     foreach ($records_lines as $record) {
        //         $remark = mb_substr($record->REMARK ?? '', 0, 255, 'UTF-8');
        //         $insertData[] = [
        //             'COMID' => $record->COMID,
        //             'SO_ID' => $record->SO_ID,
        //             'ORDER_TYPE' => $record->ORDER_TYPE,
        //             'REV_NO' => $record->REV_NO,
        //             'PACKING_DATE' => $record->PACKING_DATE,
        //             'SO_DATE' => $record->SO_DATE,
        //             'SO_TIME' => $record->SO_TIME,
        //             'SO_DATETIME' => $record->SO_DATETIME,
        //             'CUS_ID' => $record->CUS_ID,
        //             'CUS_NAME' => $record->CUS_NAME,
        //             'CUS_FRIST_NAME' => $record->CUS_FRIST_NAME,
        //             'CUS_LAST_NAME' => $record->CUS_LAST_NAME,
        //             'CUS_ADDRESS' => $record->CUS_ADDRESS,
        //             'CUS_TUMBON' => $record->CUS_TUMBON,
        //             'CUS_AMPHOE' => $record->CUS_AMPHOE,
        //             'CUS_CITY' => $record->CUS_CITY,
        //             'CUS_ZIP_CODE' => $record->CUS_ZIP_CODE,
        //             'CUS_TEL' => $record->CUS_TEL,
        //             'TAX_ID' => "",
        //             'TAX_TYPE' => "",
        //             'TAX_EMAIL' => "",
        //             'TAX_BRANCH_CODE' => "",
        //             'TAX_BRANCH_NAME' => "",
        //             'SALEMAN_ID' => $record->SALEMAN_ID,
        //             'PO_CUSTOMER' => $record->PO_CUSTOMER,
        //             'DESCRIPTION1' => $record->DESCRIPTION1,
        //             'DESCRIPTION2' => $record->DESCRIPTION2,
        //             'VAT' => $record->VAT,
        //             'WITHHOLDING_TAX' => $record->WITHHOLDING_TAX,
        //             'TOTALPRICE' => $record->TOTALPRICE,
        //             'DISCOUNT' => $record->DISCOUNT,
        //             'BALANCEPRICE' => $record->BALANCEPRICE,
        //             'PRICE_TYPE' => $record->PRICE_TYPE,
        //             'CURRENCYID' => $record->CURRENCYID,
        //             'CREDIT' => $record->CREDIT,
        //             'PAYMENTID' => $record->PAYMENTID,
        //             'PAYMENT_STATUS' => $record->PAYMENT_STATUS,
        //             'INVOICENO' => $record->INVOICENO,
        //             'INVOICEDATE' => $record->INVOICEDATE,
        //             'STATUS' => $record->STATUS,
        //             'DELIVERY_DATE' => $record->DELIVERY_DATE,
        //             'SO_EXPRESS' => $record->SO_EXPRESS,
        //             'SHIPPING' => $record->SHIPPING,
        //             'SHIPPING_PAYMENT' => $record->SHIPPING_PAYMENT,
        //             'TRACKING_NO' => $record->TRACKING_NO,
        //             'SORTING_CODE' => "",
        //             'SHIPPING_RECEIVE_DATE' => $record->SHIPPING_RECEIVE_DATE,
        //             'SHIPPING_STATUS' => $record->SHIPPING_STATUS,
        //             'SHIPPING_STATUS_DATE' => $record->SHIPPING_STATUS_DATE,
        //             'SHIPPING_BY' => $record->SHIPPING_BY,
        //             'PICK_STATUS' => $record->PICK_STATUS,
        //             'PICK_DATE' => $record->PICK_DATE,
        //             'PICK_BY' => $record->PICK_BY,
        //             'PACK_STATUS' => $record->PACK_STATUS,
        //             'PACK_DATE' => $record->PACK_DATE,
        //             'PACK_BY' => $record->PACK_BY,
        //             'CLOSE_BOX_STATUS' => $record->CLOSE_BOX_STATUS,
        //             'CLOSE_BOX_DATE' => $record->CLOSE_BOX_DATE,
        //             'CLOSE_BOX_BY' => $record->CLOSE_BOX_BY,
        //             'INVOICE_REQ' => $record->INVOICE_REQ,
        //             'CHANNEL_NAME' => $record->CHANNEL_NAME,
        //             'CHANNEL_TALK' => "",
        //             'CHECK_TRACK' => $record->CHECK_TRACK,
        //             'CHECK_NAV' => $record->CHECK_NAV,
        //             'CHECK_PRINT' => $record->CHECK_PRINT,
        //             'CHECK_PRINT_O' => $record->CHECK_PRINT_O,
        //             'CHECK_STC' => $record->CHECK_STC,
        //             'CHECK_BARCODE' => "",
        //             'SORT_PRINT' => $record->SORT_PRINT,
        //             'TOTAL_PRINT' => $record->TOTAL_PRINT,
        //             'SO_NAV' => $record->SO_NAV,
        //             'SO_NAV_SHIP_DATE' => $record->SO_NAV_SHIP_DATE,
        //             'REMARK' => $remark,
        //             'CONSENT' => $record->CONSENT,
        //             'SEX' => $record->SEX,
        //             'DISEASE' => $record->DISEASE,
        //             'PACK_SET' => $record->PACK_SET,
        //             'PRINT_STATUS' => $record->PRINT_STATUS,
        //             'CREATEBY' => Carbon::now(),
        //             'CREATEDATE' => Carbon::now(),
        //             'MODIFYBY' => Carbon::now(),
        //             'MODIFYDATE' => Carbon::now(),

        //         ];
        //     }
        //     foreach (array_chunk($insertData, 20) as $batch) {
        //         DB::connection('BIGDATA')->table('dbo.PB_SALEORDER')->insert($batch);
        //     }

        //     echo "เสร็จ chunk $chunkIndex<br><br>";
        //     echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
        //     $totalCount += count($records_lines);
        //     flush();
        // });
        // }


        // for ($month = 6; $month >= 1; $month--) {
        //   $record =
        //   DB::table('dbo.PB_SALEORDER as header')
        //         ->join('dbo.PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
        //          ->whereBetween('header.PACKING_DATE', ['2025-07-01','2025-07-06'])
        //         // ->whereYear('header.PACKING_DATE', 2025)
        //         // ->whereMonth('header.PACKING_DATE', $month)
        //         ->orderBy('header.PACKING_DATE', 'desc')
        //         // ->get();

        //         // $count = count($record);
        //         // dd($count);
        //         ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
        //             // $insertData = [];
        //             $insertDataline = [];
        //             foreach ($records_lines as $record_line) {
        //                 $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
        //                 $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
        //                 $insertDataline[] = [
        //                     'SO_ID' => $record_line->SO_ID,
        //                     'ITEM_NO' => $record_line->ITEM_NO,
        //                     'ITEMID' => $record_line->ITEMID,
        //                     'ITEM_NAME' => $itemname,
        //                     'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
        //                     'QTY' => $record_line->QTY,
        //                     'UNITPRICE' => $record_line->UNITPRICE,
        //                     'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
        //                     'DISCOUNT' => $record_line->DISCOUNT,
        //                     'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
        //                     'PAID_PRICE' => $record_line->PAID_PRICE,
        //                     'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
        //                     'TOTALPRICE' => $record_line->TOTALPRICE,
        //                     'BOMID' => $record_line->BOMID,
        //                     'ORDER_QTY' => $record_line->ORDER_QTY,
        //                     'PRODID' => $record_line->PRODID,
        //                     'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
        //                     'REMARK' => $remark,
        //                     'ROW_COUNT' => 0,
        //                     'CREATEBY' => $record_line->CREATEBY,
        //                     'CREATEDATE' => $record_line->CREATEDATE ?: null,
        //                     'MODIFYBY' => $record_line->MODIFYBY ?: null,
        //                     'MODIFYDATE' => $record_line->MODIFYDATE ?: null
        //                 ];
        //             }

        //             foreach (array_chunk($insertDataline, 20) as $batch) {
        //                 DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
        //             }
        //             echo "เสร็จ chunk $chunkIndex<br><br>";
        //             echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
        //             $totalCount += count($records_lines);
        //             flush();
        //         });
        // }


        // for ($month = 12; $month >= 1; $month--) {
        //     DB::connection('nova_crm')->table('dbo.View_crm_PB_SALEORDER')
        //         ->whereYear('PACKING_DATE', 2024)
        //         ->whereMonth('PACKING_DATE', $month)
        //         ->distinct()
        //         ->orderBy('PACKING_DATE', 'desc')
        //         // ->get();

        //         // $count = count($record);
        //         // dd($count);
        //         ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
        //             $insertData = [];
        //             foreach ($records_lines as $record) {
        //                 $remark = mb_substr($record->REMARK ?? '', 0, 255, 'UTF-8');
        //                 $insertData[] = [
        //                     'COMID' => $record->COMID,
        //                     'SO_ID' => $record->SO_ID,
        //                     'ORDER_TYPE' => $record->ORDER_TYPE,
        //                     'REV_NO' => $record->REV_NO,
        //                     'PACKING_DATE' => $record->PACKING_DATE,
        //                     'SO_DATE' => $record->SO_DATE,
        //                     'SO_TIME' => $record->SO_TIME,
        //                     'SO_DATETIME' => $record->SO_DATETIME,
        //                     'CUS_ID' => $record->CUS_ID,
        //                     'CUS_NAME' => $record->CUS_NAME,
        //                     'CUS_FRIST_NAME' => $record->CUS_FRIST_NAME,
        //                     'CUS_LAST_NAME' => $record->CUS_LAST_NAME,
        //                     'CUS_ADDRESS' => $record->CUS_ADDRESS,
        //                     'CUS_TUMBON' => $record->CUS_TUMBON,
        //                     'CUS_AMPHOE' => $record->CUS_AMPHOE,
        //                     'CUS_CITY' => $record->CUS_CITY,
        //                     'CUS_ZIP_CODE' => $record->CUS_ZIP_CODE,
        //                     'CUS_TEL' => $record->CUS_TEL,
        //                     'TAX_ID' => "",
        //                     'TAX_TYPE' => "",
        //                     'TAX_EMAIL' => "",
        //                     'TAX_BRANCH_CODE' => "",
        //                     'TAX_BRANCH_NAME' => "",
        //                     'SALEMAN_ID' => $record->SALEMAN_ID,
        //                     'PO_CUSTOMER' => $record->PO_CUSTOMER,
        //                     'DESCRIPTION1' => $record->DESCRIPTION1,
        //                     'DESCRIPTION2' => $record->DESCRIPTION2,
        //                     'VAT' => $record->VAT,
        //                     'WITHHOLDING_TAX' => $record->WITHHOLDING_TAX,
        //                     'TOTALPRICE' => $record->TOTALPRICE,
        //                     'DISCOUNT' => $record->DISCOUNT,
        //                     'BALANCEPRICE' => $record->BALANCEPRICE,
        //                     'PRICE_TYPE' => $record->PRICE_TYPE,
        //                     'CURRENCYID' => $record->CURRENCYID,
        //                     'CREDIT' => $record->CREDIT,
        //                     'PAYMENTID' => $record->PAYMENTID,
        //                     'PAYMENT_STATUS' => $record->PAYMENT_STATUS,
        //                     'INVOICENO' => $record->INVOICENO,
        //                     'INVOICEDATE' => $record->INVOICEDATE,
        //                     'STATUS' => $record->STATUS,
        //                     'DELIVERY_DATE' => $record->DELIVERY_DATE,
        //                     'SO_EXPRESS' => $record->SO_EXPRESS,
        //                     'SHIPPING' => $record->SHIPPING,
        //                     'SHIPPING_PAYMENT' => $record->SHIPPING_PAYMENT,
        //                     'TRACKING_NO' => $record->TRACKING_NO,
        //                     'SORTING_CODE' => "",
        //                     'SHIPPING_RECEIVE_DATE' => $record->SHIPPING_RECEIVE_DATE,
        //                     'SHIPPING_STATUS' => $record->SHIPPING_STATUS,
        //                     'SHIPPING_STATUS_DATE' => $record->SHIPPING_STATUS_DATE,
        //                     'SHIPPING_BY' => $record->SHIPPING_BY,
        //                     'PICK_STATUS' => $record->PICK_STATUS,
        //                     'PICK_DATE' => $record->PICK_DATE,
        //                     'PICK_BY' => $record->PICK_BY,
        //                     'PACK_STATUS' => $record->PACK_STATUS,
        //                     'PACK_DATE' => $record->PACK_DATE,
        //                     'PACK_BY' => $record->PACK_BY,
        //                     'CLOSE_BOX_STATUS' => $record->CLOSE_BOX_STATUS,
        //                     'CLOSE_BOX_DATE' => $record->CLOSE_BOX_DATE,
        //                     'CLOSE_BOX_BY' => $record->CLOSE_BOX_BY,
        //                     'INVOICE_REQ' => $record->INVOICE_REQ,
        //                     'CHANNEL_NAME' => $record->CHANNEL_NAME,
        //                     'CHANNEL_TALK' => "",
        //                     'CHECK_TRACK' => $record->CHECK_TRACK,
        //                     'CHECK_NAV' => $record->CHECK_NAV,
        //                     'CHECK_PRINT' => $record->CHECK_PRINT,
        //                     'CHECK_PRINT_O' => $record->CHECK_PRINT_O,
        //                     'CHECK_STC' => $record->CHECK_STC,
        //                     'CHECK_BARCODE' => "",
        //                     'SORT_PRINT' => $record->SORT_PRINT,
        //                     'TOTAL_PRINT' => $record->TOTAL_PRINT,
        //                     'SO_NAV' => $record->SO_NAV,
        //                     'SO_NAV_SHIP_DATE' => $record->SO_NAV_SHIP_DATE,
        //                     'REMARK' => $remark,
        //                     'CONSENT' => $record->CONSENT,
        //                     'SEX' => $record->Sex,
        //                     'DISEASE' => $record->DISEASE,
        //                     'PACK_SET' => $record->PACK_SET,
        //                     'PRINT_STATUS' => $record->PRINT_STATUS,
        //                     'CREATEBY' => Carbon::now(),
        //                     'CREATEDATE' => Carbon::now(),
        //                     'MODIFYBY' => Carbon::now(),
        //                     'MODIFYDATE' => Carbon::now(),

        //                 ];
        //             }
        //             foreach (array_chunk($insertData, 20) as $batch) {
        //                 DB::connection('BIGDATA')->table('dbo.PB_SALEORDER')->insert($batch);
        //             }

        //             echo "เสร็จ chunk $chunkIndex<br><br>";
        //             echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
        //             $totalCount += count($records_lines);
        //             flush();
        //         });
        // }

        // for ($month = 12; $month >= 1; $month--) {
        //     DB::connection('nova_crm')->table('dbo.View_crm_PB_SALEORDER')
        //         ->whereYear('PACKING_DATE', 2023)
        //         ->whereMonth('PACKING_DATE', $month)
        //         ->distinct()
        //         ->orderBy('PACKING_DATE', 'desc')
        //         // ->get();

        //         // $count = count($record);
        //         // dd($count);
        //         ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
        //             $insertData = [];
        //             foreach ($records_lines as $record) {
        //                 $remark = mb_substr($record->REMARK ?? '', 0, 255, 'UTF-8');
        //                 $insertData[] = [
        //                     'COMID' => $record->COMID,
        //                     'SO_ID' => $record->SO_ID,
        //                     'ORDER_TYPE' => $record->ORDER_TYPE,
        //                     'REV_NO' => $record->REV_NO,
        //                     'PACKING_DATE' => $record->PACKING_DATE,
        //                     'SO_DATE' => $record->SO_DATE,
        //                     'SO_TIME' => $record->SO_TIME,
        //                     'SO_DATETIME' => $record->SO_DATETIME,
        //                     'CUS_ID' => $record->CUS_ID,
        //                     'CUS_NAME' => $record->CUS_NAME,
        //                     'CUS_FRIST_NAME' => $record->CUS_FRIST_NAME,
        //                     'CUS_LAST_NAME' => $record->CUS_LAST_NAME,
        //                     'CUS_ADDRESS' => $record->CUS_ADDRESS,
        //                     'CUS_TUMBON' => $record->CUS_TUMBON,
        //                     'CUS_AMPHOE' => $record->CUS_AMPHOE,
        //                     'CUS_CITY' => $record->CUS_CITY,
        //                     'CUS_ZIP_CODE' => $record->CUS_ZIP_CODE,
        //                     'CUS_TEL' => $record->CUS_TEL,
        //                     'TAX_ID' => "",
        //                     'TAX_TYPE' => "",
        //                     'TAX_EMAIL' => "",
        //                     'TAX_BRANCH_CODE' => "",
        //                     'TAX_BRANCH_NAME' => "",
        //                     'SALEMAN_ID' => $record->SALEMAN_ID,
        //                     'PO_CUSTOMER' => $record->PO_CUSTOMER,
        //                     'DESCRIPTION1' => $record->DESCRIPTION1,
        //                     'DESCRIPTION2' => $record->DESCRIPTION2,
        //                     'VAT' => $record->VAT,
        //                     'WITHHOLDING_TAX' => $record->WITHHOLDING_TAX,
        //                     'TOTALPRICE' => $record->TOTALPRICE,
        //                     'DISCOUNT' => $record->DISCOUNT,
        //                     'BALANCEPRICE' => $record->BALANCEPRICE,
        //                     'PRICE_TYPE' => $record->PRICE_TYPE,
        //                     'CURRENCYID' => $record->CURRENCYID,
        //                     'CREDIT' => $record->CREDIT,
        //                     'PAYMENTID' => $record->PAYMENTID,
        //                     'PAYMENT_STATUS' => $record->PAYMENT_STATUS,
        //                     'INVOICENO' => $record->INVOICENO,
        //                     'INVOICEDATE' => $record->INVOICEDATE,
        //                     'STATUS' => $record->STATUS,
        //                     'DELIVERY_DATE' => $record->DELIVERY_DATE,
        //                     'SO_EXPRESS' => $record->SO_EXPRESS,
        //                     'SHIPPING' => $record->SHIPPING,
        //                     'SHIPPING_PAYMENT' => $record->SHIPPING_PAYMENT,
        //                     'TRACKING_NO' => $record->TRACKING_NO,
        //                     'SORTING_CODE' => "",
        //                     'SHIPPING_RECEIVE_DATE' => $record->SHIPPING_RECEIVE_DATE,
        //                     'SHIPPING_STATUS' => $record->SHIPPING_STATUS,
        //                     'SHIPPING_STATUS_DATE' => $record->SHIPPING_STATUS_DATE,
        //                     'SHIPPING_BY' => $record->SHIPPING_BY,
        //                     'PICK_STATUS' => $record->PICK_STATUS,
        //                     'PICK_DATE' => $record->PICK_DATE,
        //                     'PICK_BY' => $record->PICK_BY,
        //                     'PACK_STATUS' => $record->PACK_STATUS,
        //                     'PACK_DATE' => $record->PACK_DATE,
        //                     'PACK_BY' => $record->PACK_BY,
        //                     'CLOSE_BOX_STATUS' => $record->CLOSE_BOX_STATUS,
        //                     'CLOSE_BOX_DATE' => $record->CLOSE_BOX_DATE,
        //                     'CLOSE_BOX_BY' => $record->CLOSE_BOX_BY,
        //                     'INVOICE_REQ' => $record->INVOICE_REQ,
        //                     'CHANNEL_NAME' => $record->CHANNEL_NAME,
        //                     'CHANNEL_TALK' => "",
        //                     'CHECK_TRACK' => $record->CHECK_TRACK,
        //                     'CHECK_NAV' => $record->CHECK_NAV,
        //                     'CHECK_PRINT' => $record->CHECK_PRINT,
        //                     'CHECK_PRINT_O' => $record->CHECK_PRINT_O,
        //                     'CHECK_STC' => $record->CHECK_STC,
        //                     'CHECK_BARCODE' => "",
        //                     'SORT_PRINT' => $record->SORT_PRINT,
        //                     'TOTAL_PRINT' => $record->TOTAL_PRINT,
        //                     'SO_NAV' => $record->SO_NAV,
        //                     'SO_NAV_SHIP_DATE' => $record->SO_NAV_SHIP_DATE,
        //                     'REMARK' => $remark,
        //                     'CONSENT' => $record->CONSENT,
        //                     'SEX' => $record->Sex,
        //                     'DISEASE' => $record->DISEASE,
        //                     'PACK_SET' => $record->PACK_SET,
        //                     'PRINT_STATUS' => $record->PRINT_STATUS,
        //                     'CREATEBY' => Carbon::now(),
        //                     'CREATEDATE' => Carbon::now(),
        //                     'MODIFYBY' => Carbon::now(),
        //                     'MODIFYDATE' => Carbon::now(),

        //                 ];
        //             }
        //             foreach (array_chunk($insertData, 20) as $batch) {
        //                 DB::connection('BIGDATA')->table('dbo.PB_SALEORDER')->insert($batch);
        //             }

        //             echo "เสร็จ chunk $chunkIndex<br><br>";
        //             echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
        //             $totalCount += count($records_lines);
        //             flush();
        //         });
        // }
        // for ($month = 12; $month >= 1; $month--) {
        //     DB::connection('nova_crm')->table('dbo.View_crm_PB_SALEORDER as header')
        //         ->join('dbo.View_crm_PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
        //         ->whereYear('header.PACKING_DATE', 2024)
        //         ->whereMonth('header.PACKING_DATE', $month)
        //         ->distinct()
        //         ->orderBy('header.PACKING_DATE', 'desc')
        //         ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
        //             // $insertData = [];
        //             $insertDataline = [];
        //             foreach ($records_lines as $record_line) {
        //                 $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
        //                 $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
        //                 $insertDataline[] = [
        //                     'SO_ID' => $record_line->SO_ID,
        //                     'ITEM_NO' => $record_line->ITEM_NO,
        //                     'ITEMID' => $record_line->ITEMID,
        //                     'ITEM_NAME' => $itemname,
        //                     'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
        //                     'QTY' => $record_line->QTY,
        //                     'UNITPRICE' => $record_line->UNITPRICE,
        //                     'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
        //                     'DISCOUNT' => $record_line->DISCOUNT,
        //                     'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
        //                     'PAID_PRICE' => $record_line->PAID_PRICE,
        //                     'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
        //                     'TOTALPRICE' => $record_line->TOTALPRICE,
        //                     'BOMID' => $record_line->BOMID,
        //                     'ORDER_QTY' => $record_line->ORDER_QTY,
        //                     'PRODID' => $record_line->PRODID,
        //                     'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
        //                     'REMARK' => $remark,
        //                     'ROW_COUNT' => 0,
        //                     'CREATEBY' => $record_line->CREATEBY,
        //                     'CREATEDATE' => $record_line->CREATEDATE ?: null,
        //                     'MODIFYBY' => $record_line->MODIFYBY ?: null,
        //                     'MODIFYDATE' => $record_line->MODIFYDATE ?: null
        //                 ];
        //             }

        //             foreach (array_chunk($insertDataline, 20) as $batch) {
        //                 DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
        //             }
        //             echo "เสร็จ chunk $chunkIndex<br><br>";
        //             echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
        //             $totalCount += count($records_lines);
        //             flush();
        //         });
        // }
        //            $get =  DB::table('dbo.PB_SALEORDER_LINE as line')
        //            ->join('dbo.PB_SALEORDER as sale', 'line.SO_ID', '=', 'sale.SO_ID')
        //                 ->whereYear('PACKING_DATE', 2025)
        //                 ->whereMonth('PACKING_DATE', 1)
        //                 // ->distinct()
        //                 ->orderBy('PACKING_DATE', 'desc')
        //                 ->get();
        // $count = count($get);
        //                 dd($count);
        //                 exit();
        // for ($month = 6; $month >= 1; $month--) {
        //    DB::table('dbo.PB_SALEORDER_LINE as line')
        //    ->join('dbo.PB_SALEORDER as sale', 'line.SO_ID', '=', 'sale.SO_ID')
        //         ->whereYear('PACKING_DATE', 2025)
        //         ->whereMonth('PACKING_DATE', $month)
        //         // ->distinct()
        //         ->orderBy('PACKING_DATE', 'desc')
        //         ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
        //             // $insertData = [];
        //             $insertDataline = [];
        //             foreach ($records_lines as $record_line) {
        //                 $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
        //                 $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
        //                 $insertDataline[] = [
        //                     'SO_ID' => $record_line->SO_ID,
        //                     'ITEM_NO' => $record_line->ITEM_NO,
        //                     'ITEMID' => $record_line->ITEMID,
        //                     'ITEM_NAME' => $itemname,
        //                     'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
        //                     'QTY' => $record_line->QTY,
        //                     'UNITPRICE' => $record_line->UNITPRICE,
        //                     'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
        //                     'DISCOUNT' => $record_line->DISCOUNT,
        //                     'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
        //                     'PAID_PRICE' => $record_line->PAID_PRICE,
        //                     'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
        //                     'TOTALPRICE' => $record_line->TOTALPRICE,
        //                     'BOMID' => $record_line->BOMID,
        //                     'ORDER_QTY' => $record_line->ORDER_QTY,
        //                     'PRODID' => $record_line->PRODID,
        //                     'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
        //                     'REMARK' => $remark,
        //                     'ROW_COUNT' => 0,
        //                     'CREATEBY' => $record_line->CREATEBY,
        //                     'CREATEDATE' => $record_line->CREATEDATE ?: null,
        //                     'MODIFYBY' => $record_line->MODIFYBY ?: null,
        //                     'MODIFYDATE' => $record_line->MODIFYDATE ?: null
        //                 ];
        //             }

        //             foreach (array_chunk($insertDataline, 20) as $batch) {
        //                 DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
        //             }
        //             echo "เสร็จ chunk $chunkIndex<br><br>";
        //             echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
        //             $totalCount += count($records_lines);
        //             flush();
        //         });
        // }

        // DB::connection('nova_crm')->table('dbo.View_crm_PB_SALEORDER_LINE')
        //     ->whereYear('DELIVERY_DATE', 2024)
        //     ->whereMonth('DELIVERY_DATE', 10)
        //     // ->distinct()
        //     ->orderBy('DELIVERY_DATE', 'desc')
        //     ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
        //         // $insertData = [];
        //         $insertDataline = [];
        //         foreach ($records_lines as $record_line) {
        //             $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
        //             $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
        //             $insertDataline[] = [
        //                 'SO_ID' => $record_line->SO_ID,
        //                 'ITEM_NO' => $record_line->ITEM_NO,
        //                 'ITEMID' => $record_line->ITEMID,
        //                 'ITEM_NAME' => $itemname,
        //                 'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
        //                 'QTY' => $record_line->QTY,
        //                 'UNITPRICE' => $record_line->UNITPRICE,
        //                 'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
        //                 'DISCOUNT' => $record_line->DISCOUNT,
        //                 'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
        //                 'PAID_PRICE' => $record_line->PAID_PRICE,
        //                 'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
        //                 'TOTALPRICE' => $record_line->TOTALPRICE,
        //                 'BOMID' => $record_line->BOMID,
        //                 'ORDER_QTY' => $record_line->ORDER_QTY,
        //                 'PRODID' => $record_line->PRODID,
        //                 'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
        //                 'REMARK' => $remark,
        //                 'ROW_COUNT' => 0,
        //                 'CREATEBY' => $record_line->CREATEBY,
        //                 'CREATEDATE' => $record_line->CREATEDATE ?: null,
        //                 'MODIFYBY' => $record_line->MODIFYBY ?: null,
        //                 'MODIFYDATE' => $record_line->MODIFYDATE ?: null
        //             ];
        //         }

        //         foreach (array_chunk($insertDataline, 20) as $batch) {
        //             DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
        //         }
        //         echo "เสร็จ chunk $chunkIndex<br><br>";
        //         echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
        //         $totalCount += count($records_lines);
        //         flush();
        //     });

        // for ($month = 10; $month >= 1; $month--) {
        //     DB::connection('nova_crm')->table('dbo.View_crm_PB_SALEORDER_LINE')
        //         ->whereYear('DELIVERY_DATE', 2024)
        //         ->whereMonth('DELIVERY_DATE', $month)
        //         // ->distinct()
        //         ->orderBy('DELIVERY_DATE', 'desc')
        //         ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
        //             // $insertData = [];
        //             $insertDataline = [];
        //             foreach ($records_lines as $record_line) {
        //                 $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
        //                 $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
        //                 $insertDataline[] = [
        //                     'SO_ID' => $record_line->SO_ID,
        //                     'ITEM_NO' => $record_line->ITEM_NO,
        //                     'ITEMID' => $record_line->ITEMID,
        //                     'ITEM_NAME' => $itemname,
        //                     'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
        //                     'QTY' => $record_line->QTY,
        //                     'UNITPRICE' => $record_line->UNITPRICE,
        //                     'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
        //                     'DISCOUNT' => $record_line->DISCOUNT,
        //                     'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
        //                     'PAID_PRICE' => $record_line->PAID_PRICE,
        //                     'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
        //                     'TOTALPRICE' => $record_line->TOTALPRICE,
        //                     'BOMID' => $record_line->BOMID,
        //                     'ORDER_QTY' => $record_line->ORDER_QTY,
        //                     'PRODID' => $record_line->PRODID,
        //                     'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
        //                     'REMARK' => $remark,
        //                     'ROW_COUNT' => 0,
        //                     'CREATEBY' => $record_line->CREATEBY,
        //                     'CREATEDATE' => $record_line->CREATEDATE ?: null,
        //                     'MODIFYBY' => $record_line->MODIFYBY ?: null,
        //                     'MODIFYDATE' => $record_line->MODIFYDATE ?: null
        //                 ];
        //             }

        //             foreach (array_chunk($insertDataline, 20) as $batch) {
        //                 DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
        //             }
        //             echo "เสร็จ chunk $chunkIndex<br><br>";
        //             echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
        //             $totalCount += count($records_lines);
        //             flush();
        //         });
        // }
        // for ($month = 8; $month >= 1; $month--) {
        // DB::connection('nova_crm')->table('dbo.View_crm_PB_SALEORDER_LINE')
        //     // ->whereBetween(['2025-07-01','2025-07-06'])
        //     // ->whereYear('DELIVERY_DATE', 2023)
        //     // ->whereMonth('DELIVERY_DATE', $month)
        //     // ->distinct()
        //     ->orderBy('DELIVERY_DATE', 'desc')
        //     ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
        //         // $insertData = [];
        //         $insertDataline = [];
        //         foreach ($records_lines as $record_line) {
        //             $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
        //             $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
        //             $insertDataline[] = [
        //                 'SO_ID' => $record_line->SO_ID,
        //                 'ITEM_NO' => $record_line->ITEM_NO,
        //                 'ITEMID' => $record_line->ITEMID,
        //                 'ITEM_NAME' => $itemname,
        //                 'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
        //                 'QTY' => $record_line->QTY,
        //                 'UNITPRICE' => $record_line->UNITPRICE,
        //                 'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
        //                 'DISCOUNT' => $record_line->DISCOUNT,
        //                 'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
        //                 'PAID_PRICE' => $record_line->PAID_PRICE,
        //                 'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
        //                 'TOTALPRICE' => $record_line->TOTALPRICE,
        //                 'BOMID' => $record_line->BOMID,
        //                 'ORDER_QTY' => $record_line->ORDER_QTY,
        //                 'PRODID' => $record_line->PRODID,
        //                 'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
        //                 'REMARK' => $remark,
        //                 'ROW_COUNT' => 0,
        //                 'CREATEBY' => $record_line->CREATEBY,
        //                 'CREATEDATE' => $record_line->CREATEDATE ?: null,
        //                 'MODIFYBY' => $record_line->MODIFYBY ?: null,
        //                 'MODIFYDATE' => $record_line->MODIFYDATE ?: null
        //             ];
        //         }

        //         foreach (array_chunk($insertDataline, 20) as $batch) {
        //             DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
        //         }
        //         echo "เสร็จ chunk $chunkIndex<br><br>";
        //         echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
        //         $totalCount += count($records_lines);
        //         flush();
        //     });
        // }



        exit();
    }

    public function testindex()
    {
        ini_set('max_execution_time', 21600);

        $startTime = microtime(true);
        for ($year = 2024; $year >= 2023; $year--) {


            for ($month = 12; $month >= 1; $month--) {

                DB::table('dbo.PB_SALEORDER')
                    // ->join('dbo.PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
                    ->whereYear('PACKING_DATE', $year)
                    ->whereMonth('PACKING_DATE', $month)
                    ->orderBy('PACKING_DATE', 'desc')
                    // ->get();

                    // $count = count($record);
                    // dd($count);
                    ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
                        $insertData = [];
                        foreach ($records_lines as $record) {
                            $remark = mb_substr($record->REMARK ?? '', 0, 255, 'UTF-8');
                            $insertData[] = [
                                'COMID' => $record->COMID,
                                'SO_ID' => $record->SO_ID,
                                'ORDER_TYPE' => $record->ORDER_TYPE,
                                'REV_NO' => $record->REV_NO,
                                'PACKING_DATE' => $record->PACKING_DATE,
                                'SO_DATE' => $record->SO_DATE,
                                'SO_TIME' => $record->SO_TIME,
                                'SO_DATETIME' => $record->SO_DATETIME,
                                'CUS_ID' => $record->CUS_ID,
                                'CUS_NAME' => $record->CUS_NAME,
                                'CUS_FRIST_NAME' => $record->CUS_FRIST_NAME,
                                'CUS_LAST_NAME' => $record->CUS_LAST_NAME,
                                'CUS_ADDRESS' => $record->CUS_ADDRESS,
                                'CUS_TUMBON' => $record->CUS_TUMBON,
                                'CUS_AMPHOE' => $record->CUS_AMPHOE,
                                'CUS_CITY' => $record->CUS_CITY,
                                'CUS_ZIP_CODE' => $record->CUS_ZIP_CODE,
                                'CUS_TEL' => $record->CUS_TEL,
                                'TAX_ID' => "",
                                'TAX_TYPE' => "",
                                'TAX_EMAIL' => "",
                                'TAX_BRANCH_CODE' => "",
                                'TAX_BRANCH_NAME' => "",
                                'SALEMAN_ID' => $record->SALEMAN_ID,
                                'PO_CUSTOMER' => $record->PO_CUSTOMER,
                                'DESCRIPTION1' => $record->DESCRIPTION1,
                                'DESCRIPTION2' => $record->DESCRIPTION2,
                                'VAT' => $record->VAT,
                                'WITHHOLDING_TAX' => $record->WITHHOLDING_TAX,
                                'TOTALPRICE' => $record->TOTALPRICE,
                                'DISCOUNT' => $record->DISCOUNT,
                                'BALANCEPRICE' => $record->BALANCEPRICE,
                                'PRICE_TYPE' => $record->PRICE_TYPE,
                                'CURRENCYID' => $record->CURRENCYID,
                                'CREDIT' => $record->CREDIT,
                                'PAYMENTID' => $record->PAYMENTID,
                                'PAYMENT_STATUS' => $record->PAYMENT_STATUS,
                                'INVOICENO' => $record->INVOICENO,
                                'INVOICEDATE' => $record->INVOICEDATE,
                                'STATUS' => $record->STATUS,
                                'DELIVERY_DATE' => $record->DELIVERY_DATE,
                                'SO_EXPRESS' => $record->SO_EXPRESS,
                                'SHIPPING' => $record->SHIPPING,
                                'SHIPPING_PAYMENT' => $record->SHIPPING_PAYMENT,
                                'TRACKING_NO' => $record->TRACKING_NO,
                                'SORTING_CODE' => "",
                                'SHIPPING_RECEIVE_DATE' => $record->SHIPPING_RECEIVE_DATE,
                                'SHIPPING_STATUS' => $record->SHIPPING_STATUS,
                                'SHIPPING_STATUS_DATE' => $record->SHIPPING_STATUS_DATE,
                                'SHIPPING_BY' => $record->SHIPPING_BY,
                                'PICK_STATUS' => $record->PICK_STATUS,
                                'PICK_DATE' => $record->PICK_DATE,
                                'PICK_BY' => $record->PICK_BY,
                                'PACK_STATUS' => $record->PACK_STATUS,
                                'PACK_DATE' => $record->PACK_DATE,
                                'PACK_BY' => $record->PACK_BY,
                                'CLOSE_BOX_STATUS' => $record->CLOSE_BOX_STATUS,
                                'CLOSE_BOX_DATE' => $record->CLOSE_BOX_DATE,
                                'CLOSE_BOX_BY' => $record->CLOSE_BOX_BY,
                                'INVOICE_REQ' => $record->INVOICE_REQ,
                                'CHANNEL_NAME' => $record->CHANNEL_NAME,
                                'CHANNEL_TALK' => "",
                                'CHECK_TRACK' => $record->CHECK_TRACK,
                                'CHECK_NAV' => $record->CHECK_NAV,
                                'CHECK_PRINT' => $record->CHECK_PRINT,
                                'CHECK_PRINT_O' => $record->CHECK_PRINT_O,
                                'CHECK_STC' => $record->CHECK_STC,
                                'CHECK_BARCODE' => "",
                                'SORT_PRINT' => $record->SORT_PRINT,
                                'TOTAL_PRINT' => $record->TOTAL_PRINT,
                                'SO_NAV' => $record->SO_NAV,
                                'SO_NAV_SHIP_DATE' => $record->SO_NAV_SHIP_DATE,
                                'REMARK' => $remark,
                                'CONSENT' => $record->CONSENT,
                                'SEX' => $record->SEX,
                                'DISEASE' => $record->DISEASE,
                                'PACK_SET' => $record->PACK_SET,
                                'PRINT_STATUS' => $record->PRINT_STATUS,
                                'CREATEBY' => Carbon::now(),
                                'CREATEDATE' => Carbon::now(),
                                'MODIFYBY' => Carbon::now(),
                                'MODIFYDATE' => Carbon::now(),

                            ];
                        }
                        foreach (array_chunk($insertData, 20) as $batch) {
                            DB::connection('BIGDATA')->table('dbo.PB_SALEORDER')->insert($batch);
                        }

                        echo "เสร็จ chunk $chunkIndex<br><br>";
                        echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
                        $totalCount += count($records_lines);
                        flush();
                    });
            }


            for ($month = 12; $month >= 1; $month--) {

                // $startDate = "2025-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01 00:00:00";

                // if ($month == 6) {
                //     $endDate = "2025-06-26 23:59:59";
                // } else {

                //     $endDate = date("Y-m-t 23:59:59", strtotime($startDate));
                // }

                // if ($startDate && $endDate) {
                DB::table('dbo.PB_SALEORDER as header')
                    ->join('dbo.PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
                    ->whereYear('header.PACKING_DATE', $year)
                    ->whereMonth('header.PACKING_DATE', $month)
                    ->orderBy('header.PACKING_DATE', 'desc')
                    ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
                        // $insertData = [];
                        $insertDataline = [];
                        foreach ($records_lines as $record_line) {
                            $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
                            $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
                            $insertDataline[] = [
                                'SO_ID' => $record_line->SO_ID,
                                'ITEM_NO' => $record_line->ITEM_NO,
                                'ITEMID' => $record_line->ITEMID,
                                'ITEM_NAME' => $itemname,
                                'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
                                'QTY' => $record_line->QTY,
                                'UNITPRICE' => $record_line->UNITPRICE,
                                'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
                                'DISCOUNT' => $record_line->DISCOUNT,
                                'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
                                'PAID_PRICE' => $record_line->PAID_PRICE,
                                'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
                                'TOTALPRICE' => $record_line->TOTALPRICE,
                                'BOMID' => $record_line->BOMID,
                                'ORDER_QTY' => $record_line->ORDER_QTY,
                                'PRODID' => $record_line->PRODID,
                                'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
                                'REMARK' => $remark,
                                'ROW_COUNT' => 0,
                                'CREATEBY' => $record_line->CREATEBY,
                                'CREATEDATE' => $record_line->CREATEDATE ?: null,
                                'MODIFYBY' => $record_line->MODIFYBY ?: null,
                                'MODIFYDATE' => $record_line->MODIFYDATE ?: null
                            ];
                        }

                        foreach (array_chunk($insertDataline, 20) as $batch) {
                            DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
                        }
                        echo "เสร็จ chunk $chunkIndex<br><br>";
                        echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
                        $totalCount += count($records_lines);
                        flush();
                    });
            }
        }
    }
    public function secondline()
    {

        ini_set('max_execution_time', 21600);
        for ($month = 1; $month <= 6; $month++) {

            // $startDate = "2025-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01 00:00:00";

            // if ($month == 6) {
            //     $endDate = "2025-06-26 23:59:59";
            // } else {

            //     $endDate = date("Y-m-t 23:59:59", strtotime($startDate));
            // }

            // if ($startDate && $endDate) {
            $test = DB::connection('nova_crm')->table('dbo.View_crm_PB_SALEORDER as header')
                ->join('dbo.View_crm_PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
                ->whereYear('header.PACKING_DATE', 2025)
                ->whereMonth('header.PACKING_DATE', $month)
                ->orderBy('header.PACKING_DATE', 'desc')
                ->count();

            // $count = count($test);
            dd($test);

            DB::table('dbo.PB_SALEORDER as header')
                ->join('dbo.PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
                ->whereYear('header.PACKING_DATE', 2025)
                ->whereMonth('header.PACKING_DATE', $month)
                ->orderBy('header.PACKING_DATE', 'desc')
                ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
                    // $insertData = [];
                    $insertDataline = [];
                    foreach ($records_lines as $record_line) {
                        $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
                        $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
                        $insertDataline[] = [
                            'SO_ID' => $record_line->SO_ID,
                            'ITEM_NO' => $record_line->ITEM_NO,
                            'ITEMID' => $record_line->ITEMID,
                            'ITEM_NAME' => $itemname,
                            'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
                            'QTY' => $record_line->QTY,
                            'UNITPRICE' => $record_line->UNITPRICE,
                            'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
                            'DISCOUNT' => $record_line->DISCOUNT,
                            'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
                            'PAID_PRICE' => $record_line->PAID_PRICE,
                            'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
                            'TOTALPRICE' => $record_line->TOTALPRICE,
                            'BOMID' => $record_line->BOMID,
                            'ORDER_QTY' => $record_line->ORDER_QTY,
                            'PRODID' => $record_line->PRODID,
                            'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
                            'REMARK' => $remark,
                            'ROW_COUNT' => 0,
                            'CREATEBY' => $record_line->CREATEBY,
                            'CREATEDATE' => $record_line->CREATEDATE ?: null,
                            'MODIFYBY' => $record_line->MODIFYBY ?: null,
                            'MODIFYDATE' => $record_line->MODIFYDATE ?: null
                        ];
                    }

                    foreach (array_chunk($insertDataline, 20) as $batch) {
                        DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
                    }
                    echo "เสร็จ chunk $chunkIndex<br><br>";
                    echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
                    $totalCount += count($records_lines);
                    flush();
                });
        }
    }


    public function autoTranferByCurrentDate()
    {
        $today = now()->format('Y-m-d');
        $logKey = 'transfer_log_' . $today;
        $logData = [
            'start' => now(),
            'end' => null,
        ];

        Cache::forever($logKey, $logData);

        $oldDate = '';
        $totalCount = 0;
        $currentDate = Carbon::now();
        $oldDate = Carbon::now();
        // ->subDays(1);

        $startDateTime = Carbon::parse($oldDate->format('Y-m-d') . ' 00:00:00');
        $endDateTime = Carbon::parse($currentDate->format('Y-m-d') . ' 23:59:59');

        // dd($startDateTime->toDateTimeString(), $endDateTime->toDateTimeString());


        if ($startDateTime && $endDateTime) {
            DB::table('dbo.PB_SALEORDER')
                ->whereBetween('PACKING_DATE', [$startDateTime, $endDateTime])
                ->orderBy('PACKING_DATE', 'desc')
                ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
                    $insertData = [];
                    foreach ($records_lines as $record) {
                        $remark = mb_substr($record->REMARK ?? '', 0, 255, 'UTF-8');
                        $insertData[] = [
                            'COMID' => $record->COMID,
                            'SO_ID' => $record->SO_ID,
                            'ORDER_TYPE' => $record->ORDER_TYPE,
                            'REV_NO' => $record->REV_NO,
                            'PACKING_DATE' => $record->PACKING_DATE,
                            'SO_DATE' => $record->SO_DATE,
                            'SO_TIME' => $record->SO_TIME,
                            'SO_DATETIME' => $record->SO_DATETIME,
                            'CUS_ID' => $record->CUS_ID,
                            'CUS_NAME' => $record->CUS_NAME,
                            'CUS_FRIST_NAME' => $record->CUS_FRIST_NAME,
                            'CUS_LAST_NAME' => $record->CUS_LAST_NAME,
                            'CUS_ADDRESS' => $record->CUS_ADDRESS,
                            'CUS_TUMBON' => $record->CUS_TUMBON,
                            'CUS_AMPHOE' => $record->CUS_AMPHOE,
                            'CUS_CITY' => $record->CUS_CITY,
                            'CUS_ZIP_CODE' => $record->CUS_ZIP_CODE,
                            'CUS_TEL' => $record->CUS_TEL,
                            'TAX_ID' => "",
                            'TAX_TYPE' => "",
                            'TAX_EMAIL' => "",
                            'TAX_BRANCH_CODE' => "",
                            'TAX_BRANCH_NAME' => "",
                            'SALEMAN_ID' => $record->SALEMAN_ID,
                            'PO_CUSTOMER' => $record->PO_CUSTOMER,
                            'DESCRIPTION1' => $record->DESCRIPTION1,
                            'DESCRIPTION2' => $record->DESCRIPTION2,
                            'VAT' => $record->VAT,
                            'WITHHOLDING_TAX' => $record->WITHHOLDING_TAX,
                            'TOTALPRICE' => $record->TOTALPRICE,
                            'DISCOUNT' => $record->DISCOUNT,
                            'BALANCEPRICE' => $record->BALANCEPRICE,
                            'PRICE_TYPE' => $record->PRICE_TYPE,
                            'CURRENCYID' => $record->CURRENCYID,
                            'CREDIT' => $record->CREDIT,
                            'PAYMENTID' => $record->PAYMENTID,
                            'PAYMENT_STATUS' => $record->PAYMENT_STATUS,
                            'INVOICENO' => $record->INVOICENO,
                            'INVOICEDATE' => $record->INVOICEDATE,
                            'STATUS' => $record->STATUS,
                            'DELIVERY_DATE' => $record->DELIVERY_DATE,
                            'SO_EXPRESS' => $record->SO_EXPRESS,
                            'SHIPPING' => $record->SHIPPING,
                            'SHIPPING_PAYMENT' => $record->SHIPPING_PAYMENT,
                            'TRACKING_NO' => $record->TRACKING_NO,
                            'SORTING_CODE' => "",
                            'SHIPPING_RECEIVE_DATE' => $record->SHIPPING_RECEIVE_DATE,
                            'SHIPPING_STATUS' => $record->SHIPPING_STATUS,
                            'SHIPPING_STATUS_DATE' => $record->SHIPPING_STATUS_DATE,
                            'SHIPPING_BY' => $record->SHIPPING_BY,
                            'PICK_STATUS' => $record->PICK_STATUS,
                            'PICK_DATE' => $record->PICK_DATE,
                            'PICK_BY' => $record->PICK_BY,
                            'PACK_STATUS' => $record->PACK_STATUS,
                            'PACK_DATE' => $record->PACK_DATE,
                            'PACK_BY' => $record->PACK_BY,
                            'CLOSE_BOX_STATUS' => $record->CLOSE_BOX_STATUS,
                            'CLOSE_BOX_DATE' => $record->CLOSE_BOX_DATE,
                            'CLOSE_BOX_BY' => $record->CLOSE_BOX_BY,
                            'INVOICE_REQ' => $record->INVOICE_REQ,
                            'CHANNEL_NAME' => $record->CHANNEL_NAME,
                            'CHANNEL_TALK' => "",
                            'CHECK_TRACK' => $record->CHECK_TRACK,
                            'CHECK_NAV' => $record->CHECK_NAV,
                            'CHECK_PRINT' => $record->CHECK_PRINT,
                            'CHECK_PRINT_O' => $record->CHECK_PRINT_O,
                            'CHECK_STC' => $record->CHECK_STC,
                            'CHECK_BARCODE' => "",
                            'SORT_PRINT' => $record->SORT_PRINT,
                            'TOTAL_PRINT' => $record->TOTAL_PRINT,
                            'SO_NAV' => $record->SO_NAV,
                            'SO_NAV_SHIP_DATE' => $record->SO_NAV_SHIP_DATE,
                            'REMARK' => $remark,
                            'CONSENT' => $record->CONSENT,
                            'SEX' => $record->SEX,
                            'DISEASE' => $record->DISEASE,
                            'PACK_SET' => $record->PACK_SET,
                            'PRINT_STATUS' => $record->PRINT_STATUS,
                            'CREATEBY' => Carbon::now(),
                            'CREATEDATE' => Carbon::now(),
                            'MODIFYBY' => Carbon::now(),
                            'MODIFYDATE' => Carbon::now(),

                        ];
                    }
                    // $totalCount += count($insertData);
                    foreach (array_chunk($insertData, 20) as $batch) {
                        DB::connection('BIGDATA')->table('dbo.PB_SALEORDER')->insert($batch);
                    }
                    echo "เสร็จ chunk $chunkIndex<br><br>";
                    echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
                    $totalCount += count($records_lines);
                    // $sale_order_old = $totalCount;

                    flush();
                });
        }

        if ($startDateTime && $endDateTime) {
        //   $record =
          DB::table('dbo.PB_SALEORDER as header')
                ->join('dbo.PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
                ->whereBetween('header.PACKING_DATE', [$startDateTime, $endDateTime])
                ->orderBy('header.PACKING_DATE', 'desc')
                // ->count();
                // dd($record);
                ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
                    // $insertData = [];
                    $insertDataline = [];
                    foreach ($records_lines as $record_line) {
                        $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
                        $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
                        $insertDataline[] = [
                            'SO_ID' => $record_line->SO_ID,
                            'ITEM_NO' => $record_line->ITEM_NO,
                            'ITEMID' => $record_line->ITEMID,
                            'ITEM_NAME' => $itemname,
                            'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
                            'QTY' => $record_line->QTY,
                            'UNITPRICE' => $record_line->UNITPRICE,
                            'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
                            'DISCOUNT' => $record_line->DISCOUNT,
                            'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
                            'PAID_PRICE' => $record_line->PAID_PRICE,
                            'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
                            'TOTALPRICE' => $record_line->TOTALPRICE,
                            'BOMID' => $record_line->BOMID,
                            'ORDER_QTY' => $record_line->ORDER_QTY,
                            'PRODID' => $record_line->PRODID,
                            'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
                            'REMARK' => $remark,
                            'ROW_COUNT' => 0,
                            'CREATEBY' => $record_line->CREATEBY,
                            'CREATEDATE' => $record_line->CREATEDATE,
                            'MODIFYBY' => $record_line->MODIFYBY,
                            'MODIFYDATE' => $record_line->MODIFYDATE
                        ];
                    }
                    // $totalCount += count($insertDataline);
                    // $sale_order_line_old = $totalCount;
                    foreach (array_chunk($insertDataline, 20) as $batch) {
                        DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
                    }
                    echo "เสร็จ chunk $chunkIndex<br><br>";
                    echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
                    $totalCount += count($records_lines);
                    flush();
                });
        }
        if (Cache::has($logKey)) {
            $existing = Cache::get($logKey);
            $existing['end'] = now();

            Cache::forever($logKey, $existing);
        }
        // return redirect()->back()->with('success', 'โอนข้อมูลสำเร็จแล้ว');
    }


    public function transfer_data_manual(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $data_saleOrder = collect(); // fallback เป็นคอลเลกชันว่าง
        $data_saleOrder_line = collect();

        $data_saleOrder_filment = DB::table('dbo.PB_SALEORDER')
            ->whereBetween('PACKING_DATE', [$startDate, $endDate])
            ->orderBy('PACKING_DATE', 'desc')
            ->count();
            // ->paginate(10, ['*'], 'saleorder_page'); // ให้ paginator ใช้ชื่อ page ไม่ซ้ำ

        $data_saleOrder_line_filment = DB::table('dbo.PB_SALEORDER as header')
            ->join('dbo.PB_SALEORDER_LINE as line', 'header.SO_ID', '=', 'line.SO_ID')
            ->whereBetween('header.PACKING_DATE', [$startDate, $endDate])
            ->orderBy('header.PACKING_DATE', 'desc')
            ->count();

        $data_saleOrder_big = DB::connection('BIGDATA')->table('dbo.PB_SALEORDER')
            ->whereBetween('PACKING_DATE', [$startDate, $endDate])
            ->orderBy('PACKING_DATE', 'desc')
            ->count();
            // ->paginate(10, ['*'], 'saleorder_page'); // ให้ paginator ใช้ชื่อ page ไม่ซ้ำ

        $data_saleOrder_line_big = DB::connection('BIGDATA')->table('dbo.PB_SALEORDER as header')
            ->join('dbo.PB_SALEORDER_LINE as line', 'header.SO_ID', '=', 'line.SO_ID')
            ->whereBetween('header.PACKING_DATE', [$startDate, $endDate])
            ->orderBy('header.PACKING_DATE', 'desc')
            ->count();
            // ->paginate(10, ['*'], 'line_page'); // ตั้งชื่อ page อีกตัว
        $toltaldata_filment =[
            'sale_order_filment' => $data_saleOrder_filment,
            'sale_order_line_filment' => $data_saleOrder_line_filment
        ];
        $toltaldata_big_data=[
            'sale_order_big' => $data_saleOrder_big,
            'sale_order_line_big' => $data_saleOrder_line_big
        ];

        $logs = [];
        if ($startDate && $endDate) {
            $cacheDates = [$startDate, $endDate];
            foreach ($cacheDates as $date) {
                $key = 'transfer_log_' . $date;
                if (Cache::has($key)) {
                    $logs[$date] = Cache::get($key);
                }
            }
        }

        return view('tranferdata', [
            // 'data_saleOrder' => $data_saleOrder,
            // 'data_saleOrder_line' => $data_saleOrder_line,
            'toltaldata_big_data' => $toltaldata_big_data,
            'toltaldata_filment' => $toltaldata_filment,
            'startDate' => $startDate,
            'endDate' => $endDate,
            // 'total_SALEORDER' => $data_saleOrder->total(),
            // 'total_SALEORDER_LINE' => $data_saleOrder_line->total(),
            'tranfer_time' => $logs,
        ]);
    }



    // public function transfer_sale_order_line(Request $request)
    // {
    //     // echo ("test" . $request);
    //     ini_set('max_execution_time', 21600);
    //     $startDate = $request->input('start_date');
    //     $endDate = $request->input('end_date');
    //     if ($startDate && $endDate) {
    //         DB::table('dbo.PB_SALEORDER as header')
    //             ->join('dbo.PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
    //             ->whereBetween('header.PACKING_DATE', [$startDate, $endDate])
    //             ->orderBy('header.PACKING_DATE', 'desc')
    //             ->chunk(500, function ($records_lines, $chunkIndex) use (&$totalCount) {
    //                 // $insertData = [];
    //                 $insertDataline = [];
    //                 foreach ($records_lines as $record_line) {
    //                     $remark = mb_substr($record_line->REMARK ?? '', 0, 255, 'UTF-8');
    //                     $itemname = mb_substr($record_line->ITEM_NAME ?? '', 0, 255, 'UTF-8');
    //                     $insertDataline[] = [
    //                         'SO_ID' => $record_line->SO_ID,
    //                         'ITEM_NO' => $record_line->ITEM_NO,
    //                         'ITEMID' => $record_line->ITEMID,
    //                         'ITEM_NAME' => $itemname,
    //                         'ITEM_TYPE_NAME' => $record_line->ITEM_TYPE_NAME,
    //                         'QTY' => $record_line->QTY,
    //                         'UNITPRICE' => $record_line->UNITPRICE,
    //                         'DISPLAYPRICE' => $record_line->DISPLAYPRICE,
    //                         'DISCOUNT' => $record_line->DISCOUNT,
    //                         'DISCOUNT_TYPE' => $record_line->DISCOUNT_TYPE,
    //                         'PAID_PRICE' => $record_line->PAID_PRICE,
    //                         'SHIPPING_FEE' => $record_line->SHIPPING_FEE,
    //                         'TOTALPRICE' => $record_line->TOTALPRICE,
    //                         'BOMID' => $record_line->BOMID,
    //                         'ORDER_QTY' => $record_line->ORDER_QTY,
    //                         'PRODID' => $record_line->PRODID,
    //                         'DELIVERY_DATE' => $record_line->DELIVERY_DATE,
    //                         'REMARK' => $remark,
    //                         'ROW_COUNT' => 0,
    //                         'CREATEBY' => $record_line->CREATEBY,
    //                         'CREATEDATE' => $record_line->CREATEDATE,
    //                         'MODIFYBY' => $record_line->MODIFYBY,
    //                         'MODIFYDATE' => $record_line->MODIFYDATE
    //                     ];
    //                 }

    //                 foreach (array_chunk($insertDataline, 20) as $batch) {
    //                     DB::connection('BIGDATA')->table('dbo.PB_SALEORDER_LINE')->insert($batch);
    //                 }
    //                 echo "เสร็จ chunk $chunkIndex<br><br>";
    //                 echo "✅ เสร็จ Chunk #$chunkIndex: " . count($records_lines) . " rows<br>";
    //                 $totalCount += count($records_lines);
    //                 flush();
    //             });
    //     }

    //     return redirect()->back()->with('success', 'โอนข้อมูลสำเร็จแล้ว');
    // }
    //     public function getInsertCount()
    // {
    //     $count = Cache::get('insert_count', 0);
    //     return response()->json(['count' => $count]);
    // }

    public function exportCsv()
    {
        //     $fileName = 'export_april.csv';
        //     $headers = [
        //         "Content-type"        => "text/csv",
        //         "Content-Disposition" => "attachment; filename=$fileName",
        //         "Pragma"              => "no-cache",
        //         "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        //         "Expires"             => "0"
        //     ];

        //         $columns = [
        //     'SO_ID', 'CREATEBY', 'CREATEDATE', 'MODIFYBY', 'MODIFYDATE','ITEM_NO', 'ITEMID', 'DELIVERY_DATE',

        // ];

        $records = DB::table('dbo.PB_SALEORDER as header')
            ->join('dbo.PB_SALEORDER_LINE as line', 'header.SO_ID', '=',  'line.SO_ID')
            // ->whereYear('header.PACKING_DATE', 2025)
            // ->whereMonth('header.PACKING_DATE', 4)
            ->whereBetween('header.PACKING_DATE', ['2025-04-01', '2025-04-30'])
            ->count();
        dd($records);
        exit();
        $callback = function () use ($records, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($records as $record) {
                $remark = mb_substr($record->REMARK ?? '', 0, 255, 'UTF-8');
                $itemname = mb_substr($record->ITEM_NAME ?? '', 0, 255, 'UTF-8');
                fputcsv($file, [
                    $record->SO_ID,
                    $record->CREATEDATE,
                    $record->PACKING_DATE,
                    $record->MODIFYDATE,
                    $record->DELIVERY_DATE,
                    $record->ITEM_NO,
                    $record->ITEMID,
                    $record->MODIFYBY,

                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
