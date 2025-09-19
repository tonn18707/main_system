<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>ฟอร์มแจ้งซ่อมบำรุง</title>
    <style>
        body {
            font-family: "TH SarabunPSK", sans-serif;
            font-size: 16pt;
            margin: 1cm;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed;
        }

        td {
            border: 1px solid #444;
            padding: 6px;
            vertical-align: top;
            word-wrap: break-word;
        }

        .header {
            font-weight: bold;
            background: #eef;
            padding: 4px;
            font-size: 17pt;
            color: darkblue;
        }

        .img-box img {
            width: 100%;
            max-width: 100%;
            height: auto;
            border: 1px solid #999;
        }

        .nowrap {
            white-space: nowrap;
        }

        .img-cell img {
            width: 100%;
            height: 160px;
            object-fit: contain;
        }

        .img-cell-X img {
            width: 100%;
            height: 200px;
            object-fit: contain;
        }

        img:before {
            display: none;
        }

        img.broken {
            visibility: hidden;
        }
    </style>
</head>

<body>

    <table>
        <tr>
            <td class="header" colspan="4">ส่วนที่ 1 : สำหรับผู้แจ้งงาน</td>
        </tr>
        <tr>
            <td class="nowrap" colspan="4">เลขที่แจ้งซ่อม : {{ $result->REQUEST_ID }}</td>
        </tr>
        <tr>
            <td colspan="4">วันที่แจ้งซ่อม :
                {{ \Carbon\Carbon::parse($result->REQUEST_DATE)->format('d/m/Y') }}&nbsp;&nbsp;เวลา :
                {{ $result->REQUEST_TIME }}</td>
        </tr>
        <tr>
            <td colspan="4">ประเภท : {{ $result->REQUEST_TYPE }} </td>
        </tr>
        <tr>
            @foreach ($jobProblemMap as $code => $name)
                @if ($result->REQUEST_JOB_PROBLEM === $code)
                    {{-- <td>สถานะ : {{ $name }}</td> --}}
                    <td colspan="4">ปัญหา : {{ $name }} </td>
                @endif
            @endforeach
        </tr>
        <tr>
            @foreach ($ReqstatusMap as $code => $name)
                @if ($result->REQUEST_STATUS === $code)
                    <td colspan="4">ความต้องการ : {{ $name }}</td>
                @endif
            @endforeach
        </tr>
        <tr>
            <td colspan="4">วันที่ต้องการ : {{ \Carbon\Carbon::parse($result->REQUEST_DATE_REQ)->format('d/m/Y') }}
            </td>
        </tr>
        <tr>
            <td colspan="4">ชื่อแผนก : {{ $result->REQUEST_DEPART }} - {{ $result->REQUEST_DEPART_NAME }}</td>
        </tr>
        <tr>
            <td colspan="4">สถานที่เกิดปัญหา : {{ $result->REQUEST_LOCATION }}</td>
        </tr>
        <tr>
            <td colspan="4">ผู้แจ้งปัญหา : {{ $result->REQUEST_EMPID }} - {{ $result->REQUEST_EMPNAME }}</td>
        </tr>
        <tr>
            <td colspan="4">ชื่ออุปกรณ์ : {{ $result->REQUEST_HARDWARE }}</td>
        </tr>
        <tr>
            <td colspan="4">ปัญหาที่พบ : {{ $result->REQUEST_SYMPTOM }}</td>
        </tr>
        <tr>
            <td colspan="4">หมายเหตุ / รายละเอียด : {{ $result->DESCRIPTION }}</td>
        </tr>
        <tr>
            <td class="header" colspan="4">ส่วนที่ 2 : สำหรับเจ้าหน้าที่</td>
        </tr>
        <tr>
            <td colspan="4">เจ้าหน้าที่ผู้รับเรื่อง : {{ $result->OFFICER_EMPID }} - {{ $result->OFFICER_EMPNAME }}
            </td>
        </tr>
        <tr>
            <td colspan="4">วันที่รับเรื่อง :
                {{ \Carbon\Carbon::parse($result->OFFICER_DATE)->format('d/m/Y') }}&nbsp;&nbsp;เวลา :
                {{ $result->OFFICER_TIME }}</td>
        </tr>
        <tr>
            @foreach ($statusMap as $code => $name)
                @if ($result->STATUS === $code)
                    <td colspan="4">สถานะ : {{ $name }}</td>
                @endif
            @endforeach
        </tr>
        <tr>
            <td colspan="4">วันที่แล้วเสร็จ : {{ \Carbon\Carbon::parse($result->FINISH_DATE)->format('d/m/Y') }}
            </td>
        </tr>
        <tr>
            <td colspan="4">วิธีการซ่อม : {{ $result->OFFICER_METHOD }}</td>
        </tr>
        <tr>
            <td colspan="2">รูปภาพก่อนทำ 1</td>
            <td colspan="2">รูปภาพก่อนทำ 2</td>
        </tr>
        <tr>
            <td class="img-cell" colspan="2"><img src="{{ $picUrls['pic1'] }}" onerror="this.classList.add('broken')"></td>
            <td class="img-cell" colspan="2"><img src="{{ $picUrls['pic2'] }}" onerror="this.classList.add('broken')"></td>
        </tr>
        <tr>
            <td colspan="2">รูปภาพหลังทำ 1</td>
            <td colspan="2">รูปภาพหลังทำ 2</td>
        </tr>
        <tr>
            <td  colspan="2" class="img-cell-X"><img
                    src="{{ $picUrls['pic3'] }}"onerror="this.classList.add('broken')"></td>
            <td  colspan="2" class="img-cell-X"><img
                    src="{{ $picUrls['pic4'] }}"onerror="this.classList.add('broken')"></td>
        </tr>
        <tr>
            <td class="header" colspan="4">ส่วนที่ 3 : การประเมินผลและความพึงพอใจ</td>
        </tr>
        <tr>
            <td colspan="4">ผู้ประเมิน / รับมอบงาน : {{ $result->EVALUATION_EMPID }} -
                {{ $result->EVALUATION_EMPNAME }}</td>
        </tr>
        <tr>
            <td colspan="4">วันที่ประเมิน : {{ \Carbon\Carbon::parse($result->EVALUATION_DATE)->format('d/m/Y') }}
            </td>
        </tr>
        <tr>
            <td colspan="4">คะแนนประเมิน : {{ $result->EVALUATION_SCORE }}</td>
        </tr>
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
