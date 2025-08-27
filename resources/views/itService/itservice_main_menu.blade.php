<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>ระบบบริหารงาน IT</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f9f9f9;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 40px;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .card {
            background-color: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .card h3 {
            margin-top: 0;
            font-size: 18px;
            color: #1a237e;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 16px;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .menu-item {
            text-align: center;
            cursor: pointer;
            background: #f0f4ff;
            border-radius: 12px;
            padding: 10px;
            transition: transform 0.2s ease;
        }

        .menu-item:hover {
            /* transform: translateY(-4px); */
            background: #dceeff;
            transform: scale(1.05);
        }

        .menu-item img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin-bottom: 6px;
        }

        .menu-item span {
            display: block;
            font-size: 14px;
            color: #333;
        }

        .card {
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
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
    </style>
</head>

<body>
    <div class="topbar">
        <span>👤 {{ Cookie::get('login_empname') }}</span>
        <form method="POST" action="{{ route('logout_it_service.logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="logout-btn">ออกจากระบบ</button>
        </form>
    </div>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif




    @if (Cookie::get('permission') === 'USER')
    <h2>แจ้งซ่อม IT</h2>
        <div class="dashboard" style=" display: flex; justify-content:center;">
            <div class="card">
                <h3>ข้อมูลการแจ้งซ่อม / Project</h3>
                <div class="menu-grid">
                    <div class="menu-item" id="job-sub" data-url="{{ route('itservice.index') }}"><img
                            src="{{ asset('icon_main_menu/icons8-computer-support-100.png') }}"><span>งาน Support</span>
                        <input type="hidden" name="JOB_GENERAL" value="GENERAL">
                    </div>
                    <div class="menu-item" id="dash-icon" data-url="{{ route('report_graph.view') }}"><img
                            src="{{ asset('icon_main_menu/icons8-dashboard-64.png') }}"><span>Dashboard</span>
                    </div>
                </div>
            </div>
        </div>
    @else
    <h2>ระบบบริหารงาน IT</h2>
        <div class="dashboard">
            <div class="card">
                <h3>ข้อมูลระบบ</h3>
                <div class="menu-grid">
                    <div class="menu-item">
                        <img src="{{ asset('icon_main_menu/icons8-department-64.png') }}" alt="ข้อมูลแผนก">
                        <span>ข้อมูลแผนก</span>
                    </div>
                    <div class="menu-item">
                        <img src="{{ asset('icon_main_menu/icons8-employee-50.png') }}" alt="ข้อมูลพนักงาน">
                        <span>ข้อมูลพนักงาน</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>ข้อมูล Backup / Restore</h3>
                <div class="menu-grid">
                    <div class="menu-item"><img src="{{ asset('icon_main_menu/icons8-backup-64.png') }}"><span>ข้อมูล
                            Backup</span></div>
                    <div class="menu-item"><img src="{{ asset('icon_main_menu/icons8-to-do-list-100.png') }}"><span>ตรวจ
                            Backup</span></div>
                    <div class="menu-item"><img src="{{ asset('icon_main_menu/icons8-restore-48.png') }}"><span>ข้อมูล
                            Restore</span></div>
                    <div class="menu-item"><img src="{{ asset('icon_main_menu/icons8-firewall-100.png') }}"><span>Log
                            Firewall</span></div>
                    <div class="menu-item"><img
                            src="{{ asset('icon_main_menu/icons8-graph-report-100.png') }}"><span>รายงาน
                            Backup</span></div>
                </div>
            </div>

            <div class="card">
                <h3>ข้อมูลการแจ้งซ่อม / Project</h3>
                <div class="menu-grid">
                    <div class="menu-item" id="job-sub" data-url="{{ route('itservice.index') }}"><img
                            src="{{ asset('icon_main_menu/icons8-computer-support-100.png') }}"><span>งาน
                            Support</span>
                        <input type="hidden" name="JOB_GENERAL" value="GENERAL">
                    </div>
                    <div class="menu-item"><img
                            src="{{ asset('icon_main_menu/icons8-problem-100.png') }}"><span>สาเหตุ-ปัญหา</span></div>

                    <div class="menu-item" id="job-proj" data-url="{{ route('itservice.index') }}"><img
                            src="{{ asset('icon_main_menu/icons8-project-100.png') }}"><span>งาน
                            Project</span>
                        <input type="hidden" name="JOB_PROJECT" value="PROJECT">
                    </div>
                    <div class="menu-item" id="dash-icon" data-url="{{ route('report_graph.view') }}"><img
                            src="{{ asset('icon_main_menu/icons8-dashboard-64.png') }}"><span>Dashboard</span>
                    </div>
                </div>
            </div>

            <div class="card" style="display: none;">
                <h3>ข้อมูลอุปกรณ์ IT</h3>
                <div class="menu-grid">
                    <div class="menu-item"><img src="icons/pc.png"><span>อุปกรณ์ IT</span></div>
                    <div class="menu-item"><img src="icons/category.png"><span>ประเภทอุปกรณ์</span></div>
                    <div class="menu-item"><img src="icons/borrow.png"><span>ยืมคืนอุปกรณ์</span></div>
                    <div class="menu-item"><img src="icons/print.png"><span>พิมพ์สติ๊กเกอร์</span></div>
                    <div class="menu-item"><img src="icons/report2.png"><span>รายงานอุปกรณ์</span></div>
                </div>
            </div>

            <div class="card" style="display: none;">
                <h3>ข้อมูลทรัพย์สิน</h3>
                <div class="menu-grid">
                    <div class="menu-item"><img src="icons/asset.png"><span>Fixed Asset</span></div>
                    <div class="menu-item"><img src="icons/location.png"><span>สถานที่ Location</span></div>
                </div>
            </div>

            <div class="card" style="display: none;">
                <h3>รายงานทรัพย์สิน</h3>
                <div class="menu-grid">
                    <div class="menu-item"><img src="icons/print.png"><span>พิมพ์สติ๊กเกอร์</span></div>
                    <div class="menu-item"><img src="icons/chart.png"><span>รายงาน Asset</span></div>
                    <div class="menu-item"><img src="icons/transfer.png"><span>ใบโอนย้าย</span></div>
                    <div class="menu-item"><img src="icons/box-check.png"><span>รายงานตรวจนับ<br>ทรัพย์สิน</span></div>
                </div>
            </div>
        </div>
    @endif



    <script>
        const permission = "{{ Cookie::get('permission') }}";
        if (permission === 'USER') {
            document.getElementById('job-sub').addEventListener('click', function() {
                const job_status = document.querySelector('input[name="JOB_GENERAL"]').value;
                const baseUrl = this.dataset.url;
                const url = `${baseUrl}?job_status=${encodeURIComponent(job_status)}`;
                window.location.href = url;
            });

            document.getElementById('dash-icon').addEventListener('click', function() {
                const job_status = document.querySelector('input[name="JOB_GENERAL"]').value;
                const baseUrl = this.dataset.url;
                const url = `${baseUrl}?job_status=${encodeURIComponent(job_status)}`;
                window.location.href = url;
            });

        } else {
            document.getElementById('job-sub').addEventListener('click', function() {
                const job_status = document.querySelector('input[name="JOB_GENERAL"]').value;
                const baseUrl = this.dataset.url;
                const url = `${baseUrl}?job_status=${encodeURIComponent(job_status)}`;
                window.location.href = url;
            });

            document.getElementById('job-proj').addEventListener('click', function() {
                const job_status = document.querySelector('input[name="JOB_PROJECT"]').value;
                const baseUrl = this.dataset.url;
                const url = `${baseUrl}?job_status=${encodeURIComponent(job_status)}`;
                window.location.href = url;
            });
            document.getElementById('dash-icon').addEventListener('click', function() {
                const job_status = document.querySelector('input[name="JOB_PROJECT"]').value;
                const baseUrl = this.dataset.url;
                const url = `${baseUrl}?job_status=${encodeURIComponent(job_status)}`;
                window.location.href = url;
            });

        }
    </script>
</body>

</html>
