<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>บันทึกเวลาทำงาน</title>

    <style>
        .styled-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 30px;
        }

        .styled-table th,
        .styled-table td {
            padding: 14px 12px;
            text-align: center;
            font-size: 14px;
            border-bottom: 1px solid #e0e0e0;
        }

        .styled-table thead th {
            background-color: #0d47a1;
            color: #fff;
            font-weight: 600;
            font-size: 15px;
        }

        .styled-table tbody tr:hover {
            background-color: #f1f8ff;
        }

        .styled-table input,
        .styled-table select {
            padding: 8px 10px;
            font-size: 13px;
            border-radius: 6px;
            border: 1px solid #ccc;
            background: #f9f9f9;
            width: 100%;
            box-sizing: border-box;
        }

        .styled-table input[readonly] {
            background-color: #f1f1f1;
            color: #666;
        }

        .btn-delete {
            background-color: #ef5350;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.2s ease;
        }

        .btn-delete:hover {
            background-color: #d32f2f;
        }

        .summary-bar {
            display: flex;
            justify-content: space-between;
            background: #f5faff;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: 500;
            color: #0d47a1;
            box-shadow: inset 0 0 8px rgba(0, 0, 0, 0.03);
        }

        .button-bar {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            /* margin-top: 10px; */
        }

        .button-bar button {
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            min-width: 100px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            transition: background 0.2s ease;
        }

        .button-bar .btn-save {
            background-color: #1e88e5;
            color: #fff;
        }

        .button-bar .btn-save:hover {
            background-color: #1565c0;
        }

        .button-bar .btn-exit {
            background-color: #9e9e9e;
            color: #fff;
        }

        .button-bar .btn-exit:hover {
            background-color: #616161;
        }

        .alert {
            position: fixed;
            top: 30px;
            right: 30px;
            z-index: 9999;
            background-color: #e0f7fa;
            color: #006064;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            font-weight: bold;
            opacity: 0;
            animation: fadeSlideIn 0.4s forwards;
        }

        .alert.success {
            background-color: #e6f9ec;
            color: #2e7d32;
            border-left: 5px solid #66bb6a;
        }

        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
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

        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* margin-bottom: 30px; */
            gap: 20px;
            flex-wrap: wrap;
            /* สำหรับหน้าจอแคบ ให้มันย่อลงได้ */
        }

        .head h2 {
            margin: 0;
            font-size: 22px;
            color: #0d47a1;
        }
    </style>
</head>

