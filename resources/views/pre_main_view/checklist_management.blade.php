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
        .form-group select {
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

        .btn-search-sub:hover{
            cursor: pointer;
             color: #333232;
             background-color: #06e1fe;
        }
    </style>
</head>

<body>
    <div class="container checklist-container">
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
                    <tr class="grp-start">
                        {{-- <td>mc-001</td>
                        <td>เครื่องบรรจุชอง</td> --}}
                        <td>CHECK001</td>
                        <td>ระบบไฟฟ้าหลัก</td>
                        <td>1</td>
                        <td>เติมจารบี food grade</td>
                        <td>30 วัน</td>
                        <td class="actions">
                            <button class="btn-detail">รายละเอียด</button>
                            <button class="btn-edit-item">แก้ไข</button>
                            <button class="btn-delete">ลบ</button>
                        </td>
                    </tr>
                    <tr class="grp-start">
                        {{-- <td>mc-001</td>
                        <td>เครื่องบรรจุชอง</td> --}}
                        <td>CHECK001</td>
                        <td>ระบบไฟฟ้าหลัก</td>
                        <td>1</td>
                        <td>เติมจารบี food grade</td>
                        <td>30 วัน</td>
                        <td class="actions">
                            <button class="btn-detail">รายละเอียด</button>
                            <button class="btn-edit-item">แก้ไข</button>
                            <button class="btn-delete">ลบ</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <button class="active">1</button>
            <button>2</button>
            <button>3</button>
        </div>
    </div>

</body>

</html>
