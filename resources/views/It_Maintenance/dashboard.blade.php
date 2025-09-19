<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <base href="../" />

    <title>แจ้งซ่อมบำรุง</title>

    <!-- include common vendor stylesheets & fontawesome -->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('maintenance/node_modules/bootstrap/dist/css/bootstrap.css') }}" />

    <link rel="stylesheet" type="text/css"
        href="{{ asset('maintenance/node_modules/@fortawesome/fontawesome-free/css/fontawesome.css') }}" />
    <link rel="stylesheet" type="text/css"
        href="{{ asset('maintenance/node_modules/@fortawesome/fontawesome-free/css/regular.css') }}" />
    <link rel="stylesheet" type="text/css"
        href="{{ asset('maintenance/node_modules/@fortawesome/fontawesome-free/css/brands.css') }}" />
    <link rel="stylesheet" type="text/css"
        href="{{ asset('maintenance/node_modules/@fortawesome/fontawesome-free/css/solid.css') }}" />
    <!-- <link rel="stylesheet" href="/scss/_navbar.scss"> -->

    <!-- include vendor stylesheets used in "Dashboard" page. see "/views//pages/partials/dashboard/@vendor-stylesheets.hbs" -->

    <!-- include fonts -->
    <link rel="stylesheet" type="text/css" href="{{ asset('maintenance/dist/css/ace-font.css') }}" />

    <!-- ace.css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('maintenance/dist/css/ace.css') }}" />

    <!-- favicon -->
    <link rel="icon" type="image/png" href="{{ asset('maintenance/assets/favicon.png') }}" />

    <!-- "Dashboard" page styles, specific to this page for demo only -->
    <link rel="stylesheet" type="text/css" href="{{ asset('maintenance/views/pages/dashboard/@page-style.css') }}" />

    <style>
        .navbar-first {
            display: flex;
            justify-content: space-between;
            font-family: Arial, Helvetica, sans-serif;

            align-items: center;
            color: #fff;
        }

        .navbar-first h2 {
            font-weight: bold;
        }

        .navbar-content ul {
            display: flex;
            /* justify-content: space-between; */
            gap: 35px;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bold;
            color: #fff;
            margin: 0px !important;
        }

        ul li {
            list-style: none;
        }

        .navbar-content {
            justify-content: center;
        }

        .navbar-content ul li {
            cursor: pointer;
            position: relative;
            /* border: 1px solid #ccc; */
            border-right: 1px solid #fff;
            border-left: 1px solid #fff;
            padding: 10px;
        }

        /* .navbar-content ul > li:hover .popup {
        display: block;
      } */
        #navbarMenu {
            margin-right: 10px;
        }

        .navbar-nav ul {
            width: 100%;
        }

        .nav-user-name {
            max-width: none !important;
        }

        .main-container {
            width: 100% !important;
            max-width: none !important;
        }

        #weekdayLabel,
        .time-pack {
            align-items: center;
            font-weight: 400;
            font-size: 40px;
            line-height: 1.2;
        }

        .popup {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 16px 10px;
            color: #333 !important;
            font-size: 14px;
            font-family: "Segoe UI", sans-serif;
            min-width: 220px;
            max-width: 300px;
            line-height: 1.5;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            z-index: 999;
            transition: opacity 0.2s ease, transform 0.2s ease;
            opacity: 0;
            transform: translateY(5px);
            pointer-events: none;
        }

        li.active .popup {
            display: block;
            opacity: 1;
            transform: translateY(0px);
            pointer-events: auto;
        }

        .popup li:hover {
            background-color: #638ee6;
            color: #fff;
        }

        .detail-side {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            margin-top: 20px;
        }

        .open-pop-main-menu {
            display: inline-block;
            text-align: center;
            padding: 16px;
            border-radius: 8px;
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .open-pop-main-menu:hover {
            background-color: #f8f8f8;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        /* .open-pop-main-menu {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      } */

        .area-report {
            width: 410px;
            height: auto;
        }

        .pm-box {
            border: 1px solid #ccc;
            padding: 16px 24px;
            border-radius: 6px;
            background: #fff;
            height: 100%;
        }

        .pm-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #002776;
        }

        .pm-list {
            display: flex;
            gap: 30px;
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .pm-list li a {
            text-decoration: none;
            color: #002776;
            font-weight: 500;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        a:hover {
            text-decoration: none;
        }

        @media (max-width: 1600px) {
            h2 {
                font-size: 24px;
                margin-left: 30px;
            }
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

        .landing-panel .panel-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 30px;
        }

        .landing-panel .panel-wrapper>div:first-child {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .landing-panel .panel-wrapper .form-insert {
            width: 40%;
            background: #fff;
            height: 375px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.15);
        }

        .landing-panel .panel-wrapper .form-update {
            width: 40%;
            background: #fff;
            height: 375px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.15);
        }

        .problem-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            flex: 1;
        }

        .problem-table th,
        .problem-table td {
            border: 1px solid #a2d3a2;
            padding: 10px;
            text-align: left;
        }

        .problem-table th {
            background-color: #d3ecd3;
            font-weight: bold;
        }

        .problem-table tr:nth-child(even) td {
            background-color: #f6fef6;
        }

        .problem-table tr:hover {
            background-color: #e0f5e0;
            cursor: pointer;
        }

        .problem-table tr.selected {
            background-color: #ccff66 !important;
        }

        .search-bar {
            bottom: 15px;
            display: flex;
            gap: 5px;
            /* margin-top: auto; */
            transform: translateY(34px);
            /* padding-top: 10px; */
        }

        .search-bar input[type="text"] {
            flex: 1;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .search-bar button {
            padding: 8px 16px;
            background-color: #42a5f5;
            border: none;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-bar button:focus {
            outline: none;
        }

        .btns {
            display: flex;
            justify-content: flex-start;
            margin-top: 20px;
            gap: 10px;
        }

        .btns button {
            font-size: 16px;
            padding: 8px 16px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
            transition: background 0.3s;
        }


        .btn-add {
            background-color: #6d7fcf;
            color: white;
            border: none;
            font-weight: bold;
            padding: 6px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: background 0.2s ease;
        }

        .btn-add:hover {
            background-color: #5867b6;
        }

        .btn-add:focus {
            outline: none;
        }

        .btn-exit {
            background-color: #e74c3c;
            color: white;
        }

        .btn-exit:hover {
            background-color: #c0392b;
        }

        .form-insert h3,
        .form-update h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #2e4f2e;
        }

        .form-update {
            display: none;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #444;
        }

        .form-group input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 12px;
        }

        .landing-panel .close-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            font-size: 20px;
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            transition: color 0.2s ease;
            z-index: 1001;
        }

        .landing-panel .close-btn:hover {
            color: #e74c3c;
        }

        .table-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            /* height: 100%; */
            height: 375px;
            overflow-y: auto;
        }

        .edit-btn {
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

        .edit-btn:hover {
            background-color: #f9a825;
        }

        .form-update-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .cancel-btn {
            background-color: #e0e0e0;
            border: none;
            color: #333;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .cancel-btn:hover {
            background-color: #ccc;
        }

        #td-edt-btn {
            text-align: center;
        }

        .delete-btn {
            background-color: #ef5350;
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

        .delete-btn:hover {
            background-color: #ea110d;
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
    <!-- Overlay -->
    <div id="overlay" class="overlay"></div>

    <!-- Landing Page Panel -->
    <div id="landingPanel" class="landing-panel">
        <button class="close-btn" id="close-btn">❌</button>
        <h2>📋 เลือกประเภทปัญหา</h2>

        <div class="panel-wrapper">
            <div class="table-section">
                <table class="problem-table" id="problemTable">
                    <thead>
                        <tr>
                            <th>รหัส</th>
                            <th>รายละเอียด</th>
                            <th>หมายเหตุ</th>
                            <th style="text-align: center;">แก้ไข/ลบ</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>

                {{-- <div class="search-bar">
                    <input type="text" placeholder="ค้นหา...">
                    <button>Search</button>
                </div> --}}

                {{-- <div class="btns">
                    <button class="btn-add">➕ Add</button>
                    <button class="btn-exit" onclick="closeLanding()">🚪 Exit</button>
                </div> --}}
            </div>


            <div class="form-insert" id="form-insert">
                <h3>เพิ่มประเภทปัญหา</h3>
                <form id="insertForm">
                    @csrf
                    <div class="form-group">
                        <label for="PROBLEM_ID">รหัสปัญหา</label>
                        <input type="text" id="PROBLEM_ID" name="PROBLEM_ID">
                    </div>
                    <div class="form-group">
                        <label for="PROBLEM_NAME">รายละเอียด</label>
                        <input type="text" id="PROBLEM_NAME" name="PROBLEM_NAME">
                    </div>
                    <div class="form-group">
                        <label for="REMARK">หมายเหตุ</label>
                        <input type="text" id="REMARK" name="REMARK">
                    </div>
                    <button type="submit" class="btn-add" style="width: 100%;">บันทึก</button>
                </form>
            </div>

            <div class="form-update" id="form-update">
                <div class="form-update-header">
                    <h3>แก้ไขประเภทปัญหา</h3>
                    <button type="button" class="cancel-btn" onclick="cancelEdit()">ยกเลิก</button>
                </div>
                <form id="updateForm">
                    @csrf
                    <input type="hidden" id="UP-PROBLEM_ID" name="PROBLEM_ID">
                    <div class="form-group">
                        <label for="PROBLEM_NAME">รายละเอียด</label>
                        <input type="text" id="UP-PROBLEM_NAME" name="PROBLEM_NAME">
                    </div>
                    <div class="form-group">
                        <label for="REMARK">หมายเหตุ</label>
                        <input type="text" id="UP-REMARK" name="REMARK">
                    </div>
                    <button type="submit" class="btn-add" style="width: 100%;">บันทึก</button>
                </form>
            </div>
        </div>
    </div>


    <div class="body-container">
        <nav class="navbar navbar-expand-lg navbar-fixed navbar-blue">
            <div class="navbar-inner">
                <div class="navbar-first">
                    <h2>แจ้งซ่อมบำรุง</h2>
                </div>

                <div class="navbar-content">
                    <ul id="menu">
                        <li>
                            1.ข้อมูลระบบ
                            <ul class="popup">
                                <li>1.1ข้อมูลบริษัท</li>
                                <li>1.2ผู้ใช้งาน</li>
                                <li>1.3ระบุเจ้าหน้าที่รับงานแจ้งซ่อม</li>
                                <li>1.4ข้อมูลประเภทการรับ-จ่าย</li>
                            </ul>
                        </li>
                        <li>
                            2.ข้อมูลพนักงาน
                            <ul class="popup">
                                <li>2.1แผนก</li>
                                <li>2.2พนักงาน</li>
                            </ul>
                        </li>
                        <li>
                            3.ข้อมูลเครื่องจักร
                            <ul class="popup">
                                <li>3.1ข้อมูลเครื่องจักร</li>
                                <li>3.2ข้อมูลประเภทเครื่องจักร</li>
                                <li>3.3ข้อมูลยี่ห้อ</li>
                                <li>3.4ข้อมูลสถานที่(Location)</li>
                                <li>3.พิมพ์สติ้กเกอร์ติดสินทรัพย์</li>
                            </ul>
                        </li>
                        <li>
                            4.ตรวจรับงานแจ้งซ่อม
                            <ul class="popup">
                                <li><a href="{{ route('views-detail.ITm') }}" target="_blank">4.1 ตรวจรับงานแจ้งซ่อม
                                        (Admin)</a></li>
                                <li id="poblem-name">4.2บันทึกสาเหตุ/ปัญหาที่เกิด</li>
                                <li>4.3รายงานสรุปการแจ้งซ่อม</li>
                                <li>4.4รายงานสรุปอะไหล่ในการซ่อม</li>
                            </ul>
                        </li>
                        <li>
                            5.การบำรุงรักษา(PM)
                            <ul class="popup">
                                <li>
                                    <a href="{{ route('preve-main.index') }}" target="_blank"> 5.ระบบ PM </a> </li>
                                {{-- <li>5.2ประมวณสร้างแผน(PM)</li>
                                <li>5.3รายงานการทำ(PM)</li>
                                <li>5.4รายงาน PM คงค้าง</li> --}}
                            </ul>
                        </li>
                        <li>
                            6.สต็อกอะไหล่
                            <ul class="popup">
                                <li>6.1ข้อมูลอะไหล่</li>
                                <li>6.2ข้อมูลกลุ่มอะไหล่</li>
                                <li>6.3ข้อมูลประเภทอะไหล่</li>
                                <li>6.4ข้อมูลหน่วยนับ</li>
                                <li>6.5ข้อมูลสถานที่จัดเก็บ(WH)</li>
                                <li>6.6ข้อมูลพื้นที่จัดเก็บ(Location)</li>
                                <li>6.7ตรวจสอบรายการ(รับ-จ่าย)</li>
                                <li>6.8ทำรายการ(รับ-จ่าย)</li>
                                <li>6.9รายงาน (Stock)</li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <!-- .navbar-content -->

                <!-- mobile #navbarMenu toggler button -->
                <button class="navbar-toggler ml-1 mr-2 px-1" type="button" data-toggle="collapse"
                    data-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false"
                    aria-label="Toggle navbar menu">
                    <span class="pos-rel">
                        <img class="border-2 brc-white-tp1 radius-round" width="36"
                            src="{{ asset('maintenance/assets/image/avatar/avatar6.jpg') }}" alt="Jason's Photo" />
                        <span
                            class="bgc-warning radius-round border-2 brc-white p-1 position-tr mr-n1px mt-n1px"></span>
                    </span>
                </button>

                <div class="navbar-menu collapse navbar-collapse navbar-backdrop" id="navbarMenu">
                    <div class="navbar-nav">
                        <ul class="nav">
                            <li class="nav-item dropdown dropdown-mega">
                                <a class="nav-link dropdown-toggle pl-lg-3 pr-lg-4" data-toggle="dropdown"
                                    href="#" role="button" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-bell text-110 icon-animated-bell mr-lg-2"></i>

                                    <span
                                        class="d-inline-block d-lg-none ml-2">Notifications</span><!-- show only on mobile -->
                                    <span id="id-navbar-badge1"
                                        class="badge badge-sm bgc-warning-d2 text-white radius-round text-85 border-1 brc-white-tp5">3</span>

                                    <i class="caret fa fa-angle-left d-block d-lg-none"></i>
                                    <div class="dropdown-caret brc-white"></div>
                                </a>
                                <div
                                    class="dropdown-menu dropdown-sm dropdown-animated p-0 bgc-white brc-primary-m3 border-b-2 shadow">
                                    <ul class="nav nav-tabs nav-tabs-simple w-100 nav-justified dropdown-clickable border-b-1 brc-secondary-l2"
                                        role="tablist">
                                        <li class="nav-item">
                                            <a class="d-style px-0 mx-0 py-3 nav-link active text-600 brc-blue-m1 text-dark-tp5 bgc-h-blue-l4"
                                                data-toggle="tab" href="#navbar-notif-tab-1" role="tab">
                                                <span class="d-active text-blue-d1 text-105">Notifications</span>
                                                <span class="d-n-active">Notifications</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="d-style px-0 mx-0 py-3 nav-link text-600 brc-purple-m1 text-dark-tp5 bgc-h-purple-l4"
                                                data-toggle="tab" href="#navbar-notif-tab-2" role="tab">
                                                <span class="d-active text-purple-d1 text-105">Messages</span>
                                                <span class="d-n-active">Messages</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <!-- .nav-tabs -->

                                    <div class="tab-content tab-sliding p-0">
                                        <div class="tab-pane mh-none show active px-md-1 pt-1" id="navbar-notif-tab-1"
                                            role="tabpanel">
                                            <a href="#"
                                                class="mb-0 border-0 list-group-item list-group-item-action btn-h-lighter-secondary">
                                                <i
                                                    class="fab fa-twitter bgc-blue-tp1 text-white text-110 mr-15 p-2 radius-1"></i>
                                                <span class="text-muted">Followers</span>
                                                <span class="float-right badge badge-danger radius-round text-80">-
                                                    4</span>
                                            </a>
                                            <a href="#"
                                                class="mb-0 border-0 list-group-item list-group-item-action btn-h-lighter-secondary">
                                                <i
                                                    class="fa fa-comment bgc-pink-tp1 text-white text-110 mr-15 p-2 radius-1"></i>
                                                <span class="text-muted">New Comments</span>
                                                <span
                                                    class="float-right badge badge-info radius-round text-80">+12</span>
                                            </a>
                                            <a href="#"
                                                class="mb-0 border-0 list-group-item list-group-item-action btn-h-lighter-secondary">
                                                <i
                                                    class="fa fa-shopping-cart bgc-success-tp1 text-white text-110 mr-15 p-2 radius-1"></i>
                                                <span class="text-muted">New Orders</span>
                                                <span
                                                    class="float-right badge badge-success radius-round text-80">+8</span>
                                            </a>
                                            <a href="#"
                                                class="mb-0 border-0 list-group-item list-group-item-action btn-h-lighter-secondary">
                                                <i
                                                    class="far fa-clock bgc-purple-tp1 text-white text-110 mr-15 p-2 radius-1"></i>
                                                <span class="text-muted">Finished processing data!</span>
                                            </a>

                                            <hr class="mt-1 mb-1px brc-secondary-l2" />
                                            <a href="#"
                                                class="mb-0 py-3 border-0 list-group-item text-blue text-uppercase text-center text-85 font-bolder">
                                                See All Notifications
                                                <i class="ml-2 fa fa-arrow-right text-muted"></i>
                                            </a>
                                        </div>
                                        <!-- .tab-pane : notifications -->

                                        <div class="tab-pane mh-none pl-md-2" id="navbar-notif-tab-2"
                                            role="tabpanel">
                                            <div data-ace-scroll='{"ignore": "mobile", "height": 300, "smooth":true}'>
                                                <a href="#"
                                                    class="d-flex mb-0 border-0 list-group-item list-group-item-action btn-h-lighter-secondary">
                                                    <img alt="Alex's avatar"
                                                        src="{{ asset('maintenance/assets/image/avatar/avatar.png') }}"
                                                        width="48"
                                                        class="align-self-start border-2 brc-primary-m3 p-1px mr-2 radius-round" />
                                                    <div>
                                                        <span class="text-primary-m1 font-bolder">Alex:</span>
                                                        <span class="text-grey text-90">Ciao sociis natoque penatibus
                                                            et auctor
                                                            ...</span>
                                                        <br />
                                                        <span class="text-grey-m1 text-85">
                                                            <i class="far fa-clock"></i>
                                                            a moment ago
                                                        </span>
                                                    </div>
                                                </a>
                                                <hr class="my-1px brc-grey-l3" />
                                                <a href="#"
                                                    class="d-flex mb-0 border-0 list-group-item list-group-item-action btn-h-lighter-secondary">
                                                    <img alt="Susan's avatar"
                                                        src="{{ asset('maintenance/assets/image/avatar/avatar3.png') }}"
                                                        width="48"
                                                        class="align-self-start border-2 brc-primary-m3 p-1px mr-2 radius-round" />
                                                    <div>
                                                        <span class="text-primary-m1 font-bolder">Susan:</span>
                                                        <span class="text-grey text-90">Vestibulum id ligula porta
                                                            felis euismod
                                                            ...</span>
                                                        <br />
                                                        <span class="text-grey-m1 text-85">
                                                            <i class="far fa-clock"></i>
                                                            20 minutes ago
                                                        </span>
                                                    </div>
                                                </a>
                                                <hr class="my-1px brc-grey-l3" />
                                                <a href="#"
                                                    class="d-flex mb-0 border-0 list-group-item list-group-item-action btn-h-lighter-secondary">
                                                    <img alt="Bob's avatar"
                                                        src="{{ asset('maintenance/assets/image/avatar/avatar4.png') }}"
                                                        width="48"
                                                        class="align-self-start border-2 brc-primary-m3 p-1px mr-2 radius-round" />
                                                    <div>
                                                        <span class="text-primary-m1 font-bolder">Bob:</span>
                                                        <span class="text-grey text-90">Nullam quis risus eget urna
                                                            mollis ornare
                                                            ...</span>
                                                        <br />
                                                        <span class="text-grey-m1 text-85">
                                                            <i class="far fa-clock"></i>
                                                            3:15 pm
                                                        </span>
                                                    </div>
                                                </a>
                                                <hr class="my-1px brc-grey-l3" />
                                                <a href="#"
                                                    class="d-flex mb-0 border-0 list-group-item list-group-item-action btn-h-lighter-secondary">
                                                    <img alt="Kate's avatar"
                                                        src="{{ asset('maintenance/assets/image/avatar/avatar2.png') }}"
                                                        width="48"
                                                        class="align-self-start border-2 brc-primary-m3 p-1px mr-2 radius-round" />
                                                    <div>
                                                        <span class="text-primary-m1 font-bolder">Kate:</span>
                                                        <span class="text-grey text-90">Ciao sociis natoque eget urna
                                                            mollis ornare
                                                            ...</span>
                                                        <br />
                                                        <span class="text-grey-m1 text-85">
                                                            <i class="far fa-clock"></i>
                                                            1:33 pm
                                                        </span>
                                                    </div>
                                                </a>
                                                <hr class="my-1px brc-grey-l3" />
                                                <a href="#"
                                                    class="d-flex mb-0 border-0 list-group-item list-group-item-action btn-h-lighter-secondary">
                                                    <img alt="Fred's avatar"
                                                        src="{{ asset('maintenance/assets/image/avatar/avatar5.png') }}"
                                                        width="48"
                                                        class="align-self-start border-2 brc-primary-m3 p-1px mr-2 radius-round" />
                                                    <div>
                                                        <span class="text-primary-m1 font-bolder">Fred:</span>
                                                        <span class="text-grey text-90">Vestibulum id penatibus et
                                                            auctor ...</span>
                                                        <br />
                                                        <span class="text-grey-m1 text-85">
                                                            <i class="far fa-clock"></i>
                                                            10:09 am
                                                        </span>
                                                    </div>
                                                </a>
                                            </div>
                                            <!-- ace-scroll -->

                                            <hr class="my-1px brc-secondary-l2 border-double" />
                                            <a href="html/page-inbox.html"
                                                class="mb-0 py-3 border-0 list-group-item text-purple text-uppercase text-center text-85 font-bolder">
                                                See All Messages
                                                <i class="ml-2 fa fa-arrow-right text-muted"></i>
                                            </a>
                                        </div>
                                        <!-- .tab-pane : messages -->
                                    </div>
                                </div>
                            </li>

                            <li class="nav-item dropdown order-first order-lg-last">
                                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#"
                                    role="button" aria-haspopup="true" aria-expanded="false">
                                    <label class="icon-u" style="font-size: 44px;">👤</label>

                                    <span class="d-inline-block d-lg-none d-xl-inline-block">
                                        <span class="text-90" id="id-user-welcome">Welcome,</span>
                                        <span class="nav-user-name">{{ Cookie::get('login_empid') }}</span>
                                    </span>

                                    <i class="caret fa fa-angle-down d-none d-xl-block"></i>
                                    <i class="caret fa fa-angle-left d-block d-lg-none"></i>
                                </a>

                                <div
                                    class="dropdown-menu dropdown-caret dropdown-menu-right dropdown-animated brc-primary-m3 py-1">
                                    <div class="d-none d-lg-block d-xl-none">
                                        <div class="dropdown-header">Welcome, Jason</div>
                                        <div class="dropdown-divider"></div>
                                    </div>

                                    <div
                                        class="dropdown-clickable px-3 py-25 bgc-h-secondary-l3 border-b-1 brc-secondary-l2">
                                        <!-- online/offline toggle -->
                                        <div class="d-flex justify-content-center align-items-center text-600">
                                            <label for="id-user-online" class="text-grey-d1 pt-2 px-2">offline</label>
                                            <input type="checkbox"
                                                class="ace-switch ace-switch-sm text-grey-l1 brc-green-d1"
                                                id="id-user-online" />
                                            <label for="id-user-online"
                                                class="text-green-d1 text-600 pt-2 px-2">online</label>
                                        </div>
                                    </div>

                                    <a class="mt-1 dropdown-item btn btn-outline-grey bgc-h-primary-l3 btn-h-light-primary btn-a-light-primary"
                                        href="#">
                                        <i class="fa fa-user text-primary-m1 text-105 mr-1"></i>
                                        Profile
                                    </a>

                                    <a class="dropdown-item btn btn-outline-grey bgc-h-success-l3 btn-h-light-success btn-a-light-success"
                                        href="#" data-toggle="modal" data-target="#id-ace-settings-modal">
                                        <i class="fa fa-cog text-success-m1 text-105 mr-1"></i>
                                        Settings
                                    </a>

                                    <div class="dropdown-divider brc-primary-l2"></div>

                                    <a class="dropdown-item btn btn-outline-grey bgc-h-secondary-l3 btn-h-light-secondary btn-a-light-secondary"
                                        href="{{ route('logout_ITmaintenance.logout') }}">
                                        <i class="fa fa-power-off text-warning-d1 text-105 mr-1"></i>
                                        Logout
                                    </a>
                                </div>
                            </li>
                            <!-- /.nav-item:last -->
                        </ul>
                        <!-- /.navbar-nav menu -->
                    </div>
                    <!-- /.navbar-nav -->
                </div>
                <!-- /#navbarMenu -->
            </div>
            <!-- /.navbar-inner -->
        </nav>
        <!-- <div class="main-container bgc-white"> -->
        <div class="type-date" style="width: 100%; gap: 35px; display: flex">
            <h1 style="margin: 0">บริษัท โนวา ออร์แกนิค จำกัด(มหาชน) /</h1>
            <label id="weekdayLabel">วัน ...</label>
            <div class="time-pack" id="realtimeClock">--:--:--</div>
        </div>
        <div class="detail-side">
            <div class="open-pop-main-menu">

                <img src="{{ asset('maintenance/images/report/icons8-dashboard-64 .png') }}" alt="PM Icon"
                    style="width: 80px" />
                <p style="color: red; font-weight: bold">
                    @if (isset($jobStatus))
                        <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                    @endif
                    <a href="{{ route('views-detail.ITm') }}?jobStatus={{ $jobStatus }}" target="_blank">
                        เปิดเคสแจ้งซ่อม<br />สำหรับผู้ใช้งานทั่วไป
                    </a>

                </p>
            </div>

            <div class="area-report">
                <div class="pm-box">
                    <div class="pm-title">รายการที่ต้อง PM</div>
                    <ul class="pm-list">
                        <li><a href="#">PM วันนี้</a></li>
                        <li><a href="#">PM สัปดาห์นี้</a></li>
                        <li><a href="#">PM เดือนนี้</a></li>
                        <li><a href="#">PM ปีนี้</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- </div> -->
    </div>

    <script>
        const menu = document.getElementById("menu");
        menu.querySelectorAll(":scope > li").forEach((li) => {
            li.addEventListener("click", function(e) {
                // ปิดทั้งหมดก่อน
                menu
                    .querySelectorAll("li")
                    .forEach((el) => el.classList.remove("active"));

                // toggle ตัวที่คลิก
                if (!li.classList.contains("active")) {
                    li.classList.add("active");
                }

                e.stopPropagation(); // กันไม่ให้ click ไปปิดเอง
            });
        });

        // ปิด popup ถ้าคลิกที่อื่น
        document.addEventListener("click", function() {
            menu
                .querySelectorAll("li")
                .forEach((el) => el.classList.remove("active"));
        });
    </script>
    <!-- include common vendor scripts used in demo pages -->
    <script src="{{ asset('maintenance/node_modules/jquery/dist/jquery.js') }}"></script>
    <script src="{{ asset('maintenance/node_modules/popper.js/dist/umd/popper.js') }}"></script>
    <script src="{{ asset('maintenance/node_modules/bootstrap/dist/js/bootstrap.js') }}"></script>
    <script src="{{ asset('maintenance/js/realdate.js') }}"></script>
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>

    <!-- include vendor scripts used in "Dashboard" page. see "/views//pages/partials/dashboard/@vendor-scripts.hbs" -->
    <script src="{{ asset('maintenance/node_modules/chart.js/dist/Chart.js') }}"></script>

    <script src="{{ asset('maintenance/node_modules/sortablejs/dist/sortable.umd.js') }}"></script>

    <!-- include ace.js -->
    <script src="{{ asset('maintenance/dist/js/ace.js') }}"></script>

    <!-- demo.js is only for Ace's demo and you shouldn't use it -->
    <script src="{{ asset('maintenance/app/browser/demo.js') }}"></script>

    <!-- "Dashboard" page script to enable its demo functionality -->
    <script src="{{ asset('maintenance/views/pages/dashboard/@page-script.js') }}"></script>

    <script>
        function loadProblems() {
            $.ajax({
                url: "{{ route('ITmaintenance.get-problem') }}",
                method: "GET",
                success: function(response) {
                    // console.log(response);
                    const tbody = document.querySelector("#problemTable tbody");
                    tbody.innerHTML = ""; // เคลียร์ก่อน

                    response.problems.forEach(problem => {
                        const row = document.createElement("tr");
                        row.innerHTML = `
                    <td>${problem.PROBLEM_ID}</td>
                    <td>${problem.PROBLEM_NAME}</td>
                    <td>${problem.REMARK || ''}</td>
                    <td id="td-edt-btn"><button class="edit-btn"
                            data-id="${problem.PROBLEM_ID}"
                            data-name="${problem.PROBLEM_NAME}"
                            data-remark="${problem.REMARK}">แก้ไข</button>
                            <button class="delete-btn" data-id="${problem.PROBLEM_ID}">ลบ</button>
                            </td>
                `;
                        tbody.appendChild(row);
                    });
                }
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            const btn = document.getElementById("poblem-name");
            if (btn) {
                document.getElementById("poblem-name").addEventListener("click", function() {
                    loadProblems();
                    document.getElementById("landingPanel").classList.add("show");
                    document.getElementById("overlay").style.display = "block";
                });


                document.getElementById("close-btn").addEventListener("click", () => {
                    document.getElementById("landingPanel").classList.remove("show");
                    document.getElementById("overlay").style.display = "none";
                });

                document.getElementById("overlay").addEventListener("click", () => {
                    document.getElementById("landingPanel").classList.remove("show");
                    document.getElementById("overlay").style.display = "none";
                });
            };



            document.querySelector("#problemTable tbody").addEventListener("click", function(e) {
                if (e.target && e.target.classList.contains("edit-btn")) {
                    const button = e.target;

                    const problemId = button.dataset.id;
                    const problemName = button.dataset.name;
                    const remark = button.dataset.remark;

                    // ใส่ค่าในฟอร์ม
                    document.getElementById("UP-PROBLEM_ID").value = problemId;
                    document.getElementById("UP-PROBLEM_NAME").value = problemName;
                    document.getElementById("UP-REMARK").value = remark;

                    document.getElementById("form-insert").style.display = "none";
                    document.getElementById("form-update").style.display = "block";
                }
            });



        });

        function cancelEdit() {
            document.getElementById("form-update").style.display = "none";
            document.getElementById("form-insert").style.display = "block";
        }

        $('#insertForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('ITmaintenance.ad-problem') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    alert('บันทึกเรียบร้อยแล้ว');
                    $('#insertForm')[0].reset();
                    loadProblems();
                },
                error: function(xhr) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.status === 'duplicate') {
                        alert('มีรหัสหรือชื่อปัญหานี้อยู่แล้วในระบบ');
                    } else {
                        alert('เกิดข้อผิดพลาด: ' + xhr.responseText);
                    }
                }
            });
        });

        $('#updateForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ route('ITmaintenance.edit-problem') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    alert('บันทึกเรียบร้อยแล้ว');
                    $('#updateForm')[0].reset();
                    loadProblems();
                },
                error: function(xhr) {
                    alert('เกิดข้อผิดพลาด: ' + xhr.responseText);
                }
            });
        });

        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();

            if (!confirm('คุณแน่ใจหรือไม่ที่จะลบข้อมูลนี้')) return;

            const problemId = $(this).data('id');

            $.ajax({
                url: "{{ route('ITmaintenance.delete-problem') }}",
                method: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    PROBLEM_ID: problemId
                },
                success: function() {
                    alert('ลบเรียบร้อยแล้ว');
                    loadProblems();
                },
                error: function(xhr) {
                    alert('เกิดข้อผิดพลาด: ' + xhr.responseText);
                }
            });
        });
    </script>
</body>

</html>
