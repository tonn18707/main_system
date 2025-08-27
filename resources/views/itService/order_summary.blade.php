<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>รายงานการแจ้งซ่อม</title>
    <style>
        body {
            font-family: "TH SarabunPSK", sans-serif;
            font-size: 16pt;
            margin: 1cm;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #eef;
            font-weight: bold;
        }

        .img-cell img {
            width: 100px;
            height: auto;
        }

        .meta-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5cm;
            font-size: 10pt;
        }

        img:before {
            display: none;
        }

        img.broken {
            visibility: hidden;
        }

        @media print {}
    </style>
</head>

<body>
    @php
        date_default_timezone_set('Asia/Bangkok');
    @endphp
    <div class="meta-info">
        <div><strong>รายงานการแจ้งซ่อมบำรุง</strong></div>
        <div>Print Date : {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</div>
        {{-- <div>Page 1 of 46</div> --}}
    </div>

    <table>
        <thead>
            <tr>
                <th>เลขที่แจ้งซ่อม</th>
                <th>วันที่แจ้งซ่อม</th>
                <th>ประเภท</th>
                <th>ผู้แจ้งซ่อม</th>
                <th>ปัญหา/รายละเอียด</th>
                <th>วิธีการดำเนินการ</th>
                <th>ผู้ดำเนินการ</th>
                <th>วันที่แล้วเสร็จ</th>
                {{-- <th>ประมาณการ</th>
        <th>เวลาทำงาน</th>
        <th>เวลาคงเหลือ</th>
        <th>เวลาสูญเสีย</th> --}}
                <th>สถานะ</th>
                <th>รูปก่อนทำ</th>
                <th>รูปหลังทำ</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($results as $item)
                <tr>
                    <td>{{ $item->REQUEST_ID }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($item->REQUEST_DATE)->format('d/m/Y') }}<br>
                        {{-- {{ \Carbon\Carbon::parse($item->REQUEST_DATE)->format('H:i:s') }} --}}
                    </td>
                    <td>{{ $item->REQUEST_TYPE ?? '-' }}</td>
                    <td>{{ $item->REQUEST_EMPNAME ?? '-' }}</td>
                    <td>{{ $item->REQUEST_SYMPTOM ?? '-' }}</td>
                    <td>{{ $item->OFFICER_METHOD ?? '-' }}</td>
                    <td>{{ $item->OFFICER_EMPNAME ?? '-' }}</td>
                    <td>
                        @if ($item->FINISH_DATE)
                            {{ \Carbon\Carbon::parse($item->FINISH_DATE)->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $statusMap[$item->STATUS] ?? '-' }}</td>
                    <td class="img-cell">
                        @if ($item->PIC1)
                            <img src="{{ $item->PIC1 }}" alt="ก่อนทำ 1" onerror="this.classList.add('broken')"><br>
                        @endif
                        @if ($item->PIC2)
                            <img src="{{ $item->PIC2 }}" alt="ก่อนทำ 2" onerror="this.classList.add('broken')">
                        @endif
                    </td>
                    <td class="img-cell">
                        @if ($item->PIC3)
                            <img src="{{ $item->PIC3 }}" alt="หลังทำ 1" onerror="this.classList.add('broken')"><br>
                        @endif
                        @if ($item->PIC4)
                            <img src="{{ $item->PIC4 }}" alt="หลังทำ 2" onerror="this.classList.add('broken')">
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.print();
        });
        // document.getElementById('btn-print').windowLoadContent('click', () => {
        //     window.print();
        // });
    </script>
</body>

</html>
