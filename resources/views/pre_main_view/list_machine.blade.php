<!-- Page: รายการเครื่องจักร - Light Theme - No Bootstrap -->
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการเครื่องจักร - PM System</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Sarabun', sans-serif;
        }

        body {
            background-color: #f4f6f8;
            color: #333;
            min-height: 100vh;
        }

        .navbar {
            background-color: #ffffff;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar .title {
            font-size: 20px;
            font-weight: bold;
            color: #00bcd4;
        }

        .navbar .back-btn {
            background-color: #00bcd4;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            padding: 40px;
        }

        h2 {
            margin-bottom: 24px;
            color: #00bcd4;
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

        .machine-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            overflow: hidden;
        }

        .machine-table th,
        .machine-table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .machine-table th {
            background-color: #e0f7fa;
            color: #007c91;
            font-weight: bold;
        }

        .machine-table tr:hover {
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

        .btn-view {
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
            top: -100%;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.2);
            transition: top 0.4s ease;
            z-index: 20;
        }

        #machineDetailPanel.active {
            top: 60px;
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

        h2 {
            color: #00bcd4;
            margin-bottom: 24px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item {
            margin-bottom: 12px;
        }

        .detail-item label {
            display: block;
            font-weight: bold;
            color: #555;
        }

        .detail-item span {
            display: block;
            color: #222;
            margin-top: 4px;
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
    </style>
</head>

<body>
    <div class="navbar">
        <div class="title">📋 รายการเครื่องจักร</div>
        <button class="back-btn" onclick="window.history.back()">← กลับ</button>
    </div>
    <div class="container">
        <h2>รายการเครื่องจักรทั้งหมด</h2>
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="🔍 ค้นหาเครื่องจักร...">
        </div>
        <table class="machine-table" id="machineTable">
            <thead>
                <tr>
                    <th>รหัสเครื่อง</th>
                    <th>ชื่อเครื่องจักร</th>
                    <th>ประเภท</th>
                    <th>สถานที่</th>
                    <th>วันที่ติดตั้ง</th>
                    <th>สถานะ</th>
                    <th>ผู้รับผิดชอบ</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody id="machineTableBody">
                <tr>
                    <td>MC12-0007</td>
                    <td>อุปกรณ์หล่อเย็นสำหรับเครื่อง</td>
                    <td>Computer</td>
                    <td>โรงงงาน 2</td>
                    <td>2012-09-18</td>
                    <td>ปกติ</td>
                    <td>ฝ่ายผลิต 30</td>
                    <td class="actions">
                        <button class="btn-view" onclick="showDetail()">ดู</button>
                        <button class="btn-edit">แก้ไข</button>
                        <button class="btn-delete">ลบ</button>
                    </td>
                </tr>
                <tr>
                    <td>MC12-0008</td>
                    <td>อุปกรณ์หล่อเย็นสำหรับเครื่อง</td>
                    <td>Machine</td>
                    <td>โรงงงาน 2</td>
                    <td>2012-09-18</td>
                    <td>ปกติ</td>
                    <td>ฝ่ายผลิต 30</td>
                    <td class="actions">
                        <button class="btn-view" onclick="showDetail()">ดู</button>
                        <button class="btn-edit">แก้ไข</button>
                        <button class="btn-delete">ลบ</button>
                    </td>
                </tr>
                <tr>
                    <td>MC12-0009</td>
                    <td>อุปกรณ์หล่อเย็นสำหรับเครื่อง</td>
                    <td>IT Phone</td>
                    <td>โรงงงาน 2</td>
                    <td>2012-09-18</td>
                    <td>ปกติ</td>
                    <td>ฝ่ายผลิต 30</td>
                    <td class="actions">
                        <button class="btn-view" onclick="showDetail()">ดู</button>
                        <button class="btn-edit">แก้ไข</button>
                        <button class="btn-delete">ลบ</button>
                    </td>
                </tr>
                <tr>
                    <td>MC12-0010</td>
                    <td>อุปกรณ์หล่อเย็นสำหรับเครื่อง</td>
                    <td>Telephone</td>
                    <td>โรงงงาน 2</td>
                    <td>2012-09-18</td>
                    <td>ปกติ</td>
                    <td>ฝ่ายผลิต 30</td>
                    <td class="actions">
                        <button class="btn-view" onclick="showDetail()">ดู</button>
                        <button class="btn-edit">แก้ไข</button>
                        <button class="btn-delete">ลบ</button>
                    </td>
                </tr>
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
        <button class="btn-close-panel" onclick="hideDetail()"> ปิด</button>
        <h2>MC12-0007 - อุปกรณ์หล่อเย็นสำหรับเครื่อง</h2>
        <div class="detail-grid">
            <div class="detail-item">
                <label>ประเภท</label>
                <span>MAN</span>
            </div>
            <div class="detail-item">
                <label>สถานที่</label>
                <span>โรงงาน 2</span>
            </div>
            <div class="detail-item">
                <label>วันที่ติดตั้ง</label>
                <span>2012-09-18</span>
            </div>
            <div class="detail-item">
                <label>ผู้รับผิดชอบ</label>
                <span>ฝ่ายผลิต 30</span>
            </div>
            <div class="detail-item">
                <label>สถานะ</label>
                <span>ปกติ</span>
            </div>
            <div class="detail-item">
                <label>Serial Number</label>
                <span>SN-XXXXXX</span>
            </div>
            <div class="detail-item">
                <label>CPU</label>
                <span>Intel Core i5</span>
            </div>
            <div class="detail-item">
                <label>RAM</label>
                <span>8 GB</span>
            </div>
            <div class="detail-item">
                <label>ฮาร์ดดิสก์</label>
                <span>512 GB SSD</span>
            </div>
        </div>
    </div>
    <script>
        const searchInput = document.getElementById('searchInput');
        const table = document.getElementById('machineTable');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        searchInput.addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            for (let row of rows) {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            }
        });

        function showDetail() {
            document.getElementById('machineDetailPanel').classList.add('active');
            document.getElementById('overlay').style.display = 'block';
        }

        function hideDetail() {
            document.getElementById('machineDetailPanel').classList.remove('active');
            document.getElementById('overlay').style.display = 'none';
        }
    </script>
</body>

</html>
