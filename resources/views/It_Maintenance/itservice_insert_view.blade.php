<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- ใส่ไว้ใน <head> ของ blade หรือ HTML -->

    <title>เพิ่มรายการแจ้งซ่อม | IT Service</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            margin: 0;
            background: linear-gradient(145deg, #e3f2fd, #ffffff);
            padding: 20px;
        }

        .container {
            background: #fff;
            padding: 30px;
            max-width: 1300px;
            margin: auto;
            border-radius: 16px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1);
        }

        h2,
        h3 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 30px;
        }

        .form-grid form {
            display: grid;
            grid-template-columns: 2fr 2fr;
            gap: 30px;
        }

        .form-group.left {
            grid-column: 1;

        }

        .form-group.right {
            grid-column: 2;

        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #333;
        }

        input,
        select,
        textarea {
            width: 95%;
            padding: 8px 12px;
            font-size: 14px;
            border-radius: 6px;
            border: 1px solid #ccc;
            background-color: #fafafa;
        }

        textarea {
            resize: vertical;
            min-height: 60px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin: 30px 0 15px;
            color: #0d47a1;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-bottom: 15px;
        }

        .image-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .image-upload {
            border: 1px dashed #ccc;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        .image-upload input[type="file"] {
            margin-top: 10px;
        }

        .button-bar {
            text-align: center;
            margin-top: 30px;
        }

        .button-bar button {
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            margin: 0 10px;
            cursor: pointer;
            min-width: 120px;
        }

        .btn-save,
        .blues {
            background-color: #1e88e5;
            color: white;
        }

        .btn-delete {
            background-color: #ef5350;
            color: white;
        }

        .btn-exit {
            background-color: #9e9e9e;
            color: white;
        }

        .time-boxes {
            display: flex;
            gap: 15px;
            align-items: center;
            margin: 10px 0;
            font-size: 12px;
        }

        .time-boxes input {
            max-width: 60px;
            text-align: center;
        }

        .colored-box {
            padding: 6px 10px;
            border-radius: 6px;
            color: white;
            font-weight: bold;
        }

        #save-time {
            cursor: pointer;
        }

        .green {
            background-color: #528754;
        }

        .little-green {
            background-color: #4caf50;
        }

        .yellow {
            background-color: #fbc02d;
            /* color: black; */
        }

        .blue {
            background-color: #29b6f6;
        }



        .filter-panel {
            margin-top: 40px;
            background: #f5faff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.03);
        }

        .filter-panel .form-grid {
            margin-top: 0;
        }

        .form-group button {
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .form-group:last-child button {
            white-space: nowrap;
        }

        .btn-group-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-start;
        }

        .btn-group-actions button {
            flex: 1;
            min-width: 120px;
        }

        #search input {
            font-size: 17px;
        }

        button.btn-save {
            border: none !important;
            cursor: pointer;
        }

        .image-compare-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 30px;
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
            background-color: #ccc;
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

        .date-type-container {
            display: flex;
            /* justify-content: space-between; */
            gap: 20px;
            align-items: center;
        }

        .date-type-container-2 {
            display: flex;
            /* justify-content: space-between; */
            gap: 20px;
            align-items: center;
        }

        .radio-type-container {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            align-items: center;
        }

        .radio-column {
            flex: 1;
            /* text-align: center; */
            /* ให้ label และ radio อยู่ตรงกลาง */
        }

        .radio-column label {
            display: block;
            /* font-weight: bold; */
            margin-bottom: 6px;
        }

        .radio-group label {
            display: inline-block;
            margin: 0 10px;
        }

        /* #radio-label-margin-left{
            /* margin-right: 183px; */
        #form-date-time input {
            width: 87%;
            /* display: flex; */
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

        .disflex {
            display: flex;
            align-items: center;
            /* text-align: center; */
            gap: 20px;
        }

        #hardware-select {
            font-family: 'Prompt', sans-serif;
            padding: 24px;
        }

        .select2-container {
            font-family: inherit;
            font-size: inherit;
        }

        .select2-container .select2-selection--single {
            height: 38px;
        }

        /* .select2-selection__rendered {
            line-height: 38px;
        } */

        .select2-selection__arrow {
            height: 38px;
        }
    </style>
