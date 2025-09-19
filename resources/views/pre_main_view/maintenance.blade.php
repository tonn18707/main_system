<!-- Page: Dashboard ตรวจสอบเครื่องจักร - PM System -->
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>รายการตรวจสอบเครื่องจักร - PM System</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f4f6f8;
            color: #333;
        }

        .container {
            margin: 40px 20px 20px 20px;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #00bcd4;
            margin-bottom: 24px;
        }

        .search-bar {
            margin-bottom: 20px;
        }

        .search-bar input {
            padding: 10px 16px;
            width: 100%;
            max-width: 400px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th,
        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #e0f7fa;
            color: #007c91;
        }

        tr:hover {
            background-color: #f1f1f1;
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

        .btn-check {
            background-color: #4caf50;
            color: white;
        }

        .btn-edit {
            background-color: #2196f3;
            color: white;
        }

        .btn-delete {
            background-color: #f44336;
            color: white;
        }

        .status-pass {
            color: green;
            font-weight: bold;
        }

        .status-warning {
            color: orange;
            font-weight: bold;
        }

        .status-fail {
            color: red;
            font-weight: bold;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 10px;
        }

        .pagination button {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            background-color: #ddd;
            cursor: pointer;
            font-weight: bold;
        }

        .pagination button.active {
            background-color: #00bcd4;
            color: white;
        }

        /* .overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(3px);
            display: none;
            z-index: 10;
        } */

        #machineDetailPanel {
            position: fixed;
            top: -250%;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            /* max-width: 900px; */
            background: transparent;
            padding: 30px;
            border-radius: 12px;
            /* box-shadow: 0 2px 12px rgba(0, 0, 0, 0.2); */
            transition: top 0.4s ease;
            z-index: 100;
            overflow-y: auto;
            height: 100vh;
        }

        #machineDetailPanel::-webkit-scrollbar {
            display: none;
        }

        #machineDetailPanel.active {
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

        h1 {
            color: #00bcd4;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }

        .checklist {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .checklist label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: normal;
        }

        .image-preview {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .image-preview img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .closes {
            display: flex;
            justify-content: flex-end;
        }

        button[type="submit"] {
            background-color: #00bcd4;
            color: white;
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button[type="submit"]:hover {
            background-color: #03d7f3;
        }

        /* input[type="submit"]:hover {
            background-color: #45a049;
        } */

        input[type="file"] {
            display: none;
            /* ซ่อนปุ่มดั้งเดิม */
        }

        .custom-file-upload {
            display: inline-block;
            padding: 8px 14px;
            background-color: #4cafaf;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        .file-name {
            margin-left: 10px;
            font-style: italic;
            color: #555;
        }


        /* button {
      background-color: #00bcd4;
      color: white;
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
    } */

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

        .cal-assign {
            display: flex;
            width: 100%;
            gap: 20px;
            margin-top: 20px;
        }

        .cal-assign input[type='number'] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        .cal-assign button {
            background-color: #00bcd4;
            color: white;
            border: none;
            padding: 12px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .cal-assign button:hover {
            background-color: #03d7f3;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(220px, 1fr));
            gap: 14px 18px;
            margin-bottom: 14px;
        }

        .form-grid.compact {
            grid-template-columns: repeat(4, minmax(210px, 1fr));
        }

        .pm-pic {
            display: grid;
            gap: 14px 18px;
            margin-bottom: 14px;
            grid-template-columns: repeat(2, minmax(210px, 1fr));
        }

        .image-compare-box {
            background-color: #f2f2f2;
            border: 1px solid #bbb;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
        }

        .image-compare-box p {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .image-preview {
            /* background-color: #ccc; */
            height: 250px;
            border: 2px solid #555;
            margin-bottom: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 4px;
        }

        .image-compare-box .btn {
            display: block;
            width: 80%;
            padding: 8px;
            margin: 6px auto;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .image-compare-box .choose {
            background-color: #f5f5f5;
            border: 1px solid #ccc;
            color: #000;
        }

        .image-compare-box .delete {
            background-color: #fff3e0;
            color: #d32f2f;
            border: 1px solid #ef9a9a;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full {
            grid-column: 1 / -1;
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

        .group-card {
            background: #fff;
            border: 1px dashed #e5e7eb;
            border-radius: 14px;
            padding: 16px;
            margin: 16px 0;
        }

        .group-title {
            font-weight: 700;
            margin-bottom: 10px;
            color: #111827;
        }

        .item-card {
            background: #fafafa;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 12px;
            margin: 8px 0 14px;
        }

        /* .head-alert {
            display: none;
        } */

        #jobList {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 10px;
        }

        #jobList li {
            cursor: pointer;
        }

        #jobList li:hover {
            color: #42a5f5;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            /* แยกซ้าย-ขวา */
            align-items: center;
            margin-bottom: 20px;
        }

        .alert-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff4e5;
            border-left: 5px solid #ff6f00;
            padding: 12px 20px;
            border-radius: 8px;
            font-family: 'Segoe UI', sans-serif;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            animation: slide-in 0.5s ease-out;
            position: relative;
        }

        @keyframes slide-in {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .alert-box {
            position: relative;
            overflow: hidden;
        }

        .alert-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.5), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% {
                left: -75%;
            }

            100% {
                left: 125%;
            }
        }

        @keyframes bounce-icon {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        .user-icon {
            display: inline-block;
            animation: bounce-icon 1.2s ease-in-out infinite;
        }

        @keyframes pulse-loop {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.03);
            }
        }

        .alert-box {
            animation: pulse-loop 2s ease-in-out infinite;
        }




        .alert-message {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 15px;
            color: #333;
            flex: 1;
        }

        .user-icon {
            font-size: 18px;
            margin-right: 5px;
        }

        .user-name {
            font-weight: bold;
            color: #000;
        }

        .alert-text a {
            color: #d35400;
            font-weight: bold;
            text-decoration: underline;
            transition: color 0.2s ease;
        }

        .alert-text a:hover {
            color: #e74c3c;
        }

        .close-btn {
            background: transparent;
            border: none;
            font-size: 18px;
            font-weight: bold;
            color: #888;
            cursor: pointer;
            margin-left: 10px;
            padding: 0;
            position: absolute;
            top: 8px;
            right: 10px;
            transition: color 0.2s;
        }

        .close-btn:hover {
            color: #e74c3c;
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

        .landing-panel {
            position: fixed;
            top: -100%;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            width: 90%;
            max-width: 1200px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            transition: top 0.5s ease;

        }

        /* class เมื่อแสดง */
        .landing-panel.show {
            top: 100px;
        }

        .alert-text a,
        .landing-panel a {
            cursor: pointer;
        }

        .filter {
            display: flex;
            /* justify-content: space-between; */
            gap: 25px;
        }
    </style>
</head>

<body>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif
    @if (session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif
    <div id="overlay" class="overlay"></div>

    <div id="landingPanel" class="landing-panel">
        <h3>📋 รายการที่ยังไม่ทำการประเมิณ</h3>
        <ul id="jobList" style="margin-top: 15px;">
            <li>กำลังโหลด...</li>
        </ul>
        <a id="closeLandingBtn">❌ปิด</a>
    </div>
    <div class="container">
        @if (@isset($old_result))
            @if ($total_old > 0)
                <div class="head-alert" id="head-alert">
                    <div class="topbar">
                        <div class="topbar-first">
                            <div class="alert-box" id="alertBox">
                                <div class="alert-message">
                                    <span class="user-icon">👤</span>
                                    <span class="user-name">{{ Cookie::get('login_user') }}</span>
                                    <span class="alert-text">
                                        คุณมีรายการที่เกินรอบประเมิณอยู่ <strong>{{ $total_old }}
                                            รายการ</strong> <br>
                                        <a id="openLandingBtn">คลิกเพื่อดูรายการทั้งหมด</a>
                                    </span>
                                </div>
                                <button class="close-btn"
                                    onclick="document.getElementById('alertBox').style.display='none'">✖</button>
                                <input type="hidden" name="json" id="json" value="json">
                            </div>
                        </div>
                        {{-- <div class="topbar-second">
                    <span>👤 {{ Cookie::get('login_user') }}</span>
                    <form method="GET" action="{{ route('logout_ITmaintenance.logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">ออกจากระบบ</button>
                    </form>
                </div> --}}
                    </div>
                </div>
            @endif
        @endif
        <h1>📋 เครื่องจักรที่ต้องตรวจสอบ</h1>
        <form method="POST" action="#">
            <div class="filter">
                <div class="form-group">
                    <label for="">วันที่เริ่ม</label>
                    <input type="date" name="start_date">
                </div>
                <div class="form-group">
                    <label for="">วันที่สิ้นสุด</label>
                    <input type="date" name="end_date">
                </div>
                <div class="form-group">
                    <label for="">คำค้นหา</label>
                    <div class="search-bar">
                        <input type="text" id="searchInput" placeholder="🔍 ค้นหาเครื่องจักร...">
                    </div>
                </div>
                <div class="form-group">
                    <label for="">วันที่สิ้นสุด</label>
                    <select name="status" id="status">
                        <option selected>-- เลือก --</option>
                        <option value="Y">ตรวจแล้ว</option>
                        <option value="N">ยังไม่ตรวจ</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="">&nbsp;</label>
                    <button type="submit">ค้นหา</button>
                </div>
            </div>
        </form>

        <form method="POST" action="{{ route('api.cal-pm') }}">
            @csrf
            <h3>คำนวณกำลังคน PM</h3>
            <div class="cal-assign">
                <div class="form-group">
                    <label for="">ใส่จำนวนช่าง</label>
                    <input type="number" name="total_pm">
                </div>
                <div class="form-group">
                    <label for="">วันที่เริ่ม</label>
                    <input type="date" name="start_date">
                </div>
                <div class="form-group">
                    <label for="">วันที่สิ้นสุด</label>
                    <input type="date" name="end_date">
                </div>
                <div class="form-group">
                    <label for="">ประเภทการคำนวณ</label>
                    <select name="type_cal" id="type-cal">
                        <option selected>-- เลือก --</option>
                        <option value="">วันนี้</option>
                        <option value="">อาทิตย์นี้</option>
                        <option value="">เดือนนี้</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="">&nbsp;</label>
                    <button type="submit">คำนวณ</button>
                </div>
            </div>
        </form>
        <table id="checkTable">
            <thead>
                <tr>
                    <th>รหัสเครื่อง</th>
                    <th>ชื่อเครื่องจักร</th>
                    <th>วันที่ต้องตรวจ</th>
                    <th>รายการ</th>
                    <th>เกณฑ์</th>
                    <th>รอบการตรวจสอบ</th>
                    <th>ผู้รับผิดชอบ</th>
                    <th>การดำเนินการ</th>
                </tr>
            </thead>
            <tbody>
                @if ($result->isNotEmpty())
                    @foreach ($result as $row)
                        <tr>
                            {{-- @if (isset($row['week_list_pm']))
                                <input type="hidden" name="week_list_pm" id="week_list_pm"
                                    value="{{ $row['week_list_pm'] }}">
                            @endif
                            @if (isset($row['month_list_pm']))
                                <input type="hidden" name="month_list_pm" id="month_list_pm"
                                    value="{{ $row['month_list_pm'] }}">
                            @endif --}}
                            <td>{{ $row->asset_no }}</td>
                            <td>{{ $row->asset_name ?? '-' }}</td>
                            <td>{{ $row->plan_date ?? '-' }}</td>
                            <td>{{ $row->check_name ?? '-' }}</td>
                            <td>{{ $row->criteria_name ?? '-' }}</td>
                            <td>{{ $row->frequency ?? '-' }}</td>
                            <td>{{ $row->officer_name ?? '-' }}</td>
                            {{-- <td class="status-warning">
                            ⚠ {{ $row['status'] ?? 'รอการตรวจสอบ' }}
                        </td> --}}
                            <td class="actions">
                                <button class="btn-check" type="button"
                                    onclick="showDetail('{{ $row->asset_no }}','{{ $row->plan_date }}','{{ $row->checkid }}','{{ $row->item_no }}')">
                                    ตรวจสอบ
                                </button>
                                {{-- <button class="btn-edit">แก้ไข</button> --}}
                                {{-- <button class="btn-delete">ลบ</button> --}}
                            </td>
                        </tr>
                    @endforeach
                @endif
                {{-- <tr>
                    <td>WMS-301</td>
                    <td>เครื่องชั่งน้ำหนักสายพาน</td>
                    <td>2025-07-31</td>
                    <td>ช่างประจำสายพาน A</td>
                    <td class="status-warning">⚠ พบข้อควรระวัง</td>
                    <td class="actions">
                        <button class="btn-check" onclick="showDetail()">ตรวจสอบ</button>
                        <button class="btn-edit">แก้ไข</button>
                        <button class="btn-delete">ลบ</button>
                    </td>
                </tr>
                <tr>
                    <td>CT-210</td>
                    <td>เครื่องซีลสุญญากาศ</td>
                    <td>2025-07-30</td>
                    <td>ช่างซ่อมบำรุง B</td>
                    <td class="status-pass">✅ ผ่าน</td>
                    <td class="actions">
                        <button class="btn-check" onclick="showDetail()">ตรวจสอบ</button>
                        <button class="btn-edit">แก้ไข</button>
                        <button class="btn-delete">ลบ</button>
                    </td>
                </tr>
                <tr>
                    <td>PRN-880</td>
                    <td>เครื่องพิมพ์สติ๊กเกอร์บาร์โค้ด</td>
                    <td>2025-07-29</td>
                    <td>ทีมไอที</td>
                    <td class="status-fail">❌ ไม่ผ่าน</td>
                    <td class="actions">
                        <button class="btn-check" onclick="showDetail()">ตรวจสอบ</button>
                        <button class="btn-edit">แก้ไข</button>
                        <button class="btn-delete">ลบ</button>
                    </td>
                </tr> --}}
            </tbody>
        </table>

        <div class="pagination">
            <button class="active">1</button>
            <button>2</button>
            <button>3</button>
        </div>
    </div>

    <div class="overlay" id="overlay" onclick="hideDetail()"></div>


    <div id="machineDetailPanel">
        <div class="container-landing">
            <div class="closes">
                <button class="btn-close-panel" onclick="hideDetail()"> ปิด</button>
            </div>
            <h1>🔧 บันทึกผลการตรวจสอบ</h1>
            <form method="POST" action="{{ route('api.update-pm-list') }}" enctype="multipart/form-data">
                @csrf
                <div class="head-group" style="display: flex; gap:25px;">
                    <div class="form-group">
                        <label for="machine_id">รหัสเครื่อง</label>
                        <input type="text" name="asset_no" id="machine_id" value="" readonly>
                    </div>
                    <div class="form-group">
                        <label for="machine_name">ชื่อเครื่องจักร</label>
                        <input type="text" name="asset_name" id="machine_name" value="" readonly>
                    </div>
                    <div class="form-group">
                        <label for="date">วันที่ตรวจสอบตามแผน</label>
                        <input type="date" name="plan_date" id="date-plane">
                    </div>
                    <div class="form-group">
                        <label for="date">วันที่ตรวจสอบจริง</label>
                        <input type="date" name="pm_date" id="date-today">
                    </div>
                </div>
                <div class="form-group">
                    {{-- <label>รายการตรวจสอบ (Check List)</label> --}}
                    <div class="checklist-container">
                    </div>
                </div>
                <div class="form-group">
                    <label>สถานะแผน</label>
                    <select name="plan_status" id="plan_status">
                        <option value="N">รอตรวจสอบ</option>
                        <option value="Y">เสร็จสิ้น</option>
                        <option value="P">เลื่อน</option>
                        <option value="C">ยกเลิก</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">สถานะโดยรวม</label>
                    <select id="status" name="result_check">
                        <option value="Y">✅ ผ่าน</option>
                        <option value="W">⚠ พบข้อควรระวัง</option>
                        <option value="N">❌ ไม่ผ่าน</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="remark">หมายเหตุเพิ่มเติม</label>
                    <textarea id="remark" name="remark" rows="4" placeholder="เช่น เสียงดังผิดปกติบริเวณมอเตอร์สายพาน..."
                        style="width: 100%;"></textarea>
                </div>
                <button type="submit">บันทึกผลการตรวจสอบ</button>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script>
        const searchInput = document.getElementById('searchInput');
        const table = document.getElementById('checkTable');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        searchInput.addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            for (let row of rows) {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            }
        });

        function previewImage(event, targetId) {
            const target = document.getElementById(targetId);
            target.innerHTML = '';
            for (let file of event.target.files) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    target.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        }

        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, m =>
            ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [m])
        );

        // ตัดเวลาให้เหลือ yyyy-mm-dd
        const toDate = (s) => (s ?? '').toString().slice(0, 10) || '';

        function showDetail(asset_no, plan_date, check_id, item_no) {
            // แสดงสถานะโหลด
            $('.checklist-container').html('<p style="opacity:.7">กำลังโหลด...</p>');

            $.ajax({
                url: '/pm/get-detail',
                method: 'GET',
                dataType: 'json',
                data: {
                    asset_no: asset_no,
                    plan_date: plan_date,
                    check_id: check_id,
                    item_no: item_no,
                },
                success: function(response) {
                    const {
                        data,
                        picUrls,
                        statusMap
                    } = response;

                    const h = (data && (data.header ?? data)) || (response.header ?? response);

                    // console.log(h.result_check);

                    const val = (v) => v ?? '';

                    const pic1 = picUrls?.pic_1 || '';
                    const pic2 = picUrls?.pic_2 || '';
                    const pic3 = picUrls?.pic_3 || '';
                    const pic4 = picUrls?.pic_4 || '';


                    $('#machine_id').val(esc((h.asset_no ?? '')));
                    $('#machine_name').val(esc((h.asset_name ?? '')));
                    $('#date-plane').val(toDate(h.plan_date));
                    $('#date-today').val(toDate(h.pm_date));
                    // $('#status').val(h.result_check ?? '');
                    $('#remark').val(h.remark ?? '');
                    // console.log($('select[name="result_check"]').val(h.result_check));

                    let html = '';

                    const imageBox = (label, inputName, url, previewId, hiddenName) => {
                        const hasImg = !!url;
                        const imgHtml = hasImg ?
                            `<a href="${url}" target="_blank" rel="noopener">
                                <img src="${url}" alt="${label}" style="max-width:250px;height:250px;object-fit:cover;border:1px solid #ddd;border-radius:8px;">
                            </a>` :
                            `<p style="opacity:.6">ยังไม่มีรูป</p>`;

                        return `
                                    <div class="image-compare-box">
                                        <label>${label}</label>
                                        <div class="image-preview" id="${previewId}">
                                            ${imgHtml}
                                        </div>

                                        <input type="file" name="${inputName}" id="${inputName}" accept="image/*" style="display:none">
                                        <input type="hidden" name="${hiddenName}" value="${url}">
                                        <input type="hidden" name="${inputName}_deleted" id="${inputName}_deleted" value="0">

                                        <div style="display:flex;gap:8px;margin-top:8px">
                                            <button type="button" class="btn choose" onclick="document.getElementById('${inputName}').click()">เลือกรูป</button>
                                            <button type="button" class="btn delete" onclick="clearImage('${inputName}', '${previewId}')">ลบรูป</button>
                                        </div>
                                    </div>`;
                    };
                    html += `
                        <div class="item-card">
                        <div class="form-grid compact">
                            <div class="form-group">
                            <label>รหัสรายการ</label>
                            <input type="text" name="checkid" value="${esc(h.checkid ?? '')}" readonly>
                            </div>
                            <div class="form-group">
                            <label>รายการ</label>
                            <input type="text" name="check_name" value="${esc(h.check_name ?? '')}" readonly>
                            </div>
                            <div class="form-group">
                            <label>หัวข้อ</label>
                            <input type="number" name="item_no" value="${esc(h.item_no ?? '')}" readonly>
                            </div>
                            <div class="form-group">
                            <label>เกณฑ์การตรวจสอบ</label>
                            <textarea name="criteria_name" rows="2" readonly>${esc(h.criteria_name ?? '')}</textarea>
                            </div>
                            <div class="form-group">
                            <label>รหัสช่าง/ผู้ตรวจ</label>
                            <input type="text" name="officer_id" value="${esc(h.officer_id ?? '')}">
                            </div>
                            <div class="form-group">
                            <label>ชื่อช่าง/ผู้ตรวจ</label>
                            <input type="text" name="officer_name" value="${esc(h.officer_name ?? '')}">
                            </div>
                        </div>
                            <div class="pm-pic">
                                ${imageBox('รูปก่อนตรวจ 1', 'before_image_1', pic1, 'preview-before-1', 'before_image_1_old')}
                                ${imageBox('รูปก่อนตรวจ 2', 'before_image_2', pic2, 'preview-before-2', 'before_image_2_old')}
                                ${imageBox('รูปหลังตรวจ 1', 'after_image_1',  pic3, 'preview-after-1', 'after_image_1_old')}
                                ${imageBox('รูปหลังตรวจ 2', 'after_image_2',  pic4, 'preview-after-2', 'after_image_2_old')}
                            </div>
                        </div>`;


                    // });
                    $('.checklist-container').html(html);
                    // }

                    const $resSel = $('select[name="result_check"]');
                    const $planSel = $('select[name="plan_status"]');
                    // console.log($resSel.length);

                    const resultVal = String(h.result_check ?? '').trim().toUpperCase();
                    const planVal = String(h.plan_status ?? '').trim().toUpperCase();

                    $resSel.val(resultVal);
                    $planSel.val(planVal);

                    const imageConfigs = [{
                            inputId: 'before_image_1',
                            previewId: 'preview-before-1'
                        },
                        {
                            inputId: 'before_image_2',
                            previewId: 'preview-before-2'
                        },
                        {
                            inputId: 'after_image_1',
                            previewId: 'preview-after-1'
                        },
                        {
                            inputId: 'after_image_2',
                            previewId: 'preview-after-2'
                        },
                    ];


                    // แสดงภาพ preview
                    function previewImage(inputId, previewId) {
                        const input = document.getElementById(inputId);
                        const preview = document.getElementById(previewId);
                        preview.innerHTML = '';

                        if (input.files && input.files[0]) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.style.maxWidth = '100%';
                                img.style.maxHeight = '200px';
                                img.style.borderRadius = '8px';
                                img.style.border = '1px solid #ccc';
                                preview.appendChild(img);
                            };
                            reader.readAsDataURL(input.files[0]);
                        }
                    }

                    // ลบรูปภาพ
                    function clearImage(inputId, previewId) {
                        const input = document.getElementById(inputId);
                        const preview = document.getElementById(previewId);

                        input.value = ''; // ลบไฟล์
                        preview.innerHTML = ''; // ลบ preview

                        const deletedInput = document.getElementById(inputId + '_deleted');
                        if (deletedInput) {
                            deletedInput.value = '1';
                        }
                    }

                    // ตั้ง event listener ให้แต่ละ input
                    imageConfigs.forEach(config => {
                        const input = document.getElementById(config.inputId);
                        input.addEventListener('change', () => {
                            previewImage(config.inputId, config.previewId);
                        });
                    });

                    // ทำให้ฟังก์ชัน clearImage ใช้ได้ใน HTML inline event
                    window.clearImage = clearImage;

                    // });



                    // เปิด panel
                    document.getElementById('machineDetailPanel').classList.add('active');
                    document.getElementById('overlay').style.display = 'block';
                },
                error: function error(xhr) {
                    console.error(xhr.responseText || xhr.statusText);
                    $('.checklist-container').html('<p style="color:#c00">โหลดข้อมูลไม่สำเร็จ</p>');
                }
            });

        }



        function hideDetail() {
            console.log('click');
            document.getElementById('machineDetailPanel').classList.remove('active');
            document.getElementById('overlay').style.display = 'none';
        }

        document.addEventListener("DOMContentLoaded", function() {
            const btn = document.getElementById("openLandingBtn");
            if (btn) {
                document.getElementById("openLandingBtn").addEventListener("click", function() {
                    const json = document.getElementById('json').value;
                    const csrf = document.querySelector('meta[name="csrf-token"]').content;
                    const payload = {
                        json: json
                    };
                    // console.log(json);

                    fetch("{{ route('pm.detail-check-pm') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                ...(csrf && {
                                    'X-CSRF-TOKEN': csrf
                                })
                            },
                            body: JSON.stringify(payload)
                        })
                        .then((response) => response.json())
                        .then((data) => {
                            // const old_result = data.old_result;
                            const jobList = document.getElementById("jobList");
                            jobList.innerHTML = "";

                            if (data.length > 0) {
                                data.forEach((job) => {
                                    const li = document.createElement("li");
                                    const toDDMMYYYY = s => {
                                        if (!s) return '';
                                        const [y, m, d] = String(s).slice(0, 10).split(
                                            '-');
                                        return `${d}/${m}/${y}`;
                                    };
                                    li.style.whiteSpace = 'pre-line';
                                    li.textContent =
                                        `🛠 รหัสเครื่องจักร : ${job.asset_no}  - ชื่อเครื่องจักร : ${job.asset_name}\n` +
                                        `-  รายการ : ${job.check_name} -  เกณฑ์ : ${job.criteria_name}\n` +
                                        `-  แผนวันตรวจ : ${toDDMMYYYY(job.plan_date)}`;
                                    li.style.marginBottom = '20px';
                                    li.dataset.asset_no = job.asset_no;
                                    li.dataset.asset_name = job.asset_name;
                                    li.dataset.checkid = job.checkid;
                                    li.dataset.check_name = job.check_name;
                                    li.dataset.item_no = job.item_no;
                                    li.dataset.criteria_name = job.criteria_name;
                                    li.dataset.plan_date = job.plan_date;
                                    jobList.appendChild(li);
                                });
                            } else {
                                jobList.innerHTML = "<li>ไม่มีรายการค้าง</li>";
                            }

                            document.getElementById("landingPanel").classList.add("show");
                            document.getElementById("overlay").style.display = "block";
                        });
                });

                document.getElementById("closeLandingBtn").addEventListener("click", () => {
                    document.getElementById("landingPanel").classList.remove("show");
                    document.getElementById("overlay").style.display = "none";
                });

                document.getElementById("overlay").addEventListener("click", () => {
                    document.getElementById("landingPanel").classList.remove("show");
                    document.getElementById("machineDetailPanel").classList.remove("active");
                    document.getElementById("overlay").style.display = "none";
                });
            }

            function AutofilterTableAndSummary() {
                const startDate = document.getElementById('start_date').value;
                const endDate = document.getElementById('end_date').value;
                const keyword = document.getElementById('searchInput').value;
                const status = document.getElementById('status').value;
                // const assignee = document.getElementById('assignee').value;
                // const type = document.getElementById('type').value;

                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                // const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;
                const payload = {
                    start_date: startDate,
                    end_date: endDate,
                    keyword: keyword,
                    status: status,
                    // assignee: assignee,
                    // job_status: jobStatus,
                    // type: type
                };
                const tbody = document.getElementById('checkTable');

                // ✅ 1. เพิ่ม row สำหรับ loader
                const loaderRow = document.createElement('tr');
                loaderRow.setAttribute('id', 'loader-row');
                loaderRow.innerHTML = `
                    <td colspan="11" style="text-align: center; align-item:center;">
                        <div class="pageLoader">
                            <div class="spinner"></div>
                            <p>กำลังโหลดข้อมูล...</p>
                        </div>
                    </td>
                `;
                tbody.innerHTML = ''; // clear เดิมก่อน
                tbody.appendChild(loaderRow);
                fetch('/ITmaintenance/filter-maintenance', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            ...(csrf && {
                                'X-CSRF-TOKEN': csrf
                            })
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(response => response.json())
                    .then(data => {
                        // console.log("DATA:", data);
                        const results = data.results;
                        // const results = data.results;

                        document.addEventListener('DOMContentLoaded', function() {
                            let loader = document.getElementById('loader-search');
                            loader.style.display = 'flex';
                        });
                        const tbody = document.getElementById('requestTableBody');
                        tbody.innerHTML = ''; // ล้างข้อมูลเก่าก่อน

                        // const select = document.getElementById("assignee");

                        // select.innerHTML = '<option selected>ทั้งหมด</option>';

                        // data.officerData.forEach((officer) => {
                        //     const option = document.createElement("option");
                        //     option.value = officer.emp_code;
                        //     option.setAttribute("data-name", officer.emp_name);
                        //     option.textContent =
                        //         `${officer.emp_code} - ${officer.emp_name} (${officer.position})`;
                        //     select.appendChild(option);
                        // });

                        document.getElementById('start_date').value = data.start_date;
                        document.getElementById('end_date').value = data.end_date;


                        if (results.length === 0) {
                            const row = document.createElement('tr');
                            row.innerHTML =
                                `<td colspan="10" style="text-align:center; color:#888;">ไม่พบข้อมูลที่ค้นหา</td> `;
                            tbody.appendChild(row);
                            return;
                        }

                        // สร้างตัวนับสถานะ
                        // const statusCount = {
                        //     N: 0,
                        //     A: 0,
                        //     S: 0,
                        //     P: 0,
                        //     Y: 0,
                        //     C: 0,
                        // };

                        // นับจากข้อมูลทั้งหมด
                        // results.forEach(item => {
                        //     const status = item.STATUS;
                        //     if (statusCount.hasOwnProperty(status)) {
                        //         statusCount[status]++;
                        //     }
                        // });

                        // อัปเดตกล่อง summary
                        // document.getElementById("sum-new").textContent = `ใหม่ (${statusCount.N})`;
                        // document.getElementById("sum-analyzing").textContent =
                        //     `กำลังวิเคราะห์ (${statusCount.A})`;
                        // document.getElementById("sum-purchasing").textContent = `กำลังซื้อ (${statusCount.S})`;
                        // document.getElementById("sum-working").textContent = `กำลังทำ (${statusCount.P})`;
                        // document.getElementById("sum-done").textContent = `เสร็จแล้ว (${statusCount.Y})`;
                        // document.getElementById("sum-cancel").textContent = `ยกเลิก (${statusCount.C})`;


                        results.forEach(item => {
                            // console.log(`🔍 REQUEST_ID: ${item.REQUEST_ID}, TOTAL_TIME: ${item.TOTAL_TIME}, RECORD_COUNT: ${item.RECORD_COUNT}`);
                            // const row = document.createElement('tr');
                            // const statusLabel = {
                            //     Y: "เสร็จแล้ว",
                            //     A: "กำลังวิเคราะห์",
                            //     S: "กำลังซื้อ",
                            //     P: "กำลังทำ",
                            //     N: "ใหม่",
                            //     C: "ยกเลิก",
                            // } [item.STATUS] || 'ไม่ทราบ';

                            // ✅ แปลง class ตามสถานะ
                            // const rowClass = {
                            //     'Y': 'status-finished',
                            //     'P': 'status-working',
                            //     'C': 'status-cancelled'
                            // } [item.STATUS] || '';
                            // คำนวณเวลา
                            // const estimateTime = parseInt(item.ESTIMATE_TIME) || 0;
                            // const totalcount = parseInt(item.RECORD_COUNT ) || 0;
                            // const totaltimes = parseInt(item.TOTAL_TIME) || 0;
                            // const totaltimes = 0;
                            // const remaining = estimateTime - totaltimes;
                            // const loss = 0;

                            //  console.log('click='+ totalcount,totalhours);


                            // ✅ เอาเฉพาะข้อความหน้าวงเล็บของ STATUS_S เช่น "เสร็จแล้ว (542)" → "เสร็จแล้ว"
                            // const status_s_clean = item.STATUS_S?.split('(')[0].trim() || '-';

                            // ✅ สร้างแถวใหม่
                            const row = document.createElement('tr');
                            row.className = rowClass;

                            row.innerHTML = `
                                <td>${item.REQUEST_ID}</td>
                                <td class="wide-column-date d-none-column">${
                                item.REQUEST_DATE ? item.REQUEST_DATE.split(" ")[0] : "-"
                                }</td>
                                <td>${item.REQUEST_TYPE}<br>${item.JOB_STATUS}</td>
                                <td class="wide-column-name">${item.REQUEST_EMPNAME}</td>
                                <td class="wide-column-name">${item.REQUEST_SYMPTOM}</td>
                                <td class="wide-column-name">${splitTextEveryNChars(
                                item.OFFICER_METHOD || "-",
                                20
                                )}</td>
                                <td class="wide-column-name">${
                                item.OFFICER_EMPNAME || "-"
                                }</td>
                                <td class="wide-column-date d-none-column">${
                                item.FINISH_DATE ? item.FINISH_DATE.split(" ")[0] : "-"
                                }</td>
                                <td class="wide-column-status d-none-column">${item.REQUEST_JOB_TYPE || "ว่าง"}</td>
                                <td class="wide-column-status">${item.REQUEST_JOB_PROBLEM_NAME || "-"}</td>
                                <td class="d-none-column">${splitTextEveryNChars(
                                item.OFFICER_METHOD || "-",
                                20
                                )}</td>
                                <td class="wide-column-status">${statusLabel}</td>
                                <td><button class="btn-edit" id="edit-btn">แก้ไข</button></td>
                                <td><button class="btn-print" id="edit-print">🖨️</button></td>
                            `;

                            tbody.appendChild(row);
                        });
                        const note_width = 1600;

                        if (window.innerWidth <= note_width) {
                            $('.d-none-column').hide(); // ซ่อนทุก column ที่มี class นี้
                        } else {
                            $('.d-none-column').show(); // แสดงกลับ
                        }
                    })
                    .catch(error => {
                        console.error('เกิดข้อผิดพลาด:', error);
                    });

            }

            const jobList = document.getElementById("jobList");

            jobList.addEventListener("click", function(event) {
                if (event.target.tagName === "LI") {
                    const requestId = event.target.dataset.requestId;
                    const requestDate = event.target.dataset.requestDate;
                    const fullSymptom = event.target.dataset.requestSymptom;
                    const onlyDate = requestDate.split(" ")[0];
                    // ใส่ใน input ต่างๆ
                    document.getElementById("keyword").value = requestId;
                    document.getElementById("start_date").value = onlyDate;

                    // ถ้าคุณต้องการแสดง fullSymptom ที่ไหนก็ใส่ตรงนี้ได้
                    // console.log(fullSymptom);

                    // เรียกฟังก์ชัน
                    AutofilterTableAndSummary();

                    // ปิดหน้าต่าง
                    document.getElementById("landingPanel").classList.remove("show");
                    setTimeout(() => {
                        document.getElementById("overlay").style.display = "none";
                    }, 500);
                    // document.getElementById("overlay").style.display = "none";
                }
            });
        });
    </script>
</body>

</html>
