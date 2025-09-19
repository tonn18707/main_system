<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>จัดการรายการ PM</title>
    <style>
        /* Container สำหรับ checklist */
        .checklist-container {
            margin: 40px 20px;
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* ตาราง checklist */
        .checklist-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            font-size: 15px;
        }

        .checklist-table th,
        .checklist-table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .checklist-table th {
            background-color: #e0f7fa;
            color: #007c91;
            font-weight: bold;
        }

        .checklist-table tbody tr:hover {
            background-color: #f1f1f1;
        }

        /* ส่วน wrap ตารางให้ scroll ได้บนจอแคบ */
        .checklist-table-wrap {
            overflow-x: auto;
            border-radius: 10px;
            margin-top: 20px;
        }

        /* ปุ่มในคอลัมน์ action */
        .actions {
            display: flex;
        }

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

        .btn-detail:hover {
            background: #00a3b8;
        }

        .btn-edit-item {
            background-color: #2196f3;
            color: white;
        }

        .btn-edit-item:hover {
            filter: brightness(1.05);
        }

        .btn-delete {
            background-color: #f44336;
            color: white;
        }

        .btn-delete:hover {
            background-color: #d32f2f;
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
        }

        .search-bar input:focus {
            outline: none;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 220px
        }

        .form-group label {
            font-weight: 600;
            color: var(--muted);
            font-size: 14px
        }

        .form-group input[type="text"],
        .form-group input[type="date"],
        .form-group input[type="number"],
        .form-group input[type="file"],
        .form-group select,
        .form-group textarea {
            height: 38px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 8px 10px;
            outline: none;
            transition: border-color .15s, box-shadow .15s
        }

        /*
        .btn-search {
            align-items: center;
            text-align: center;
        } */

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

        #checklist-edit-container {
            position: fixed;
            top: -250%;
            left: 50%;
            width: 90%;
            transform: translateX(-50%);
            background: transparent;
            /* padding: 30px; */
            border-radius: 12px;
            transition: top 0.4s ease;
            z-index: 100;
            overflow-y: auto;

        }

        #checklist-edit-container::-webkit-scrollbar {
            display: none;
        }

        #checklist-edit-container.active {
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
            /* display: flex; */
            max-width: 100%;
            margin: 40px auto;
            width: 90%;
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

        .display-popup {
            display: grid;
            grid-template-columns: repeat(3, minmax(210px, 1fr));
            gap: 14px 18px;
            margin-bottom: 14px;
        }

        .btn-save button {
            padding: 6px 25px;
            background-color: #00bcd4;
            color: #fff;
            border: none !important;
            font-size: 17px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-save button:hover {
            padding: 6px 25px;
            background-color: #03d1ec;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="container checklist-container">
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        <div class="head-sec">
            <h1>📋 รายการ Checklist</h1>
            <button class="add-plan-pm-btn">+ เพิ่ม Checklist</button>
        </div>

        <div class="filter" style="display: flex; width:100%; gap: 30px; margin-bottom:30px;">
            <div class="search-box" style="display: flex;">
                {{-- <div class="form-group">
                    <label for="">รหัสเครื่องจักร</label>
                    <div class="asset-search">
                        <input type="text" name="input-sch" placeholder="รหัสเครื่องจักร">
                    </div>
                </div> --}}
                <div class="search-bar" style="margin-right: 20px;">
                    <label for="">ค้นหา<br></label>
                    <input type="text" id="searchInput" placeholder="🔍 ค้นหาเครื่องจักร...">
                </div>
                <div class="form-group">
                    <label for=""><br></label>
                    <div class="btn-search">
                        <button type="submit" class="btn-search-sub">ค้นหา</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="filter" id="search-below" style="display: flex; width:100%; gap: 30px;">
            <div class="form-group">
                <label for="">ชื่อรายการ</label>
                <div class="check-search">
                    <input type="text" name="search-check-name" placeholder="ชื่อรายการ">
                    <input type="hidden" name="search-check-id">
                </div>
            </div>
            <div class="form-group">
                <label for="">เกณฑ์การตรวจ</label>
                <div class="check-search">
                    <input type="text" name="search-criteria-name" placeholder="เกณฑ์การตรวจ">
                    <input type="hidden" name="search-item-no">
                </div>
            </div>
            <div class="form-group">
                <label for="">วันที่เริ่มต้น</label>
                <div class="search-start-date">
                    <input type="date" name="search-start-date">
                </div>
            </div>
            <div class="form-group">
                <label for="">วันที่สิ้นสุด</label>
                <div class="search-end-date">
                    <input type="date" name="search-end-date">
                </div>
            </div>
        </div>


        <div class="checklist-table-wrap">
            <table class="checklist-table">
                <thead>
                    <tr>
                        {{-- <th>รหัสเครื่องจักร</th>
                        <th>เครื่องจักร</th> --}}
                        <th>รหัสรายการ</th>
                        <th>รายการ</th>
                        <th>หัวข้อ</th>
                        <th>เกณฑ์การประเมิณ</th>
                        <th>ความถี่</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($listcheckid as $rows)
                        <tr class="grp-start">
                            <td>{{ $rows->checkid }}</td>
                            <td>{{ $rows->check_name }}</td>
                            <td>{{ $rows->item_no }}</td>
                            <td>{{ $rows->criteria_name }}</td>
                            <td>{{ $rows->frequency }}</td>
                            <td class="actions">
                                {{-- <button class="btn-detail" type="button">รายละเอียด</button> --}}
                                <button class="btn-edit-item"
                                    onclick="showDetail('{{ $rows->checkid }}','{{ $rows->item_no }}')">แก้ไข</button>
                                <button class="btn-delete">ลบ</button>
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
    <div class="checklist-edit-container" style="display: flex; gap:15px;" id="checklist-edit-container">
        <div class="container-landing">
            <div class="closes">
                <button class="btn-close-panel" onclick="hideDetail()"> ปิด</button>
            </div>
            <form method="POST" action="{{ route('pm.update-listcheck') }}">
                <div class="display-popup">
                    @csrf
                    <div class="form-group">
                        <label>รหัสรายการ</label>
                        <input type="text" name="checkid" id="checkid">
                    </div>
                    <div class="form-group">
                        <label>รายการ</label>
                        <input type="text" name="check_name" id="check_name">
                    </div>
                    <div class="form-group">
                        <label>หัวข้อ</label>
                        <input type="text" name="item_no" id="item_no">
                        {{-- <input type="hidden" id="work-date" name="thai_date"> --}}
                    </div>
                    <div class="form-group">
                        <label>เกณฑ์การประเมิณ</label>
                        <textarea type="text" name="criteria_name" id="criteria_name"></textarea>
                    </div>
                    <div class="form-group">
                        <label>ความถี่</label>
                        <input type="text" name="frequency" id="frequency">
                    </div>
                </div>
                <div class="btn-save" style="width: 50px;">
                    {{-- <div class="form-group"> --}}
                    <button type="submit" id="s-status">บันทึก</button>
                    {{-- </div> --}}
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

        function showDetail(checkid, item_no) {
            // แสดงสถานะโหลด
            // $('.checklist-container').html('<p style="opacity:.7">กำลังโหลด...</p>');

            $.ajax({
                url: '/pm/checklist-detail',
                method: 'GET',
                dataType: 'json',
                data: {
                    checkid: checkid,
                    item_no: item_no,
                    // check_id: check_id,
                    // item_no: item_no,
                },
                success: function(response) {
                    const row =
                        Array.isArray(response) ? response[0] :
                        (Array.isArray(response?.data) ? response.data[0] :
                            (response?.data ?? response));

                    if (!row) {
                        $('#panel-loading').text('ไม่พบข้อมูล');
                        return;
                    }
                    // $('.checklist-container').html();

                    $('#checkid').val(row.checkid);
                    $('#check_name').val(row.check_name);
                    $('#item_no').val(row.item_no);
                    $('#criteria_name').val(row.criteria_name);
                    $('#frequency').val(row.frequency);

                    // console.log(response);
                    // เปิด panel
                    document.getElementById('checklist-edit-container').classList.add('active');
                    document.getElementById('overlay').style.display = 'block';
                },
                error: function error(xhr) {
                    console.error(xhr.responseText || xhr.statusText);
                    $('.checklist-edit-container').html('<p style="color:#c00">โหลดข้อมูลไม่สำเร็จ</p>');
                }
            });

        }



        function hideDetail() {
            // console.log('click');
            document.getElementById('checklist-edit-container').classList.remove('active');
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
