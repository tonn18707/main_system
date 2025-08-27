<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Request Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(145deg, #e3f2fd, #ffffff);
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 40px;
            max-width: auto;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #0d47a1;
            font-weight: 600;
            margin-bottom: 30px;
        }

        h2 {
            text-align: center;
            color: #0d47a1;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .summary-box {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 30px;
        }

        .summary-item {
            flex: 1 1 150px;
            padding: 16px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            font-weight: bold;
            text-align: center;
            position: relative;
            overflow: hidden;
            color: #333;
            transition: color 0.3s ease;
        }

        /* เส้นสีด้านบน */
        .summary-item.new {
            border-top: 4px solid #42a5f5;
        }

        .summary-item.analyzing {
            border-top: 4px solid #f39c12;
        }

        .summary-item.purchasing {
            border-top: 4px solid #9b59b6;
        }

        .summary-item.working {
            border-top: 4px solid #fdd835;
        }

        .summary-item.done {
            border-top: 4px solid #66bb6a;
        }

        .summary-item.cancel {
            border-top: 4px solid #ef5350;
        }

        /* hover background */
        .summary-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 0%;
            z-index: 0;
            transition: height 0.3s ease;
        }

        .summary-item:hover::before,
        .summary-item.active::before {
            height: 100%;
        }

        .summary-item:hover,
        .summary-item.active {
            color: white;
        }

        /* สีพื้นหลังแต่ละปุ่มตอน hover หรือ active */
        .summary-item.new::before {
            background-color: #42a5f5;
        }

        .summary-item.analyzing::before {
            background-color: #f39c12;
        }

        .summary-item.purchasing::before {
            background-color: #9b59b6;
        }

        .summary-item.working::before {
            background-color: #fdd835;
        }

        .summary-item.done::before {
            background-color: #66bb6a;
        }

        .summary-item.cancel::before {
            background-color: #ef5350;
        }

        /* ให้ label อยู่ด้านหน้าเสมอ */
        .summary-item label {
            position: relative;
            z-index: 1;
        }


        /* ข้อความอยู่หน้าสีพื้น */
        #text-sum {
            position: relative;
            z-index: 20;
        }


        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 15px;
            /* margin-bottom: 25px; */
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .filter-bar input,
        .filter-bar select,
        .filter-bar button {
            padding: 8px 12px;
            font-size: 14px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .filter-bar button {
            background: #0d47a1;
            color: white;
            border: none;
            transition: 0.3s;
        }

        .filter-bar button:hover {
            background: #1565c0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 16px;
            font-size: 14px;
            text-align: left;
        }

        tbody tr {
            border-bottom: 1px solid #ddd;
            /* cursor: pointer; */
        }

        th {
            background: #0d47a1;
            color: white;
        }

        tr:nth-child(even) {
            background: #f5faff;
        }

        tr.status-working {
            background-color: #fffde7;
        }

        tr.status-finished {
            background-color: #e8f5e9;
        }

        tr.status-cancelled {
            background-color: #ffebee;
        }

        .buttons {
            margin-top: 15px;
            margin-bottom: 15px;
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .buttons button {
            padding: 10px 16px;
            font-weight: bold;
            background: #1976d2;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .buttons button:hover {
            background: #0d47a1;
        }

        .btn-edit {
            background-color: #fbc02d;
            color: #000;
            font-weight: bold;
            padding: 6px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: background 0.2s ease;
        }

        .btn-edit:hover {
            background-color: #f9a825;
        }

        .wide-column-date {
            width: 120px;
            min-width: 100px;
        }

        .wide-column-name {
            width: 220px;
            min-width: 200px;
        }

        .wide-column-status {
            width: 120px;
            min-width: 100px;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 6px solid #ccc;
            border-top: 6px solid #00d4ff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 10px;
        }

        .pageLoader {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .logout-btn {
            background-color: #d32f2f;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-family: 'Prompt', sans-serif;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #b71c1c;
        }

        .btn-print {
            background-color: #28a745;
            color: #000;
            font-weight: bold;
            padding: 6px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 22px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: background 0.2s ease;
        }

        .btn-print:hover {
            background-color: #0eb736;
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
    <div class="container">
        <div class="topbar">
            <span>👤 {{ Cookie::get('login_empname') }}</span>
            <form method="POST" action="{{ route('logout_it_service.logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">ออกจากระบบ</button>
            </form>
        </div>
        <h1>รายการแจ้งงานฝ่ายไอที</h1>
        @if ($jobStatus == 'PROJECT')
            <h2>งานโปรเจค IT</h2>
        @elseif ($jobStatus == 'GENERAL')
            <h2>งานแจ้งซ่อมทั่วไป</h2>
        @endif

        <div class="summary-box">
            <div class="summary-item new"><label id="sum-new">ใหม่ </label></div>
            <div class="summary-item analyzing"><label id="sum-analyzing">กำลังวิเคราะห์ </label></div>
            <div class="summary-item purchasing"><label id="sum-purchasing">กำลังซื้อ </label></div>
            <div class="summary-item working"><label id="sum-working">กำลังทำ </label></div>
            <div class="summary-item done"><label id="sum-done">เสร็จแล้ว </label></div>
            <div class="summary-item cancel"><label id="sum-cancel">ยกเลิก </label></div>
        </div>
        {{-- @php dd($jobStatus); @endphp --}}

        <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
        <div class="filter-bar">
            <div class="form-group">
                <label>วันที่ใบสั่งงาน เริ่ม</label>
                <input type="date" id="start_date" name="start_date">
            </div>
            <div class="form-group">
                <label>ถึง</label>
                <input type="date" id="end_date" name="end_date">
            </div>
            <div class="form-group">
                <label>คำค้นหา</label>
                <input type="text" id="keyword" placeholder="ค้นหาคำ...">
            </div>
            <div class="form-group">
                <label>สถานะ</label>
                <select id="status">
                    <option selected>ทั้งหมด</option>
                    <option value="Y">เสร็จแล้ว</option>
                    <option value="A">กำลังวิเคราะห์</option>
                    <option value="S">กำลังซื้อ</option>
                    <option value="P">กำลังทำ</option>
                    <option value="N">ใหม่</option>
                    <option value="C">ยกเลิก</option>
                </select>
            </div>
            <div class="form-group">
                <label>ผู้รับเรื่อง</label>
                <select id="assignee">
                    <option selected>ทั้งหมด</option>
                    <option>นางสาวอรทัย ปรีศรี</option>
                    <option>นายนันทโชติ เกิดความเย็น</option>
                    <option>นายสิทธิชัย ภูมิสิทธิ์</option>
                    <option>ว่าที่ร้อยตรีหญิงนพรัตน์ พงษ์ชัยภูมิ</option>
                    <option>น.ส.อรทัย ปรีศรี</option>
                    <option>นายพีรภพ คนตรง</option>
                    <option>นายณัฐวุฒิ พุ่มประดับ</option>
                    <option>นายวสันต์ จารุจิตร</option>
                    <option>นิวดอน</option>
                    <option>ว่าที่ ร.ต.หญิงนพรัตน์ พงษ์ชัยภูมิ</option>
                    <option>นายอรรถพล สิริพัชรวงศ์</option>
                    <option>โปรโตคอล</option>
                    <option>นายอรรถพล หงษ์สนิท</option>
                    <option>M2M</option>
                    <option>นักศึกษาฝึกงาน</option>
                </select>
            </div>
            {{-- <div class="form-group">
                <label>ประเภท</label>
                <select id="type">
                    <option selected>ALL</option>
                    <option>SOFTWARE</option>
                    <option>HARDWARE</option>
                </select>
            </div> --}}
            <div class="form-group">
                <label>&nbsp;</label>
                <button id="btn-search" class="btn-save">ค้นหา</button>
            </div>
        </div>

        <div class="buttons">
            <button type="button" id="summary_order"
                data-url="{{ route('order-summary.index') }}">สรุปใบสั่งงาน</button>
            {{-- <button>พิมพ์ใบสั่งงาน</button> --}}
            {{-- <form method="POST" action="{{ route('report_graph.view') }}" target="_blank" style="display:inline;">
                @csrf
                <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                <button type="submit">Graph สรุปใบสั่งงาน</button>
            </form> --}}
            {{-- <button>Graph สรุปใบสั่งงาน</button> --}}
            {{-- <button>Export Report</button> --}}
            <button type="button" id="insert-job" data-url="{{ route('insert_jobs.view') }}">เพิ่มใบสั่งงาน</button>
            <form method="POST" action="{{ route('itservice_main_menu') }}" style="display:inline;">
                @csrf
                <button type="submit">กลับหน้าเมนู</button>
            </form>
        </div>
        <table>
            <thead>
                <tr>
                    <th>เลขที่แจ้งซ่อม</th>
                    <th>วันที่แจ้ง</th>
                    <th>ประเภท</th>
                    <th>ชื่อผู้แจ้ง</th>
                    <th>ปัญหา/รายละเอียด</th>
                    <th>
                        วันที่เริ่ม <br>
                        วันที่แล้วเสร็จ
                    </th>
                    <th>วิธีดำเนินการ</th>
                    <th>ผู้ดำเนินการ</th>
                    <th>วันที่แล้วเสร็จ</th>
                    <th>สถานะ</th>
                    <th>แก้ไข</th>
                    <th>พิมพ์ใบสั่งงาน</th>
                </tr>
            </thead>
            <tbody id="requestTableBody">
                <tr class="status-working">
                    <td colspan="10" style="text-align: center;">
                        <div id="loader-search" class="pageLoader" style="display: none;">
                            <div class="spinner"></div>
                            <p>กำลังโหลดข้อมูล...</p>
                        </div>
                    </td>
                    {{-- <td>IT25000527</td>
                    <td>19/06/2025 15:02:57</td>
                    <td>SOFTWARE<br>GENERAL</td>
                    <td>ทีมบัญชี</td>
                    <td>ปรับแก้เงื่อนไขการ Order จากระบบ NFS</td>
                    <td>รอตรวจสอบแก้ไข</td>
                    <td>นางสาวอรทัย ปรีดี</td>
                    <td>-</td>
                    <td>01: ต้องการเพิ่มเติม</td>
                    <td>กำลังทำ</td> --}}
                </tr>
            </tbody>
        </table>
    </div>
    <script>
        const statusSelect = document.querySelector('#status'); // ระบุ id ไปเลย ชัดเจน
        const summaryItems = document.querySelectorAll('.summary-box div');

        // ✅ map ค่า value -> คำไทยที่อยู่ในกล่องสรุป
        const statusMap = {
            N: "ใหม่",
            A: "กำลังวิเคราะห์",
            S: "กำลังซื้อ",
            P: "กำลังทำ",
            Y: "เสร็จแล้ว",
            C: "ยกเลิก",
        };

        function updateActiveSummaryBox(selectedValue) {
            const statusText = statusMap[selectedValue] || 'ทั้งหมด';

            summaryItems.forEach(item => {
                const text = item.textContent.trim();
                if (text.includes(statusText) || selectedValue === 'ทั้งหมด') {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        }

        statusSelect.addEventListener('change', function() {
            updateActiveSummaryBox(this.value);
        });

        // เรียกตอนโหลด
        updateActiveSummaryBox(statusSelect.value);

        function splitTextEveryNChars(text, n = 20) {
            const regex = new RegExp(`.{1,${n}}`, 'g');
            return text.match(regex).join('<br>');
        }


        function splitTextEveryNChars(text, n) {
            return text.match(new RegExp('.{1,' + n + '}', 'g')).join('<br>');
        }

        function loadAllData() {
            const tbody = document.getElementById('requestTableBody');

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
            tbody.innerHTML = '';
            // clear เดิมก่อน
            const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;
            const url = `/all-it-requests?job_status=${encodeURIComponent(jobStatus)}`;
            tbody.appendChild(loaderRow);
            fetch(url) // ต้องมี backend route นี้
                .then(response => response.json())
                .then(data => {
                    const results = data.results;
                    const tbody = document.getElementById('requestTableBody');
                    tbody.innerHTML = ''; // ล้างข้อมูลเก่า
                    const statusCount = {
                        N: 0,
                        A: 0,
                        S: 0,
                        P: 0,
                        Y: 0,
                        C: 0,
                    };

                    document.getElementById('start_date').value = data.start_date;
                    document.getElementById('end_date').value = data.end_date;

                    results.forEach(item => {
                        const status = item.STATUS;
                        if (statusCount.hasOwnProperty(status)) {
                            statusCount[status]++;
                        }
                    });

                    // อัปเดตกล่อง summary
                    document.getElementById("sum-new").textContent = `ใหม่ (${statusCount.N})`;
                    document.getElementById("sum-analyzing").textContent = `กำลังวิเคราะห์ (${statusCount.A})`;
                    document.getElementById("sum-purchasing").textContent = `กำลังซื้อ (${statusCount.S})`;
                    document.getElementById("sum-working").textContent = `กำลังทำ (${statusCount.P})`;
                    document.getElementById("sum-done").textContent = `เสร็จแล้ว (${statusCount.Y})`;
                    document.getElementById("sum-cancel").textContent = `ยกเลิก (${statusCount.C})`;

                    results.forEach(item => {
                        const statusLabel = {
                            Y: "เสร็จแล้ว",
                            A: "กำลังวิเคราะห์",
                            S: "กำลังซื้อ",
                            P: "กำลังทำ",
                            N: "ใหม่",
                            C: "ยกเลิก",
                        } [item.STATUS] || 'ไม่ทราบ';

                        const rowClass = {
                            'Y': 'status-finished',
                            'P': 'status-working',
                            'C': 'status-cancelled'
                        } [item.STATUS] || '';

                        // คำนวณเวลา
                        const estimateTime = parseInt(item.ESTIMATE_TIME) || 0;
                        // const totalcount = parseInt(item.RECORD_COUNT ) || 0;
                        const totaltimes = parseInt(item.TOTAL_TIME) || 0;
                        // const totaltimes = 0;
                        const remaining = estimateTime - totaltimes;
                        const loss = 0;

                        const row = document.createElement('tr');
                        row.className = rowClass;

                        row.innerHTML = `
                    <td>${item.REQUEST_ID}</td>
                    <td class="wide-column-date">${item.REQUEST_DATE ? item.REQUEST_DATE.split(' ')[0] : '-'}</td>
                    <td>${item.REQUEST_TYPE}</td>
                    <td>${item.REQUEST_EMPNAME}</td>
                    <td>${item.REQUEST_SYMPTOM}</td>
                    <td class="wide-column-date">
                    ${item.REQUEST_DATE ? item.REQUEST_DATE.split(' ')[0] : '-'}<br><br>
                    ${item.FINISH_DATE ? item.FINISH_DATE.split(' ')[0] : '-'}
                    </td>
                    <td>${splitTextEveryNChars(item.OFFICER_METHOD || '-', 20)}</td>
                    <td class="wide-column-name">${item.OFFICER_EMPNAME || '-'}</td>
                    <td class="wide-column-date">${item.FINISH_DATE ? item.FINISH_DATE.split(' ')[0] : '-'}</td>
                    <td class="wide-column-status">${statusLabel}</td>
                    <td><button class="btn-edit" id="edit-btn">แก้ไข</button></td>
                    <td><button class="btn-print" id="edit-print">🖨️</button></td>
                `;

                        tbody.appendChild(row);
                    });
                })
                .catch(error => {
                    console.error('เกิดข้อผิดพลาดตอนโหลดข้อมูลทั้งหมด:', error);
                });
        }

        function filterTableAndSummary() {
            const filterBtn = document.getElementById('btn-search');
            if (!filterBtn) return;

            filterBtn.addEventListener('click', function() {

                const startDate = document.getElementById('start_date').value;
                const endDate = document.getElementById('end_date').value;
                const keyword = document.getElementById('keyword').value;
                const status = document.getElementById('status').value;
                const assignee = document.getElementById('assignee').value;
                // const type = document.getElementById('type').value;

                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;
                const payload = {
                    start_date: startDate,
                    end_date: endDate,
                    keyword: keyword,
                    status: status,
                    assignee: assignee,
                    job_status: jobStatus,
                    // type: type
                };
                const tbody = document.getElementById('requestTableBody');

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
                fetch('/filter-request', {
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
                        const results = data.results;
                        document.addEventListener('DOMContentLoaded', function() {
                            let loader = document.getElementById('loader-search');
                            loader.style.display = 'flex';
                        });
                        const tbody = document.getElementById('requestTableBody');
                        tbody.innerHTML = ''; // ล้างข้อมูลเก่าก่อน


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
                        const statusCount = {
                            N: 0,
                            A: 0,
                            S: 0,
                            P: 0,
                            Y: 0,
                            C: 0,
                        };

                        // นับจากข้อมูลทั้งหมด
                        results.forEach(item => {
                            const status = item.STATUS;
                            if (statusCount.hasOwnProperty(status)) {
                                statusCount[status]++;
                            }
                        });

                        // อัปเดตกล่อง summary
                        document.getElementById("sum-new").textContent = `ใหม่ (${statusCount.N})`;
                        document.getElementById("sum-analyzing").textContent =
                            `กำลังวิเคราะห์ (${statusCount.A})`;
                        document.getElementById("sum-purchasing").textContent = `กำลังซื้อ (${statusCount.S})`;
                        document.getElementById("sum-working").textContent = `กำลังทำ (${statusCount.P})`;
                        document.getElementById("sum-done").textContent = `เสร็จแล้ว (${statusCount.Y})`;
                        document.getElementById("sum-cancel").textContent = `ยกเลิก (${statusCount.C})`;


                        results.forEach(item => {
                            // console.log(`🔍 REQUEST_ID: ${item.REQUEST_ID}, TOTAL_TIME: ${item.TOTAL_TIME}, RECORD_COUNT: ${item.RECORD_COUNT}`);
                            // const row = document.createElement('tr');
                            const statusLabel = {
                                Y: "เสร็จแล้ว",
                                A: "กำลังวิเคราะห์",
                                S: "กำลังซื้อ",
                                P: "กำลังทำ",
                                N: "ใหม่",
                                C: "ยกเลิก"
                            } [item.STATUS] || 'ไม่ทราบ';

                            // ✅ แปลง class ตามสถานะ
                            const rowClass = {
                                'Y': 'status-finished',
                                'P': 'status-working',
                                'C': 'status-cancelled'
                            } [item.STATUS] || '';
                            // คำนวณเวลา
                            const estimateTime = parseInt(item.ESTIMATE_TIME) || 0;
                            // const totalcount = parseInt(item.RECORD_COUNT ) || 0;
                            const totaltimes = parseInt(item.TOTAL_TIME) || 0;
                            // const totaltimes = 0;
                            const remaining = estimateTime - totaltimes;
                            const loss = 0;

                            //  console.log('click='+ totalcount,totalhours);


                            // ✅ เอาเฉพาะข้อความหน้าวงเล็บของ STATUS_S เช่น "เสร็จแล้ว (542)" → "เสร็จแล้ว"
                            const status_s_clean = item.STATUS_S?.split('(')[0].trim() || '-';

                            // ✅ สร้างแถวใหม่
                            const row = document.createElement('tr');
                            row.className = rowClass;

                            row.innerHTML = `
                            <td>${item.REQUEST_ID}</td>
                            <td class="wide-column-date">${item.REQUEST_DATE ? item.REQUEST_DATE.split(' ')[0] : '-'}</td>
                            <td>${item.REQUEST_TYPE}</td>
                            <td>${item.REQUEST_EMPNAME}</td>
                            <td>${item.REQUEST_SYMPTOM}</td>
                            <td class="wide-column-date">
                            ${item.REQUEST_DATE ? item.REQUEST_DATE.split(' ')[0] : '-'}<br><br>
                            ${item.FINISH_DATE ? item.FINISH_DATE.split(' ')[0] : '-'}
                            </td>
                            <td>${splitTextEveryNChars(item.OFFICER_METHOD || '-', 20)}</td>
                            <td class="wide-column-name">${item.OFFICER_EMPNAME || '-'}</td>
                            <td class="wide-column-date">${item.FINISH_DATE ? item.FINISH_DATE.split(' ')[0] : '-'}</td>
                            <td class="wide-column-status">${statusLabel}</td>
                            <td><button class="btn-edit" id="edit-btn">แก้ไข</button></td>
                            <td><button class="btn-print" id="edit-print">🖨️</button></td>
                            `;

                            tbody.appendChild(row);
                        });
                    })
                    .catch(error => {
                        console.error('เกิดข้อผิดพลาด:', error);
                    });
            });
        }
        filterTableAndSummary();

        document.addEventListener('DOMContentLoaded', function() {
            loadAllData();
        });

        let tabUpdate = null;
        let tabInsert = null;
        let tabSummary = null;
        //  ใช้ Event Delegation
        document.addEventListener('click', function(e) {
            // console.log('click2');
            if (e.target && e.target.id === 'edit-btn') {
                const row = event.target.closest('tr');
                if (!row) return;

                const requestId = row.cells[0]?.textContent.trim();
                const officer_empname = row.cells[7]?.textContent.trim();
                const job_status = document.querySelector('input[name="JOB_STATUS"]').value;

                if (requestId && officer_empname) {
                    // const url =
                    //     `/itservice/edit?request_id=${encodeURIComponent(requestId)}request_empname=${encodeURIComponent(officer_empname)}`;
                    const url =
                        `/itservice/edit?request_id=${encodeURIComponent(requestId)}&officer_empname=${encodeURIComponent(officer_empname)}&job_status=${encodeURIComponent(job_status)}`;
                    // window.open(url, '_blank');
                    tabUpdate = window.open(url, '_blank');
                }
            }

        });

        document.getElementById('insert-job').addEventListener('click', function() {
            const job_status = document.querySelector('input[name="JOB_STATUS"]').value;
            const baseUrl = this.dataset.url;
            const url = `${baseUrl}?job_status=${encodeURIComponent(job_status)}`;
            tabInsert = window.open(url, '_blank');
        });

        document.addEventListener('click', function(e) {
            // console.log('click2');
            if (e.target && e.target.id === 'edit-print') {
                const row = event.target.closest('tr');
                if (!row) return;

                const requestId = row.cells[0]?.textContent.trim();
                const officer_empname = row.cells[3]?.textContent.trim();
                const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;

                if (requestId && officer_empname) {
                    // const url =
                    //     `/itservice/edit?request_id=${encodeURIComponent(requestId)}request_empname=${encodeURIComponent(officer_empname)}`;
                    const url =
                        `/itservice/print?request_id=${encodeURIComponent(requestId)}&officer_empname=${encodeURIComponent(officer_empname)}&jobStatus=${encodeURIComponent(jobStatus)}`;
                    // window.open(url, '_blank');
                    tabUpdate = window.open(url, '_blank');
                }
            }

        });


        document.addEventListener('click', function(e) {
            // console.log('click2');
            if (e.target && e.target.id === 'summary_order') {
                // const row = event.target.closest('tr');
                // if (!row) return;

                // const requestId = row.cells[0]?.textContent.trim();
                // const officer_empname = row.cells[3]?.textContent.trim();
                const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;
                const start_date = document.querySelector('input[name="start_date"]').value;
                // if (requestId && officer_empname) {
                // const url =
                //     `/itservice/edit?request_id=${encodeURIComponent(requestId)}request_empname=${encodeURIComponent(officer_empname)}`;
                const url =
                    `/itservice/print-sum?jobStatus=${encodeURIComponent(jobStatus)}&start_date=${encodeURIComponent(start_date)}`;
                // window.open(url, '_blank');
                tabUpdate = window.open(url, '_blank');
                // }
            }

        });

        window.addEventListener('message', function(event) {
            const data = event.data;
            if (!data || !data.type) return;

            if (data.type === 'insert_success') {
                alert(data.message);
                if (tabInsert && !tabInsert.closed) {
                    tabInsert.close();
                }
                window.location.href = `/itservice?job_status=${encodeURIComponent(data.jobStatus)}`;
            }

            if (data.type === 'update_success') {
                alert(data.message);
                if (tabUpdate && !tabUpdate.closed) {
                    tabUpdate.close();
                }
                window.location.href = `/itservice?job_status=${encodeURIComponent(data.jobStatus)}`;
            }

            if (data.type === 'insert_success') {
                alert(data.message);
                if (tabSummary && !tabSummary.closed) {
                    tabSummary.close();
                }
                window.location.href = `/itservice?job_status=${encodeURIComponent(data.jobStatus)}`;
            }
        });

        document.addEventListener('click', function(e) {
            if (e.target && e.target.id === 'edit-print') {
                const row = event.target.closest('tr');
                if (!row) return;
                const job_status = document.querySelector('input[name="JOB_STATUS"]').value;
                const baseUrl = this.dataset.url;
                const url = `${baseUrl}?job_status=${encodeURIComponent(job_status)}`;
                window.location.href = url;
            }

        });
    </script>


</body>

</html>
