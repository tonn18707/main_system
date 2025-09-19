<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>รายการแจ้งซ่อมทั่วไป</title>
    <style>
        body {
            font-family: "Prompt", sans-serif;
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

        .wide-column-date {
            width: 120px;
            min-width: 100px;
        }

        .wide-column-name {
            width: 150px;
            /* min-width: 100px; */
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
            justify-content: space-between;
            /* แยกซ้าย-ขวา */
            align-items: center;
            margin-bottom: 20px;
        }

        .topbar-first,
        .topbar-second {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-second-x {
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
            font-family: "Prompt", sans-serif;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #b71c1c;
        }

        .alert-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff4e5;
            border-left: 5px solid #ff6f00;
            padding: 12px 20px;
            border-radius: 8px;
            font-family: 'Segoe UI', sans-serif;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            animation: slide-in 0.5s ease-out;
            position: relative;
        }

        @keyframes slide-in {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .alert-box {
            position: relative;
            overflow: hidden;
        }

        .alert-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.5), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% {
                left: -75%;
            }

            100% {
                left: 125%;
            }
        }

        @keyframes bounce-icon {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        .user-icon {
            display: inline-block;
            animation: bounce-icon 1.2s ease-in-out infinite;
        }

        @keyframes pulse-loop {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.03);
            }
        }

        .alert-box {
            animation: pulse-loop 2s ease-in-out infinite;
        }




        .alert-message {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 15px;
            color: #333;
            flex: 1;
        }

        .user-icon {
            font-size: 18px;
            margin-right: 5px;
        }

        .user-name {
            font-weight: bold;
            color: #000;
        }

        .alert-text a {
            color: #d35400;
            font-weight: bold;
            text-decoration: underline;
            transition: color 0.2s ease;
        }

        .alert-text a:hover {
            color: #e74c3c;
        }

        .logout-btn {
            background-color: #ff4d4f;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s ease;
            margin-left: 10px;
        }

        .logout-btn:hover {
            background-color: #d9363e;
        }

        .close-btn {
            background: transparent;
            border: none;
            font-size: 18px;
            font-weight: bold;
            color: #888;
            cursor: pointer;
            margin-left: 10px;
            padding: 0;
            position: absolute;
            top: 8px;
            right: 10px;
            transition: color 0.2s;
        }

        .close-btn:hover {
            color: #e74c3c;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(6px);
            background: rgba(0, 0, 0, 0.3);
            z-index: 999;
            display: none;
        }

        /* Landing panel ซ่อนก่อน แล้ว slide ลง */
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

        .alert-text a,
        .landing-panel a {
            cursor: pointer;
        }

        .head-alert {
            display: none;
        }

        #jobList {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 10px;
        }

        #jobList li {
            cursor: pointer;
        }

        #jobList li:hover {
            color: #42a5f5;
        }

        @media (max-width: 1600px) {
            .container {
                flex-direction: column;
                gap: 16px;
            }

            table {
                flex-direction: column;
                gap: 16px;
            }

            #assignee-form {
                width: 25% !important;
            }

            #assignee {
                width: 40% !important;
            }

            .alert-box {
                font-size: 14px;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif
    <div class="container">
        {{-- @php
            dd($pendingJobs);
        @endphp --}}
        <div class="head-alert" id="head-alert">
            <div class="topbar">
                <div class="topbar-first">
                    <div class="alert-box" id="alertBox">
                        <div class="alert-message">
                            <span class="user-icon">👤</span>
                            <span class="user-name">{{ Cookie::get('login_user') }}</span>
                            <span class="alert-text">
                                คุณมีใบงานที่ยังไม่ทำการให้คะแนนประเมิณอยู่ <strong>5 รายการ</strong> <br>
                                <a id="openLandingBtn">คลิกเพื่อดูรายการทั้งหมด</a>
                            </span>
                        </div>
                        <button class="close-btn"
                            onclick="document.getElementById('alertBox').style.display='none'">✖</button>
                    </div>
                </div>
                <div class="topbar-second">
                    <span>👤 {{ Cookie::get('login_user') }}</span>
                    <form method="GET" action="{{ route('logout_ITmaintenance.logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">ออกจากระบบ</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="none-alert" id="none-alert">
            <div class="topbar-second-x">
                <span>👤 {{ Cookie::get('login_user') }}</span>
                <form method="GET" action="{{ route('logout_ITmaintenance.logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">ออกจากระบบ</button>
                </form>
            </div>
        </div>
        <!-- Overlay ด้านหลัง -->
        <div id="overlay" class="overlay"></div>

        <!-- Landing Panel -->
        <div id="landingPanel" class="landing-panel">
            <h3>📋 รายการใบงานที่ยังไม่ทำการประเมิณคะแนน</h3>
            <ul id="jobList">
                <li>กำลังโหลด...</li>
            </ul>
            <a id="closeLandingBtn">❌ปิด</a>
        </div>


        <h1>รายการแจ้งซ่อมบำรุงทั่วไป</h1>
        {{-- @if (isset($jobStatus))
            @if ($jobStatus == 'PROJECT')
                <h2>งานโปรเจค IT</h2>
            @elseif ($jobStatus == 'GENERAL')
                <h2>งานแจ้งซ่อมทั่วไป</h2>
            @endif
        @endif --}}

        <div class="summary-box">
            <div class="summary-item new"><label id="sum-new">ใหม่ </label></div>
            <div class="summary-item analyzing"><label id="sum-analyzing">กำลังวิเคราะห์ </label></div>
            <div class="summary-item purchasing"><label id="sum-purchasing">กำลังซื้อ </label></div>
            <div class="summary-item working"><label id="sum-working">กำลังทำ </label></div>
            <div class="summary-item done"><label id="sum-done">เสร็จแล้ว </label></div>
            <div class="summary-item cancel"><label id="sum-cancel">ยกเลิก </label></div>
        </div>


        {{-- @php dd($jobStatus); @endphp --}}
        @if (isset($jobStatus))
            <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
        @endif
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
                    <option value="N">ใหม่</option>
                    <option value="A">กำลังวิเคราะห์</option>
                    <option value="S">กำลังซื้อ</option>
                    <option value="P">กำลังทำ</option>
                    <option value="Y">เสร็จแล้ว</option>
                    <option value="C">ยกเลิก</option>
                </select>
            </div>
            <div class="form-group" id="assignee-form">
                <label>ผู้รับเรื่อง</label>
                <select id="assignee">
                    <option selected>ทั้งหมด</option>
                </select>
            </div>
            <div class="form-group">
                <label>ประเภท</label>
                <select id="type">
                    <option selected>ทั้งหมด</option>
                    <option>ภายใน</option>
                    <option>ภายนอก</option>
                </select>
            </div>
            <div class="form-group">
                <label>&nbsp;</label>
                <button id="btn-search" class="btn-save">ค้นหา</button>
            </div>
        </div>

        <div class="buttons">
            <button type="button" id="summary_order"
                data-url="{{ route('ITmaintenance.order-summary.index') }}">สรุปใบสั่งงาน</button>
            {{-- <button>พิมพ์ใบสั่งงาน</button> --}}
            {{-- <form method="POST" action="{{ route('report_graph.view') }}" target="_blank" style="display:inline;">
                @csrf
                <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                <button type="submit">Graph สรุปใบสั่งงาน</button>
            </form> --}}
            {{-- <button>Graph สรุปใบสั่งงาน</button> --}}
            {{-- <button>Export Report</button> --}}
            <button type="button" id="insert-job"
                data-url="{{ route('ITmaintenance.insert_jobs.view') }}">เพิ่มใบสั่งงาน</button>
            <form method="GET" action="{{ route('ITmaintenance.dash') }}"
                style="display:inline; margin:0 !important;">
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
                    <th>ชื่อผู้สั่งงาน</th>
                    <th>ปัญหา/รายละเอียด</th>
                    <th>วิธีดำเนินการ</th>
                    <th>ผู้ดำเนินการ</th>
                    <th>วันที่แล้วเสร็จ</th>
                    <th class="d-none-column">ประเภท</th>
                    <th class="d-none-column">สรุปปัญหา</th>
                    <th class="d-none-column">วิธีดำเนินการ</th>
                    <th>สถานะ</th>
                    <th>แก้ไข</th>
                    <th>พิมพ์ใบสั่งงาน</th>
                </tr>
            </thead>
            <tbody id="requestTableBody">
                <tr class="status-working">
                    <td colspan="13" style="text-align: center;">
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
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>

    <script>
        const statusSelect = document.querySelector("#status");
        const summaryItems = document.querySelectorAll(".summary-box div");
        const statusMap = {
            N: "ใหม่",
            A: "กำลังวิเคราะห์",
            S: "กำลังซื้อ",
            P: "กำลังทำ",
            Y: "เสร็จแล้ว",
            C: "ยกเลิก",
        };

        function updateActiveSummaryBox(selectedValue) {
            const statusText = statusMap[selectedValue] || "ทั้งหมด";

            summaryItems.forEach((item) => {
                const text = item.textContent.trim();
                if (text.includes(statusText) || selectedValue === "ทั้งหมด") {
                    item.classList.add("active");
                } else {
                    item.classList.remove("active");
                }
            });
        }

        statusSelect.addEventListener("change", function() {
            updateActiveSummaryBox(this.value);
        });

        // เรียกตอนโหลด
        updateActiveSummaryBox(statusSelect.value);
    </script>
    <script>
        function splitTextEveryNChars(text, n) {
            return text.match(new RegExp('.{1,' + n + '}', 'g')).join('<br>');
        }

        function loadAllData() {
            const tbody = document.getElementById("requestTableBody");

            // ✅ 1. เพิ่ม row สำหรับ loader
            const loaderRow = document.createElement("tr");
            loaderRow.setAttribute("id", "loader-row");
            loaderRow.innerHTML = `
                <td colspan="11" style="text-align: center; align-item:center;">
                    <div class="pageLoader">
                        <div class="spinner"></div>
                        <p>กำลังโหลดข้อมูล...</p>
                    </div>
                </td>
            `;
            tbody.innerHTML = "";
            // clear เดิมก่อน
            const jobStatus = document.querySelector(
                'input[name="JOB_STATUS"]'
            ).value;
            const url = `/ITmaintenance/all-maintenance-requests?jobStatus=${encodeURIComponent(
          jobStatus
             )}`;
            tbody.appendChild(loaderRow);
            fetch(url) // ต้องมี backend route นี้
                .then((response) => response.json())
                .then((data) => {
                    const results = data.results;
                    const select = document.getElementById("assignee");

                    select.innerHTML = '<option selected>ทั้งหมด</option>';

                    const pendingJobs = data.pendingJobs;
                    if (pendingJobs && pendingJobs.length > 0) {
                        document.getElementById('head-alert').style.display = 'block';
                        document.getElementById('none-alert').style.display = 'none';
                        document.querySelector('.alert-text strong').textContent = `${pendingJobs.length} รายการ`;
                    } else {
                        document.getElementById('alertBox').style.display = 'none';
                    }
                    const tbody = document.getElementById("requestTableBody");
                    tbody.innerHTML = ""; // ล้างข้อมูลเก่า
                    const statusCount = {
                        N: 0,
                        A: 0,
                        S: 0,
                        P: 0,
                        Y: 0,
                        C: 0,
                    };

                    document.getElementById("start_date").value = data.start_date;
                    document.getElementById("end_date").value = data.end_date;

                    results.forEach((item) => {
                        const status = item.STATUS;
                        if (statusCount.hasOwnProperty(status)) {
                            statusCount[status]++;
                        }
                    });

                    data.officerData.forEach((officer) => {
                        const option = document.createElement("option");
                        option.value = officer.emp_code;
                        option.setAttribute("data-name", officer.emp_name);
                        option.textContent = `${officer.emp_code} - ${officer.emp_name} (${officer.position})`;
                        select.appendChild(option);
                    });

                    // อัปเดตกล่อง summary
                    document.getElementById("sum-new").textContent = `ใหม่ (${statusCount.N})`;
                    document.getElementById("sum-analyzing").textContent = `กำลังวิเคราะห์ (${statusCount.A})`;
                    document.getElementById("sum-purchasing").textContent = `กำลังซื้อ (${statusCount.S})`;
                    document.getElementById("sum-working").textContent = `กำลังทำ (${statusCount.P})`;
                    document.getElementById("sum-done").textContent = `เสร็จแล้ว (${statusCount.Y})`;
                    document.getElementById("sum-cancel").textContent = `ยกเลิก (${statusCount.C})`;


                    results.forEach((item) => {
                        const statusLabel = {
                            Y: "เสร็จแล้ว",
                            A: "กำลังวิเคราะห์",
                            S: "กำลังซื้อ",
                            P: "กำลังทำ",
                            N: "ใหม่",
                            C: "ยกเลิก",
                        } [item.STATUS] || "ไม่ทราบ";

                        const rowClass = {
                            Y: "status-finished",
                            P: "status-working",
                            C: "status-cancelled",
                        } [item.STATUS] || "";

                        // คำนวณเวลา
                        const estimateTime = parseInt(item.ESTIMATE_TIME) || 0;
                        // const totalcount = parseInt(item.RECORD_COUNT ) || 0;
                        const totaltimes = parseInt(item.TOTAL_TIME) || 0;
                        // const totaltimes = 0;
                        const remaining = estimateTime - totaltimes;
                        const loss = 0;

                        const row = document.createElement("tr");
                        row.className = rowClass;

                        row.innerHTML = `
                    <td>${item.REQUEST_ID}</td>
                    <td class="wide-column-date">${
                      item.REQUEST_DATE ? item.REQUEST_DATE.split(" ")[0] : "-"
                    }</td>
                    <td>${item.REQUEST_TYPE}<br>${item.JOB_STATUS}</td>
                    <td class="wide-column-name">${item.REQUEST_EMPNAME}</td>
                    <td class="wide-column-name">${item.REQUEST_SYMPTOM}</td>
                    <td class="wide-column-name">${splitTextEveryNChars(
                      item.OFFICER_METHOD || "-",
                      20
                    )}</td>
                    <td class="wide-column-name">${
                      item.OFFICER_EMPNAME || "-"
                    }</td>
                    <td>${
                      item.FINISH_DATE ? item.FINISH_DATE.split(" ")[0] : "-"
                    }</td>
                    <td class="wide-column-status d-none-column">${item.REQUEST_JOB_TYPE || "ว่าง"}</td>
                    <td class="wide-column-status d-none-column">${item.REQUEST_JOB_PROBLEM_NAME || "-"}</td>
                    <td class="d-none-column">${splitTextEveryNChars(
                      item.OFFICER_METHOD || "-",
                      20
                    )}</td>
                    <td class="wide-column-status">${statusLabel}</td>
                    <td><button class="btn-edit" id="edit-btn">แก้ไข</button></td>
                    <td><button class="btn-print" id="edit-print">🖨️</button></td>
                `;

                        tbody.appendChild(row);
                    });

                    const note_width = 1600;

                    if (window.innerWidth <= note_width) {
                        $('.d-none-column').hide(); // ซ่อนทุก column ที่มี class นี้
                    } else {
                        $('.d-none-column').show(); // แสดงกลับ
                    }


                })
                .catch((error) => {
                    console.error("เกิดข้อผิดพลาดตอนโหลดข้อมูลทั้งหมด:", error);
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
                const type = document.getElementById('type').value;

                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;
                const payload = {
                    start_date: startDate,
                    end_date: endDate,
                    keyword: keyword,
                    status: status,
                    assignee: assignee,
                    job_status: jobStatus,
                    type: type,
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
                fetch('/ITmaintenance/filter-maintenance', {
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
                        const select = document.getElementById("assignee");

                        const selectedAssignee = assignee;

                        const statusSelect = document.getElementById("status");

                        const selectedStatus = status;

                        if (selectedStatus) {
                            statusSelect.value = selectedStatus;
                        }

                        select.innerHTML = '<option selected>ทั้งหมด</option>';

                        data.officerData.forEach((officer) => {
                            const option = document.createElement("option");
                            option.value = officer.emp_code;
                            option.setAttribute("data-name", officer.emp_name);
                            option.textContent =
                                `${officer.emp_code} - ${officer.emp_name} (${officer.position})`;
                            select.appendChild(option);
                        });

                        if (selectedAssignee) {
                            select.value = selectedAssignee;
                        }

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
                                C: "ยกเลิก",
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
                            // const status = document.getElementById('status').value;

                            // ✅ เอาเฉพาะข้อความหน้าวงเล็บของ STATUS_S เช่น "เสร็จแล้ว (542)" → "เสร็จแล้ว"
                            const status_s_clean = item.STATUS_S?.split('(')[0].trim() || '-';


                            // ✅ สร้างแถวใหม่
                            const row = document.createElement('tr');
                            row.className = rowClass;

                            row.innerHTML = `
                            <td>${item.REQUEST_ID}</td>
                    <td class="wide-column-date d-none-column">${
                      item.REQUEST_DATE ? item.REQUEST_DATE.split(" ")[0] : "-"
                    }</td>
                    <td>${item.REQUEST_TYPE}<br>${item.JOB_STATUS}</td>
                    <td class="wide-column-name">${item.REQUEST_EMPNAME}</td>
                    <td class="wide-column-name">${item.REQUEST_SYMPTOM}</td>
                    <td class="wide-column-name">${splitTextEveryNChars(
                      item.OFFICER_METHOD || "-",
                      20
                    )}</td>
                    <td class="wide-column-name">${
                      item.OFFICER_EMPNAME || "-"
                    }</td>
                    <td class="wide-column-date d-none-column">${
                      item.FINISH_DATE ? item.FINISH_DATE.split(" ")[0] : "-"
                    }</td>
                    <td class="wide-column-status d-none-column">${item.REQUEST_JOB_TYPE || "ว่าง"}</td>
                    <td class="wide-column-status">${item.REQUEST_JOB_PROBLEM_NAME || "-"}</td>
                    <td class="d-none-column">${splitTextEveryNChars(
                      item.OFFICER_METHOD || "-",
                      20
                    )}</td>
                    <td class="wide-column-status">${statusLabel}</td>
                    <td><button class="btn-edit" id="edit-btn">แก้ไข</button></td>
                     <td><button class="btn-print" id="edit-print">🖨️</button></td>
                            `;

                            tbody.appendChild(row);
                        });
                        const note_width = 1600;

                        if (window.innerWidth <= note_width) {
                            $('.d-none-column').hide(); // ซ่อนทุก column ที่มี class นี้
                        } else {
                            $('.d-none-column').show(); // แสดงกลับ
                        }
                    })
                    .catch(error => {
                        console.error('เกิดข้อผิดพลาด:', error);
                    });
            });
        }
        filterTableAndSummary();

        function AutofilterTableAndSummary() {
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
            fetch('/ITmaintenance/filter-maintenance', {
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
                    // console.log("DATA:", data);
                    const results = data.results;
                    // const results = data.results;

                    document.addEventListener('DOMContentLoaded', function() {
                        let loader = document.getElementById('loader-search');
                        loader.style.display = 'flex';
                    });
                    const tbody = document.getElementById('requestTableBody');
                    tbody.innerHTML = ''; // ล้างข้อมูลเก่าก่อน

                    const select = document.getElementById("assignee");

                    select.innerHTML = '<option selected>ทั้งหมด</option>';

                    data.officerData.forEach((officer) => {
                        const option = document.createElement("option");
                        option.value = officer.emp_code;
                        option.setAttribute("data-name", officer.emp_name);
                        option.textContent =
                            `${officer.emp_code} - ${officer.emp_name} (${officer.position})`;
                        select.appendChild(option);
                    });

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
                            C: "ยกเลิก",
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
                    <td class="wide-column-date d-none-column">${
                      item.REQUEST_DATE ? item.REQUEST_DATE.split(" ")[0] : "-"
                    }</td>
                    <td>${item.REQUEST_TYPE}<br>${item.JOB_STATUS}</td>
                    <td class="wide-column-name">${item.REQUEST_EMPNAME}</td>
                    <td class="wide-column-name">${item.REQUEST_SYMPTOM}</td>
                    <td class="wide-column-name">${splitTextEveryNChars(
                      item.OFFICER_METHOD || "-",
                      20
                    )}</td>
                    <td class="wide-column-name">${
                      item.OFFICER_EMPNAME || "-"
                    }</td>
                    <td class="wide-column-date d-none-column">${
                      item.FINISH_DATE ? item.FINISH_DATE.split(" ")[0] : "-"
                    }</td>
                    <td class="wide-column-status d-none-column">${item.REQUEST_JOB_TYPE || "ว่าง"}</td>
                    <td class="wide-column-status">${item.REQUEST_JOB_PROBLEM_NAME || "-"}</td>
                    <td class="d-none-column">${splitTextEveryNChars(
                      item.OFFICER_METHOD || "-",
                      20
                    )}</td>
                    <td class="wide-column-status">${statusLabel}</td>
                    <td><button class="btn-edit" id="edit-btn">แก้ไข</button></td>
                     <td><button class="btn-print" id="edit-print">🖨️</button></td>
                            `;

                        tbody.appendChild(row);
                    });
                    const note_width = 1600;

                    if (window.innerWidth <= note_width) {
                        $('.d-none-column').hide(); // ซ่อนทุก column ที่มี class นี้
                    } else {
                        $('.d-none-column').show(); // แสดงกลับ
                    }
                })
                .catch(error => {
                    console.error('เกิดข้อผิดพลาด:', error);
                });

        }


        document.addEventListener('DOMContentLoaded', function() {
            loadAllData();

            const jobList = document.getElementById("jobList");

            jobList.addEventListener("click", function(event) {
                    if (event.target.tagName === "LI") {
                        const requestId = event.target.dataset.requestId;
                        const requestDate = event.target.dataset.requestDate;
                        const fullSymptom = event.target.dataset.requestSymptom;
                        const officer_empname = document.getElementById('officer_empname').value;
                        // const Text_s = "การประเมิณความพึงพอใจ";
                        const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;
                        // console.log(jobStatus);

                        const onlyDate = requestDate.split(" ")[0];
                        // ใส่ใน input ต่างๆ
                        document.getElementById("keyword").value = requestId;
                        document.getElementById("start_date").value = onlyDate;

                        // ถ้าคุณต้องการแสดง fullSymptom ที่ไหนก็ใส่ตรงนี้ได้
                        // console.log(fullSymptom);

                        // เรียกฟังก์ชัน

                        if (requestId && officer_empname) {
                            // const url =
                            //     `/itservice/edit?request_id=${encodeURIComponent(requestId)}request_empname=${encodeURIComponent(officer_empname)}`;
                            const url =
                                `/ITmaintenance/edit?request_id=${encodeURIComponent(requestId)}&officer_empname=${encodeURIComponent(officer_empname)}&jobStatus=${encodeURIComponent(jobStatus)}&targetClass=section-3`;
                            // window.open(url, '_blank');
                            tabUpdate = window.open(url, '_blank');
                        }
                    }

                    // ปิดหน้าต่าง
                    document.getElementById("landingPanel").classList.remove("show");
                    setTimeout(() => {
                        document.getElementById("overlay").style.display = "none";
                    }, 500);
                    // document.getElementById("overlay").style.display = "none";
                // }
            });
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
                const officer_empname = row.cells[3]?.textContent.trim();
                const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;

                if (requestId && officer_empname) {
                    // const url =
                    //     `/itservice/edit?request_id=${encodeURIComponent(requestId)}request_empname=${encodeURIComponent(officer_empname)}`;
                    const url =
                        `/ITmaintenance/edit?request_id=${encodeURIComponent(requestId)}&officer_empname=${encodeURIComponent(officer_empname)}&jobStatus=${encodeURIComponent(jobStatus)}`;
                    // window.open(url, '_blank');
                    tabUpdate = window.open(url, '_blank');
                }
            }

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
                        `/ITmaintenance/print?request_id=${encodeURIComponent(requestId)}&officer_empname=${encodeURIComponent(officer_empname)}&jobStatus=${encodeURIComponent(jobStatus)}`;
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
                    `/ITmaintenance/print-sum?jobStatus=${encodeURIComponent(jobStatus)}&start_date=${encodeURIComponent(start_date)}`;
                // window.open(url, '_blank');
                tabUpdate = window.open(url, '_blank');
                // }
            }

        });

        document.getElementById('insert-job').addEventListener('click', function() {
            const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;
            const baseUrl = this.dataset.url;
            const url = `${baseUrl}?jobStatus=${encodeURIComponent(jobStatus)}`;
            tabInsert = window.open(url, '_blank');
        });

        // document.getElementById('summary_order').addEventListener('click', function() {
        //     const job_status = document.querySelector('input[name="JOB_STATUS"]').value;
        //     const baseUrl = this.dataset.url;
        //     const url = `${baseUrl}?job_status=${encodeURIComponent(job_status)}`;
        //     tabSummary = window.open(url, '_blank');
        // });

        window.addEventListener('message', function(event) {
            const data = event.data;
            if (!data || !data.type) return;

            if (data.type === 'insert_success') {
                alert(data.message);
                if (tabInsert && !tabInsert.closed) {
                    tabInsert.close();
                }
                window.location.href =
                    `/ITmaintenance/views-detail?jobStatus=${encodeURIComponent(data.jobStatus)}`;
            }

            if (data.type === 'update_success') {
                alert(data.message);
                if (tabUpdate && !tabUpdate.closed) {
                    tabUpdate.close();
                }
                window.location.href =
                    `/ITmaintenance/views-detail?jobStatus=${encodeURIComponent(data.jobStatus)}`;
            }

            // if (data.type === 'insert_success') {
            //     alert(data.message);
            //     if (tabSummary && !tabSummary.closed) {
            //         tabSummary.close();
            //     }
            //     window.location.href =
            //         `/ITmaintenance/views-detail?jobStatus=${encodeURIComponent(data.jobStatus)}`;
            // }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const btn = document.getElementById("openLandingBtn");
            if (btn) {
                document.getElementById("openLandingBtn").addEventListener("click", function() {
                    fetch("{{ route('ITmaintenance.pending-jobs') }}")
                        .then((response) => response.json())
                        .then((data) => {
                            const jobList = document.getElementById("jobList");
                            jobList.innerHTML = "";

                            if (data.length > 0) {
                                data.forEach((job) => {
                                    const li = document.createElement("li");
                                    li.textContent =
                                        `🛠 เลขที่ใบงาน : ${job.REQUEST_ID}  - วันที่ : ${job.REQUEST_DATE}  -  ปัญหา : ${job.REQUEST_SYMPTOM} `;
                                    li.dataset.requestId = job.REQUEST_ID;
                                    li.dataset.requestDate = job.REQUEST_DATE;
                                    li.dataset.requestSymptom = job.REQUEST_SYMPTOM;
                                    const hidden = document.createElement("input");
                                    hidden.type = 'hidden';
                                    hidden.name =
                                        'officer_empname';
                                    hidden.id =
                                        'officer_empname';
                                    hidden.value = job.OFFICER_EMPNAME;
                                    li.appendChild(hidden);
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
                    document.getElementById("overlay").style.display = "none";
                });
            }
        });
    </script>


</body>

</html>