<body>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif
    <div class="container">
        <div class="head">
            <h2>รายการบันทึกเวลาทำงานหน่วยงาน IT</h2>
            <div class="topbar">
                <span>👤 {{ Cookie::get('login_empname') }}</span>
                <form method="POST" action="{{ route('logout_it_service.logout') }}" style="display: inline;">
                    @csrf
                    {{-- <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}"> --}}
                    <button type="submit" class="logout-btn">ออกจากระบบ</button>
                </form>
            </div>
        </div>

        <form action="{{ route('save-worktime.insert') }}" method="POST">
            @csrf
            <input type="hidden" name="empName" value="{{ $empName }}">
            <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
            <input type="hidden" name="REQUEST_ID" value="{{ $requestId }}">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ลำดับ</th>
                        <th>วันที่ทำงาน</th>
                        <th>เวลาเริ่ม</th>
                        <th>เวลาสิ้นสุด</th>
                        <th>รวม (SS)</th>
                        <th>รวม (HH)</th>
                        <th>ประเภท</th>
                        <th>รหัสพนักงาน</th>
                        <th>ชื่อพนักงาน</th>
                        <th>รายละเอียด</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="work-time-body">
                    @if (@isset($result))
                        @foreach ($result as $index => $row)
                            <tr>
                                <input type="hidden" name="record_id" value="{{ $row->RECID }}">
                                <td>{{ $index + 1 }}</td>
                                <td><input type="date" name="work_date[]"
                                        value="{{ \Carbon\Carbon::parse($row->WORK_DATE)->format('Y-m-d') }}"></td>
                                <td><input type="time" name="start_time[]"
                                        value="{{ substr($row->WORK_FROM_TIME, 0, 2) . ':' . substr($row->WORK_FROM_TIME, 2, 2) }}">
                                </td>
                                <td><input type="time" name="end_time[]"
                                        value="{{ substr($row->WORK_TO_TIME, 0, 2) . ':' . substr($row->WORK_TO_TIME, 2, 2) }}">
                                </td>
                                <td><input type="text" name="sum_sec[]" value="{{ $row->TOTAL_TIME }}" readonly>
                                </td>
                                <td><input type="text" name="sum_hr[]"
                                        value="{{ number_format($row->TOTAL_TIME / 3600, 2) }}" readonly></td>
                                <td>
                                    <select name="type[]">
                                        <option value="W" {{ $row->WORK_TIME_TYPE === 'W' ? 'selected' : '' }}>
                                            เวลาทำงาน</option>
                                        <option value="L" {{ $row->WORK_TIME_TYPE === 'L' ? 'selected' : '' }}>
                                            เวลาสูญเสีย</option>
                                    </select>
                                </td>
                                <td><input type="text" name="emp_code" value="{{ $row->OFFICER_EMPID }}" readonly>
                                </td>
                                <td><input type="text" name="emp_name" value="{{ $row->OFFICER_EMPNAME }}" readonly>
                                </td>
                                <td><input type="text" name="method[]" value="{{ $row->OFFICER_METHOD }}"></td>
                                <td>
                                    <button type="button" class="btn-delete" id="btn-delete"
                                        data-url="{{ route('delete-worktime') }}">ลบ</button>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>

            <div class="summary-bar">
                <span>รวมเวลาทำงาน: <strong id="total-work">0</strong></span>
                <span>รวมเวลาสูญเสีย: <strong id="total-loss">0</strong></span>
                <div class="button-bar">
                    <button type="button" id="btn-add-row" class="btn-save">เพิ่ม</button>
                    <button class="btn-save" type="submit">บันทึก</button>
                    {{-- <button type="button" class="btn-exit" onclick="history.back()">ออก</button> --}}
                    @if (@isset($page))
                        @if ($page == 'insert')
                            <button type="button" class="btn-exit" id="btn-exit"
                                data-url="{{ route('insert_jobs.view') }}">กลับหน้าเพิ่มข้อมูล</button>
                        @elseif ($page == 'update')
                            <button type="button" class="btn-exit" id="btn-exit"
                                data-url="{{ route('itservice.edit') }}">กลับหน้าแก้ไขข้อมูล</button>
                        @endif
                    @endif


                </div>
            </div>
        </form>
    </div>


    <script>
        // สร้างแถวใหม่
        function createNewRow(index) {
            const empCode = @json($emp_id);
            const empName = @json($emp_name);
            return `
            <tr>
                <td>${index}</td>
                <td><input type="date" name="work_date[]"</td>
                <td><input type="time" name="start_time[]"></td>
                <td><input type="time" name="end_time[]"></td>
                <td><input type="text" name="sum_sec[]" readonly></td>
                <td><input type="text" name="sum_hr[]" readonly></td>
                <td>
                    <select name="type[]">
                        <option value="W">เวลาทำงาน</option>
                        <option value="L">เวลาสูญเสีย</option>
                    </select>
                </td>
                <td><input type="text" name="emp_code" value="${empCode}" readonly></td>
                <td><input type="text" name="emp_name" value="${empName}" readonly></td>
                <td><input type="text" name="detail[]"></td>
                <td><button type="button" class="btn-delete" id="btn-delete" data-url="{{ route('delete-worktime') }}">ลบ</button></td>
            </tr>
        `;
        }

        // เพิ่มแถวใหม่เมื่อคลิกปุ่ม
        document.getElementById('btn-add-row').addEventListener('click', function() {
            const tbody = document.getElementById('work-time-body');
            const rowCount = tbody.rows.length + 1;
            const newRow = createNewRow(rowCount);
            tbody.insertAdjacentHTML('beforeend', newRow);
            calculateTotalHours();
        });

        // ลบแถวเมื่อคลิกปุ่ม Delete
        const deleteBtn = document.getElementById('btn-delete');

        if (deleteBtn) {
            deleteBtn.addEventListener('click', function() {
                const recId = document.querySelector('input[name="record_id"]')?.value || '';
                const baseUrl = this.dataset.url;
                const url = `${baseUrl}?RECID=${encodeURIComponent(recId)}&emp_code=${encodeURIComponent(offcode)}`;
                window.location.href = url;
            });
        }


        // อัปเดตลำดับแถวใหม่
        function updateRowNumbers() {
            const rows = document.querySelectorAll('#work-time-body tr');
            rows.forEach((tr, i) => {
                tr.children[0].innerText = i + 1;
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const tbody = document.getElementById('work-time-body');

            // คอยจับ event ทุกครั้งที่มีการเปลี่ยนแปลงใน time input
            tbody.addEventListener('input', function(e) {
                if (e.target.matches('input[name="start_time[]"], input[name="end_time[]"]')) {
                    const row = e.target.closest('tr');

                    const startInput = row.querySelector('input[name="start_time[]"]');
                    const endInput = row.querySelector('input[name="end_time[]"]');
                    const secOutput = row.querySelector('input[name="sum_sec[]"]');
                    const hrOutput = row.querySelector('input[name="sum_hr[]"]');

                    if (startInput.value && endInput.value) {
                        const start = parseTime(startInput.value);
                        const end = parseTime(endInput.value);

                        let diffInSeconds = (end - start) / 1000;

                        // ถ้าเวลาสิ้นสุดน้อยกว่าเวลาเริ่ม แปลว่าเลยเที่ยงคืน → เพิ่ม 24 ชั่วโมง
                        if (diffInSeconds < 0) {
                            diffInSeconds += 24 * 60 * 60;
                        }

                        const diffInHours = (diffInSeconds / 3600).toFixed(2);

                        secOutput.value = diffInSeconds;
                        hrOutput.value = diffInHours;
                        calculateTotalHours();
                    } else {
                        secOutput.value = '';
                        hrOutput.value = '';
                    }
                }
            });

            // แปลง "HH:MM" เป็น Date object
            function parseTime(timeStr) {
                const [hour, minute] = timeStr.split(':').map(Number);
                const now = new Date();
                now.setHours(hour, minute, 0, 0);
                return now;
            }
        });

        function calculateTotalHours() {
            const rows = document.querySelectorAll('#work-time-body tr');

            let totalWork = 0;
            let totalLoss = 0;

            rows.forEach(row => {
                const hrInput = row.querySelector('input[name="sum_hr[]"]');
                const typeSelect = row.querySelector('select[name="type[]"]');

                const hrValue = parseFloat(hrInput?.value || 0);
                const type = typeSelect?.value;

                if (type === 'เวลาทำงาน') {
                    totalWork += hrValue;
                } else if (type === 'เวลาสูญเสีย') {
                    totalLoss += hrValue;
                }
            });

            // แสดงผลรวมใน <strong>
            document.getElementById('total-work').textContent = totalWork.toFixed(2);
            document.getElementById('total-loss').textContent = totalLoss.toFixed(2);
        }

        // ฟังทุก input/change แล้วคำนวณใหม่
        document.getElementById('work-time-body').addEventListener('input', function(e) {
            if (e.target.name === 'sum_hr[]' || e.target.name === 'type[]') {
                calculateTotalHours();
            }
        });

        // คำนวณตอนเริ่มโหลดหน้า
        window.addEventListener('DOMContentLoaded', calculateTotalHours);


        document.getElementById('btn-exit').addEventListener('click', function() {
            let rawName = document.querySelector('input[name="empName"]').value.trim();
            rawName = rawName.replace(/^คุณ\s*/u, '');
            const offname = rawName;
            // console.log(offname);
            const reqId = document.querySelector('input[name="REQUEST_ID"]').value;
            const job_status = document.querySelector('input[name="JOB_STATUS"]').value;
            const baseUrl = this.dataset.url;
            const url =
                `${baseUrl}?officer_empname=${encodeURIComponent(offname)}&request_id=${encodeURIComponent(reqId)}&job_status=${encodeURIComponent(job_status)}`;
            window.location.href = url;
        });
    </script>

</body>

</html>
