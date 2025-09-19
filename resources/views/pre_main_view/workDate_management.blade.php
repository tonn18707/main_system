<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>จัดการวันหยุด</title>
    <style>
        .holiday-container {
            margin: 40px 20px;
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .holiday-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            font-size: 15px;
        }

        .holiday-table th,
        .holiday-table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .holiday-table th {
            background-color: #e0f7fa;
            color: #007c91;
            font-weight: bold;
        }

        .holiday-table tbody tr:hover {
            background-color: #f9f9f9;
        }

        .holiday-table-wrap {
            overflow-x: auto;
            border-radius: 10px;
            margin-top: 20px;
        }

        /* ปุ่ม action */
        .actions button {
            margin-right: 6px;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-detail {
            background: #00bcd4;
            color: white;
        }

        .btn-detail:hover, {
            background: #0097a7;
        }

        .btn-edit-item , #s-status{
            background: #2196f3;
            color: white;
        }

        .btn-edit-item:hover , #s-status:hover {
            background: #1976d2;
        }

        .btn-delete {
            background: #f44336;
            color: white;
        }

        .btn-delete:hover {
            background: #d32f2f;
        }

        .head-sec {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .head-sec button {
            height: 38px;
            background-color: #00bcd4;
            color: #ffff;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 400;
        }

        .head-sec button:hover {
            cursor: pointer;
            background-color: #03d1ec;
            color: #333232;
        }

        .search-bar input[type='text'] {
            height: 40px;
            width: 400px;
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 9px 12px;
        }

        .search-bar input:focus {
            outline: none;
        }

        .btn-search-sub {
            height: 35px;
            width: 60px;
            font-size: 17px;
            border: none;
            color: #fff;
            border-radius: 8px;
            background-color: #00bcd4;
        }

        .btn-search-sub:hover {
            cursor: pointer;
            color: #333232;
            background-color: #06e1fe;
        }

        #holliday-container {
            position: fixed;
            top: -250%;
            left: 50%;
            transform: translateX(-50%);
            background: transparent;
            padding: 30px;
            border-radius: 12px;
            transition: top 0.4s ease;
            z-index: 100;
            overflow-y: auto;

        }

        #holliday-container::-webkit-scrollbar {
            display: none;
        }

        #holliday-container.active {
            top: 20px;
        }

        .btn-close-panel {
            display: inline-block;
            margin-bottom: 20px;
            background: #f44336;
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .container-landing {
            max-width: 100%;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(6px);
            background: rgba(0, 0, 0, 0.3);
            z-index: 50;
            display: none;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 20px;
        }

        .form-group label {
            font-weight: 600;
            color: #374151;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #f7f7f8;
            width: 250px;
        }


        .form-group input[type="text"],
        .form-group input[type="date"],
        .form-group input[type="number"],
        .form-group input[type="file"],
        .form-group select {
            height: 38px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 8px 10px;
            outline: none;
            transition: border-color .15s, box-shadow .15s
        }

        #s-status {
            border-radius: 8px;
            padding: 10px;
            cursor: pointer;
            border: none !important;
            /* background-color: #00bcd4; */
        }
    </style>
</head>

