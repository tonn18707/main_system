<!-- Page: จัดการผู้ใช้งาน - PM System -->
<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ผู้ใช้งาน - PM System</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Sarabun', sans-serif;
    }

    body {
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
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
      background-color: white;
      border-radius: 8px;
      overflow: hidden;
    }

    th,
    td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #e0f7fa;
      color: #007c91;
    }

    tr:hover {
      background-color: #f9f9f9;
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

    .btn-edit {
      background-color: #2196f3;
      color: white;
    }

    .btn-disable {
      background-color: #f44336;
      color: white;
    }

    .btn-enable {
      background-color: #4caf50;
      color: white;
    }

    .status-active {
      color: green;
      font-weight: bold;
    }

    .status-inactive {
      color: gray;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>👥 ผู้ใช้งานระบบ</h1>
    <div class="search-bar">
      <input type="text" placeholder="🔍 ค้นหาชื่อผู้ใช้งาน...">
    </div>
    <table>
      <thead>
        <tr>
          <th>ชื่อผู้ใช้งาน</th>
          <th>ตำแหน่ง</th>
          <th>สิทธิ์การใช้งาน</th>
          <th>สถานะ</th>
          <th>การจัดการ</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>นายสมชาย</td>
          <td>ช่างซ่อมบำรุง</td>
          <td>ผู้ใช้ทั่วไป</td>
          <td class="status-active">เปิดใช้งาน</td>
          <td class="actions">
            <button class="btn-edit">แก้ไข</button>
            <button class="btn-disable">ปิดการใช้งาน</button>
          </td>
        </tr>
        <tr>
          <td>นางสาวศิริพร</td>
          <td>หัวหน้าช่าง</td>
          <td>ผู้ดูแลระบบ</td>
          <td class="status-inactive">ปิดใช้งาน</td>
          <td class="actions">
            <button class="btn-edit">แก้ไข</button>
            <button class="btn-enable">เปิดใช้งาน</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</body>

</html>
