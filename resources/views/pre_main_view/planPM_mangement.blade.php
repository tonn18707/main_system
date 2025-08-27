<!-- Page: Dashboard ตรวจสอบเครื่องจักร - PM System -->
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Sf1I5YcP9S0uZ1z5WlXhX7+fUO4p3xg2CvC2x4A59Z2VdQ/0YzS8m6dshj9pQZyG6XzDnyFZJ3drqXDbRQJY1w==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}
    <title>รายการตรวจสอบเครื่องจักร - PM System</title>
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
            margin: 40px 20px 20px 20px;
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
            width: 400px;
        }

        .search-bar input {
            padding: 10px 16px;
            width: 100%;
            max-width: 400px;
            border: 1px solid var(--line);
            border-radius: 8px;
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

        th,
        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #e0f7fa;
            color: #007c91;
        }

        tr:hover {
            background-color: #f1f1f1;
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

        .filter button,
        .add-plan-pm-btn {
            margin-right: 6px;
            padding: 9px 12px;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-edit-item,
        .btn-detail,
        .btn-list {
            margin-right: 6px;
            padding: 9px 12px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-detail:hover,
        .btn-list:hover {
            background: #00a3b8;
            color: white;
        }

        .btn-delete {
            margin-right: 6px;
            padding: 9px 12px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-check {
            background-color: #4caf50;
            color: white;
        }

        .btn-edit-item {
            background-color: #2196f3;
            color: white;
        }

        .add-plan-pm-btn {
            background-color: #00bcd4;
            color: white;
        }

        .add-plan-pm-btn:hover {
            background-color: #2196f3;
            color: white;
        }

        .btn-delete {
            background-color: #f44336;
            color: white;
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
            z-index: 20;
            overflow-y: auto;
            height: 100vh;
        }

        #machineDetailPanel::-webkit-scrollbar {
            display: none;
        }

        #machineDetailPanel.active {
            top: 20px;
        }

        /* ===== Panel Scope ===== */
        #machineDetailPanel {
            --panel-bg: #ffffff;
            --bg: #f7fafb;
            --text: #243b53;
            --muted: #6b7c93;
            --primary: #00bcd4;
            --primary-600: #00a3b8;
            --accent: #4cafaf;
            --danger: #f44336;
            --border: #e3e8ef;
            --radius: 12px;
            --shadow: 0 2px 12px rgba(16, 24, 40, .08);
            font: 500 15px/1.5 ui-sans-serif, system-ui, -apple-system, "Segoe UI",
                Roboto, "Helvetica Neue", Arial, "Noto Sans Thai", "Noto Sans", sans-serif;
            color: var(--text);
            background: var(--bg);
            padding: 12px;
        }

        /* กล่องหลัก */
        #machineDetailPanel .container-landing {
            width: 80%;
            margin: 24px auto;
            background: var(--panel-bg);
            padding: 28px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        /* หัวเรื่อง + ปุ่มปิด */
        #machineDetailPanel h1 {
            color: var(--primary);
            margin: 0 0 16px;
            font-weight: 800;
            letter-spacing: .2px;
        }

        #machineDetailPanel .closes {
            display: flex;
            justify-content: flex-end;
        }

        #machineDetailPanel .btn-close-panel {
            display: inline-block;
            margin-bottom: 16px;
            background: var(--danger);
            color: #fff;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            font-weight: 700;
            cursor: pointer;
        }

        /* ฟอร์มและคอนโทรล */
        #machineDetailPanel .form-group {
            margin-bottom: 16px;
        }

        #machineDetailPanel label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text);
        }

        #machineDetailPanel input[type="text"],
        #machineDetailPanel input[type="date"],
        #machineDetailPanel input[type="datetime-local"],
        #machineDetailPanel input[type="number"],
        #machineDetailPanel select,
        #machineDetailPanel textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            font-size: 15px;
            transition: border .2s, box-shadow .2s, background .2s;
        }

        #result_check {
            width: 14% !important;
        }

        #machineDetailPanel textarea {
            resize: vertical;
            /* min-height: 80px; */
        }

        #machineDetailPanel input:focus,
        #machineDetailPanel select:focus,
        #machineDetailPanel textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 188, 212, .25);
        }

        /* จัดเลย์เอาต์กลุ่มหัวฟอร์ม และบล็อกย่อย */
        #machineDetailPanel .head-group {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        #machineDetailPanel .head-group .form-group {
            min-width: 220px;
        }

        /* โซน recheck */
        #machineDetailPanel #recheck_section {
            border: 1px dashed var(--border);
            background: #fafcff;
            padding: 12px;
            border-radius: 12px;
        }

        /* ปุ่ม submit */
        #machineDetailPanel button[type="submit"] {
            background: var(--accent);
            color: #fff;
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .02s;
        }

        #machineDetailPanel button[type="submit"]:hover {
            background: #3aa3a3;
        }

        #machineDetailPanel button[type="submit"]:active {
            transform: translateY(1px);
        }

        /* ไฟล์อัปโหลด (ถ้าอยากให้ดูเรียบร้อยขึ้นเล็กน้อย) */
        #machineDetailPanel input[type="file"] {
            display: inline-block;
            padding: 8px;
            border: 1px dashed var(--border);
            border-radius: 8px;
            background: #fff;
        }



        /* หัวคอลัมน์ของเกณฑ์ */
        #machineDetailPanel .criteria-header {
            display: grid;
            grid-template-columns: 97px 1.6fr 1.5fr 93px 170px 50px;
            gap: 10px;
            margin: 8px 0 6px;
            color: var(--muted);
            font-weight: 800;
        }

        /* รายการเกณฑ์แต่ละแถว */
        #machineDetailPanel .crit-row {
            display: grid;
            grid-template-columns: 80px 1.6fr 1.6fr 50px 170px 50px;
            gap: 10px;
            align-items: start;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            margin-bottom: 8px;
        }

        #machineDetailPanel .crit-row .no {
            padding-top: 6px;
            color: var(--muted);
            white-space: nowrap;
        }

        #machineDetailPanel .crit-row .w100 {
            width: 100%;
        }

        #machineDetailPanel .crit-row .col-action {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        #machineDetailPanel .crit-row .btn-delete {
            padding: 8px 12px;
            border-radius: 10px;
            border: 0;
            background: var(--danger);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        /* ให้ select/inputs สูงใกล้เคียงกัน */
        #machineDetailPanel .crit-row select,
        #machineDetailPanel .crit-row input[type="date"],
        #machineDetailPanel .crit-row input[type="number"] {
            height: 40px;
        }

        /* Responsive */
        @media (max-width: 1100px) {
            #machineDetailPanel .criteria-header {
                display: none;
                /* ซ่อนหัวคอลัมน์บนจอแคบ */
            }

            #machineDetailPanel .crit-row {
                grid-template-columns: 1fr;
                /* เรียงลง */
            }

            #machineDetailPanel .crit-row .no {
                padding-top: 0;
            }

            #machineDetailPanel .crit-row .col-action {
                justify-content: flex-start;
            }
        }


        #machineDetailPanel .dropdown-list {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: var(--shadow);
            z-index: 50;
            max-height: 300px;
            overflow: auto;
        }

        #machineDetailPanel .dropdown-item {
            display: grid;
            grid-template-columns: 140px 1fr 1fr;
            gap: 10px;
            padding: 10px 12px;
            cursor: pointer;
            align-items: center;
        }

        #machineDetailPanel .dropdown-item:hover {
            background: #f7fafb;
        }

        #machineDetailPanel .dropdown-item .a-no {
            font-weight: 800;
            color: var(--primary);
        }

        #machineDetailPanel .dropdown-empty {
            padding: 10px 12px;
            color: var(--muted);
        }

        #mc-name input {
            width: 450px !important;
        }

        #machineDetailPanel input[readonly] {
            background-color: #ddd;
            color: #555;
            cursor: not-allowed;
        }

        #machineDetailPanel .btn-secondary {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f0f4f8;
            color: var(--text);
            font-weight: 700;
            cursor: pointer;
            margin-right: 6px;
        }

        #machineDetailPanel .btn-secondary:hover {
            background: #e6eef5;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            text-align: center;
        }

        #head-list button {}


        @media (max-width: 900px) {
            #machineDetailPanel .dropdown-item {
                grid-template-columns: 1fr;
            }
        }


        /* Responsive */
        @media (max-width: 900px) {
            #machineDetailPanel .container-landing {
                padding: 22px;
            }

            #machineDetailPanel .head-group {
                gap: 16px;
            }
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

        :root {
            --panel: #ffffff;
            --ink: #0f172a;
            --muted: #475569;
            --line: #e2e8f0;
            --accent: #2563eb;
            --danger: #ef4444;
        }

        * {
            box-sizing: border-box
        }

        /* === Machine Edit Panel: slide โดยใช้ top === */
        #machineEditPanel {
            position: fixed;
            top: -250%;
            /* ซ่อนนอกจอ */
            /* left: 50%; */
            transform: translateX(-50%);
            width: 90%;
            height: 100vh;
            background: transparent;
            padding: 30px;
            border-radius: 12px;
            transition: top 0.4s ease;
            /* ตัวทำ slide */
            z-index: 20;
            overflow-y: auto;
        }

        #machineEditPanel::-webkit-scrollbar {
            display: none;
        }

        #machineEditPanel.active {
            top: 20px;
            /* ตำแหน่งตอนเปิด */
        }

        /* โครงใน panel (ใช้ชุดเดียวกับของคุณได้เลย) */
        #machineEditPanel .container-landing {
            background: var(--panel, #fff);
            border-radius: 16px;
            padding: 18px 20px;
            margin: 12px auto;
            width: min(1100px, 96vw);
            box-shadow: 0 10px 30px rgba(2, 6, 23, .08);
        }

        /*  */

        #machineEditPanel h1 {
            font-size: 22px;
            margin: 0 0 12px;
            color: var(--ink)
        }

        #machineEditPanel tbody input[type="text"],
        #machineEditPanel tbody input[type="date"],
        #machineEditPanel tbody input[type="datetime-local"],
        #machineEditPanel tbody input[type="number"],
        #machineEditPanel tbody select,
        #machineEditPanel tbody textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
            font-size: 15px;
            transition: border .2s, box-shadow .2s, background .2s;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 220px
        }

        .form-group label {
            font-weight: 600;
            color: var(--muted);
            font-size: 14px
        }

        .form-group input[type="text"],
        .form-group input[type="date"],
        .form-group input[type="number"],
        .form-group input[type="file"],
        .form-group select {
            height: 38px;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 8px 10px;
            outline: none;
            transition: border-color .15s, box-shadow .15s
        }

        .form-group input[type="file"] {
            height: auto;
            padding: 8px
        }

        .form-group input:focus,
        .form-group select:focus,
        .search-bar input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15)
        }

        .btn-primary,
        .btn-secondary,
        .btn-close-panel {
            border: 0;
            border-radius: 10px;
            padding: 10px 14px;
            cursor: pointer;
            font-weight: 600;
            box-shadow: 0 1px 0 rgba(0, 0, 0, .03)
        }

        .btn-primary {
            background: var(--accent);
            color: #fff
        }

        .btn-primary:hover {
            filter: brightness(1.03)
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #0f172a
        }

        .btn-close-panel {
            background: var(--danger);
            color: #fff
        }

        fieldset {
            border: 1px solid var(--line);
            border-radius: 12px
        }

        legend {
            color: var(--muted);
            font-weight: 600
        }

        /* PM items table */
        .pm-list {
            width: 100%
        }

        .pm-table-wrap {
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: auto;
            max-height: 360px
        }

        .pm-list table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0
        }

        .pm-list th,
        .pm-list td {
            padding: 8px 10px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle
        }

        .pm-list th {
            position: sticky;
            top: 0;
            background: #f8fafc;
            z-index: 1;
            text-align: left;
            font-size: 13px;
            color: #334155
        }

        .pm-list tbody tr:hover {
            background: #f9fafb
        }

        .pm-list thead .head-input-row th {
            background: #f8fafc
        }

        .pm-list thead input {
            width: 100%;
            height: 32px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 6px 8px;
            background: #fff
        }

        .pm-list input {
            width: 100%;
            border: 0;
            background: transparent;
            padding: 4px 0;
            height: 30px
        }

        .pm-list input:read-only {
            color: #111827
        }

        /* PM items (form inputs) */
        .pm-repeater {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px;
            max-height: 360px;
            overflow: auto
        }

        .pm-item {
            display: grid;
            grid-template-columns: 160px 260px 90px 1fr auto;
            gap: 12px;
            align-items: center;
            border-bottom: 1px solid var(--line);
            padding: 8px 0
        }

        .pm-item:first-child {
            border-top: 0
        }

        .pm-item .form-group {
            min-width: 0
        }

        .pm-toolbar {
            display: flex;
            gap: 8px;
            margin: 10px 0
        }

        .btn-remove {
            background: #fee2e2;
            color: #991b1b
        }

        @media (max-width:900px) {
            .pm-item {
                grid-template-columns: 1fr;
            }
        }

        /* แยกกลุ่ม checkid: ใส่ class ".grp-start" ให้แถวแรกของแต่ละกลุ่ม */
        .pm-list tr.grp-start td {
            border-top: 2px solid #94a3b8
        }

        /* คุมความกว้างคอลัมน์ */
        .pm-list td:nth-child(1) {
            width: 140px
        }

        .pm-list td:nth-child(2) {
            width: 260px
        }

        .pm-list td:nth-child(3) {
            width: 90px
        }

        .pm-list td:nth-child(4) {
            width: auto
        }

        /* preview images */
        img[id^="preview_pic_"] {
            border: 1px dashed var(--line);
            border-radius: 10px;
            background: #f8fafc;
            max-height: 120px
        }

        @media (max-width:640px) {
            .form-group {
                min-width: 100%
            }

            .pm-table-wrap {
                max-height: 260px
            }
        }

        .tabs {
            display: flex;
            gap: 8px;
            margin: 8px 0 12px
        }

        .tab {
            background: #f1f5f9;
            color: #0f172a;
            border: 0;
            border-radius: 10px;
            padding: 8px 12px;
            cursor: pointer;
            font-weight: 600
        }

        .tab.active {
            background: var(--accent);
            color: #fff
        }

        .tab-panel {
            display: none
        }

        .tab-panel.active {
            display: block
        }

        .hidden {
            display: none
        }

        /* Year table styles */
        .year-toolbar {
            display: flex;
            gap: 8px;
            margin: 10px 0;
            flex-wrap: wrap
        }

        .year-table-wrap {
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: auto;
            max-height: 460px
        }

        .year-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0
        }

        .year-table th,
        .year-table td {
            padding: 8px 10px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle
        }

        .year-table th {
            position: sticky;
            top: 0;
            background: #f8fafc;
            z-index: 1;
            text-align: left;
            font-size: 13px;
            color: #334155
        }

        .closes {
            display: flex;
            justify-content: space-between;
            /* แบ่งซ้าย-ขวา */
            align-items: center;
            /* ให้อยู่กลางแนวตั้ง */
            padding: 8px 16px;
        }

        .closes h1 {
            margin: 0;
            font-size: 20px;
        }

        .btn-close-panel {
            background: #f44336;
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }



        .head-sec {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }


        #search-below .form-group input[type="text"],
        #search-below .form-group input[type="date"],
        #search-below .form-group input[type="number"],
        #search-below .form-group input[type="file"],
        #search-below .form-group select {
            width: 300px;
        }

        .btn-search button {
            padding: 5px 12px;
            font-size: 16px;
            background: #00bcd4;
            color: #fff;
            width: 100px;
        }

        .search-bar input:focus {
            outline: none !important;
        }

        .asset-search input[type="text"] {
            width: 220px;
            margin-right: 20px;
        }

        input[readonly] {
            background-color: #e0e0e0;
            /* สีเทาอ่อน */
        }
    </style>