</head>

<body>
    @php
        date_default_timezone_set('Asia/Bangkok');
    @endphp
    <div class="topbar">
        <span>👤 {{ Cookie::get('login_user') }}</span>
        <form method="GET" action="{{ route('logout_ITmaintenance.logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="logout-btn">ออกจากระบบ</button>
        </form>
    </div>
    <div class="container">
        <h2>เพิ่มรายการแจ้งซ่อม</h2>
        <h3>แก้ไขได้เฉพาะ ( {{ Cookie::get('login_empid') }} : {{ Cookie::get('login_empname') }} )</h3>
        {{-- <h3>{{ Cookie::get('login_empid') }} : {{ Cookie::get('login_empname') }}</h3> --}}
        <div class="form-grid">
            <form method="POST" action="{{ route('ITmaintenance.insert') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                <div class="form-group left">
                    <div class="section-title">ส่วนที่ 1 : สำหรับผู้แจ้งงาน
                        <div class="form-group">
                            <label>เลขที่แจ้งซ่อม</label>
                            <input type="text" name="REQUEST_ID" value="{{ $newRequestId }}" readonly
                                style="background-color: #9e9e9e">
                            <input type="hidden" name="REQUEST_ID" value="{{ $newRequestId }}">
                        </div>
                        <div class="form-group" id="form-date-time">
                            <div class="date-type-container">
                                <label>วันที่แจ้งซ่อม</label>
                                <div class="radio-column"> <input type="date" name="REQUEST_DATE"
                                        value="{{ date('Y-m-d') }}"> </div>
                                <div class="radio-column"> <input type="time" name="REQUEST_TIME"
                                        value="{{ date('H:i') }}"> </div>
                            </div>

                            {{-- <input type="datetime-local" value="{{ \Carbon\Carbon::parse($result->REQUEST_DATE . ' ' . $result->REQUEST_TIME)->format('Y-m-d\TH:i') }}"> --}}


                            {{-- value="{{ \Carbon\Carbon::parse(substr($result->REQUEST_DATE, 0, 10) . ' ' . $result->REQUEST_TIME)->format('Y-m-d\TH:i') }}"> --}}

                        </div>
                        <div class="form-group" id="radio-type">
                            <div class="radio-type-container">
                                <div class="radio-column">
                                    <label>ประเภท</label>
                                    <div class="radio-group">
                                        <label><input type="radio" name="REQUEST_TYPE" value="ภายใน" checked>
                                            {{-- {{ $result->REQUEST_TYPE == 'Hardware' ? 'checked' : '' }} value="Hardware"> --}}
                                            ภายใน</label>
                                        <label><input type="radio" name="REQUEST_TYPE" value="ภายนอก">
                                            {{-- {{ $result->REQUEST_TYPE != 'Software' ? 'checked' : '' }} value="Software"> --}}
                                            ภายนอก</label>
                                    </div>
                                </div>

                                <div class="radio-column">
                                    <label>ความต้องการ</label>
                                    <div class="radio-group">
                                        <label><input type="radio" name="REQUEST_STATUS" value="S">
                                            {{-- {{ $result->REQUEST_STATUS == 'ด่วน' ? 'checked' : '' }} value="ด่วน"> --}}
                                            ด่วน</label>
                                        <label><input type="radio" name="REQUEST_STATUS" value="N" checked>
                                            {{-- {{ $result->REQUEST_STATUS != 'ด่วน' ? 'checked' : '' }} value="ปกติ"> --}}
                                            ปกติ</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>วันที่ต้องการ</label>
                            <input type="date" name="REQUEST_DATE_REQ" {{-- value="{{ date('Y-m-d') }}" --}}>
                            {{-- <input type="date" name="REQUEST_DATE_REQ" value="{{ $result->REQUEST_DATE_REQ }}"> --}}
                        </div>
                        <div class="form-group">
                            <label>แผนกสั่งงาน</label>
                            <select name="REQUEST_DEPART" id="REQUEST_DEPART">
                                <option selected value="">-- เลือกแผนก --</option>
                                @foreach ($departnameMap as $code => $name)
                                    <option value="{{ $code }}" data-name="{{ $name }}"
                                        {{-- {{ $result->REQUEST_DEPART === $code ? 'selected' : '' }} --}}>
                                        {{ $code }} - {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            {{-- <input type="hidden" name="REQUEST_DEPART_CODE" id="depart-hidden"> --}}
                            <input type="hidden" name="REQUEST_DEPART_NAME" id="depart-name-hidden">
                        </div>
                        <div class="form-group">
                            <label>ชื่อผู้สั่งงาน</label>
                            <input type="text" name="REQUEST_EMPNAME" value="{{ $empName }}">
                        </div>
                        <div class="form-group">
                            <label>สถานที่</label>
                            <input type="text" name="REQUEST_LOCATION" {{-- value="{{ $result->REQUEST_LOCATION }}" --}}>
                        </div>
                        <div class="form-group">
                            <label>ชื่ออุปกรณ์</label>
                            <select id="hardware-select" name="REQUEST_HARDWARE" style="width:100%">
                                <option></option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>ปัญหาที่พบ / ความต้องการ</label>
                            <textarea name="REQUEST_SYMPTOM"></textarea>
                            {{-- {{ $result->REQUEST_SYMPTOM }} --}}

                        </div>
                        <div class="form-group">
                            <label>หมายเหตุ / รายละเอียด</label>
                            <textarea name="DESCRIPTION"></textarea>
                        </div>
                    </div>
                </div>
                @php
                    $readonly = Cookie::get('permission') !== 'ADMIN' ? 'readonly disabled' : '';
                @endphp
                @if (Cookie::get('permission') === 'ADMIN')
                    <div class="form-group right">
                        <div class="section-title">ส่วนที่ 2 : สำหรับเจ้าหน้าที่
                            <div class="form-group">
                                <label>เจ้าหน้าที่ผู้รับเรื่อง</label>

                                <select name="officerName" id="officer-select">
                                    {{-- <option selected value=""></option> --}}
                                    <option selected value="">-- เลือกผู้รับเรื่อง --</option>
                                    @foreach ($officerData as $officer)
                                        <option value="{{ $officer->emp_code }}" data-name="{{ $officer->emp_name }}"
                                            {{-- {{$officer->emp_code ? 'selected' : '' }} --}}>
                                            {{ $officer->emp_code }} - {{ $officer->emp_name }}
                                            ({{ $officer->position }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="OFFICER_EMPNAME" id="officer-name-hidden">
                                <input type="hidden" name="OFFICER_EMPID" id="officer-empid-hidden">
                            </div>
                            {{-- <div class="form-group">
                                <label>วันที่รับเรื่อง</label>
                                <input type="date" name="OFFICER_DATE">
                                    </div> --}}
                            <div class="form-group" id="form-date-time">
                                <div class="date-type-container">
                                    <label>วันที่รับเรื่อง</label>
                                    <div class="radio-column"> <input type="date" name="OFFICER_DATE"
                                            id="officer-date"> </div>
                                    <div class="radio-column"> <input type="time" name="OFFICER_TIME"
                                            id="officer-time"> </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>สถานะ</label>

                                <select name="STATUS">
                                    {{-- <option selected value="">-- เลือกสถานะ --</option> --}}
                                    @foreach ($statusMap as $code => $name)
                                        <option value="{{ $code }}" {{-- {{ $result->STATUS === $code ? 'selected' : '' }} --}}
                                            {{ old('STATUS', $result->STATUS ?? 'N') === $code ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="STATUS" value="N">
                            </div>
                            {{-- <div class="form-group">
                                <label>วันที่แล้วเสร็จ</label>
                                <input type="date" name="FINISH_DATE" value="{{ \Carbon\Carbon::parse($result->FINISH_DATE)->format('Y-m-d') }}">
                                </div> --}}
                            <div class="form-group" id="form-date-time">
                                <div class="date-type-container">
                                    <label>วันที่แล้วเสร็จ</label>
                                    <div class="radio-column"> <input type="date" name="FINISH_DATE"
                                            id="finish-date"> </div>
                                    <div class="radio-column"> <input type="time" name="FINISH_TIME"
                                            id="finish-time"> </div>
                                </div>
                            </div>
                            <div class="form-group disflex">
                                <label>วิธีการดำเนินงาน</label>
                                <textarea name="OFFICER_METHOD" style="width: 60%"></textarea>
                            </div>
                            <div class="form-group" style="">

                            </div>
                            <div class="form-group">
                                <label>ประเภทงานซ่อม</label>
                                <div class="radio-group">
                                    <label><input type="radio" name="REQUEST_JOB_TYPE" value="ซ่อม" checked
                                            {{-- {{ $result->REQUEST_JOB_TYPE == 'ซ่อม' ? 'checked' : '' }} value="ซ่อม" --}}>
                                        ซ่อม</label>
                                    <label><input type="radio" name="REQUEST_JOB_TYPE" value="สร้าง"
                                            {{-- {{ $result->REQUEST_JOB_TYPE == 'สร้าง' ? 'checked' : '' }} value="สร้าง" --}}>
                                        สร้าง </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>สาเหตุที่เกิด</label>
                                <select name="REQUEST_JOB_PROBLEM" id="REQUEST_JOB_PROBLEM">
                                    <option selected value="">-- เลือกสาเหตุปัญหา --</option>
                                    @foreach ($jobProblemMap as $code => $name)
                                        <option value="{{ $code }}" data-name="{{ $name }}">
                                            {{-- {{ $result->REQUEST_JOB_PROBLEM_NAME === $name ? 'selected' : '' }} --}}


                                            {{ $code }} - {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="REQUEST_JOB_PROBLEM_NAME" id="REQUEST_JOB_PROBLEM_NAME">
                            </div>
                        </div>
                        <div class="button-bar">
                            <button class="btn-save" type="submit">บันทึก</button>
                            {{-- <button type="button" class="btn-exit" id="btn-exit"
                                data-url="{{ route('views-detail.ITm') }}">กลับหน้าค้นหา</button> --}}
                        </div>
                    </div>
                    {{-- picture --}}
                    <div class="image-compare-box">
                        <p>รูปภาพก่อนทำ 1</p>
                        <div class="image-preview" id="preview-before-1"></div>
                        <input type="file" name="before_image_1" id="before_image_1" accept="image/*"
                            style="display:none">
                        <button type="button" class="btn choose"
                            onclick="document.getElementById('before_image_1').click()">เลือกรูป</button>
                        <button type="button" class="btn delete"
                            onclick="clearImage('before_image_1', 'preview-before-1')">ลบรูป</button>
                    </div>
                    <div class="image-compare-box">
                        <p>รูปภาพก่อนทำ 2</p>
                        <div class="image-preview" id="preview-before-2"></div>
                        <input type="file" name="before_image_2" id="before_image_2" accept="image/*"
                            style="display:none">
                        <button type="button" class="btn choose"
                            onclick="document.getElementById('before_image_2').click()">เลือกรูป</button>
                        <button type="button" class="btn delete"
                            onclick="clearImage('before_image_2', 'preview-before-2')">ลบรูป</button>
                    </div>
                    <div class="image-compare-box">
                        <p>รูปภาพหลังทำ 1</p>
                        <div class="image-preview" id="preview-after-1"></div>
                        <input type="file" name="after_image_1" id="after_image_1" accept="image/*"
                            style="display:none">
                        <button type="button" class="btn choose"
                            onclick="document.getElementById('after_image_1').click()">เลือกรูป</button>
                        <button type="button" class="btn delete"
                            onclick="clearImage('after_image_1', 'preview-after-1')">ลบรูป</button>
                    </div>
                    <div class="image-compare-box">
                        <p>รูปภาพหลังทำ 2</p>
                        <div class="image-preview" id="preview-after-2"></div>
                        <input type="file" name="after_image_2" id="after_image_2" accept="image/*"
                            style="display:none">
                        <button type="button" class="btn choose"
                            onclick="document.getElementById('after_image_2').click()">เลือกรูป</button>
                        <button type="button" class="btn delete"
                            onclick="clearImage('after_image_2', 'preview-after-2')">ลบรูป</button>
                    </div>
                @else
                    <div class="form-group right">
                        <div class="section-title">ส่วนที่ 2 : สำหรับเจ้าหน้าที่
                            <div class="form-group">
                                <label>เจ้าหน้าที่ผู้รับเรื่อง</label>

                                <select name="officerName" id="officer-select" {{ $readonly }}>
                                    {{-- <option selected value=""></option> --}}
                                    <option selected value="">-- เลือกผู้รับเรื่อง --</option>
                                    @foreach ($officerData as $officer)
                                        <option value="{{ $officer->emp_code }}"
                                            data-name="{{ $officer->emp_name }}" {{-- {{$officer->emp_code ? 'selected' : '' }} --}}>
                                            {{ $officer->emp_code }} - {{ $officer->emp_name }}
                                            ({{ $officer->position }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="OFFICER_EMPNAME" id="officer-name-hidden">
                                <input type="hidden" name="OFFICER_EMPID" id="officer-empid-hidden">
                            </div>
                            {{-- <div class="form-group">
                                <label>วันที่รับเรื่อง</label>
                                <input type="date" name="OFFICER_DATE">
                                    </div> --}}
                            <div class="form-group" id="form-date-time">
                                <div class="date-type-container">
                                    <label>วันที่รับเรื่อง</label>
                                    <div class="radio-column"> <input type="date" name="OFFICER_DATE"
                                            {{ $readonly }}> </div>
                                    <div class="radio-column"> <input type="time" name="OFFICER_TIME"
                                            {{ $readonly }}> </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>สถานะ</label>

                                <select name="STATUS" {{ $readonly }}>
                                    {{-- <option selected value="">-- เลือกสถานะ --</option> --}}
                                    @foreach ($statusMap as $code => $name)
                                        <option value="{{ $code }}" {{-- {{ $result->STATUS === $code ? 'selected' : '' }} --}}
                                            {{ old('STATUS', $result->STATUS ?? 'N') === $code ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="STATUS" value="N">
                            </div>
                            {{-- <div class="form-group">
                                <label>วันที่แล้วเสร็จ</label>
                                <input type="date" name="FINISH_DATE" value="{{ \Carbon\Carbon::parse($result->FINISH_DATE)->format('Y-m-d') }}">
                                </div> --}}
                            <div class="form-group" id="form-date-time">
                                <div class="date-type-container">
                                    <label>วันที่แล้วเสร็จ</label>
                                    <div class="radio-column"> <input type="date" name="FINISH_DATE"
                                            {{ $readonly }}> </div>
                                    <div class="radio-column"> <input type="time" name="FINISH_TIME"
                                            {{ $readonly }}> </div>
                                </div>
                            </div>
                            <div class="form-group disflex">
                                <label>วิธีการดำเนินงาน</label>
                                <textarea name="OFFICER_METHOD" {{ $readonly }} style="width: 60%"></textarea>
                            </div>
                            <div class="form-group" style="">

                            </div>
                            <div class="form-group">
                                <label>ประเภทงานซ่อม</label>
                                <div class="radio-group">
                                    <label><input type="radio" name="REQUEST_JOB_TYPE" value="ซ่อม" checked
                                            {{ $readonly }} {{-- {{ $result->REQUEST_JOB_TYPE == 'ซ่อม' ? 'checked' : '' }} value="ซ่อม" --}}>
                                        ซ่อม</label>
                                    <label><input type="radio" name="REQUEST_JOB_TYPE" value="สร้าง"
                                            {{ $readonly }} {{-- {{ $result->REQUEST_JOB_TYPE == 'สร้าง' ? 'checked' : '' }} value="สร้าง" --}}>
                                        สร้าง </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>สาเหตุที่เกิด</label>
                                <select name="REQUEST_JOB_PROBLEM" id="REQUEST_JOB_PROBLEM" {{ $readonly }}>
                                    <option selected value="">-- เลือกสาเหตุปัญหา --</option>
                                    @foreach ($jobProblemMap as $code => $name)
                                        <option value="{{ $code }}" data-name="{{ $name }}">
                                            {{-- {{ $result->REQUEST_JOB_PROBLEM_NAME === $name ? 'selected' : '' }} --}}


                                            {{ $code }} - {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="REQUEST_JOB_PROBLEM_NAME" id="REQUEST_JOB_PROBLEM_NAME">
                            </div>
                        </div>
                        <div class="button-bar">
                            <button class="btn-save" type="submit">บันทึก</button>
                            {{-- <button type="button" class="btn-exit" id="btn-exit"
                                data-url="{{ route('views-detail.ITm') }}">กลับหน้าค้นหา</button> --}}
                        </div>
                    </div>
                    {{-- picture --}}
                    <div class="image-compare-box">
                        <p>รูปภาพก่อนทำ 1</p>
                        <div class="image-preview" id="preview-before-1"></div>
                        <input type="file" name="before_image_1" id="before_image_1" accept="image/*"
                            style="display:none">
                        <button type="button" class="btn choose"
                            onclick="document.getElementById('before_image_1').click()">เลือกรูป</button>
                        <button type="button" class="btn delete"
                            onclick="clearImage('before_image_1', 'preview-before-1')">ลบรูป</button>
                    </div>
                    <div class="image-compare-box">
                        <p>รูปภาพก่อนทำ 2</p>
                        <div class="image-preview" id="preview-before-2"></div>
                        <input type="file" name="before_image_2" id="before_image_2" accept="image/*"
                            style="display:none">
                        <button type="button" class="btn choose"
                            onclick="document.getElementById('before_image_2').click()">เลือกรูป</button>
                        <button type="button" class="btn delete"
                            onclick="clearImage('before_image_2', 'preview-before-2')">ลบรูป</button>
                    </div>
                @endif
            </form>
            <div class="form-group right">
                <div class="button-bar">
                    {{-- <form method="POST" action="{{ route('itservice.delete_jobs') }}"
                        onsubmit="return confirm('คุณแน่ใจว่าต้องการลบใช่หรือไม่?')" style="display:inline;">
                        @csrf
                        <input type="hidden" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}">
                        <input type="hidden" name="OFFICER_EMPNAME" id="delete-officer-name">
                        <button class="btn-delete" type="submit">ลบ</button>
                    </form> --}}
                    {{-- <button type="button" class="btn-exit"
                        onclick="window.location.href='{{ route('back.dashboard') }}'">ออก</button>
                </div> --}}
                </div>
            </div>

            {{-- <div class="button-bar"> --}}
            {{-- </div> --}}

        </div>



        {{-- </div> --}}
        <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ asset('js/select2.min.js') }}"></script>
        <script>
            //update
            function updateOfficerName() {
                const select = document.getElementById('officer-select');
                const selected = select.options[select.selectedIndex];
                const empName = selected.getAttribute('data-name');
                const empCode = selected.value;
                document.getElementById('officer-name-hidden').value = empName;
                document.getElementById('officer-empid-hidden').value = empCode;
            }

            document.getElementById('officer-select').addEventListener('change', updateOfficerName);

            // เรียกครั้งแรกเมื่อโหลดหน้า
            updateOfficerName();

            function updateDepartName() {
                const select = document.getElementById('REQUEST_DEPART');
                const selected = select.options[select.selectedIndex];
                const code = selected.value;
                const name = selected.getAttribute('data-name') || '';
                document.getElementById('depart-name-hidden').value = name;
                // document.getElementById('depart-hidden').value = code;
            }

            document.getElementById('REQUEST_DEPART').addEventListener('change', updateDepartName);

            updateDepartName();

            // function updateEvaluationName() {
            //     const select = document.getElementById('EVALUATION_EMPNAME');
            //     const selected = select.options[select.selectedIndex];
            //     const code = selected.value;
            //     const name = selected.getAttribute('data-name') || '';
            //     document.getElementById('evaluation-name-hidden').value = name;
            //     document.getElementById('evaluation-id-hidden').value = code;
            // }

            // document.getElementById('EVALUATION_EMPNAME').addEventListener('change', updateEvaluationName);

            // updateEvaluationName();

            // function updateEvaluationScore() {
            //     const select = document.getElementById('EVALUATION_SCORE');
            //     const selected = select.options[select.selectedIndex];
            //     const code = selected.value;
            //     // const name = selected.getAttribute('data-name') || '';
            //     // document.getElementById('evaluation-name-hidden').value = name;
            //     document.getElementById('score-name-hidden').value = code;
            // }

            // document.getElementById('EVALUATION_SCORE').addEventListener('change', updateEvaluationScore);

            // updateEvaluationScore();
            //delete
            // function setDeleteOfficerName() {
            //    const select = document.getElementById('officer-select');
            //    const selected = select.options[select.selectedIndex];
            //    const empName = selected.getAttribute('data-name');
            //    document.getElementById('delete-officer-name').value = empName;
            //}
            // setDeleteOfficerName();

            function updateJobName() {
                const select = document.getElementById('REQUEST_JOB_PROBLEM');
                const selected = select.options[select.selectedIndex];
                const code = selected.value;
                const name = selected.getAttribute('data-name') || '';
                // console.log('code:', code);
                // console.log('name:', name); // 👈 ตรวจดูว่าค่ามาไหม

                document.getElementById('REQUEST_JOB_PROBLEM_NAME').value = name;
                // document.getElementById('depart-hidden').value = code;
            }

            document.getElementById('REQUEST_JOB_PROBLEM').addEventListener('change', updateJobName);

            updateJobName();


            document.addEventListener('DOMContentLoaded', function() {
                // รายการ id ที่ใช้กับรูปภาพ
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
                    }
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
            });


            function bindAutoTime(dateId, timeId) {
                const dateInput = document.getElementById(dateId);
                const timeInput = document.getElementById(timeId);

                if (dateInput && timeInput) {
                    dateInput.addEventListener('change', function() {
                        if (!timeInput.value) {
                            const now = new Date();
                            const hours = now.getHours().toString().padStart(2, '0');
                            const minutes = now.getMinutes().toString().padStart(2, '0');
                            timeInput.value = `${hours}:${minutes}`;
                        }
                    });
                }
            }

            // เรียกใช้กับทุกคู่ที่ต้องการ
            bindAutoTime('officer-date', 'officer-time');
            bindAutoTime('finish-date', 'finish-time');
            bindAutoTime('evo-date', 'evo-time');
        </script>

        <script>
            $(function() {

                $('#hardware-select').select2({
                    placeholder: 'พิมพ์เพื่อค้นหา หรือใส่ค่าใหม่',
                    // language: 'th',
                    tags: true, // อนุญาตให้พิมพ์ค่าใหม่ที่ไม่มีในลิสต์
                    allowClear: true,

                    minimumInputLength: 1,
                    language: {
                        inputTooShort: args =>
                            `พิมพ์อย่างน้อย ${args.minimum - (args.input?.length || 0)} ตัวอักษร`,
                        noResults: () => 'ไม่พบรายการ',
                        searching: () => 'กำลังค้นหา...'
                    },
                    ajax: {
                        url: '/api/hardware-options',
                        dataType: 'json',
                        delay: 250, // debounce
                        data: params => ({
                            q: params.term
                        }),
                        processResults: data => ({
                            results: data.map(x => ({
                                id: x,
                                text: x
                            }))
                        }),
                        cache: true
                    },
                    createTag: params => {
                        const term = $.trim(params.term);
                        if (term === '') return null;
                        return {
                            id: term,
                            text: term,
                            newTag: true
                        };
                    }
                });

                // ตั้งค่าเริ่มต้นถ้ามีค่าเดิม (และอาจจะไม่อยู่ในรายการ AJAX)
                // if (currentVal) {
                //     const option = new Option(currentVal, currentVal, true, true);
                //     $('#hardware-select').append(option).trigger('change');
                // }
            });
        </script>


</body>

</html>
