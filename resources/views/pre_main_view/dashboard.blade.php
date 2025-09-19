<!-- Dashboard Page - Light Theme - No Bootstrap -->
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PM System</title>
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

        .navbar-left {
            font-size: 20px;
            font-weight: bold;
            color: #00bcd4;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .username {
            font-weight: bold;
            color: #333;
        }

        .logout {
            background-color: #00bcd4;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout:hover {
            background-color: #e45050;
        }

        .dashboard-container {
            padding: 40px;
        }

        .summary-boxes {
            display: flex;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .summary-item {
            flex: 1 1 200px;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .summary-item h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #00bcd4;
        }

        .summary-item .count {
            font-size: 32px;
            font-weight: bold;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .menu-item {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            transition: background 0.3s ease, color 0.3s ease;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid #ddd;
        }

        .menu-item:hover {
            background-color: #00bcd4;
            color: #fff;
        }

        .menu-item span {
            display: block;
            font-size: 16px;
            margin-top: 8px;
            font-weight: bold;
        }

        .recent-section {
            display: flex;
            gap: 24px;
            margin-bottom: 40px;
        }

        .recent-group {
            flex: 1;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .recent-group h3 {
            margin-bottom: 16px;
            color: #00bcd4;
        }

        .recent-group ul {
            list-style: none;
            padding-left: 0;
        }

        .recent-group li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        .recent-group li:last-child {
            border-bottom: none;
        }

        .view-all {
            margin-top: 16px;
            display: inline-block;
            color: #00bcd4;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

@if (session('success'))
    <x-alert type="success" :message="session('success')" />
@endif

<body>
    <div class="navbar">
        <div class="navbar-left">ระบบบำรุงรักษา PM</div>
        <div class="navbar-right">
            <span class="username">👤{{ Cookie::get('login_empname') }}</span>
            <form method="POST" action="{{ route('pm.logout') }}">
                @csrf
                <button class="logout" type="submit" name="logout">ออกจากระบบ</button>
            </form>
        </div>
    </div>
    <div class="dashboard-container">
        <div class="summary-boxes">
            <div class="summary-item">
                <h3>🆕งานใหม่</h3>
                <div class="count">5</div>
            </div>
            <div class="summary-item">
                <h3>🔧กำลังทำ</h3>
                <div class="count">3</div>
            </div>
            <div class="summary-item">
                <h3>✅เสร็จแล้ว</h3>
                <div class="count">10</div>
            </div>
            <div class="summary-item">
                <h3>⚠️ค้าง</h3>
                <div class="count">2</div>
            </div>
        </div>
        <div class="menu-grid">
            <div class="menu-item" id="mn-pm" onclick="check_menu('pm-plan')">
                <span>📋จัดการแผน PM</span>
            </div>
            <div class="menu-item" id="mn-ho" onclick="check_menu('holiday')">
                <span>📋จัดการวันหยุด</span>
            </div>
            <div class="menu-item" id="mn-check" onclick="check_menu('checklist')">
                <span>📋จัดการ รายการ/เกณฑ์ PM</span>
            </div>
            <div class="menu-item" id="check-pm" onclick="check_menu('check-pm')">
                <span>🛠ตรวจสอบ/PM</span>
            </div>
        </div>
        <div class="menu-grid">
            <div class="menu-item" id="mn-mc" onclick="check_menu('machine')">
                <span>📋รายการเครื่องจักร</span>
            </div>
            <div class="menu-item" id="result-pm" onclick="check_menu('result-pm')">
                <span>🛠ผล/PM</span>
            </div>
            <div class="menu-item" id="mn-report" onclick="check_menu('report')">
                <span>📊รายงาน</span>
            </div>
            <div class="menu-item" id="mn-user" onclick="check_menu('user')">
                <span>👥ผู้ใช้งาน</span>
            </div>
        </div>

        <div class="recent-section">
            <div class="recent-group">
                <h3>🆕งานใหม่</h3>
                <ul>
                    <li>MA25001234 | เครื่องบรรจุแนวนอน | 2025-07-31</li>
                    <li>MA25001235 | เครื่องซีลฟิล์ม | 2025-07-31</li>
                    <li>MA25001236 | เครื่องลำเลียง | 2025-07-30</li>
                </ul>
                <a href="#" class="view-all">ดูทั้งหมด →</a>
            </div>
            <div class="recent-group">
                <h3>🔧กำลังทำ</h3>
                <ul>
                    <li>MA25001220 | เครื่องห่อฟิล์ม | 2025-07-30</li>
                    <li>MA25001221 | เครื่องกวนผสม | 2025-07-30</li>
                    <li>MA25001222 | สายพานป้อนเข้า | 2025-07-30</li>
                </ul>
                <a href="#" class="view-all">ดูทั้งหมด →</a>
            </div>
            <div class="recent-group">
                <h3>⚠️งานค้าง</h3>
                <ul>
                    <li>MA25001190 | เครื่องปั่นแห้ง | 2025-07-29</li>
                    <li>MA25001191 | เครื่องซีลรั่ว | 2025-07-28</li>
                    <li>MA25001192 | ระบบลำเลียง | 2025-07-28</li>
                </ul>
                <a href="#" class="view-all">ดูทั้งหมด →</a>
            </div>
        </div>
    </div>

    <script>
        function check_menu(menu) {
            $link = "";
            switch (menu) {
                case 'pm-plan':
                    $link = "/pm-plan";
                    break;
                case 'holiday':
                    $link = "/pm-work-date";
                    break;
                case 'checklist':
                    $link = "/pm-checklist-dash";
                    break;
                case 'check-pm':
                    $link = "/check-pm";
                    break;
                case 'machine':
                    $link = "/pm-machine";
                    break;
                case 'history':
                    $link = "/pm-history";
                    break;
                case 'report':
                    $link = "/pm-report";
                    break;
                case 'user':
                    $link = "/pm-user";
                    break;
                case 'result-pm':
                    $link = "/result-pm";
                    break;
                default:
                    $link = "/";
            }
            // console.log($link);
            window.location.href = $link;
        }
    </script>
</body>

</html>
