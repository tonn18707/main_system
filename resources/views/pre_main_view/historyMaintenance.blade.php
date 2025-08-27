<!-- Page: ประวัติการตรวจสอบเครื่องจักร - PM System -->
<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ประวัติการตรวจสอบเครื่องจักร - PM System</title>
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
      margin: 40px 20px;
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
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }

    .search-bar input[type="text"],
    .search-bar input[type="date"] {
      padding: 10px 16px;
      border-radius: 8px;
      border: 1px solid #ccc;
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

    th, td {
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

    .btn-view {
      background-color: #4caf50;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      font-size: 13px;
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

    #detailPanel {
      position: fixed;
      top: -250%;
      left: 50%;
      transform: translateX(-50%);
      width: 90%;
      max-width: 900px;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.2);
      transition: top 0.4s ease;
      z-index: 20;
      overflow-y: auto;
      height: 90vh;
    }

    #detailPanel.active {
      top: 30px;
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

    .detail-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .detail-item {
      margin-bottom: 16px;
    }

    .detail-item label {
      font-weight: bold;
      color: #555;
      display: block;
    }

    .detail-item span {
      color: #222;
      margin-top: 4px;
      display: block;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>📜 ประวัติการตรวจสอบเครื่องจักร</h1>

    <div class="search-bar">
      <input type="text" placeholder="🔍 ค้นหาด้วยรหัสเครื่อง / ผู้ตรวจ...">
      <input type="date">
      <input type="date">
    </div>

    <table>
      <thead>
        <tr>
          <th>รหัสเครื่อง</th>
          <th>ชื่อเครื่องจักร</th>
          <th>วันที่ตรวจ</th>
          <th>ผู้ตรวจ</th>
          <th>สถานะ</th>
          <th>หมายเหตุ</th>
          <th>รายละเอียด</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>WMS-301</td>
          <td>เครื่องชั่งน้ำหนักสายพาน</td>
          <td>2025-07-31</td>
          <td>ช่างประจำสายพาน A</td>
          <td>⚠ พบข้อควรระวัง</td>
          <td>เข็มชี้ไม่คงที่</td>
          <td><button class="btn-view" onclick="showDetail()">ดู</button></td>
        </tr>
        <tr>
          <td>CT-210</td>
          <td>เครื่องซีลสุญญากาศ</td>
          <td>2025-07-30</td>
          <td>ช่างซ่อมบำรุง B</td>
          <td>✅ ผ่าน</td>
          <td>-</td>
          <td><button class="btn-view" onclick="showDetail()">ดู</button></td>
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

  <div id="detailPanel">
    <button class="btn-close-panel" onclick="hideDetail()">ปิด</button>
    <h1>🔍 รายละเอียดการตรวจสอบ</h1>
    <div class="detail-grid">
      <div class="detail-item">
        <label>รหัสเครื่อง</label>
        <span>WMS-301</span>
      </div>
      <div class="detail-item">
        <label>ชื่อเครื่องจักร</label>
        <span>เครื่องชั่งน้ำหนักสายพาน</span>
      </div>
      <div class="detail-item">
        <label>วันที่ตรวจ</label>
        <span>2025-07-31</span>
      </div>
      <div class="detail-item">
        <label>ผู้ตรวจ</label>
        <span>ช่างประจำสายพาน A</span>
      </div>
      <div class="detail-item">
        <label>สถานะ</label>
        <span>⚠ พบข้อควรระวัง</span>
      </div>
      <div class="detail-item">
        <label>หมายเหตุ</label>
        <span>เข็มชี้ไม่คงที่</span>
      </div>
    </div>
  </div>

  <script>
    function showDetail() {
      document.getElementById('detailPanel').classList.add('active');
      document.getElementById('overlay').style.display = 'block';
    }

    function hideDetail() {
      document.getElementById('detailPanel').classList.remove('active');
      document.getElementById('overlay').style.display = 'none';
    }
  </script>
</body>

</html>
