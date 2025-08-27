<!-- Page: ตรวจสอบเครื่องจักร - PM System -->
<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>บันทึกผลการตรวจสอบเครื่องจักร - PM System</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Sarabun', sans-serif;
    }

    body {
      background-color: #f4f6f8;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .container-landing {
      max-width: 900px;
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

    button {
      background-color: #00bcd4;
      color: white;
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
    }
  </style>
</head>

<body>
  <div class="container-landing">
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
        <input type="file" id="before_img" accept="image/*" onchange="previewImage(event, 'preview_before')">
        <div class="image-preview" id="preview_before"></div>
      </div>

      <div class="form-group">
        <label for="after_img">แนบรูป (หลังตรวจสอบ / แก้ไข)</label>
        <input type="file" id="after_img" accept="image/*" onchange="previewImage(event, 'preview_after')">
        <div class="image-preview" id="preview_after"></div>
      </div>

      <button type="submit">✅ บันทึกผลการตรวจสอบ</button>
    </form>
  </div>

  <script>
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
  </script>
</body>

</html>
