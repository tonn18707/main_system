<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>TRANFER DATA</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f7f9fb;
            color: #333;
            margin: 0;
            padding: 40px;
            display: flex;
            /* flex-direction: column;
            align-items: center;
            justify-content: center; */
        }

        .tranfer1,
        .tranfer2 {
            background-color: #ffffff;
            padding: 24px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            margin-bottom: 30px;
            /* max-width: 600px; */
            width: 100%;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }

        input[type="date"] {
            padding: 10px;
            width: 100%;
            max-width: 300px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
            margin-right: 20px;
        }

        button {
            padding: 10px 20px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #005fa3;
        }

        .pageLoader {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            z-index: 10;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 6px solid #ccc;
            border-top: 6px solid #00d4ff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 10px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        #date-start-h-text {
            margin-right: 270px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Prompt', sans-serif;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        thead {
            background-color: #ddd;
            color: black;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        tbody {
            border-bottom: 1px solid #ddd;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
        }

        /* tbody td {

        background-color: white;
    } */

        .custom-pagination {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 15px;
        }

        .custom-pagination a,
        .custom-pagination span {
            padding: 8px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            text-decoration: none;
            color: #0077cc;
            font-size: 14px;
        }

        .custom-pagination span.current {
            background-color: #0077cc;
            color: #fff;
            font-weight: bold;
            border-color: #0077cc;
        }

        .custom-pagination a:hover {
            background-color: #f0f0f0;
        }

        .custom-pagination a.current {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            border-color: #007bff;
        }


        .PB_SALEORDER {
            margin-bottom: 35px;
        }
    </style>
</head>

<body>

    <div class="tranfer1">
        {{-- <div class="head-section-title">
            <h1>กรุณาโอนย้ายข้อมูลทีละตัวและรอให้เสร็จสิ้นก่อน</h1>
        </div> --}}
        <h3>วันที่เริ่มต้นโอนข้อมูลอัตโนมัตติ</h3>
        <h4>07/07/2025</h4>
        <br>
        <label>เช็คการโอนย้ายข้อมูล</label>
        <div class="h-text" style="display: flex;">
            <label for="date-order-start" id="date-start-h-text">วันที่เริ่มต้น</label>
            <label for="date-order-end">วันที่สิ้นสุด</label>
        </div>
        <div class="display" style="display:flex;">

            <input type="date" id="date-order-start">

            <input type="date" id="date-order-end">
        </div>
        <div class="button-container" style="margin-bottom: 25px;">
            <button onclick="searchtData('search')">ค้นหาข้อมูล</button>
        </div>

        <div id="loader-search" class="pageLoader" style="display: none;">
            <div class="spinner"></div>
            <p>กำลังโหลดข้อมูล...</p>
        </div>


        <table class="PB_SALEORDER">
            <h1>PB_SALEORDER  /  PB_SALEORDER-LINE</h1>
            @if (isset($total_SALEORDER))
                <h4>จำนวนข้อมูลทั้งหมดที่โอนย้ายในแต่ละวันของ PB_SALEORDER = {{ $total_SALEORDER }}</h4>
            @endif
            @if (!empty($tranfer_time))
                <h4>🔁 เวลาการโอนข้อมูล</h4>
                <ul>
                    @foreach ($tranfer_time as $date => $log)
                        <li>
                            วันที่: {{ $date }} |
                            เริ่ม: {{ $log['start'] ?? '-' }} |
                            สิ้นสุด: {{ $log['end'] ?? 'ยังไม่จบ' }}
                        </li>
                    @endforeach
                </ul>
            @endif
            <thead>
                <tr>
                    <td>วันที่</td>
                    <td>จำนวนข้อมูลฐานข้อมูลเก่า</td>
                    <td>จำนวนข้อมูลฐานข้อมูลใหม่</td>
                </tr>
            </thead>
            <tbody>
                {{-- @foreach ($data_saleOrder ?? [] as $item) --}}
                @if(isset($toltaldata_big_data) || isset($toltaldata_filment))
                    <tr>
                        <td>{{$startDate}} / {{ $endDate }}</td>
                        <td>SALEORDER ={{$toltaldata_big_data['sale_order_big'] }} , SALEORDER_LINE ={{$toltaldata_big_data['sale_order_line_big'] }}</td>
                        <td>SALEORDER ={{ $toltaldata_filment['sale_order_filment'] }} , SALEORDER_LINE ={{$toltaldata_filment['sale_order_line_filment'] }}</td>
                    </tr>
                @endif
                {{-- @endforeach --}}
            </tbody>
            {{-- @if (@isset($data_saleOrder)) --}}
                {{-- @if ($data_saleOrder->lastPage() > 1)
                    @php
                        $start = request('start_date');
                        $end = request('end_date');
                    @endphp

                    <div class="custom-pagination">
                        {{-- ปุ่มก่อนหน้า --}}

                        {{-- @if ($data_saleOrder->currentPage() > 1)
                            <a
                                href="{{ $data_saleOrder->url($data_saleOrder->currentPage() - 1) }}&start_date={{ $start }}&end_date={{ $end }}">&laquo;</a>
                        @endif --}}

                        {{-- หน้าแรก --}}
                        {{-- <a href="{{ $data_saleOrder->url(1) }}&start_date={{ $start }}&end_date={{ $end }}"
                            class="{{ $data_saleOrder->currentPage() == 1 ? 'current' : '' }}">1</a> --}}

                        {{-- แสดงหน้า 2-4 ถ้าอยู่ต้น ๆ --}}
                        {{-- @if ($data_saleOrder->currentPage() <= 4)
                            @for ($i = 2; $i <= min(4, $data_saleOrder->lastPage() - 1); $i++)
                                <a href="{{ $data_saleOrder->url($i) }}&start_date={{ $start }}&end_date={{ $end }}"
                                    class="{{ $data_saleOrder->currentPage() == $i ? 'current' : '' }}">{{ $i }}</a>
                            @endfor
                        @else
                            <span>...</span>
                            <a
                                href="{{ $data_saleOrder->url($data_saleOrder->currentPage() - 1) }}&start_date={{ $start }}&end_date={{ $end }}">
                                {{ $data_saleOrder->currentPage() - 1 }}
                            </a>
                            <a href="{{ $data_saleOrder->url($data_saleOrder->currentPage()) }}&start_date={{ $start }}&end_date={{ $end }}"
                                class="current">{{ $data_saleOrder->currentPage() }}</a>
                        @endif --}}

                        {{-- จุดไข่ปลา + หน้าสุดท้าย --}}
                        {{-- @if ($data_saleOrder->currentPage() < $data_saleOrder->lastPage() - 3)
                            <span>...</span>
                        @endif

                        @if ($data_saleOrder->lastPage() > 1)
                            <a href="{{ $data_saleOrder->url($data_saleOrder->lastPage()) }}&start_date={{ $start }}&end_date={{ $end }}"
                                class="{{ $data_saleOrder->currentPage() == $data_saleOrder->lastPage() ? 'current' : '' }}">
                                {{ $data_saleOrder->lastPage() }}
                            </a>
                        @endif --}}

                        {{-- ปุ่มถัดไป --}}
                        {{-- @if ($data_saleOrder->currentPage() < $data_saleOrder->lastPage())
                            <a
                                href="{{ $data_saleOrder->url($data_saleOrder->currentPage() + 1) }}&start_date={{ $start }}&end_date={{ $end }}">&raquo;</a>
                        @endif
                    </div> --}}

                {{-- @else{

                    }
                @endif
            @endif --}}



        </table>
        {{-- <table>
            <h1>PB_SALEORDER_LINE</h1>
            @if (isset($total_SALEORDER_LINE))
                <h4>จำนวนข้อมูลทั้งหมดที่โอนย้ายในแต่ละวันของ PB_SALEORDER_LINE = {{ $total_SALEORDER_LINE }}</h4>
            @endif
            <thead>
                <tr>
                    <td>NO.</td>
                    <td>SO_ID</td>
                    <td>PACKING_DATE</td>
                </tr>
            </thead>
            <tbody>
                {{-- @foreach ($data_saleOrder_line ?? [] as $item) --}}
                {{-- @if(isset($toltaldata_big_data) || isset($toltaldata_filment))
                    <tr>
                        <td>{{$startDate}}{{ $endDate }}</td>
                        <td>{{$toltaldata_big_data['sale_order_big'] }}{{$toltaldata_big_data['sale_order_line_filment'] }}</td>
                        <td>{{ $toltaldata_filment['sale_order_filment'] }}{{$toltaldata_filment['sale_order_line_big'] }}</td>
                    </tr>
                @endif --}}

                {{-- @endforeach --}}
            {{-- </tbody> --}}
            {{-- @if (@isset($data_saleOrder_line)) --}}
                {{-- @if ($data_saleOrder_line->lastPage() > 1)
                    @php
                        $start = request('start_date');
                        $end = request('end_date');
                    @endphp

                    <div class="custom-pagination">
                        {{-- ปุ่มก่อนหน้า --}}
                        {{-- @if ($data_saleOrder_line->currentPage() > 1)
                            <a
                                href="{{ $data_saleOrder_line->url($data_saleOrder_line->currentPage() - 1) }}&start_date={{ $start }}&end_date={{ $end }}">&laquo;</a>
                        @endif --}}

                        {{-- หน้าแรก --}}
                        {{-- <a href="{{ $data_saleOrder_line->url(1) }}&start_date={{ $start }}&end_date={{ $end }}"
                            class="{{ $data_saleOrder_line->currentPage() == 1 ? 'current' : '' }}">1</a> --}}

                        {{-- แสดงหน้า 2-4 ถ้าอยู่ต้น ๆ --}}
                        {{-- @if ($data_saleOrder_line->currentPage() <= 4)
                            @for ($i = 2; $i <= min(4, $data_saleOrder_line->lastPage() - 1); $i++)
                                <a href="{{ $data_saleOrder_line->url($i) }}&start_date={{ $start }}&end_date={{ $end }}&saleorder_page={{ request('saleorder_page') }}"
                                    class="{{ $data_saleOrder_line->currentPage() == $i ? 'current' : '' }}">{{ $i }}</a>
                            @endfor
                        @else
                            <span>...</span>
                            <a
                                href="{{ $data_saleOrder_line->url($data_saleOrder_line->currentPage() - 1) }}&start_date={{ $start }}&end_date={{ $end }}">
                                {{ $data_saleOrder_line->currentPage() - 1 }}
                            </a>
                            <a href="{{ $data_saleOrder_line->url($data_saleOrder_line->currentPage()) }}&start_date={{ $start }}&end_date={{ $end }}"
                                class="current">{{ $data_saleOrder_line->currentPage() }}</a>
                        @endif --}}

                        {{-- จุดไข่ปลา + หน้าสุดท้าย --}}
                        {{-- @if ($data_saleOrder_line->currentPage() < $data_saleOrder_line->lastPage() - 3)
                            <span>...</span>
                        @endif --}}

                        {{-- @if ($data_saleOrder_line->lastPage() > 1)
                            <a href="{{ $data_saleOrder_line->url($data_saleOrder_line->lastPage()) }}&start_date={{ $start }}&end_date={{ $end }}"
                                class="{{ $data_saleOrder_line->currentPage() == $data_saleOrder_line->lastPage() ? 'current' : '' }}">
                                {{ $data_saleOrder_line->lastPage() }}
                            </a>
                        @endif --}}

                        {{-- ปุ่มถัดไป --}}
                        {{-- @if ($data_saleOrder_line->currentPage() < $data_saleOrder_line->lastPage())
                            <a
                                href="{{ $data_saleOrder_line->url($data_saleOrder_line->currentPage() + 1) }}&start_date={{ $start }}&end_date={{ $end }}">&raquo;</a>
                        @endif
                    </div> --}}
                {{-- @endif --}}
            {{-- @endif --}}


{{--
        </table> --}}
        {{-- <div>
            {{ $data_saleOrder->links() }}
        </div> --}}
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


    {{-- <div class="tranfer2">
        <label>โอนย้ายข้อมูล SALE-ORDER-LINE</label>
        <label for="date-order-line-start">วันที่เริ่มต้น</label>
        <input type="date" id="date-order-line-start">
        <label for="date-order-line-end">วันที่สิ้นสุด</label>
        <input type="date" id="date-order-line-end">
        <div class="button-container">
            <button onclick="insertData('order')">โอนย้ายข้อมูล</button>
        </div>

        <div id="loader-orderLine" class="pageLoader" style="display: none;">
            <div class="spinner"></div>
            <p>กำลังโหลดข้อมูล...</p>
        </div>
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
    </div> --}}

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            let startDate = document.getElementById('date-order-start');
            let endDate = document.getElementById('date-order-end');

            let today = new Date();
            let yesterday = new Date(today);
            yesterday.setDate(today.getDate() - 1);

            let yesterdayDateOnly = yesterday.toISOString().split('T')[0];
            let todayDateOnly = today.toISOString().split('T')[0];

            localStorage.setItem('startDate', yesterdayDateOnly);
            localStorage.setItem('endDate', todayDateOnly);

            startDate.value = localStorage.getItem('startDate');
            endDate.value = localStorage.getItem('endDate');
        });

        async function searchtData(search) {

            let startDate, endDate, path;

            if (search === 'search') {
                let startDate = document.getElementById('date-order-start').value;
                let endDate = document.getElementById('date-order-end') value;
                path = 'http://10.20.0.7:8012/transfer_data_manual';
            } else {
                startDate.value = localStorage.getItem('startDate');
                endDate.value = localStorage.getItem('endDate');
                if (startDate && endDate) {
                    let startDate = document.getElementById('date-order-start').value;
                    let endDate = document.getElementById('date-order-end') value;
                    path = 'http://10.20.0.7:8012/transfer_data_manual';
                }
            }

            // else if (type === 'orderLine') {
            //     startDate = document.getElementById('date-order-line-start').value;
            //     endDate = document.getElementById('date-order-line-end').value;
            //     path = 'http://127.0.0.1:8000/transfer-sale-order-line';
            // }

            if (!startDate || !endDate) {
                alert('กรุณาระบุวันที่ให้ครบถ้วน');
                loader.style.display = 'none';
                return;
            }

            try {
                loader.style.display = 'flex';
                const url =
                    `${path}?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}`;
                window.location.href = url;

                // const data = await response.json();
                // alert('สำเร็จ: ' + JSON.stringify(data));
            } catch (err) {
                console.error(err);
                alert('เกิดข้อผิดพลาดขณะส่งข้อมูล');
            }

            loader.style.display = 'none';
        }
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let startInput = document.getElementById('date-order-start');
            let endInput = document.getElementById('date-order-end');

            let today = new Date();
            let yesterday = new Date(today);
            yesterday.setDate(today.getDate() - 1);

            let d1 = yesterday.toISOString().split('T')[0];
            let d2 = today.toISOString().split('T')[0];


            localDateS = localStorage.getItem('startDate');
            localDateE = localStorage.getItem('endDate');
            if (!localDateS || !localDateE) {
                localStorage.setItem('startDate', d1);
                localStorage.setItem('endDate', d2);
                startInput.value = d1;
                endInput.value = d2;
            }
        });
        let startInput = document.getElementById('date-order-start');
        let endInput = document.getElementById('date-order-end');
        let path = 'http://10.20.0.7:8012/transfer_data_manual';
        let loader = document.getElementById('loader-search');


        let local_startDate = localStorage.getItem('startDate');
        let local_endDate = localStorage.getItem('endDate');

        if (local_startDate && local_endDate) {
            $firstload = localStorage.getItem('firstload');
            startInput.value = local_startDate;
            endInput.value = local_endDate;
            if ($firstload != 1) {
                loader.style.display = 'flex';
                window.location.href =
                    `${path}?start_date=${encodeURIComponent(local_startDate)}&end_date=${encodeURIComponent(local_endDate)}`;
            }
            localStorage.setItem('firstload', 1);
        }
        async function searchtData(search) {
            let loader = document.getElementById('loader-' + search);
            let startDate = document.getElementById('date-order-start').value;
            let endDate = document.getElementById('date-order-end').value;
            let path = 'http://10.20.0.7:8012/transfer_data_manual';

            if (!startDate || !endDate) {
                alert("กรุณาระบุวันที่ให้ครบถ้วน");
                return;
            }


            localStorage.setItem('startDate', startDate);
            localStorage.setItem('endDate', endDate);

            loader.style.display = 'flex';
            window.location.href =
                `${path}?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}`;
        }
    </script>


</body>

</html>
