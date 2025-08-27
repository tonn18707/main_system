<!-- Page: รายงาน - PM System -->
<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>รายงานการบำรุงรักษา - PM System</title>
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
      max-width: 1200px;
      margin: 40px auto;
      background: white;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      color: #00bcd4;
      margin-bottom: 24px;
      text-align: center;
    }

    .filters {
      display: flex;
      gap: 16px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .filters select,
    .filters input[type="date"] {
      padding: 10px 14px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }

    .report-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .report-table th,
    .report-table td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }

    .report-table th {
      background-color: #e0f7fa;
      color: #007c91;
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

    .btn-export {
      margin-top: 20px;
      background-color: #4cafaf;
      color: white;
      padding: 10px 16px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>📊 รายงานผลการตรวจสอบเครื่องจักร</h1>
    <div class="filters">
      <select>
        <option value="">เลือกสถานะ</option>
        <option value="pass">✅ ผ่าน</option>
        <option value="warning">⚠ พบข้อควรระวัง</option>
        <option value="fail">❌ ไม่ผ่าน</option>
      </select>
      <input type="date">
      <input type="date">
      <input type="text" placeholder="🔍 ค้นหาชื่อเครื่องจักร...">
    </div>

    <table class="report-table">
      <thead>
        <tr>
          <th>วันที่ตรวจ</th>
          <th>รหัสเครื่อง</th>
          <th>ชื่อเครื่องจักร</th>
          <th>ผู้ตรวจสอบ</th>
          <th>สถานะ</th>
          <th>หมายเหตุ</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>2025-07-30</td>
          <td>WMS-301</td>
          <td>เครื่องชั่งน้ำหนัก</td>
          <td>นายสมชาย</td>
          <td class="status-warning">⚠ พบข้อควรระวัง</td>
          <td>สายพานสึก</td>
        </tr>
        <tr>
          <td>2025-07-29</td>
          <td>PRN-880</td>
          <td>เครื่องพิมพ์บาร์โค้ด</td>
          <td>นายสมบัติ</td>
          <td class="status-fail">❌ ไม่ผ่าน</td>
          <td>หัวพิมพ์เสีย</td>
        </tr>
        <tr>
          <td>2025-07-28</td>
          <td>CT-210</td>
          <td>เครื่องซีลสุญญากาศ</td>
          <td>นางสาวพร</td>
          <td class="status-pass">✅ ผ่าน</td>
          <td>-</td>
        </tr>
      </tbody>
    </table>

    <button class="btn-export">📥 ดาวน์โหลด Excel</button>
  </div>
</body>

</html>