<body>
    <div class="container holiday-container">
        <div class="head-sec">
            <h1>📅 ตารางวันทำงานและวันหยุด</h1>
            <button class="add-plan-pm-btn">+ เพิ่มข้อมูล</button>
        </div>
        <div class="filter" style="display: flex; width:100%; gap: 10px; margin-bottom:30px;">
            <div class="search-bar">
                <input type="text" placeholder="🔍 ค้นหาวันที่หรือชื่อวันหยุด...">
            </div>
            <div class="form-group">
                {{-- <label for=""><br></label> --}}
                <div class="btn-search">
                    <button type="submit" class="btn-search-sub">ค้นหา</button>
                </div>
            </div>
        </div>

        <div class="holiday-table-wrap">
            <table class="holiday-table">
                <thead>
                    <tr>
                        <th>วันที่</th>
                        <th>ชื่อวัน</th>
                        {{-- <th>วัน</th> --}}
                        <th>วันนักขัตฤกษ์</th>
                        <th>ประเภทวัน</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($workDate as $rows)
                        <tr>
                            <td>{{ $rows->thai_date }}</td>
                            <td>{{ $rows->date_name }}</td>
                            <td>{{ $rows->public_holiday_name }}</td>
                            @if (!empty($rows->public_holiday_name))
                                <td>วันหยุดนักขัตฤกษ์</td>
                            @elseif ($rows->holiday_week === 'Y')
                                <td>วันหยุดประจำสัปดาห์</td>
                            @else
                                <td>วันทำงานปกติ</td>
                            @endif
                            <td class="actions">
                                {{-- <button class="btn-detail">รายละเอียด</button> --}}
                                <button class="btn-edit-item" id="btn-edit-item" data-thai-date="{{ $rows->thai_date }}"
                                    onclick="showDetail(this.dataset.thaiDate)">แก้ไข</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <button class="active">1</button>
            <button>2</button>
            <button>3</button>
        </div>
    </div>

    <div class="overlay" id="overlay" onclick="hideDetail()"></div>
    <div class="holliday-container" style="display: flex; gap:15px;" id="holliday-container">
        <div class="container-landing">
            <div class="closes">
                <button class="btn-close-panel" onclick="hideDetail()"> ปิด</button>
            </div>
            <form method="POST" action="{{ route('pm.date-update') }}">
                @csrf
                <div class="form-group">
                    <label>สถานะปัจจุบัน</label>
                    <input type="text" id="p-status" readonly>
                </div>
                <div class="form-group">
                    <label>อัคเดตสถานะ</label>
                    <select name="holiday_week">
                        <option selected>-- เลือก --</option>
                        <option value="Y">วันหยุด</option>
                        <option value="N">วันทำงาน</option>
                        {{-- <option value=""></option> --}}
                    </select>
                    <input type="hidden" id="work-date" name="thai_date">
                </div>
                <div class="form-group">
                    <button type="submit" id="s-status">บันทึก</button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script>
        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, m =>
            ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [m])
        );

        const toDate = (s) => (s ?? '').toString().slice(0, 10) || '';

        function showDetail(thai_date) {
            // แสดงสถานะโหลด
            $('.checklist-container').html('<p style="opacity:.7">กำลังโหลด...</p>');

            $.ajax({
                url: '/pm/date-status',
                method: 'GET',
                dataType: 'json',
                data: {
                    thai_date: thai_date,
                    // plan_date: plan_date,
                    // check_id: check_id,
                    // item_no: item_no,
                },
                success: function(response) {
                    const {
                        data,
                        // picUrls,
                        // statusMap
                    } = response;

                    const status = response.holiday_week;
                    if (status == 'Y') {
                        $('#p-status').val('วันหยุด')
                    } else if (status == 'N') {
                        $('#p-status').val('วันทำงาน')
                    }
                    $('#work-date').val(response.thai_date);


                    // เปิด panel
                    document.getElementById('holliday-container').classList.add('active');
                    document.getElementById('overlay').style.display = 'block';
                },
                error: function error(xhr) {
                    console.error(xhr.responseText || xhr.statusText);
                    $('.holliday-container').html('<p style="color:#c00">โหลดข้อมูลไม่สำเร็จ</p>');
                }
            });

        }



        function hideDetail() {
            console.log('click');
            document.getElementById('holliday-container').classList.remove('active');
            document.getElementById('overlay').style.display = 'none';
        }

        document.getElementById("overlay").addEventListener("click", () => {
            document.getElementById("landingPanel").classList.remove("show");
            document.getElementById("machineDetailPanel").classList.remove("active");
            document.getElementById("overlay").style.display = "none";
        });
    </script>
</body>

</html>
