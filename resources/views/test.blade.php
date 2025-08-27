<!DOCTYPE html>
<html>

<head>
    <title>Archive Results</title>
</head>

<body>
    <h1>📦 รายการ Packing Date เก่า</h1>

    @if (isset($error))
        <p style="color:red;">{{ $error }}</p>
    @else
@if (isset($success))
    <p style="color:green;">{{ $success }}</p>

@endif
       {{-- <div>
            บันทึกข้อมูลลง DB ไปแล้ว  <span id="insertedCount">0</span> records
        </div> --}}

        {{-- <p><strong>Oldest Packing Date:</strong> {{ $firstPackingDate }}</p> --}}
        {{-- <p><strong>Total Rows:</strong> {{ $totalRows }}</p> --}}

        <ul>
            @foreach ($records as $record)
                 <li>

                    {{-- RECID {{ $record->RECID }} <br> --}}
                    {{-- COMID {{ $record->COMID }} <br>
                    SO_ID {{ $record->SO_ID }} <br>
                    ORDER_TYPE {{ $record->ORDER_TYPE }} <br>
                    REV_NO {{ $record->REV_NO }} <br>
                    PACKING_DATE {{ $record->PACKING_DATE }} <br>
                    SO_DATE {{ $record->SO_DATE }} <br>
                    SO_TIME {{ $record->SO_TIME }} <br>
                    SO_DATETIME {{ $record->SO_DATETIME }} <br>
                    CUS_ID {{ $record->CUS_ID }} <br>
                    CUS_NAME {{ $record->CUS_NAME }} <br>
                    CUS_FRIST_NAME {{ $record->CUS_FRIST_NAME }} <br>
                    CUS_LAST_NAME {{ $record->CUS_LAST_NAME }} <br>
                    CUS_ADDRESS {{ $record->CUS_ADDRESS }} <br>
                    CUS_TUMBON {{ $record->CUS_TUMBON }} <br>
                    CUS_AMPHOE {{ $record->CUS_AMPHOE }} <br>
                    CUS_CITY {{ $record->CUS_CITY }} <br>
                    CUS_ZIP_CODE {{ $record->CUS_ZIP_CODE }} <br>
                    CUS_TEL {{ $record->CUS_TEL }} <br>
                    TAX_ID {{ '' }} <br>
                    TAX_TYPE {{ '' }} <br>
                    TAX_EMAIL {{ '' }} <br>
                    TAX_BRANCH_CODE {{ '' }} <br>
                    TAX_BRANCH_NAME {{ '' }} <br>
                    SALEMAN_ID {{ $record->SALEMAN_ID }} <br>
                    PO_CUSTOMER {{ $record->PO_CUSTOMER }} <br>
                    DESCRIPTION1 {{ $record->DESCRIPTION1 }} <br>
                    DESCRIPTION2 {{ $record->DESCRIPTION2 }} <br>
                    VAT {{ $record->VAT }} <br>
                    WITHHOLDING_TAX {{ $record->WITHHOLDING_TAX }} <br>
                    TOTALPRICE {{ $record->TOTALPRICE }} <br>
                    DISCOUNT {{ $record->DISCOUNT }} <br>
                    BALANCEPRICE {{ $record->BALANCEPRICE }} <br>
                    PRICE_TYPE {{ $record->PRICE_TYPE }} <br>
                    CURRENCYID {{ $record->CURRENCYID }} <br>
                    CREDIT {{ $record->CREDIT }} <br>
                    PAYMENTID {{ $record->PAYMENTID }} <br>
                    PAYMENT_STATUS {{ $record->PAYMENT_STATUS }} <br>
                    INVOICENO {{ $record->INVOICENO }} <br>
                    INVOICEDATE {{ $record->INVOICEDATE }} <br>
                    STATUS {{ $record->STATUS }} <br>
                    DELIVERY_DATE {{ $record->DELIVERY_DATE }} <br>
                    SO_EXPRESS {{ $record->SO_EXPRESS }} <br>
                    SHIPPING {{ $record->SHIPPING }} <br>
                    SHIPPING_PAYMENT {{ $record->SHIPPING_PAYMENT }} <br>
                    TRACKING_NO {{ $record->TRACKING_NO }} <br>
                    SORTING_CODE {{ '' }} <br>
                    SHIPPING_RECEIVE_DATE {{ $record->SHIPPING_RECEIVE_DATE }} <br>
                    SHIPPING_STATUS {{ $record->SHIPPING_STATUS }} <br>
                    SHIPPING_STATUS_DATE {{ $record->SHIPPING_STATUS_DATE }} <br>
                    SHIPPING_BY {{ $record->SHIPPING_BY }} <br>
                    PICK_STATUS {{ $record->PICK_STATUS }} <br>
                    PICK_DATE {{ $record->PICK_DATE }} <br>
                    PICK_BY {{ $record->PICK_BY }} <br>
                    PACK_STATUS {{ $record->PACK_STATUS }} <br>
                    PACK_DATE {{ $record->PACK_DATE }} <br>
                    PACK_BY {{ $record->PACK_BY }} <br>
                    CLOSE_BOX_STATUS {{ $record->CLOSE_BOX_STATUS }} <br>
                    CLOSE_BOX_DATE {{ $record->CLOSE_BOX_DATE }} <br>
                    CLOSE_BOX_BY {{ $record->CLOSE_BOX_BY }} <br>
                    INVOICE_REQ {{ $record->INVOICE_REQ }} <br>
                    CHANNEL_NAME {{ $record->CHANNEL_NAME }} <br>
                    CHANNEL_TALK {{ '' }} <br>
                    CHECK_TRACK {{ $record->CHECK_TRACK }} <br>
                    CHECK_NAV {{ $record->CHECK_NAV }} <br>
                    CHECK_PRINT {{ $record->CHECK_PRINT }} <br>
                    CHECK_PRINT_O {{ $record->CHECK_PRINT_O }} <br>
                    CHECK_STC {{ $record->CHECK_STC }} <br>
                    CHECK_BARCODE {{ '' }} <br>
                    SORT_PRINT {{ $record->SORT_PRINT }} <br>
                    TOTAL_PRINT {{ $record->TOTAL_PRINT }} <br>
                    SO_NAV {{ $record->SO_NAV }} <br>
                    SO_NAV_SHIP_DATE {{ $record->SO_NAV_SHIP_DATE }} <br>
                    remark xx{{ $record->remark }} <br>
                    CONSENT {{ $record->CONSENT }} <br>
                    Sex xx{{ $record->Sex }} <br>
                    DISEASE {{ $record->DISEASE }} <br>
                    PACK_SET {{ $record->PACK_SET }} <br>
                    PRINT_STATUS {{ $record->PRINT_STATUS }} <br>
                    CREATEBY {{ $record->CREATEBY }} <br>
                    CREATEDATE {{ $record->CREATEDATE }} <br>
                    MODIFYBY {{ $record->MODIFYBY }} <br>
                    MODIFYDATE {{ $record->MODIFYDATE }} --}}
                    ordertype {{ $record->ORDER_TYPE }} <br>
                    {{-- PACKING_DATE {{ $record->PACKING_DATE }}
                    <br> --}}

                </li>
             @endforeach
        </ul>

        {{-- //  <p><strong>Oldest Packing Date line:</strong> {{ $firstPackingDate_lines }}</p>
        //  <p><strong>Total Rows line:</strong> {{ $totalRows_lines }}</p> --}}

    //     {{-- <ul>
    //         @foreach ($records_lines as $record_line)
    //             <li>
    //                 RECID {{ $record_line->RECID }} <br>
    //                 SO_ID {{ $record_line->SO_ID }} <br>
    //                 ITEM_NO {{ $record_line->ITEM_NO }} <br>
    //                 ITEMID {{ $record_line->ITEMID }} <br>
    //                 ITEM_NAME {{ $record_line->ITEM_NAME }} <br>
    //                 ITEM_TYPE_NAME {{ $record_line->ITEM_TYPE_NAME }} <br>
    //                 QTY {{ $record_line->QTY }} <br>
    //                 UNITPRICE {{ $record_line->UNITPRICE }} <br>
    //                 DISPLAYPRICE {{ $record_line->DISPLAYPRICE }} <br>
    //                 DISCOUNT {{ $record_line->DISCOUNT }} <br>
    //                 DISCOUNT_TYPE {{ $record_line->DISCOUNT_TYPE }} <br>
    //                 PAID_PRICE {{ $record_line->PAID_PRICE }} <br>
    //                 SHIPPING_FEE {{ $record_line->SHIPPING_FEE }} <br>
    //                 TOTALPRICE {{ $record_line->TOTALPRICE }} <br>
    //                 BOMID {{ $record_line->BOMID }} <br>
    //                 ORDER_QTY {{ $record_line->ORDER_QTY }} <br>
    //                 PRODID {{ $record_line->PRODID }} <br>
    //                 DELIVERY_DATE {{ $record_line->DELIVERY_DATE }} <br>
    //                 REMARK {{ $record_line->REMARK }} <br>
    //                 CREATEBY {{ $record_line->CREATEBY }} <br>
    //                 CREATEDATE {{ $record_line->CREATEDATE }} <br>
    //                 MODIFYBY {{ $record_line->MODIFYBY }} <br>
    //                 MODIFYDATE{{ $record_line->MODIFYDATE }} <br>
    //             </li>
    //         @endforeach
    //     </ul>
    //     <br> --}}

    //     {{-- <p><strong>Time gen:</strong> {{ $timegen }}</p> --}}
    // @endif
</body>


</html>
