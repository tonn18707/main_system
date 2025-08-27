<!-- Page: Dashboard ตรวจสอบเครื่องจักร - PM System -->
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            text-align: left;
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

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(3px);
            display: none;
            z-index: 10;
        }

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
            z-index: 20;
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
            background-color: #4cafaf;
            color: white;
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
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
    </style>
</head>

<body>
    <div class="container">
        <h1>📋 รายการที่ต้องตรวจสอบ</h1>

        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="🔍 ค้นหาเครื่องจักร...">
        </div>

        <table id="checkTable">
            <thead>
                <tr>
                    <th>รหัสเครื่อง</th>
                    <th>ชื่อเครื่องจักร</th>
                    <th>ชื่อรายการที่ต้องตรวจ</th>
                    <th>ชื่อหัวข้อที่ต้องตรวจ</th>
                    <th>วันที่ต้องตรวจ</th>
                    <th>ผู้รับผิดชอบ</th>
                    <th>สถานะล่าสุด</th>
                    <th>การดำเนินการ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $row)
                    <tr>
                        <input type="hidden" name="item_no" id="item_no" value="{{ $row['item_no'] }}">
                        <input type="hidden" name="week_mont" id="week_mont" value="{{ $row['week_mont'] }}">
                        <input type="hidden" name="checkid" id="checkid" value="{{ $row['checkid'] }}">
                        <td>{{ $row['assetNo'] }}</td>
                        <td>{{ $row['AssetName'] }}</td>
                        <td>{{ $row['check_name'] ?? '-' }}</td>
                        <td>{{ $row['criteria_name'] ?? '-' }}</td>
                        <td>{{ $row['plane_date'] ?? '-' }}</td>
                        <td>{{ $row['officer_name'] ?? '-' }}</td>
                        <td class="status-warning">
                            ⚠ {{ $row['status'] ?? 'รอการตรวจสอบ' }}
                        </td>
                        <td class="actions">
                            <button class="btn-check" onclick="showDetail('{{ $row['assetNo'] }}')">ตรวจสอบ</button>
                            <button class="btn-edit">แก้ไข</button>
                            <button class="btn-delete">ลบ</button>
                        </td>
                    </tr>
                @endforeach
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
            <h1>🔧 บันทึกผลการตรวจสอบ - เครื่องชั่งน้ำหนักอัตโนมัติ</h1>
            <form>
                <div class="form-group">
                    <label for="machine_id">รหัสเครื่อง / ชื่อเครื่องจักร</label>
                    <input type="text" id="machine_id" value="WMS-301 - เครื่องชั่งน้ำหนักสายพาน" readonly>
                </div>

                <div class="form-group">
                    <label for="date">วันที่ตรวจสอบ</label>
                    <input type="date" id="date">
                </div>

                <div class="form-group">
                    <label>รายการตรวจสอบ (Check List)</label>
                    <div class="checklist">
                        <label><input type="checkbox"> เซนเซอร์ชั่งน้ำหนักทำงานถูกต้อง</label>
                        <label><input type="checkbox"> หน้าจอแสดงน้ำหนักอ่านค่าได้ชัดเจน</label>
                        <label><input type="checkbox"> ระบบสายพานหมุนได้ต่อเนื่อง</label>
                        <label><input type="checkbox"> สภาพโครงสร้างไม่ชำรุด</label>
                        <label><input type="checkbox"> ไม่มีเสียงหรือแรงสั่นผิดปกติ</label>
                        <label><input type="checkbox"> การต่อไฟและสายสัญญาณแน่นหนา</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="status">สถานะโดยรวม</label>
                    <select id="status">
                        <option value="pass">✅ ผ่าน</option>
                        <option value="warning">⚠ พบข้อควรระวัง</option>
                        <option value="fail">❌ ไม่ผ่าน</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="remark">หมายเหตุเพิ่มเติม</label>
                    <textarea id="remark" rows="4" placeholder="เช่น เสียงดังผิดปกติบริเวณมอเตอร์สายพาน..."></textarea>
                </div>

                <div class="form-group">
                    <label for="before_img">แนบรูป (ก่อนตรวจสอบ)</label>
                    <label class="custom-file-upload">
                        <input type="file" id="before_img" accept="image/*"
                            onchange="previewImage(event, 'preview_before')">
                        เลือกไฟล์
                    </label>
                    <div class="image-preview" id="preview_before"></div>
                </div>

                <div class="form-group">
                    <label for="after_img">แนบรูป (หลังตรวจสอบ / แก้ไข)</label>
                    <label class="custom-file-upload">
                        <input type="file" id="after_img" accept="image/*"
                            onchange="previewImage(event, 'preview_after')">
                        เลือกไฟล์
                    </label>
                    <div class="image-preview" id="preview_after"></div>
                </div>

                <button type="submit">บันทึกผลการตรวจสอบ</button>
            </form>
        </div>
    </div>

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

        function showDetail() {
            // $.ajax
            document.getElementById('machineDetailPanel').classList.add('active');
            document.getElementById('overlay').style.display = 'block';
        }

        function hideDetail() {
            console.log('click');
            document.getElementById('machineDetailPanel').classList.remove('active');
            document.getElementById('overlay').style.display = 'none';
        }
    </script>
</body>

</html>
