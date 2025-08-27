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

        .btn-detail:hover {
            background: #0097a7;
        }

        .btn-edit-item {
            background: #2196f3;
            color: white;
        }

        .btn-edit-item:hover {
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
                        <th>วันที่ไทย</th>
                        <th>วัน</th>
                        <th>วันนักขัตฤกษ์</th>
                        <th>ประเภทวัน</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2025-01-01</td>
                        <td>1 มกราคม 2568</td>
                        <td>พุธ</td>
                        <td>วันขึ้นปีใหม่</td>
                        <td>วันหยุด</td>
                        <td class="actions">
                            <button class="btn-detail">รายละเอียด</button>
                            <button class="btn-edit-item">แก้ไข</button>
                            <button class="btn-delete">ลบ</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2025-02-14</td>
                        <td>14 กุมภาพันธ์ 2568</td>
                        <td>วันศุกร์</td>
                        <td>-</td>
                        <td>วันทำงาน</td>
                        <td class="actions">
                            <button class="btn-detail">รายละเอียด</button>
                            <button class="btn-edit-item">แก้ไข</button>
                            <button class="btn-delete">ลบ</button>
                        </td>
                    </tr>
                    <!-- ใช้  loop ได้ถ้าเป็น Laravel -->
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
