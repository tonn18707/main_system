<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>จัดการรายการ PM</title>
    <style>
        /* Container สำหรับ checklist */
        .checkpm-container {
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
            margin-bottom: 20px;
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

        .btn-search-sub:hover {
            cursor: pointer;
            color: #333232;
            background-color: #06e1fe;
        }

        td.col-dt {
            line-height: 1.1;
        }

        td.col-dt small {
            color: #607d8b;
            font-size: 12px;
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

        .btn-check:hover {
            background-color: #00bcd4;
            color: #fff;
        }

        .closes {
            display: flex;
            justify-content: flex-end;
        }

        .item-card {
            background: #fafafa;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 12px;
            margin: 8px 0 14px;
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

        #submit-recheck{
            background-color: #00bcd4;
            color: white;
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        #submit-recheck:hover{
             background-color: #03d7f3;
        }

    </style>
</head>

<body>
    <div class="container checkpm-container">
        <div class="head-sec">
            <h1>📋ผลการ PM</h1>
            {{-- <button class="add-plan-pm-btn">+ เพิ่ม Checklist</button> --}}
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
                <label for="">ชื่อเครื่องจักร</label>
                <div class="check-search">
                    <input type="text" name="search-asset-name" placeholder="ชื่อรายการ">
                    <input type="hidden" name="search-check-id">
                </div>
            </div>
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
            <table class="checklist-table" id="check-table">
                <thead>
                    <tr>
                        <th>รหัสเครื่องจักร</th>
                        <th>เครื่องจักร</th>
                        <th>รหัสรายการ</th>
                        <th>รายการ</th>
                        <th>แผน PM</th>
                        <th>วันที่ PM จริง</th>
                        <th>วันล่าช้า</th>
                        <th>ความถี่ PM</th>
                        <th>สถานะ</th>
                        <th>ผู้รอบผิดชอบ</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result as $rows)
                        <tr>
                            <td>{{ $rows->asset_no }}</td>
                            <td>{{ $rows->asset_name }}</td>
                            <td>{{ $rows->checkid }}</td>
                            <td>{{ $rows->check_name }}</td>
                            <td class="col-dt">
                                @php $d = $rows->plan_date ? \Carbon\Carbon::parse($rows->plan_date) : null; @endphp
                                {{ $d?->format('d/m/Y') }}<br>
                                <small>{{ $d?->format('H:i') }}</small>
                            </td>

                            <td class="col-dt">
                                @php $d2 = $rows->pm_date ? \Carbon\Carbon::parse($rows->pm_date) : null; @endphp
                                {{ $d2?->format('d/m/Y') ?? '-' }}<br>
                                <small>{{ $d2?->format('H:i') ?? '' }}</small>
                            </td>
                            @if ($rows->late_date)
                                <td>{{ $rows->late_date }} วัน</td>
                            @else
                                <td>{{ $rows->late_date }}</td>
                            @endif

                            <td>{{ $rows->frequency }}</td>
                            <td>{{ $rows->plan_status_text }}</td>
                            {{-- <td>{{ $rows->plan_status }}</td> --}}
                            <td>{{ $rows->officer_name }}</td>
                            <td class="actions">
                                <button class="btn-check" type="button"
                                    onclick="showDetail('{{ $rows->asset_no }}','{{ $rows->plan_date }}','{{ $rows->checkid }}','{{ $rows->item_no }}')">
                                    รายละเอียด
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    {{-- <tr class="grp-start">
                        <td>mc-001</td>
                        <td>เครื่องบรรจุชอง</td>
                        <td>CHECK001</td>
                        <td>ระบบไฟฟ้าหลัก</td>
                        <td>029/08/2025</td>
                        <td>เติมจารบี food grade</td>
                        <td>30 วัน</td>
                        <td>8 วัน</td>
                        <td>อรรถพล หงษ์สนิท</td>
                        <td class="actions">
                            <button class="btn-detail">รายละเอียด</button>
                            <button class="btn-edit-item">แก้ไข</button>
                            <button class="btn-delete">ลบ</button>
                        </td>
                    </tr>
                    <tr class="grp-start">
                        <td>mc-001</td>
                        <td>เครื่องบรรจุชอง</td>
                        <td>CHECK001</td>
                        <td>ระบบไฟฟ้าหลัก</td>
                        <td>029/08/2025</td>
                        <td>เติมจารบี food grade</td>
                        <td>30 วัน</td>
                        <td>8 วัน</td>
                        <td>อรรถพล หงษ์สนิท</td>
                        <td class="actions">
                            <button class="btn-detail">รายละเอียด</button>
                            <button class="btn-edit-item">แก้ไข</button>
                            <button class="btn-delete">ลบ</button>
                        </td>
                    </tr> --}}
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


    <div id="machineDetailPanel">
        <div class="container-landing">
            <div class="closes">
                <button class="btn-close-panel" onclick="hideDetail()"> ปิด</button>
            </div>
            <h1>🔧 ผลการตรวจสอบ</h1>
            <form method="POST" action="{{ route('api.update-pm-recheck') }}" enctype="multipart/form-data">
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
                        <input type="date" name="plan_date" id="date-plane" readonly>
                    </div>
                    <div class="form-group">
                        <label for="date">วันที่ตรวจสอบจริง</label>
                        <input type="date" name="pm_date" id="date-today" readonly>
                    </div>
                </div>
                <div class="form-group">
                    {{-- <label>รายการตรวจสอบ (Check List)</label> --}}
                    <div class="checklist-container">
                    </div>
                </div>
                <div class="form-group">
                    <label>สถานะแผน</label>
                    <select name="plan_status" id="plan_status" readonly>
                        <option value="N">รอตรวจสอบ</option>
                        <option value="Y">เสร็จสิ้น</option>
                        <option value="P">เลื่อน</option>
                        <option value="C">ยกเลิก</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">สถานะโดยรวม</label>
                    <select id="status" name="result_check" readonly>
                        <option value="Y">✅ ผ่าน</option>
                        <option value="W">⚠ พบข้อควรระวัง</option>
                        <option value="N">❌ ไม่ผ่าน</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="remark">หมายเหตุเพิ่มเติม</label>
                    <textarea id="remark" name="remark" rows="4" placeholder="เช่น เสียงดังผิดปกติบริเวณมอเตอร์สายพาน..."
                        style="width: 100%;" readonly></textarea>
                </div>
                <h1>ผู้ทวนสอบ</h1>
                @php
                    $permission = Cookie::get('permission');
                    $login_empid = Cookie::get('login_empid');
                @endphp
                @if ($permission == 'ADMIN' || $login_empid == '68060170')
                    <div class="head-group" style="display: flex; gap:25px;">
                        <div class="form-group">
                            <label for="">ชื่อผู้ทวนสอบ</label>
                            <input type="text" id="recheck_by" name="recheck_by" rows="4"
                                style="width: 100%;">
                            {{-- <input type="text" id=""> --}}
                        </div>
                        <div class="form-group">
                            <label for="">วันที่ทวนสอบ</label>
                            <input type="text" id="recheck_date" name="recheck_date" rows="4"
                                style="width: 100%;">
                            {{-- <input type="text" id=""> --}}
                        </div>
                        <div class="form-group">
                            <label for="remark_recheck">หมายเหตุเพิ่มเติม</label>
                            <textarea id="remark_recheck" name="remark_recheck" rows="4" style="width: 100%;"></textarea>
                        </div>
                    </div>
                      <button type="submit" id="submit-recheck">บันทึกผลทวนสอบ</button>
                @else
                    <div class="head-group" style="display: flex; gap:25px;">
                        <div class="form-group">
                            <label for="">ชื่อผู้ทวนสอบ</label>
                            <input type="text" id="recheck_by" rows="4"
                                style="width: 100%;" readonly>
                            {{-- <input type="text" id=""> --}}
                        </div>
                        <div class="form-group">
                            <label for="">วันที่ทวนสอบ</label>
                            <input type="text" id="recheck_date" rows="4"
                                style="width: 100%;" readonly>
                            {{-- <input type="text" id=""> --}}
                        </div>
                        <div class="form-group">
                            <label for="remark_recheck">หมายเหตุเพิ่มเติม</label>
                            <textarea id="remark_recheck" rows="4" style="width: 100%;" readonly></textarea>
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script>
        // const searchInput = document.getElementById('searchInput');
        // const table = document.getElementById('checkTable');
        // const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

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



                    // console.log(late);

                    const val = (v) => v ?? '';

                    const pic1 = picUrls?.pic_1 || '';
                    const pic2 = picUrls?.pic_2 || '';
                    const pic3 = picUrls?.pic_3 || '';
                    const pic4 = picUrls?.pic_4 || '';


                    $('#machine_id').val(esc((h.asset_no ?? '')));
                    $('#machine_name').val(esc((h.asset_name ?? '')));
                    $('#date-plane').val(toDate(h.plan_date));
                    $('#date-today').val(toDate(h.pm_date));
                    $('#recheck_by').val(esc(h.recheck_by));
                    $('#recheck_date').val(toDate(h.recheck_date));
                    $('#remark_recheck').val(esc(h.remark_recheck));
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
                            <label>วันที่ล่าช้า</label>
                            <input type="text" name="late_date," value="${esc(h.late_date ?? '')}" readonly>
                            </div>
                            <div class="form-group">
                            <label>ความถี่ในการตรวจ(วัน)</label>
                            <input type="text" name="frequency," value="${esc(h.frequency ?? '')}" readonly>
                            </div>
                            <div class="form-group">
                            <label>เลื่อนวันที่ตรวจสอบ</label>
                            <input type="text" name="adjusted_days" value="${esc(h.adjusted_days ?? '')}" readonly>
                            </div>
                            <div class="form-group">
                            <label>เหตุผลในการเลื่อน</label>
                            <textarea type="text" name="adjust_reason" value="${esc(h.adjust_reason ?? '')}" readonly>
                                </textarea>
                            </div>
                            <div class="form-group">
                            <label>ชื่อช่าง/ผู้ตรวจ</label>
                            <input type="text" name="officer_name" value="${esc(h.officer_name ?? '')}" readonly>
                            <input type="hidden" name="officer_id" value="${esc(h.officer_id ?? '')}">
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

                    // const late = data.late_date;
                    // if(late != 0){
                    //     document.getElementById()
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
    </script>
</body>

</html>