</head>

<body>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif
    <div class="container">
        <div class="head-sec">
            <h1>📋ระบบจัดการแผนการ PM เครื่องจักร</h1>
            <div class="add-pm-plan">
                {{-- <label for=""><br></label> --}}
                <button class="add-plan-pm-btn" onclick="showDetail()">เพิ่มแผนการตรวจสอบเครื่องจักร</button>
            </div>
        </div>
        <div class="filter" style="display: flex; width:100%; gap: 30px;">
            <div class="search-box" style="display: flex;">
                <div class="form-group">
                    <label for="">รหัสเครื่องจักร</label>
                    <div class="asset-search">
                        <input type="text" name="input-sch" placeholder="รหัสเครื่องจักร">
                    </div>
                </div>
                <div class="search-bar" style="margin-right: 20px;">
                    <label for="">ค้นหา</label>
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
        <table id="checkTable">
            <thead>
                <tr>
                    <th>รหัสเครื่อง</th>
                    <th>ชื่อเครื่องจักร</th>
                    <th>รายการตวจเช็ค</th>
                    <th>หัวข้อที่</th>
                    <th>เกณฑ์การตรวจสอบ</th>
                    <th>วันที่แผนตรวจสอบ</th>
                    {{-- <th>วันที่ตรวจจริง</th> --}}
                    <th>วันที่ล่าช้า</th>
                    <th>ผลการตรวจสอบ</th>
                    <th>หมายเหตุการตรวจสอบ</th>
                    {{-- <th>รูปก่อนแก้ไข 1</th>
                    <th>รูปก่อนแก้ไข 2</th>
                    <th>รูปหลังแก้ไข 1</th>
                    <th>รูปหลังแก้ไข 2</th> --}}
                    <th>ผู้ตรวจสอบ</th>
                    <th>สถานะ PM</th>
                    <th>สถานที่</th>
                    {{-- <th>รอบการ PM(วัน)</th> --}}
                    <th>เลื่อนวันตรวจสอบ</th>
                    <th>หมายเหตุเลื่อนวันตรวจสอบ</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($machines))
                    @foreach ($machines as $row)
                        <tr>
                            <td>{{ $row->asset_no }}</td>
                            <td>{{ $row->asset_name ?? '-' }}</td>
                            <td>{{ $row->check_name ?? '-' }}</td>
                            <td>{{ $row->item_no ?? '-' }}</td>
                            <td>{{ $row->criteria_name ?? '-' }}</td>
                            <td style="width: 110px;">
                                {{ $row->plan_date ? \Carbon\Carbon::parse($row->plan_date)->timezone('Asia/Bangkok')->format('d-m-Y') : '-' }}
                                <br>
                                {{ $row->plan_date ? \Carbon\Carbon::parse($row->plan_date)->timezone('Asia/Bangkok')->format('H:i') : '-' }}
                            </td>
                            {{-- <td style="width: 110px;">
                                {{ $row->pm_date ? \Carbon\Carbon::parse($row->pm_date)->timezone('Asia/Bangkok')->format('d-m-Y') : '-' }}
                                <br>
                                {{ $row->pm_date ? \Carbon\Carbon::parse($row->pm_date)->timezone('Asia/Bangkok')->format('H:i') : '-' }}
                            </td> --}}
                            <td>{{ $row->late_date ?? '-' }}</td>
                            <td>{{ $row->result_check ?? '-' }}</td>
                            <td>{{ $row->remark ?? '-' }}</td>
                            {{-- <td>{{ $row->pic_1 ?? '-' }}</td>
                            <td>{{ $row->pic_2 ?? '-' }}</td>
                            <td>{{ $row->pic_3 ?? '-' }}</td>
                            <td>{{ $row->pic_4 ?? '-' }}</td> --}}
                            <td>{{ $row->officer_name ?? '-' }}</td>
                            <td>{{ $row->status_text ?? '-' }}</td>
                            <td>{{ $row->location ?? '-' }}</td>
                            {{-- <td>{{ $row->frequency ?? '-' }}</td> --}}
                            <td>{{ $row->adjusted_days ?? '-' }}</td>
                            <td>{{ $row->adjust_reason ?? '-' }}</td>
                            <td class="actions">
                                <div class="act-btn" style="display: flex;">
                                    <button type="button" class="btn-edit-item" data-asset-no="{{ $row->asset_no }}"
                                        data-plan-date="{{ $row->plan_date ? \Carbon\Carbon::parse($row->plan_date)->timezone('Asia/Bangkok')->toDateString() : '' }}"
                                        data-checkid="{{ $row->checkid }}" data-item-no="{{ $row->item_no }}">
                                        แก้ไข
                                    </button>
                                    <button class="btn-delete" data="">ลบ</button>
                                </div>
                                {{-- <button class="btn-check" type="button"
                                    onclick="showDetail('{{ $row->asset_no }}'">
                                    ตรวจสอบ
                                </button> --}}
                            </td>
                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>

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
            <h1>🔧 เพิ่มแผนการ PM</h1>
            <form method="POST" action="{{ route('api.insert-plan') }}">
                @csrf

                {{-- กลุ่ม: เครื่องจักร / แผนวันที่ --}}
                <div style="display:flex;gap:16px;flex-wrap:wrap;" id="head-list">
                    <div class="form-group">
                        <label>วันที่เริ่ม</label>
                        <input type="date" name="start_date" required>
                    </div>
                    <div class="form-group">
                        <label>วันที่สิ้นสุด</label>
                        <input type="date" name="end_date" required>
                    </div>
                    <div class="form-group">
                        <label>ประเภทการคำนวณแผน</label>
                        <select name="type_cal_date" class="sel-checkid" required>
                            <option selected>-- เลือก --</option>
                            <option value="date">คำนวณตามวันที่</option>
                            <option value="month">คำนวณรายเดือน</option>
                            <option value="year">คำนวณรายปี</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>จำนวนเครื่องต่อวัน</label>
                        <select name="type_cal_mc" class="sel-checkid" required>
                            <option selected>-- เลือก --</option>
                            <option value="1">1 เครื่อง/วัน</option>
                            <option value="2">2 เครื่อง/วัน</option>
                            <option value="3">3 เครื่อง/วัน</option>
                            <option value="4">4 เครื่อง/วัน</option>
                            <option value="5">5 เครื่อง/วัน</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit">บันทึกแผน PM</button>
                    </div>
                </div>
                <div class="head-group" style="display:flex; gap:25px; flex-wrap:wrap;">
                    <div id="assetSummary" style="margin:6px 0 0; font-weight:600; color:#475569;"></div>
                    <div id="masterList" class="pm-form-list"
                        style="display:flex;flex-direction:column;gap:12px; width: 100%;">
                    </div>
                </div>
                <!-- กล่องรวม "รายการ" ที่ถูกเพิ่ม -->
                <div id="itemsContainer"></div>
            </form>
        </div>
    </div>

    <div id="machineEditPanel">
        <div class="container-landing">
            <div class="closes">
                <h1>🔧 แก้ไขแผน PM</h1>
                <button class="btn-close-panel" type="button" onclick="hideDetail()">ปิด</button>
            </div>


            <div class="tabs">
                <button type="button" class="tab active" data-tab="item">แก้ไขตามรายการ</button>
                <button type="button" class="tab" data-tab="year">ปรับแผน PM ทั้งปี</button>
            </div>

            <!-- ถ้าจะ submit ผ่าน JS ให้เปลี่ยนเป็น button และใช้ data-action แทน action -->
            <section id="panel-item" class="tab-panel active">
                <form id="pmEditForm" method="POST" action="{{ route('api.update-to-list') }}">
                    @csrf
                    <!-- ถ้าคุณใช้ Blade/CSRf ให้แทรก <input type="hidden" name="_token" value="{{ csrf_token() }}"> -->
                    <div style="display:flex;gap:16px;flex-wrap:wrap;" id="head-list">
                        <div class="form-group">
                            <label for="f_asset_no">รหัสเครื่องจักร</label>
                            <input type="text" id="f_asset_no" name="asset_no" required readonly>
                        </div>
                        <div class="form-group">
                            <label for="f_asset_name">ชื่อเครื่องจักร</label>
                            <input type="text" id="f_asset_name" name="asset_name" required readonly>
                        </div>
                        {{-- <div class="form-group">
                            <label for="f_location">ที่ตั้ง</label>
                            <input type="text" id="f_location" name="location">
                        </div> --}}
                        <div class="form-group">
                            <label for="f_plan_date">แผนวันที่</label>
                            <input type="date" id="f_plan_date" name="plan_date" required>
                            <input type="hidden" id="h_plan_date" name="h_plan_date">
                        </div>
                        <div class="form-group">
                            <label for="f_pm_date">วัน PM จริง</label>
                            <input type="date" id="f_pm_date" name="pm_date" readonly>
                        </div>
                        {{-- <div class="form-group">
                            <label for="f_late_date">วันเลื่อน</label>
                            <input type="date" id="f_late_date" name="late_date">
                        </div> --}}
                        <div class="form-group">
                            <label for="f_frequency">รอบบำรุง (วัน)</label>
                            <input type="number" min="0" id="f_frequency" name="frequency"
                                inputmode="numeric" readonly>
                        </div>
                        <div class="form-group">
                            <label for="f_adjusted_days">ปรับเลื่อน (วัน)</label>
                            <input type="number" id="f_adjusted_days" name="adjusted_days" inputmode="numeric"
                                readonly>
                        </div>
                        <div class="form-group" style="min-width:240px;">
                            <label for="f_adjust_reason">เหตุผลการเลื่อน</label>
                            <input type="text" id="f_adjust_reason" name="adjust_reason">
                        </div>
                    </div>

                    <!-- รายการตรวจสอบ (แถวต่อรายการ) -->
                    <div class="head-group" style="display:flex; gap:25px; flex-wrap:wrap;">
                        <div class="form-group" style="flex:1 1 100%;">
                            <label>รายการตรวจสอบ</label>
                            <div class="pm-list">
                                <div class="pm-item">
                                    <div class="form-group">
                                        <label>รหัสรายการ</label>
                                        <input type="text" id="f_checkid" name="checkid" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>รายการ</label>
                                        <input type="text" id="f_check_name" name="check_name" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>หัวข้อ</label>
                                        <input type="number" id="f_item_no" name="item_no" readonly>
                                    </div>
                                    <div class="form-group" style="flex:1">
                                        <label>เกณฑ์การตรวจสอบ</label>
                                        <input type="text" id="f_criteria_name" name="criteria_name" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ผลการตรวจ / สเตตัส -->
                    <div style="display:flex;gap:16px;flex-wrap:wrap;">
                        <div class="form-group">
                            <label for="f_result_check">ผลการตรวจ</label>
                            <select id="f_result_check" name="result_check">
                                <option value="">-- เลือก --</option>
                                <option value="PASS">ผ่าน</option>
                                <option value="WARN">พบข้อควรระวัง</option>
                                <option value="FAIL">ไม่ผ่าน</option>
                            </select>
                        </div>
                        <div class="form-group" style="min-width:260px;">
                            <label for="f_remark">หมายเหตุ</label>
                            <input type="text" id="f_remark" name="remark">
                        </div>
                        <div class="form-group">
                            <label for="f_plan_status">สถานะแผน</label>
                            <select id="f_plan_status" name="plan_status">
                                <option value="">-- เลือก --</option>
                                <option value="Y">ตรวจสอบแล้ว</option>
                                <option value="N">รอตรวจสอบ</option>
                            </select>
                        </div>
                    </div>

                    <!-- เจ้าหน้าที่ -->
                    <div style="display:flex;gap:16px;flex-wrap:wrap;">
                        <div class="form-group">
                            <label for="f_officer_id">รหัสช่าง/ผู้ตรวจ</label>
                            <input type="text" id="f_officer_id" name="officer_id">
                        </div>
                        <div class="form-group">
                            <label for="f_officer_name">ชื่อช่าง/ผู้ตรวจ</label>
                            <input type="text" id="f_officer_name" name="officer_name">
                        </div>
                    </div>

                    <!-- รูปภาพ -->
                    <div style="display:flex;gap:16px;flex-wrap:wrap;">
                        <div class="form-group">
                            <label for="f_pic_1">รูปก่อนตรวจ 1</label>
                            <input type="file" id="f_pic_1" name="pic_1" accept="image/*">
                            <img id="preview_pic_1" alt=""
                                style="max-height:120px;display:block;margin-top:6px;">
                        </div>
                        <div class="form-group">
                            <label for="f_pic_2">รูปก่อนตรวจ 2</label>
                            <input type="file" id="f_pic_2" name="pic_2" accept="image/*">
                            <img id="preview_pic_2" alt=""
                                style="max-height:120px;display:block;margin-top:6px;">
                        </div>
                        <div class="form-group">
                            <label for="f_pic_3">รูปที่รูปหลังตรวจ 1</label>
                            <input type="file" id="f_pic_3" name="pic_3" accept="image/*">
                            <img id="preview_pic_3" alt=""
                                style="max-height:120px;display:block;margin-top:6px;">
                        </div>
                        <div class="form-group">
                            <label for="f_pic_4">รูปที่รูปหลังตรวจ 2</label>
                            <input type="file" id="f_pic_4" name="pic_4" accept="image/*">
                            <img id="preview_pic_4" alt=""
                                style="max-height:120px;display:block;margin-top:6px;">
                        </div>
                    </div>

                    <!-- รอบตรวจซ้ำ -->
                    <fieldset style="border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-top:10px;">
                        <legend style="padding:0 6px;">ทวนสอบ</legend>
                        <div style="display:flex;gap:16px;flex-wrap:wrap;">
                            <div class="form-group">
                                <label for="f_recheck_by">ตรวจซ้ำโดย</label>
                                <input type="text" id="f_recheck_by" name="recheck_by" readonly>
                            </div>
                            <div class="form-group">
                                <label for="f_recheck_date">วันที่ตรวจซ้ำ</label>
                                <input type="date" id="f_recheck_date" name="recheck_date">
                            </div>
                            <div class="form-group" style="min-width:260px;">
                                <label for="f_remark_recheck">หมายเหตุตรวจซ้ำ</label>
                                <input type="text" id="f_remark_recheck" name="remark_recheck">
                            </div>
                            <div class="form-group">
                                {{-- <label for="f_recheck_modify_by">แก้ไขผลโดย</label> --}}
                                <input type="hidden" id="f_recheck_modify_by" name="recheck_modify_by">
                            </div>
                        </div>
                    </fieldset>

                    <!-- Audit (อ่านอย่างเดียว) -->

                    {{-- <legend style="padding:0 6px;">Audit</legend> --}}
                    <div style="display:flex;gap:16px;flex-wrap:wrap;">
                        <div class="form-group">
                            {{-- <label for="f_created_at">สร้างเมื่อ</label> --}}
                            <input type="hidden" id="f_created_at" name="created_at" readonly>
                        </div>
                        <div class="form-group">
                            {{-- <label for="f_updated_at">แก้ไขเมื่อ</label> --}}
                            <input type="hidden" id="f_updated_at" name="updated_at" readonly>
                        </div>
                        <div class="form-group">
                            {{-- <label for="f_create_by">สร้างโดย</label> --}}
                            <input type="hidden" id="f_create_by" name="create_by" readonly>
                        </div>
                        <div class="form-group">
                            {{-- <label for="f_modify_by">แก้ไขโดย</label> --}}
                            <input type="hidden" id="f_modify_by" name="modify_by" readonly>
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:14px;">
                        <button type="submit" class="btn-primary" id="btnSaveEdit">บันทึก</button>
                        <button type="button" class="btn-secondary" onclick="hideDetail()">ยกเลิก</button>
                    </div>
                </form>
            </section>
            <!-- Year/Bulk Panel -->
            <section id="panel-year" class="tab-panel">
                <form id="pmYearForm" method="POST" action="{{ route('api.update-range') }}">
                    <div class="year-toolbar">
                        <div class="form-group" style="min-width:220px">
                            <label>รหัสเครื่องจักร</label>
                            <input type="text" id="y_asset_no" name="asset_no" placeholder="เช่น MC-001">
                        </div>
                        <div class="form-group" style="min-width:180px">
                            <label>เริ่มจาก</label>
                            <input type="date" id="range_from" name="from">
                        </div>
                        <div class="form-group" style="min-width:180px">
                            <label>ถึง</label>
                            <input type="date" id="range_to" name="to">
                        </div>
                        <div class="form-group" style="min-width:200px">
                            <label>เหตุผลการคำนวณใหม่</label>
                            <select id="recalc_reason" name="recalc_reason">
                                <option value="">-- เลือก --</option>
                                <option value="POWER_OUTAGE">ไฟดับ</option>
                                <option value="EMERGENCY_SHUTDOWN">เครื่องหยุดฉุกเฉิน</option>
                                <option value="PARTS_DELAY">อะไหล่ล่าช้า</option>
                                <option value="MANPOWER">ทีมไม่พร้อม</option>
                                <option value="OTHER">อื่น ๆ</option>
                            </select>
                        </div>
                        <div class="form-group" style="min-width:240px;flex:1">
                            <label>หมายเหตุ</label>
                            <input type="text" id="recalc_note" name="recalc_note"
                                placeholder="รายละเอียดเพิ่มเติม (ถ้ามี)">
                        </div>
                        <div class="form-group" style="min-width:120px">
                            <label>ประเภทวันเลื่อน</label>
                            <select name="type_left_add_days" id="">
                                <option selected>-- เลือก --</option>
                                <option value="left_days">เลื่อนให้เร็วขึ้น</option>
                                <option value="add_days">เลื่อนออกไป</option>
                            </select>
                            {{-- <input type="number" id="shift_days" name="left_days"> --}}
                        </div>
                        <div class="form-group" style="min-width:120px">
                            <label>จำนวนวันที่เลื่อน</label>
                            <input type="number" id="shift_days" name="adjust_days">
                        </div>
                        {{-- <div style="display:flex;gap:8px;align-items:flex-end">
                            <button type="button" class="btn-secondary" id="btnQuick1Y">+1 ปีจากวันนี้</button>
                            <button type="button" class="btn-secondary" id="btnLoadRange">โหลดช่วง</button>
                            <button type="button" class="btn-secondary"
                                id="btnShiftSelected">เลื่อนที่เลือก</button>
                        </div> --}}
                    </div>

                    {{-- <div class="year-table-wrap">
                        <table class="year-table" id="pmTable">
                            <thead>
                                <tr>
                                    <th style="width:36px"><input type="checkbox" id="chkAll"></th>
                                    <th style="min-width:130px">plan_date</th>
                                    <th style="min-width:120px">checkid</th>
                                    <th style="min-width:200px">check_name</th>
                                    <th style="min-width:80px">item_no</th>
                                    <th style="min-width:200px">criteria_name</th>
                                    <th></th>
                                    <th style="min-width:120px">result_check</th>
                                    <th style="min-width:130px">pm_date</th>
                                    <th style="min-width:130px">late_date</th>
                                    <th style="min-width:130px">plan_status</th>
                                    <th style="min-width:220px">remark</th>
                                </tr>
                            </thead>
                            <tbody id="pmTbody"></tbody>
                        </table>
                    </div> --}}

                    <div style="display:flex;gap:12px;margin-top:14px;justify-content:flex-end">
                        <button type="submit" class="btn-primary" id="btnSaveYear">ยืนยันปรับแผน</button>
                    </div>
                </form>
            </section>
        </div>
    </div>


    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <!-- ===== Logic เพิ่ม/ลบ รายการ & เกณฑ์ + คำนวณ late_date + toggle recheck ===== -->
    {{-- insert script --}}
    <script>
        (function() {
            // ===== DOM refs =====
            const panel = document.getElementById('machineDetailPanel');
            const overlay = document.getElementById('overlay');
            const form = panel.querySelector('form');
            const masterList = document.getElementById('masterList');

            // ===== Config (Blade จะใส่ URL ให้) =====
            const API_ASSET = "{{ route('api.assets') }}";

            // ===== Local state/cache =====
            let checksCache = null; // cache รายการทั้งหมด
            let uiBound = false; // กัน bind event ซ้ำ

            // ===== Utils =====
            const escapeHtml = (s) => (s ?? '').toString()
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#039;');

            const fmtDateInput = (d) => {
                const y = d.getFullYear();
                const m = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                return `${y}-${m}-${day}`;
            };

            // ===== API =====
            async function fetchAllChecks() {
                const res = await fetch(API_ASSET, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) throw new Error('โหลดข้อมูลไม่สำเร็จ');
                // const data = await res.json();
                // console.log('✅ fetchAllChecks() ->', data);
                return res.json();
            }

            // คาดรูปแบบจาก API: {asset_no, asset_name, location|location_name, checkid, check_name, criteria:[...]}

            function normalizeAll(arr) {
                return (arr || []).map(x => ({
                    asset_no: x.asset_no || '',
                    asset_name: x.asset_name || '',
                    // location: x.location_name || x.location || '',
                    checkid: x.checkid || '',
                    check_name: x.check_name || '',
                    plan_status: x.plan_status || '',
                    criteria: Array.isArray(x.criteria) ? x.criteria : []
                }));
            }

            // ===== Renderers =====
            // 1) จัดกลุ่มจากแถว flat -> ต่อเครื่อง
            function groupByAsset(rowsFlat) {
                // console.log(rowsFlat);
                const map = new Map();
                rowsFlat.forEach(r => {
                    if (!map.has(r.asset_no)) {
                        map.set(r.asset_no, {
                            asset_no: r.asset_no,
                            asset_name: r.asset_name || '',
                            location: r.location || '',
                            checks: [],
                            _seen: new Set() // กันซ้ำ checkid ในเครื่องเดียวกัน
                        });
                    }
                    const g = map.get(r.asset_no);
                    if (!g._seen.has(r.checkid)) {
                        g.checks.push({
                            checkid: r.checkid,
                            check_name: r.check_name || '',
                            plan_status: r.plan_status || null
                        });
                        g._seen.add(r.checkid);
                    }

                });
                // ลบฟิลด์ช่วยก่อนส่งออก
                return Array.from(map.values()).map(a => {
                    delete a._seen;
                    return a;
                });
            }


            window.fetchCheckDetail = async function(assetNo, checkid) {
                const url =
                    `/api/check-detail?asset_no=${encodeURIComponent(assetNo)}&checkid=${encodeURIComponent(checkid)}`;
                const res = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) throw new Error('โหลดรายละเอียดไม่สำเร็จ');
                return res.json(); // { asset_no, checkid, check_name, criteria:[...] }
            };

            // 2) รายละเอียดของ "checkid" เดียว
            async function renderCheckDetail(asset, check, slot) {
                if (slot.dataset.loaded === '1') return;

                slot.innerHTML =
                    '<div class="detail-card" style="padding:10px;border:1px dashed #d0d7e1;border-radius:10px;">กำลังโหลด...</div>';
                try {
                    const data = await fetchCheckDetail(asset.asset_no, check.checkid);
                    const crit = data.criteria || [];
                    slot.innerHTML = `
                    <div class="detail-card" style="border:1px dashed #d0d7e1;border-radius:10px;padding:12px;">
                        <div style="font-weight:600;margin-bottom:8px;">
                        รายละเอียด ${escapeHtml(check.checkid)} — ${escapeHtml(check.check_name || data.check_name || '')}
                        (ทั้งหมด ${crit.length} รายการ)
                        </div>
                        <div style="overflow:auto;">
                        <table class="table" style="width:100%;border-collapse:collapse;">
                            <thead>
                            <tr>
                                <th style="text-align:center;padding:6px;border-bottom:1px solid #eee;">ข้อ</th>
                                <th style="text-align:center;padding:6px;border-bottom:1px solid #eee;">เกณฑ์การประเมิน</th>
                                <th style="text-align:center;padding:6px;border-bottom:1px solid #eee;white-space:nowrap;">รอบตรวจ (วัน)</th>
                            </tr>
                            </thead>
                            <tbody>
                            ${crit.map(c => `
                                                                                                                                                                                                                    <tr>
                                                                                                                                                                                                                        <td style="padding:6px;border-bottom:1px solid #f3f4f6;">${escapeHtml(c.item_no)}</td>
                                                                                                                                                                                                                        <td style="padding:6px;border-bottom:1px solid #f3f4f6;">${escapeHtml(c.criteria_name)}</td>
                                                                                                                                                                                                                        <td style="padding:6px;border-bottom:1px solid #f3f4f6;text-align:center;">${escapeHtml(c.frequency)}</td>
                                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                     `).join('')}
                            </tbody>
                        </table>
                        </div>
                    </div>
                    `;
                    slot.dataset.loaded = '1';
                } catch (e) {
                    console.error(e);
                    slot.innerHTML = '<div style="color:#c00;">โหลดรายละเอียดไม่สำเร็จ</div>';
                }
            }

            // 3) กล่อง checkid ภายในการ์ดเครื่อง
            function createCheckBox(asset, check) {
                // console.log();
                const box = document.createElement('div');
                box.className = 'check-box';
                box.style.border = '1px solid #e9edf3';
                box.style.borderRadius = '10px';
                box.style.padding = '10px';
                box.style.background = '#fafbfc';
                // box.style.display = 'none';
                box.innerHTML = `
                    <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                    <div class="form-group">
                        <label>รหัสรายการ</label>
                        <input type="text" value="${escapeHtml(check.checkid)}" readonly style="min-width:120px">
                    </div>
                    <div class="form-group" style="min-width:460px;">
                        <label>ชื่อรายการ</label>
                        <input type="text" value="${escapeHtml(check.check_name)}" readonly>
                    </div>
                    <div class="form-group">
                        <label>PM Plan ล่าสุด</label>
                        <input type="date"
                            name="last_pm[${escapeHtml(asset.asset_no)}][${escapeHtml(check.checkid)}]"
                            class="last-pm"
                            style="min-width:160px">
                    </div>
                    <div style="margin-left:auto;">
                    <button type="button" class="btn-detail" data-asset="${escapeHtml(asset.asset_no)}"
                    data-checkid="${escapeHtml(check.checkid)}">ดูรายละเอียด</button>
                    </div>
                    </div>
                    <div class="detail-slot" style="display:none;margin-top:10px;"></div>
                `;

                const btn = box.querySelector('.btn-detail');
                const slot = box.querySelector('.detail-slot');
                btn.addEventListener('click', async () => {
                    const showing = slot.style.display !== 'none';
                    if (showing) {
                        slot.style.display = 'none';
                        btn.textContent = 'ดูรายละเอียด';
                    } else {
                        renderCheckDetail(asset, check, slot);
                        slot.style.display = 'block';
                        btn.textContent = 'ซ่อนรายละเอียด';
                    }
                });

                return box;
            }



            // 4) การ์ดละ "เครื่องจักร"
            function createAssetCard(asset) {
                // console.log(asset);
                const nbsp = '\u00A0';
                const ps = asset.checks?.[0]?.plan_status ?? null;
                const labelHave = ps?.label_have ?? '—';
                const labelMissing = ps?.label_missing ?? '';

                const wrap = document.createElement('div');
                wrap.className = 'asset-card';
                wrap.style.border = '1px solid #e3e8ef';
                wrap.style.borderRadius = '12px';
                wrap.style.padding = '14px';


                wrap.innerHTML = `
                <div style="display:flex;gap:16px;flex-wrap:wrap;align-items:flex-end;margin-bottom:8px;">
                    <div class="form-group">
                    <label>รหัสเครื่อง</label>
                    <!-- ช่องโชว์: ไม่มี name -->
                    <input type="text" value="${escapeHtml(asset.asset_no)}" readonly style="min-width:160px">
                    <!-- ช่องส่งจริง: ซ่อนและทำเป็นอาเรย์ -->
                    <input type="hidden" name="assets[${escapeHtml(asset.asset_no)}][asset_no]"
                            value="${escapeHtml(asset.asset_no)}">
                    </div>

                    <div class="form-group" style="min-width:400px;">
                    <label>ชื่อเครื่องจักร</label>
                    <input type="text" value="${escapeHtml(asset.asset_name)}" readonly>
                    <input type="hidden" name="assets[${escapeHtml(asset.asset_no)}][asset_name]"
                            value="${escapeHtml(asset.asset_name)}">
                    </div>

                    <!-- ถ้ามี location ก็ซ่อนไว้เหมือนกัน -->
                    <input type="hidden" name="assets[${escapeHtml(asset.asset_no)}][location]"
                        value="${escapeHtml(asset.location || '')}">

                    <div class="form-group" style="min-width:400px; display:flex; gap:20px;">
                    <label>สถานะแผน : ${ps.label_have}</label>
                    <label>${ps.label_missing}</label>
                    </div>

                    <div style="margin-left:auto;">
                    <button type="button" class="btn-list">ดูรายการ</button>
                    </div>
                </div>

                <div class="checks-grid" style="display:none;gap:10px;"></div>
                `;


                const grid = wrap.querySelector('.checks-grid');
                asset.checks.forEach(check => grid.appendChild(createCheckBox(asset, check)));

                const btnList = wrap.querySelector('.btn-list');
                btnList.addEventListener('click', () => {
                    const open = grid.style.display !== 'none';
                    grid.style.display = open ? 'none' : 'grid';
                    btnList.textContent = open ? 'ดูรายการ' : 'ซ่อนรายการ';
                });

                return wrap;
            }

            // 5) เรนเดอร์ทั้งหมดลง #masterList
            function renderGroupedList(rowsFlat) {
                const assets = groupByAsset(rowsFlat);
                const masterList = document.getElementById('masterList');
                masterList.innerHTML = '';
                assets.forEach(asset => masterList.appendChild(createAssetCard(asset)));
            }


            // ===== Helpers on panel =====
            function bindUIOnce() {
                if (uiBound) return;
                uiBound = true;

                // type_cal_date -> ตั้งช่วงวันที่ให้
                const sel = panel.querySelector('select[name="type_cal_date"]');
                const start = panel.querySelector('input[name="start_date"]');
                const end = panel.querySelector('input[name="end_date"]');

                function setRange(type) {
                    const base = start?.value ? new Date(start.value + 'T00:00:00') : new Date();
                    if (type === 'month') {
                        const first = new Date(base.getFullYear(), base.getMonth(), 1);
                        const last = new Date(base.getFullYear(), base.getMonth() + 1, 0);
                        start.value = fmtDateInput(first);
                        end.value = fmtDateInput(last);
                    } else if (type === 'year') {
                        const first = new Date(base.getFullYear(), 0, 1);
                        const last = new Date(base.getFullYear(), 11, 31);
                        start.value = fmtDateInput(first);
                        end.value = fmtDateInput(last);
                    } else if (type === 'date') {
                        const now = new Date();
                        const last = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                        start.value = fmtDateInput(now);
                        end.value = fmtDateInput(last);
                    }
                }
                sel?.addEventListener('change', (e) => setRange(e.target.value));
                if (sel && ['month', 'year', 'date'].includes(sel.value)) setRange(sel.value);

                // validate ช่วงวันที่ก่อน submit
                form.addEventListener('submit', (e) => {
                    const s = start?.value,
                        t = end?.value;
                    if (!s || !t) {
                        e.preventDefault();
                        alert('กรุณากรอกช่วงวันที่ให้ครบ');
                        return;
                    }
                    if (new Date(s) > new Date(t)) {
                        e.preventDefault();
                        alert('วันที่เริ่มต้องไม่มากกว่าวันที่สิ้นสุด');
                        return;
                    }
                });

                // ปุ่มปิดพาเนล
                window.hideDetail = function() {
                    panel.classList.remove('active');
                    if (overlay) overlay.style.display = 'none';
                };
            }

            function openPanel() {
                panel.classList.add('active');
                if (overlay) overlay.style.display = 'block';
            }

            function updateAssetSummary(data) {
                const el = document.getElementById('assetSummary') || (() => {
                    const e = document.createElement('div');
                    e.id = 'assetSummary';
                    e.style.margin = '6px 0';
                    e.style.fontWeight = '600';
                    e.style.color = '#475569';
                    const head = document.querySelector('.head-group');
                    const ml = document.getElementById('masterList');
                    (head || ml.parentNode).insertBefore(e, ml);
                    return e;
                })();

                let totalAssets = 0,
                    totalChecks = 0;

                if (Array.isArray(data) && data.length && data[0]?.checks) {
                    // grouped: [{ asset_no, ..., checks:[...] }]
                    totalAssets = data.length;
                    totalChecks = data.reduce((s, a) => s + (a.checks?.length || 0), 0);
                } else {
                    // flat: [{ asset_no, checkid, ... }]
                    const assetNos = new Set(data.map(x => x.asset_no));
                    totalAssets = assetNos.size;
                    totalChecks = data.length;
                }
                const nbsp = '\u00A0';
                el.textContent =
                    `จำนวนเครื่องจักรทั้งหมดที่มีรายการ PM ${nbsp}${nbsp} ${totalAssets}  ${nbsp}${nbsp} เครื่อง`;
            }

            // ===== Public: เรียกตอนกดปุ่มเปิดพาเนล =====
            window.showDetail = async function() {
                openPanel();
                bindUIOnce();
                masterList.innerHTML = '<div class="dropdown-empty">กำลังโหลด...</div>';

                try {
                    if (!checksCache) {
                        const raw = await fetchAllChecks(); // ดึงข้อมูลจาก API
                        checksCache = normalizeAll(
                            raw); // ให้ผลเป็นแบบ grouped: [{asset_no,...,checks:[...]}, ...]
                    }
                    updateAssetSummary(checksCache);
                    renderGroupedList(checksCache);
                } catch (err) {
                    console.error(err);
                    masterList.innerHTML = '<div style="color:#c00;">โหลดข้อมูลไม่สำเร็จ</div>';
                }
            };

            // helper: สร้าง/คืน element สำหรับสรุปยอด



        })();
    </script>

    {{-- edit script --}}
    <script>
        (function() {
            function init() {
                // ===== Tabs =====
                const tabs = document.querySelectorAll('.tab');
                const panels = {
                    item: document.getElementById('panel-item'),
                    year: document.getElementById('panel-year'),
                };

                function activateTab(key) {
                    tabs.forEach(b => b.classList.remove('active'));
                    document.querySelector(`.tab[data-tab="${key}"]`)?.classList.add('active');
                    Object.values(panels).forEach(p => p?.classList.remove('active'));
                    panels[key]?.classList.add('active');

                    // 👇 ถ้าสลับไปแท็บ "year" แล้วมีค่า asset_no -> ให้โหลด range อัตโนมัติ
                    if (key === 'year') {
                        const assetNo = document.getElementById('f_asset_no')?.value?.trim();
                        document.getElementById('y_asset_no').value = assetNo;
                        // if (assetNo && typeof loadRange === 'function') {
                        //     // ตั้งช่วง default (วันนี้→+365) แล้วค่อยโหลด
                        //     const f = todayISO();
                        //     rangeFrom.value = f;
                        //     rangeTo.value = plusDaysISO(f, 365);
                        //     // loadRange(assetNo);
                        // }

                    }
                }
                if (!window._pmTabsInit) {
                    tabs.forEach(btn => btn.addEventListener('click', () => activateTab(btn.dataset.tab)));
                    window._pmTabsInit = true;
                }

                // ====== ITEM PANEL (single record) ======
                const itemForm = document.getElementById('pmEditForm');

                function setVal(id, v) {
                    const el = document.getElementById(id);
                    if (el != null && v != null) el.value = String(v);
                }

                function toDateStr(v) {
                    if (!v) return '';
                    if (typeof v === 'string') {
                        const m = v.match(/^(\d{4})-(\d{2})-(\d{2})/);
                        if (m) return `${m[1]}-${m[2]}-${m[3]}`;
                    }

                    const d = new Date(v);
                    if (!isFinite(d)) return '';
                    const y = d.getFullYear();
                    const m = String(d.getMonth() + 1).padStart(2, '0');
                    const day = String(d.getDate()).padStart(2, '0');
                    return `${y}-${m}-${day}`;
                }

                async function loadItem(keys) {
                    try {
                        const token = (document.querySelector('input[name="_token"]') || {}).value;
                        const res = await fetch('/api/edit-item', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify(keys)
                        });
                        const r = await res.json();
                        // console.log(r);
                        if (!r) return;

                        setVal('f_asset_no', r.asset_no);
                        setVal('f_asset_name', r.asset_name);
                        setVal('f_location', r.location);
                        setVal('f_plan_date', toDateStr(r.plan_date));
                        setVal('h_plan_date', toDateStr(r.plan_date));
                        setVal('f_pm_date', toDateStr(r.pm_date));
                        setVal('f_late_date', toDateStr(r.late_date));
                        setVal('f_frequency', r.frequency);
                        setVal('f_adjusted_days', r.adjusted_days);
                        setVal('f_adjust_reason', r.adjust_reason); // <- fixed
                        setVal('f_result_check', r.result_check);
                        setVal('f_remark', r.remark);
                        setVal('f_plan_status', r.plan_status);
                        setVal('f_officer_id', r.officer_id);
                        setVal('f_officer_name', r.officer_name);
                        setVal('f_created_at', r.created_at);
                        setVal('f_updated_at', r.updated_at);
                        setVal('f_create_by', r.create_by);
                        setVal('f_modify_by', r.modify_by);
                        setVal('f_recheck_by', r.recheck_by);
                        setVal('f_recheck_date', toDateStr(r.recheck_date));
                        setVal('f_recheck_modify_by', r.recheck_modify_by);
                        setVal('f_remark_recheck', r.remark_recheck);

                        // single-row fields
                        setVal('f_checkid', r.checkid);
                        setVal('f_check_name', r.check_name);
                        setVal('f_item_no', r.item_no);
                        setVal('f_criteria_name', r.criteria_name);
                        return r;
                    } catch (err) {
                        console.error('loadItem error', err);
                    }
                }

                // itemForm?.addEventListener('submit', (e) => {
                //     e.preventDefault();
                //     const payload = Object.fromEntries(new FormData(itemForm).entries());
                //     // console.log('ITEM payload', payload);
                //     // TODO: fetch('/api/update-item', { ...payload... })
                // });

                // ===== YEAR (บางส่วนเดิมของคุณคงไว้) =====
                const yearForm = document.getElementById('pmYearForm');
                const tbody = document.getElementById('pmTbody');
                const chkAll = document.getElementById('chkAll');
                const rangeFrom = document.getElementById('range_from');
                const rangeTo = document.getElementById('range_to');
                const btnLoadRange = document.getElementById('btnLoadRange');
                const btnQuick1Y = document.getElementById('btnQuick1Y');
                const btnShiftSelected = document.getElementById('btnShiftSelected');
                const shiftDays = document.getElementById('shift_days');
                const MAP_STATUS = {
                    Y: 'ตรวจสอบแล้ว',
                    N: 'รอตรวจสอบ'
                };

                const pad = (n) => String(n).padStart(2, '0');
                const todayISO = () => {
                    const d = new Date();
                    d.setHours(0, 0, 0, 0);
                    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
                };
                const plusDaysISO = (baseISO, days) => {
                    const d = new Date(baseISO);
                    d.setDate(d.getDate() + Number(days || 0));
                    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
                };
                const safe = v => (v == null ? '' : String(v).replace(/"/g, '&quot;'));

                function safeDate(v) {
                    if (!v) return '';
                    const d = new Date(v);
                    if (!isFinite(d)) return '';
                    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
                }

                function clearTable() {
                    tbody.innerHTML = '';
                }

                function opt(val, label, cur) {
                    const sel = String(cur ?? '') === String(val) ? 'selected' : '';
                    return `<option value="${val}" ${sel}>${label}</option>`
                }

                // function addRow(r) {
                //     const tr = document.createElement('tr');
                //     tr.innerHTML = `
            //         <td><input type="checkbox" class="row-select"></td>
            //         <td><input type="date" name="plan_date[]" value="${safeDate(r.plan_date)}"></td>
            //         <td><input type="text" name="checkid[]" value="${safe(r.checkid)}"></td>
            //         <td><input type="text" name="check_name[]" value="${safe(r.check_name)}"></td>
            //         <td><input type="number" name="item_no[]" value="${safe(r.item_no)}"></td>
            //         <td colspan="2"><textarea type="text" name="criteria_name[]">${safe(r.criteria_name)}</textarea></td>
            //         <td>
            //         <select name="result_check[]">
            //             ${opt('', '-- เลือก --', r.result_check)}
            //             ${opt('PASS','ผ่าน', r.result_check)}
            //             ${opt('WARN','พบข้อควรระวัง', r.result_check)}
            //             ${opt('FAIL','ไม่ผ่าน', r.result_check)}
            //         </select>
            //         </td>
            //         <td><input type="date" name="pm_date[]" value="${safeDate(r.pm_date)}"></td>
            //         <td><input type="date" name="late_date[]" value="${safeDate(r.late_date)}"></td>
            //         <td>
            //         <select name="plan_status[]">
            //             ${opt('', '-- เลือก --', r.plan_status)}
            //             ${opt('Y', MAP_STATUS.Y, r.plan_status)}
            //             ${opt('N', MAP_STATUS.N, r.plan_status)}
            //         </select>
            //         </td>
            //         <td><input type="text" name="remark[]" value="${safe(r.remark)}"></td>`;
                //     tbody.appendChild(tr);
                //     return tr;
                // }

                // function fillTable(rows) {
                //     clearTable();
                //     rows.forEach(addRow);
                // }

                // async function loadRange(assetNo) {
                //     const asset_no = assetNo;
                //     console.log(asset_no);
                //     const from = rangeFrom.value || todayISO();
                //     const to = rangeTo.value || plusDaysISO(from, 365);
                //     if (!asset_no) {
                //         alert('กรุณากรอกรหัสเครื่องจักร');
                //         return;
                //     }
                //     try {
                //         const token = (document.querySelector('input[name="_token"]') || {}).value;
                //         const res = await fetch('/api/edit-range', {
                //             method: 'POST',
                //             headers: {
                //                 'Content-Type': 'application/json',
                //                 'X-CSRF-TOKEN': token
                //             },
                //             body: JSON.stringify({
                //                 asset_no,
                //                 from,
                //                 to
                //             })
                //         });
                //         const json = await res.json();
                //         fillTable(Array.isArray(json) ? json : []);
                //     } catch (err) {
                //         console.error(err);
                //         alert('โหลดข้อมูลไม่สำเร็จ');
                //     }
                // }

                function shiftSelected() {
                    const days = parseInt(shiftDays.value || '0', 10) || 0;
                    if (!days) return;
                    tbody.querySelectorAll('tr').forEach(tr => {
                        const cb = tr.querySelector('.row-select');
                        if (cb && cb.checked) {
                            const inp = tr.querySelector('input[name="plan_date[]"]');
                            inp.value = plusDaysISO(inp.value || todayISO(), days);
                        }
                    });
                }

                yearForm?.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const head = Object.fromEntries(new FormData(yearForm).entries());
                    const rows = Array.from(tbody.querySelectorAll('tr')).map(tr => ({
                        plan_date: tr.querySelector('input[name="plan_date[]"]').value,
                        checkid: tr.querySelector('input[name="checkid[]"]').value,
                        check_name: tr.querySelector('input[name="check_name[]"]').value,
                        item_no: tr.querySelector('input[name="item_no[]"]').value,
                        criteria_name: tr.querySelector('input[name="criteria_name[]"]').value,
                        result_check: tr.querySelector('select[name="result_check[]"]').value,
                        pm_date: tr.querySelector('input[name="pm_date[]"]').value,
                        late_date: tr.querySelector('input[name="late_date[]"]').value,
                        plan_status: tr.querySelector('select[name="plan_status[]"]').value,
                        remark: tr.querySelector('input[name="remark[]"]').value,
                    }));
                    const payload = {
                        ...head,
                        items: rows
                    };
                    // console.log('YEAR payload', payload);
                    // TODO: fetch('/api/recalc-year', { ...payload... })
                });

                // init defaults year panel
                rangeFrom.value = todayISO();
                rangeTo.value = plusDaysISO(rangeFrom.value, 365);
                chkAll?.addEventListener('change', () => {
                    const on = chkAll.checked;
                    tbody.querySelectorAll('.row-select').forEach(cb => cb.checked = on);
                });
                btnQuick1Y?.addEventListener('click', () => {
                    rangeFrom.value = todayISO();
                    rangeTo.value = plusDaysISO(rangeFrom.value, 365);
                });
                btnLoadRange?.addEventListener('click', loadRange);
                btnShiftSelected?.addEventListener('click', shiftSelected);

                // ===== Slide panel + table click =====
                const table = document.getElementById('checkTable');
                const panel = document.getElementById('machineEditPanel');
                const btnClose = panel?.querySelector('.btn-close-panel');
                const DURATION = 300;

                function slideDown(el) {
                    if (!el) return;
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        el.style.display = 'block';
                        return;
                    }
                    el.style.display = 'block';
                    // el.style.overflow = 'hidden';
                    el.style.transition =
                        `max-height ${DURATION}ms ease, opacity 200ms ease, transform ${DURATION}ms ease`;
                    el.style.maxHeight = '0px';
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(-8px)';
                    void el.offsetHeight;
                    el.style.maxHeight = el.scrollHeight + 'px';
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                    el.addEventListener('transitionend', (e) => {
                        if (e.target !== el || e.propertyName !== 'max-height') return;
                        el.style.removeProperty('max-height');
                        el.style.removeProperty('overflow');
                    }, {
                        once: true
                    });
                }

                function slideUp(el) {
                    if (!el) return;
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        el.style.display = 'none';
                        return;
                    }
                    // el.style.overflow = 'hidden';
                    el.style.transition =
                        `max-height ${DURATION}ms ease, opacity 180ms ease, transform ${DURATION}ms ease`;
                    el.style.maxHeight = el.scrollHeight + 'px';
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                    void el.offsetHeight;
                    el.style.maxHeight = '0px';
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(-8px)';
                    el.addEventListener('transitionend', (e) => {
                        if (e.target !== el || e.propertyName !== 'max-height') return;
                        el.style.display = 'none';
                        el.style.removeProperty('transition');
                        el.style.removeProperty('overflow');
                        el.style.removeProperty('transform');
                        el.style.removeProperty('opacity');
                        el.style.removeProperty('max-height');
                    }, {
                        once: true
                    });
                }

                // กดปุ่ม "แก้ไข" ในตาราง -> เปิด panel + โหลดแถวเดียว
                if (table && panel) {
                    table.addEventListener('click', async (e) => {
                        const btn = e.target.closest('.btn-edit-item');
                        if (!btn) return;

                        const keys = {
                            asset_no: btn.dataset.assetNo || '',
                            plan_date: btn.dataset.planDate || '',
                            checkid: btn.dataset.checkid || '',
                            item_no: btn.dataset.itemNo || ''
                        };
                        // console.log(keys);
                        activateTab('item'); // ไปแท็บ "ตามรายการ"
                        slideDown(panel); // เปิด panel
                        try {
                            await loadItem(keys);
                        } catch (err) {
                            console.error(err);
                        }
                    });
                }

                // ปิด panel
                btnClose?.addEventListener('click', () => slideUp(panel));

                // เผื่อปุ่มใน HTML เรียก hideDetail()
                window.hideDetail = () => slideUp(panel);

                // (ถ้าต้องการเรียกจากที่อื่น)
                window.openPanel = () => slideDown(panel);
                window.closePanel = () => slideUp(panel);
            } // end init

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }

            const editPanel = document.getElementById('machineEditPanel');
            const overlay = document.getElementById('overlay'); // ใช้ overlay เดิมของคุณ

            function openEditPanel() {
                if (!editPanel) return;
                editPanel.classList.add('active');
                if (overlay) overlay.style.display = 'block';
            }

            function closeEditPanel() {
                if (!editPanel) return;
                editPanel.classList.remove('active');
                if (overlay) overlay.style.display = 'none';
            }

            // เผยให้ที่อื่นเรียกได้
            window.openEditPanel = openEditPanel;
            window.closeEditPanel = closeEditPanel;

            // ถ้าปุ่มปิดในฟอร์มใช้ onclick="hideDetail()" อยู่แล้ว ให้ชี้มาที่ close แบบเดียวกัน
            window.hideDetail = closeEditPanel;

            // ตัวอย่าง: จับคลิกปุ่ม "แก้ไข" ในตาราง แล้วเปิด panel + (ถ้าต้อง)โหลดข้อมูล
            const table = document.getElementById('checkTable');
            table?.addEventListener('click', async (e) => {
                const btn = e.target.closest('.btn-edit-item');
                if (!btn) return;

                // เปิด panel แบบ slide
                openEditPanel();

                // ถ้ามีฟังก์ชัน loadItem() ของหน้า edit อยู่แล้ว ก็เรียกเติมฟอร์มได้:
                if (typeof window.loadItem === 'function') {
                    const keys = {
                        asset_no: btn.dataset.assetNo || '',
                        plan_date: btn.dataset.planDate || '',
                        checkid: btn.dataset.checkid || '',
                        item_no: btn.dataset.itemNo || ''
                    };
                    try {
                        await window.loadItem(keys);
                    } catch (err) {
                        console.error(err);
                    }
                }
            });
            // ปุ่มปิดบน panel (เช่น class .btn-close-panel) ให้ปิดแบบ slide เช่นกัน
            editPanel?.querySelector('.btn-close-panel')
                ?.addEventListener('click', closeEditPanel);

            const selectedDateInput = document.getElementById('f_plan_date');
            const originalDateInput = document.getElementById('h_plan_date');
            const adjustedInput = document.getElementById('f_adjusted_days');

            selectedDateInput.addEventListener('change', () => {
                const selectedDate = new Date(selectedDateInput.value);
                const originalDate = new Date(originalDateInput.value);

                if (!isNaN(selectedDate) && !isNaN(originalDate)) {
                    const diffTime = selectedDate - originalDate;
                    const diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24));
                    adjustedInput.value = diffDays;
                } else {
                    adjustedInput.value = '';
                }
            });

        })();
    </script>


</body>

</html>
