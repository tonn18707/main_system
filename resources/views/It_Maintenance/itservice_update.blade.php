<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขรายการแจ้งซ่อม | IT Service</title>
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

        #form-date-time input {
            width: 87%;
            /* display: flex; */
        }

        .date-type-container {
            display: flex;
            /* justify-content: space-between; */
            gap: 40px;
            align-items: center;
        }

        .disflex {
            display: flex;
            align-items: center;
            /* text-align: center; */
            gap: 20px;
        }

        .date-type-container-2 {
            display: flex;
            /* justify-content: space-between; */
            gap: 25px;
            align-items: center;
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
        <h2>แก้ไขรายการแจ้งซ่อม</h2>
        <h3>แก้ไขได้เฉพาะ ( {{ $result->REQUEST_EMPID }} : {{ $result->REQUEST_EMPNAME }} )</h3>
        @if ($permission == 'ADMIN')
            <div class="form-grid">
                <form method="POST" action="{{ route('ITmaintenance.update') }}" enctype="multipart/form-data">
                    @csrf
                    {{-- @php dd($jobStatus); @endphp --}}
                    <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                    <input type="hidden" name="empName" value="{{ $empName }}">
                    <div class="form-group left">
                        <div class="section-title">ส่วนที่ 1 : สำหรับผู้แจ้งงาน
                            <div class="form-group">
                                <label>เลขที่แจ้งซ่อม</label>
                                <input type="text" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}" readonly
                                    readonly style="background-color: #9e9e9e">
                                <input type="hidden" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}">
                            </div>
                            <div class="form-group" id="form-date-time">
                                <div class="date-type-container">
                                    <label>วันที่แจ้งซ่อม</label>
                                    <div class="radio-column"> <input type="date" name="REQUEST_DATE"
                                            value="{{ isset($result->REQUEST_DATE) ? \Carbon\Carbon::parse($result->REQUEST_DATE)->format('Y-m-d') : '' }}">
                                    </div>
                                    <div class="radio-column"> <input type="time" name="REQUEST_TIME"
                                            value="{{ isset($result->REQUEST_TIME) ? \Carbon\Carbon::parse($result->REQUEST_TIME)->format('H:i') : '' }}">
                                    </div>
                                </div>

                                {{-- <input type="datetime-local" value="{{ \Carbon\Carbon::parse($result->REQUEST_DATE . ' ' . $result->REQUEST_TIME)->format('Y-m-d\TH:i') }}"> --}}


                                {{-- value="{{ \Carbon\Carbon::parse(substr($result->REQUEST_DATE, 0, 10) . ' ' . $result->REQUEST_TIME)->format('Y-m-d\TH:i') }}"> --}}

                            </div>
                            <div class="form-group" id="radio-type">
                                <div class="radio-type-container">
                                    <div class="radio-column">
                                        <label>ประเภท</label>
                                        <div class="radio-group">
                                            <label><input type="radio" name="REQUEST_TYPE"
                                                    {{ $result->REQUEST_TYPE == 'ภายใน' ? 'checked' : '' }}
                                                    value="ภายใน">
                                                ภายใน</label>
                                            <label><input type="radio" name="REQUEST_TYPE"
                                                    {{ $result->REQUEST_TYPE != 'ภายใน' ? 'checked' : '' }}
                                                    value="ภายนอก">
                                                ภายนอก</label>
                                        </div>
                                    </div>

                                    <div class="radio-column">
                                        <label>ความต้องการ</label>
                                        <div class="radio-group">
                                            <label><input type="radio" name="REQUEST_STATUS"
                                                    {{ $result->REQUEST_STATUS == 'ด่วน' ? 'checked' : '' }}
                                                    value="S">
                                                ด่วน</label>
                                            <label><input type="radio" name="REQUEST_STATUS"
                                                    {{ $result->REQUEST_STATUS != 'ด่วน' ? 'checked' : '' }}
                                                    value="N">
                                                ปกติ</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>วันที่ต้องการ</label>
                                <input type="date" name="REQUEST_DATE_REQ"
                                    value="{{ \Carbon\Carbon::parse($result->REQUEST_DATE_REQ)->format('Y-m-d') }}">
                                {{-- <input type="date" name="REQUEST_DATE_REQ" value="{{ $result->REQUEST_DATE_REQ }}"> --}}
                            </div>
                            <div class="form-group">
                                <label>แผนกสั่งงาน</label>
                                <select name="REQUEST_DEPART" id="REQUEST_DEPART">
                                    @foreach ($departnameMap as $code => $name)
                                        <option value="{{ $code }}" data-name="{{ $name }}"
                                            {{ $result->REQUEST_DEPART === $code ? 'selected' : '' }}>
                                            {{ $code }} - {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="REQUEST_DEPART_NAME" id="depart-name-hidden">
                                {{-- <input type="hidden" name="REQUEST_DEPART" id="depart-hidden"> --}}
                            </div>
                            <div class="form-group">
                                <label>ชื่อผู้แจ้ง</label>
                                <input type="text" name="REQUEST_EMPNAME" value="{{ $result->REQUEST_EMPNAME }}">
                                {{-- <input type="hidden" name="REQUEST_EMPID" value="{{ $result->REQUEST_EMPID }}"> --}}
                            </div>
                            <div class="form-group">
                                <label>สถานที่</label>
                                <input type="text" name="REQUEST_LOCATION" value="{{ $result->REQUEST_LOCATION }}">
                            </div>
                            <div class="form-group">
                                <label>ชื่ออุปกรณ์</label>
                                {{-- <input type="text" name="REQUEST_HARDWARE" value="{{ $result->REQUEST_HARDWARE }}"> --}}
                                <select id="hardware-select" name="REQUEST_HARDWARE" style="width:100%"></select>
                            </div>
                            {{-- <div class="form-group">
                                <label>ชื่ออุปกรณ์</label>
                                <input type="text" name="REQUEST_HARDWARE" list="hardware-list"
                                    value="{{ old('REQUEST_HARDWARE', $result->REQUEST_HARDWARE) }}"
                                    autocomplete="off">

                                <datalist id="hardware-list">
                                    @foreach ($hardwareOptions as $row)
                                        @php $name = $row->REQUEST_HARDWARE ?? ''; @endphp
                                        @if ($name !== '')
                                            <option value="{{ $name }}"></option>
                                        @endif
                                    @endforeach
                                </datalist>
                            </div> --}}
                            <div class="form-group">
                                <label>ปัญหาที่พบ / ความต้องการ</label>
                                <textarea name="REQUEST_SYMPTOM">{{ $result->REQUEST_SYMPTOM }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>หมายเหตุ / รายละเอียด</label>
                                <textarea name="DESCRIPTION">{{ $result->DESCRIPTION }}</textarea>
                            </div>
                        </div>
                    </div>
                    @php
                        $readonly = Cookie::get('permission') !== 'ADMIN' ? 'readonly disabled' : '';
                    @endphp

                    @if (isset($officerData) &&
                            isset($result) &&
                            isset($statusMap) &&
                            isset($totalHours) &&
                            isset($remindTimes) &&
                            isset($jobProblemMap))
                        <div class="form-group right">
                            <div class="section-title">ส่วนที่ 2 : สำหรับเจ้าหน้าที่
                                <div class="form-group">
                                    @php
                                        $hasMatch = collect($officerData)
                                            ->pluck('emp_code')
                                            ->contains($result->OFFICER_EMPID);
                                    @endphp
                                    <label>เจ้าหน้าที่ผู้รับเรื่อง</label>
                                    <select name="officerName" id="officer-select">
                                        <option value="" {{ !$hasMatch ? 'selected' : '' }}>--
                                            เลือกผู้รับเรื่อง
                                            --</option>
                                        @foreach ($officerData as $officer)
                                            <option value="{{ $officer->emp_id }}"
                                                data-name="{{ $officer->emp_name }}"
                                                {{ $result->OFFICER_EMPID === $officer->emp_id ? 'selected' : '' }}>
                                                {{ $officer->emp_id }} - {{ $officer->emp_name }}
                                                ({{ $officer->position }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="OFFICER_EMPNAME" id="officer-name-hidden">
                                    <input type="hidden" name="OFFICER_EMPID" id="officer-empid-hidden">
                                </div>
                                <div class="form-group" id="form-date-time">
                                    <div class="date-type-container">
                                        <label>วันที่รับเรื่อง</label>
                                        <div class="radio-column"> <input type="date" name="OFFICER_DATE"
                                                id="officer-date"
                                                value="{{ $result->OFFICER_DATE ? date('Y-m-d', strtotime($result->OFFICER_DATE)) : '' }}">
                                        </div>
                                        <div class="radio-column"> <input type="time" name="OFFICER_TIME"
                                                id="officer-time"
                                                value="{{ $result->OFFICER_TIME ? date('H:i:s', strtotime($result->OFFICER_TIME)) : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>สถานะ</label>
                                    <select name="STATUS" id="STATUS">
                                        @foreach ($statusMap as $code => $name)
                                            <option value="{{ $code }}"
                                                {{ $result->STATUS === $code ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                        <input type="hidden" name="in_status" id="in_status">
                                    </select>
                                </div>
                                <div class="form-group" id="form-date-time">
                                    <div class="date-type-container">
                                        <label>วันที่แล้วเสร็จ</label>
                                        <div class="radio-column"> <input type="date" name="FINISH_DATE"
                                                id="finish-date"
                                                value="{{ $result->FINISH_DATE ? date('Y-m-d', strtotime($result->OFFICER_DATE)) : '' }}">
                                        </div>
                                        <div class="radio-column"> <input type="time" name="FINISH_TIME"
                                                id="finish-time"
                                                value="{{ $result->FINISH_TIME ? date('H:i:s', strtotime($result->FINISH_TIME)) : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group disflex">
                                    <label>วิธีการดำเนินงาน</label>
                                    <textarea name="OFFICER_METHOD" style="width: 60%"> {{ $result->OFFICER_METHOD }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>ประเภทงานซ่อม</label>
                                    <div class="radio-group">
                                        <label><input type="radio" name="REQUEST_JOB_TYPE"
                                                {{ $result->REQUEST_JOB_TYPE == 'ซ่อม' ? 'checked' : '' }}
                                                value="ซ่อม">
                                            ซ่อม</label>
                                        <label><input type="radio" name="REQUEST_JOB_TYPE"
                                                {{ $result->REQUEST_JOB_TYPE == 'สร้าง' ? 'checked' : '' }}
                                                value="สร้าง">
                                            สร้าง</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>สาเหตุที่เกิด</label>
                                    <select name="REQUEST_JOB_PROBLEM" id="REQUEST_JOB_PROBLEM">
                                        <option selected value="">-- เลือกสาเหตุปัญหา --</option>
                                        @foreach ($jobProblemMap as $code => $name)
                                            <option value="{{ $code }}" data-name="{{ $name }}"
                                                {{ $result->REQUEST_JOB_PROBLEM_NAME === $name ? 'selected' : '' }}>
                                                {{ $code }} - {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="REQUEST_JOB_PROBLEM_NAME"
                                        id="REQUEST_JOB_PROBLEM_NAME">
                                </div>
                            </div>
                            @if ($user_login == $result->REQUEST_EMPID)
                                @if ($status == 'Y')
                                    <div class="section-title section-3">ส่วนที่ 3 : การประเมิณความพึงพอใจ
                                        <div class="form-group disflex">
                                            <label>ผูประเมิน / รับมอบงาน</label>
                                            <select name="EVALUATION_EMPNAME" id="EVALUATION_EMPNAME"
                                                style="width: 50%;">
                                                <option selected value="">-- เลือก --</option>
                                                @foreach ($userDataMap as $code => $name)
                                                    <option value="{{ $code }}"
                                                        data-name="{{ $name }}"
                                                        {{ $result->REQUEST_EMPID == $code ? 'selected' : '' }}>
                                                        {{ $code }} - {{ $name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="EVALUATION_EMPID" id="evaluation-id-hidden">
                                            <input type="hidden" name="EVALUATION_EMPNAME"
                                                id="evaluation-name-hidden">
                                        </div>
                                        <div class="estimate " style="width: 100%;">
                                            <div class="form-group" id="form-date-time">
                                                <div class="date-type-container-2" style="width: 50%;">
                                                    <label>วันที่ประเมิน</label>
                                                    @php
                                                        $raw = old(
                                                            'EVALUATION_DATE',
                                                            optional($result)->EVALUATION_DATE ?? now(),
                                                        );
                                                        $value = \Carbon\Carbon::parse($raw)->format('Y-m-d');
                                                    @endphp
                                                    <div class="radio-column"> <input type="date"
                                                            name="EVALUATION_DATE" value="{{ $value }}">
                                                    </div>
                                                    {{-- <div class="radio-column"> <input type="time" name="FINISH_TIME"> </div> --}}
                                                </div>
                                            </div>
                                            <div class="form-group disflex">
                                                <label>คะแนนประเมิน</label>
                                                <select name="EVALUATION_SCORE" id="EVALUATION_SCORE"
                                                    style="width: 40%;">
                                                    @if (empty($result->EVALUATION_SCORE))
                                                        <option value="" selected>เลือก</option>
                                                    @endif
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <option
                                                            value="{{ $i }}"{{ $result->EVALUATION_SCORE == $i ? 'selected' : '' }}>
                                                            {{ str_repeat('⭐', $i) }}
                                                        </option>
                                                    @endfor
                                                </select>
                                                {{-- <input type="hidden" name="REQUEST_DEPART_CODE" id="depart-hidden"> --}}
                                                <input type="hidden" name="EVALUATION_SCORE" id="score-name-hidden">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <div class="button-bar">
                                <button class="btn-save" type="submit">บันทึก</button>
                            </div>
                        </div>
                        {{-- picture --}}
                        <div class="image-compare-box">
                            <p>รูปภาพก่อนทำ 1</p>
                            <div class="image-preview" id="preview-before-1">
                                @if ($picUrls['pic1'])
                                    <a href="{{ $picUrls['pic1'] }}" target="_blank">
                                        <img src="{{ $picUrls['pic1'] }}" alt="ก่อนทำ 1"
                                            style="max-width: 250px; height:250px; ">
                                    </a>
                                @endif
                            </div>
                            <input type="file" name="before_image_1" id="before_image_1" accept="image/*"
                                style="display:none">
                            <input type="hidden" name="before_image_1_deleted" id="before_image_1_deleted">
                            <input type="hidden" name="before_image_1_old" value="{{ $result->PIC1 }}">
                            <button type="button" class="btn choose"
                                onclick="document.getElementById('before_image_1').click()">เลือกรูป</button>
                            <button type="button" class="btn delete"
                                onclick="clearImage('before_image_1', 'preview-before-1')">ลบรูป</button>
                        </div>
                        <div class="image-compare-box">
                            <p>รูปภาพก่อนทำ 2</p>
                            <div class="image-preview" id="preview-before-2">
                                @if ($picUrls['pic2'])
                                    <a href="{{ $picUrls['pic2'] }}" target="_blank">
                                        <img src="{{ $picUrls['pic2'] }}" alt="ก่อนทำ 2"
                                            style="max-width: 250px; height:250px; ">
                                    </a>
                                @endif
                            </div>
                            <input type="file" name="before_image_2" id="before_image_2" accept="image/*"
                                style="display:none">
                            <input type="hidden" name="before_image_2_deleted" id="before_image_2_deleted">
                            <input type="hidden" name="before_image_2_old" value="{{ $result->PIC2 }}">
                            <button type="button" class="btn choose"
                                onclick="document.getElementById('before_image_2').click()">เลือกรูป</button>
                            <button type="button" class="btn delete"
                                onclick="clearImage('before_image_2', 'preview-before-2')">ลบรูป</button>
                        </div>
                        <div class="image-compare-box">
                            <p>รูปภาพหลังทำ 1</p>
                            <div class="image-preview" id="preview-after-1">
                                @if ($picUrls['pic3'])
                                    <a href="{{ $picUrls['pic3'] }}" target="_blank">
                                        <img src="{{ $picUrls['pic3'] }}" alt="หลังทำ 1"
                                            style="max-width: 250px; height:250px; ">
                                    </a>
                                @endif
                            </div>
                            <input type="file" name="after_image_1" id="after_image_1" accept="image/*"
                                style="display:none">
                            <input type="hidden" name="after_image_1_deleted" id="after_image_1_deleted">
                            <input type="hidden" name="after_image_1_old" value="{{ $result->PIC3 }}">
                            <button type="button" class="btn choose"
                                onclick="document.getElementById('after_image_1').click()">เลือกรูป</button>
                            <button type="button" class="btn delete"
                                onclick="clearImage('after_image_1', 'preview-after-1')">ลบรูป</button>
                        </div>
                        <div class="image-compare-box">
                            <p>รูปภาพหลังทำ 2</p>
                            <div class="image-preview" id="preview-after-2">
                                @if ($picUrls['pic4'])
                                    <a href="{{ $picUrls['pic4'] }}" target="_blank">
                                        <img src="{{ $picUrls['pic4'] }}" alt="หลังทำ 2"
                                            style="max-width: 250px; height:250px; ">
                                    </a>
                                @endif
                            </div>
                            <input type="file" name="after_image_2" id="after_image_2" accept="image/*"
                                style="display:none">
                            <input type="hidden" name="after_image_2_deleted" id="after_image_2_deleted">
                            <input type="hidden" name="after_image_2_old" value="{{ $result->PIC4 }}">
                            <button type="button" class="btn choose"
                                onclick="document.getElementById('after_image_2').click()">เลือกรูป</button>
                            <button type="button" class="btn delete"
                                onclick="clearImage('after_image_2', 'preview-after-2')">ลบรูป</button>
                        </div>
                    @endif
                </form>
                <div class="form-group right">
                    <div class="button-bar">
                        <form method="POST" action="{{ route('ITmaintenance.delete_jobs') }}"
                            onsubmit="return confirm('คุณแน่ใจว่าต้องการลบใช่หรือไม่?')" style="display:inline;">
                            @csrf
                            <input type="hidden" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}">
                            <input type="hidden" name="OFFICER_EMPNAME" id="delete-officer-name">
                            <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                            @if ($show != true)
                                <style>
                                    .btn-delete {
                                        display: none;
                                    }
                                </style>
                            @endif
                            <button class="btn-delete" type="submit">ลบ</button>
                        </form>
                        {{-- <button type="button" class="btn-exit" id="btn-exit"
                        data-url="{{ route('views-detail.ITm') }}">กลับหน้าค้นหา</button> --}}
                    </div>
                </div>
            </div>
        @else
            @if ($empid == $result->REQUEST_EMPID)
                <div class="form-grid">
                    <form method="POST" action="{{ route('ITmaintenance.update') }}" enctype="multipart/form-data">
                        @csrf
                        {{-- @php dd($jobStatus); @endphp --}}
                        <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                        <input type="hidden" name="empName" value="{{ $empName }}">
                        <div class="form-group left">
                            <div class="section-title">ส่วนที่ 1 : สำหรับผู้แจ้งงาน
                                <div class="form-group">
                                    <label>เลขที่แจ้งซ่อม</label>
                                    <input type="text" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}"
                                        readonly readonly style="background-color: #9e9e9e">
                                    <input type="hidden" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}">
                                </div>
                                <div class="form-group" id="form-date-time">
                                    <div class="date-type-container">
                                        <label>วันที่แจ้งซ่อม</label>
                                        <div class="radio-column"> <input type="date" name="REQUEST_DATE"
                                                value="{{ isset($result->REQUEST_DATE) ? \Carbon\Carbon::parse($result->REQUEST_DATE)->format('Y-m-d') : '' }}">
                                        </div>
                                        <div class="radio-column"> <input type="time" name="REQUEST_TIME"
                                                value="{{ isset($result->REQUEST_TIME) ? \Carbon\Carbon::parse($result->REQUEST_TIME)->format('H:i') : '' }}">
                                        </div>
                                    </div>

                                    {{-- <input type="datetime-local" value="{{ \Carbon\Carbon::parse($result->REQUEST_DATE . ' ' . $result->REQUEST_TIME)->format('Y-m-d\TH:i') }}"> --}}


                                    {{-- value="{{ \Carbon\Carbon::parse(substr($result->REQUEST_DATE, 0, 10) . ' ' . $result->REQUEST_TIME)->format('Y-m-d\TH:i') }}"> --}}

                                </div>
                                <div class="form-group" id="radio-type">
                                    <div class="radio-type-container">
                                        <div class="radio-column">
                                            <label>ประเภท</label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="REQUEST_TYPE"
                                                        {{ $result->REQUEST_TYPE == 'ภายใน' ? 'checked' : '' }}
                                                        value="ภายใน">
                                                    ภายใน</label>
                                                <label><input type="radio" name="REQUEST_TYPE"
                                                        {{ $result->REQUEST_TYPE = !'ภายใน' ? 'checked' : '' }}
                                                        value="ภายนอก">
                                                    ภายนอก</label>
                                            </div>
                                        </div>

                                        <div class="radio-column">
                                            <label>ความต้องการ</label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="REQUEST_STATUS"
                                                        {{ $result->REQUEST_STATUS == 'ด่วน' ? 'checked' : '' }}
                                                        value="S">
                                                    ด่วน</label>
                                                <label><input type="radio" name="REQUEST_STATUS"
                                                        {{ $result->REQUEST_STATUS != 'ด่วน' ? 'checked' : '' }}
                                                        value="N">
                                                    ปกติ</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>วันที่ต้องการ</label>
                                    <input type="date" name="REQUEST_DATE_REQ"
                                        value="{{ \Carbon\Carbon::parse($result->REQUEST_DATE_REQ)->format('Y-m-d') }}">
                                    {{-- <input type="date" name="REQUEST_DATE_REQ" value="{{ $result->REQUEST_DATE_REQ }}"> --}}
                                </div>
                                <div class="form-group">
                                    <label>แผนกสั่งงาน</label>
                                    <select name="REQUEST_DEPART" id="REQUEST_DEPART">
                                        @foreach ($departnameMap as $code => $name)
                                            <option value="{{ $code }}" data-name="{{ $name }}"
                                                {{ $result->REQUEST_DEPART === $code ? 'selected' : '' }}>
                                                {{ $code }} - {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="REQUEST_DEPART_NAME" id="depart-name-hidden">
                                    {{-- <input type="hidden" name="REQUEST_DEPART" id="depart-hidden"> --}}
                                </div>
                                <div class="form-group">
                                    <label>ชื่อผู้แจ้ง</label>
                                    <input type="text" name="REQUEST_EMPNAME"
                                        value="{{ $result->REQUEST_EMPNAME }}">
                                    {{-- <input type="hidden" name="REQUEST_EMPID" value="{{ $result->REQUEST_EMPID }}"> --}}
                                </div>
                                <div class="form-group">
                                    <label>สถานที่</label>
                                    <input type="text" name="REQUEST_LOCATION"
                                        value="{{ $result->REQUEST_LOCATION }}">
                                </div>
                                <div class="form-group">
                                    <label>ชื่ออุปกรณ์</label>
                                    <select id="hardware-select" name="REQUEST_HARDWARE" style="width:100%"></select>
                                </div>
                                <div class="form-group">
                                    <label>ปัญหาที่พบ / ความต้องการ</label>
                                    <textarea name="REQUEST_SYMPTOM">{{ $result->REQUEST_SYMPTOM }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>หมายเหตุ / รายละเอียด</label>
                                    <textarea name="DESCRIPTION">{{ $result->DESCRIPTION }}</textarea>
                                </div>
                            </div>
                        </div>
                        @php
                            $readonly = Cookie::get('permission') !== 'ADMIN' ? 'readonly disabled' : '';
                        @endphp

                        @if (isset($officerData) &&
                                isset($result) &&
                                isset($statusMap) &&
                                isset($totalHours) &&
                                isset($remindTimes) &&
                                isset($jobProblemMap))
                            <div class="form-group right">
                                <div class="section-title">ส่วนที่ 2 : สำหรับเจ้าหน้าที่
                                    <div class="form-group">
                                        <label>เจ้าหน้าที่ผู้รับเรื่อง</label>
                                        <select name="officerName" id="officer-select" {{ $readonly }}>
                                            <option selected value="">-- เลือกผู้รับเรื่อง --</option>
                                            {{-- @foreach ($officerData as $officer)
                                        <option value="{{ $officer->emp_code }}"
                                            data-name="{{ $officer->emp_name }}"
                                            {{ $result->OFFICER_EMPID === $officer->emp_code ? 'selected' : '' }}>
                                            {{ $officer->emp_code }} - {{ $officer->emp_name }}
                                            ({{ $officer->position }})
                                        </option>
                                    @endforeach --}}
                                        </select>
                                        <input type="hidden" name="OFFICER_EMPNAME" id="officer-name-hidden">
                                        <input type="hidden" name="OFFICER_EMPID" id="officer-empid-hidden">
                                    </div>
                                    <div class="form-group" id="form-date-time">
                                        <div class="date-type-container">
                                            <label>วันที่รับเรื่อง</label>
                                            <div class="radio-column"> <input type="date" name="OFFICER_DATE"
                                                    {{ $readonly }} {{-- value="{{ date('Y-m-d') }}" --}}> </div>
                                            <div class="radio-column"> <input type="time" name="OFFICER_TIME"
                                                    {{ $readonly }} {{-- value="{{ $result->OFFICER_TIME ? date('H:i:s', strtotime($result->OFFICER_TIME)) : '' }}"
                                                     --}}>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>สถานะ</label>
                                        <select name="STATUS" id="STATUS"{{ $readonly }}>
                                            @foreach ($statusMap as $code => $name)
                                                <option value="{{ $code }}"
                                                    {{ $result->STATUS === $code ? 'selected' : '' }}>
                                                    {{ $name }}
                                                </option>
                                            @endforeach
                                            <input type="hidden" name="in_status" id="in_status">
                                        </select>
                                    </div>
                                    <div class="form-group" id="form-date-time">
                                        <div class="date-type-container">
                                            <label>วันที่แล้วเสร็จ</label>
                                            <div class="radio-column"> <input type="date" name="FINISH_DATE"
                                                    id="finish-date"
                                                    value="{{ $result->FINISH_DATE ? date('Y-m-d', strtotime($result->OFFICER_DATE)) : '' }}"
                                                    {{ $readonly }}>
                                            </div>
                                            <div class="radio-column"> <input type="time" name="FINISH_TIME"
                                                    id="finish-time"
                                                    value="{{ $result->FINISH_TIME ? date('H:i:s', strtotime($result->FINISH_TIME)) : '' }}"
                                                    {{ $readonly }}>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>วิธีการดำเนินงาน</label>
                                        <textarea name="OFFICER_METHOD" {{ $readonly }}>{{ $result->OFFICER_METHOD }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>ประเภทงานซ่อม</label>
                                        <div class="radio-group">
                                            <label><input type="radio" name="REQUEST_JOB_TYPE" {{ $readonly }}
                                                    {{ $result->REQUEST_JOB_TYPE == 'ซ่อม' ? 'checked' : '' }}
                                                    value="ซ่อม">
                                                ซ่อม</label>
                                            <label><input type="radio" name="REQUEST_JOB_TYPE" {{ $readonly }}
                                                    {{ $result->REQUEST_JOB_TYPE == 'สร้าง' ? 'checked' : '' }}
                                                    value="สร้าง">
                                                สร้าง</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>สาเหตุที่เกิด</label>
                                        <select name="REQUEST_JOB_PROBLEM" id="REQUEST_JOB_PROBLEM"
                                            {{ $readonly }}>
                                            <option selected value="">-- เลือกสาเหตุปัญหา --
                                            </option>
                                            @foreach ($jobProblemMap as $code => $name)
                                                <option value="{{ $code }}"
                                                    data-name="{{ $name }}"
                                                    {{ $result->REQUEST_JOB_PROBLEM_NAME === $name ? 'selected' : '' }}>
                                                    {{ $code }} - {{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="REQUEST_JOB_PROBLEM_NAME"
                                            id="REQUEST_JOB_PROBLEM_NAME">
                                    </div>
                                </div>
                                @if ($user_login == $result->REQUEST_EMPID)
                                    @if ($status == 'Y')
                                        <div class="section-title section-3">ส่วนที่ 3 : การประเมิณความพึงพอใจ
                                            <div class="form-group disflex">
                                                <label>ผูประเมิน / รับมอบงาน</label>
                                                <select name="EVALUATION_EMPNAME" id="EVALUATION_EMPNAME"
                                                    style="width: 50%;">
                                                    <option selected value="">-- เลือก --</option>
                                                    @foreach ($userDataMap as $code => $name)
                                                        <option value="{{ $code }}"
                                                            data-name="{{ $name }}"
                                                            {{ $result->REQUEST_EMPID == $code ? 'selected' : '' }}>
                                                            {{ $code }} - {{ $name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="hidden" name="EVALUATION_EMPID"
                                                    id="evaluation-id-hidden">
                                                <input type="hidden" name="EVALUATION_EMPNAME"
                                                    id="evaluation-name-hidden">
                                            </div>
                                            <div class="estimate " style="width: 100%;">
                                                <div class="form-group" id="form-date-time">
                                                    <div class="date-type-container-2" style="width: 50%;">
                                                        <label>วันที่ประเมิน</label>
                                                        @php
                                                            $raw = old(
                                                                'EVALUATION_DATE',
                                                                optional($result)->EVALUATION_DATE ?? now(),
                                                            );
                                                            $value = \Carbon\Carbon::parse($raw)->format('Y-m-d');
                                                        @endphp
                                                        <div class="radio-column"> <input type="date"
                                                                name="EVALUATION_DATE" value="{{ $value }}">
                                                        </div>
                                                        {{-- <div class="radio-column"> <input type="time" name="FINISH_TIME"> </div> --}}
                                                    </div>
                                                </div>
                                                <div class="form-group disflex">
                                                    <label>คะแนนประเมิน</label>
                                                    <select name="EVALUATION_SCORE" id="EVALUATION_SCORE"
                                                        style="width: 40%;">
                                                        @if (empty($result->EVALUATION_SCORE))
                                                            <option value="" selected>เลือก</option>
                                                        @endif
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}"
                                                                {{ $result->EVALUATION_SCORE == $i ? 'selected' : '' }}>
                                                                {{ str_repeat('⭐', $i) }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                    {{-- <input type="hidden" name="REQUEST_DEPART_CODE" id="depart-hidden"> --}}
                                                    <input type="hidden" name="EVALUATION_SCORE"
                                                        id="score-name-hidden">
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif


                                <div class="button-bar">
                                    <button class="btn-save" type="submit">บันทึก</button>
                                </div>
                            </div>
                            {{-- picture --}}
                            <div class="image-compare-box">
                                <p>รูปภาพก่อนทำ 1</p>
                                <div class="image-preview" id="preview-before-1">
                                    @if ($picUrls['pic1'])
                                        <a href="{{ $picUrls['pic1'] }}" target="_blank">
                                            <img src="{{ $picUrls['pic1'] }}" alt="ก่อนทำ 1"
                                                style="max-width: 250px; height:250px; ">
                                        </a>
                                    @endif
                                </div>
                                <input type="file" name="before_image_1" id="before_image_1" accept="image/*"
                                    style="display:none">
                                <input type="hidden" name="before_image_1_deleted" id="before_image_1_deleted">
                                <input type="hidden" name="before_image_1_old" value="{{ $result->PIC1 }}">
                                <button type="button" class="btn choose"
                                    onclick="document.getElementById('before_image_1').click()">เลือกรูป</button>
                                <button type="button" class="btn delete"
                                    onclick="clearImage('before_image_1', 'preview-before-1')">ลบรูป</button>
                            </div>
                            <div class="image-compare-box">
                                <p>รูปภาพก่อนทำ 2</p>
                                <div class="image-preview" id="preview-before-2">
                                    @if ($picUrls['pic2'])
                                        <a href="{{ $picUrls['pic2'] }}" target="_blank">
                                            <img src="{{ $picUrls['pic2'] }}" alt="ก่อนทำ 2"
                                                style="max-width: 250px; height:250px; ">
                                        </a>
                                    @endif
                                </div>
                                <input type="file" name="before_image_2" id="before_image_2" accept="image/*"
                                    style="display:none">
                                <input type="hidden" name="before_image_2_deleted" id="before_image_2_deleted">
                                <input type="hidden" name="before_image_2_old" value="{{ $result->PIC2 }}">
                                <button type="button" class="btn choose"
                                    onclick="document.getElementById('before_image_2').click()">เลือกรูป</button>
                                <button type="button" class="btn delete"
                                    onclick="clearImage('before_image_2', 'preview-before-2')">ลบรูป</button>
                            </div>
                        @else
                            <div class="form-group right">
                                <div class="section-title">ส่วนที่ 2 : สำหรับเจ้าหน้าที่</div>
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
                                                {{-- value="{{ date('Y-m-d') }}" --}}> </div>
                                        <div class="radio-column"> <input type="time" name="OFFICER_TIME"
                                                value="{{ $result->OFFICER_TIME ? date('H:i:s', strtotime($result->OFFICER_TIME)) : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>สถานะ</label>

                                    <select name="STATUS" id="STATUS"{{ $readonly }}>
                                        <option selected value="">-- เลือกสถานะ --</option>
                                        @foreach ($statusMap as $code => $name)
                                            <option value="{{ $code }}" {{-- {{ $result->STATUS === $code ? 'selected' : '' }} --}}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                        <input type="hidden" name="in_status" id="in_status">
                                    </select>
                                </div>
                                <div class="form-group" id="form-date-time">
                                    <div class="date-type-container">
                                        <label>วันที่แล้วเสร็จ</label>
                                        <div class="radio-column"> <input type="date" name="FINISH_DATE"
                                                {{ $readonly }}> </div>
                                        <div class="radio-column"> <input type="time" name="FINISH_TIME"
                                                {{ $readonly }}> </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>วิธีการดำเนินงาน</label>
                                    <textarea name="OFFICER_METHOD" readonly>{{ $result->OFFICER_METHOD }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>ประเภทงานซ่อม</label>
                                    <div class="radio-group">
                                        <label><input type="radio" name="REQUEST_JOB_TYPE" value="ซ่อม"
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
                                    <input type="hidden" name="REQUEST_JOB_PROBLEM_NAME"
                                        id="REQUEST_JOB_PROBLEM_NAME">
                                </div>
                                <div class="button-bar">
                                    <button class="btn-save" type="submit">บันทึก</button>
                                    {{-- <button type="button" class="btn-exit" id="btn-exit"
                                data-url="{{ route('itservice.index') }}">กลับหน้าค้นหา</button> --}}
                                </div>
                            </div>
                            {{-- picture --}}
                            <div class="image-compare-box">
                                <p>รูปภาพก่อนทำ 1</p>
                                <div class="image-preview" id="preview-before-1">
                                    @if ($picUrls['pic1'])
                                        <a href="{{ $picUrls['pic1'] }}" target="_blank">
                                            <img src="{{ $picUrls['pic1'] }}" alt="ก่อนทำ 1"
                                                style="max-width: 250px; height:250px; ">
                                        </a>
                                    @endif
                                </div>
                                <input type="file" name="before_image_1" id="before_image_1" accept="image/*"
                                    style="display:none">
                                <input type="hidden" name="before_image_1_old" value="{{ $result->PIC1 }}">
                                <button type="button" class="btn choose"
                                    onclick="document.getElementById('before_image_1').click()">เลือกรูป</button>
                                <button type="button" class="btn delete"
                                    onclick="clearImage('before_image_1', 'preview-before-1')">ลบรูป</button>
                            </div>
                            <div class="image-compare-box">
                                <p>รูปภาพก่อนทำ 2</p>
                                <div class="image-preview" id="preview-before-2">
                                    @if ($picUrls['pic2'])
                                        <a href="{{ $picUrls['pic2'] }}" target="_blank">
                                            <img src="{{ $picUrls['pic2'] }}" alt="ก่อนทำ 2"
                                                style="max-width: 250px; height:250px; ">
                                        </a>
                                    @endif
                                </div>
                                <input type="file" name="before_image_2" id="before_image_2" accept="image/*"
                                    style="display:none">
                                <input type="hidden" name="before_image_2_old" value="{{ $result->PIC2 }}">
                                <button type="button" class="btn choose"
                                    onclick="document.getElementById('before_image_2').click()">เลือกรูป</button>
                                <button type="button" class="btn delete"
                                    onclick="clearImage('before_image_2', 'preview-before-2')">ลบรูป</button>
                            </div>
                            <div class="image-compare-box">
                                <p>รูปภาพหลังทำ 1</p>
                                <div class="image-preview" id="preview-after-1">
                                    @if ($picUrls['pic3'])
                                        <a href="{{ $picUrls['pic3'] }}" target="_blank">
                                            <img src="{{ $picUrls['pic3'] }}" alt="หลังทำ 1"
                                                style="max-width: 250px; height:250px; ">
                                        </a>
                                    @endif
                                </div>
                                <input type="file" name="after_image_1" id="after_image_1" accept="image/*"
                                    style="display:none">
                                <input type="hidden" name="after_image_1_old" value="{{ $result->PIC3 }}">
                                <button type="button" class="btn choose"
                                    onclick="document.getElementById('after_image_1').click()">เลือกรูป</button>
                                <button type="button" class="btn delete"
                                    onclick="clearImage('after_image_1', 'preview-after-1')">ลบรูป</button>
                            </div>
                            <div class="image-compare-box">
                                <p>รูปภาพหลังทำ 2</p>
                                <div class="image-preview" id="preview-after-2">
                                    @if ($picUrls['pic4'])
                                        <a href="{{ $picUrls['pic4'] }}" target="_blank">
                                            <img src="{{ $picUrls['pic4'] }}" alt="หลังทำ 2"
                                                style="max-width: 250px; height:250px; ">
                                        </a>
                                    @endif
                                </div>
                                <input type="file" name="after_image_2" id="after_image_2" accept="image/*"
                                    style="display:none">
                                <input type="hidden" name="after_image_2_old" value="{{ $result->PIC4 }}">
                                <button type="button" class="btn choose"
                                    onclick="document.getElementById('after_image_2').click()">เลือกรูป</button>
                                <button type="button" class="btn delete"
                                    onclick="clearImage('after_image_2', 'preview-after-2')">ลบรูป</button>
                            </div>
                        @endif
                    </form>
                    <div class="form-group right">
                        <div class="button-bar">
                            <form method="POST" action="{{ route('ITmaintenance.delete_jobs') }}"
                                onsubmit="return confirm('คุณแน่ใจว่าต้องการลบใช่หรือไม่?')" style="display:inline;">
                                @csrf
                                <input type="hidden" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}">
                                <input type="hidden" name="OFFICER_EMPNAME" id="delete-officer-name">
                                <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                                @if ($show != true)
                                    <style>
                                        .btn-delete {
                                            display: none;
                                        }
                                    </style>
                                @endif
                                <button class="btn-delete" type="submit">ลบ</button>
                            </form>
                            {{-- <button type="button" class="btn-exit" id="btn-exit"
                        data-url="{{ route('views-detail.ITm') }}">กลับหน้าค้นหา</button> --}}
                        </div>
                    </div>
                </div>
            @else
                <div class="form-grid">
                    @php
                        $readonly = Cookie::get('permission') !== 'ADMIN' ? 'readonly disabled' : '';
                    @endphp
                    <form method="POST" action="{{ route('ITmaintenance.update') }}"
                        enctype="multipart/form-data">
                        @csrf
                        {{-- @php dd($jobStatus); @endphp --}}
                        <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                        <input type="hidden" name="empName" value="{{ $empName }}">
                        <div class="form-group left">
                            <div class="section-title">ส่วนที่ 1 : สำหรับผู้แจ้งงาน
                                <div class="form-group">
                                    <label>เลขที่แจ้งซ่อม</label>
                                    <input type="text" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}"
                                        {{ $readonly }} readonly readonly style="background-color: #9e9e9e">
                                    <input type="hidden" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}"
                                        {{ $readonly }}>
                                </div>
                                <div class="form-group" id="form-date-time">
                                    <div class="date-type-container">
                                        <label>วันที่แจ้งซ่อม</label>
                                        <div class="radio-column"> <input type="date" name="REQUEST_DATE"
                                                value="{{ isset($result->REQUEST_DATE) ? \Carbon\Carbon::parse($result->REQUEST_DATE)->format('Y-m-d') : '' }}"
                                                {{ $readonly }}>
                                        </div>
                                        <div class="radio-column"> <input type="time" name="REQUEST_TIME"
                                                value="{{ isset($result->REQUEST_TIME) ? \Carbon\Carbon::parse($result->REQUEST_TIME)->format('H:i') : '' }}"
                                                {{ $readonly }}>
                                        </div>
                                    </div>

                                    {{-- <input type="datetime-local" value="{{ \Carbon\Carbon::parse($result->REQUEST_DATE . ' ' . $result->REQUEST_TIME)->format('Y-m-d\TH:i') }}"> --}}


                                    {{-- value="{{ \Carbon\Carbon::parse(substr($result->REQUEST_DATE, 0, 10) . ' ' . $result->REQUEST_TIME)->format('Y-m-d\TH:i') }}"> --}}

                                </div>
                                <div class="form-group" id="radio-type">
                                    <div class="radio-type-container">
                                        <div class="radio-column">
                                            <label>ประเภท</label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="REQUEST_TYPE"
                                                        {{ $result->REQUEST_TYPE == 'ภายใน' ? 'checked' : '' }}
                                                        value="ภายใน" {{ $readonly }}>
                                                    ภายใน</label>
                                                <label><input type="radio" name="REQUEST_TYPE"
                                                        {{ $result->REQUEST_TYPE != 'ภายนอก' ? 'checked' : '' }}
                                                        value="ภายนอก" {{ $readonly }}>
                                                    ภายนอก</label>
                                            </div>
                                        </div>

                                        <div class="radio-column">
                                            <label>ความต้องการ</label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="REQUEST_STATUS"
                                                        {{ $result->REQUEST_STATUS == 'ด่วน' ? 'checked' : '' }}
                                                        value="S" {{ $readonly }}>
                                                    ด่วน</label>
                                                <label><input type="radio" name="REQUEST_STATUS"
                                                        {{ $result->REQUEST_STATUS != 'ด่วน' ? 'checked' : '' }}
                                                        value="N" {{ $readonly }}>
                                                    ปกติ</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>วันที่ต้องการ</label>
                                    <input type="date" name="REQUEST_DATE_REQ"
                                        value="{{ \Carbon\Carbon::parse($result->REQUEST_DATE_REQ)->format('Y-m-d') }}"
                                        {{ $readonly }}>
                                    {{-- <input type="date" name="REQUEST_DATE_REQ" value="{{ $result->REQUEST_DATE_REQ }}"> --}}
                                </div>
                                <div class="form-group">
                                    <label>แผนกสั่งงาน</label>
                                    <select name="REQUEST_DEPART" id="REQUEST_DEPART" {{ $readonly }}>
                                        @foreach ($departnameMap as $code => $name)
                                            <option value="{{ $code }}" data-name="{{ $name }}"
                                                {{ $result->REQUEST_DEPART === $code ? 'selected' : '' }}
                                                {{ $readonly }}>
                                                {{ $code }} - {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="REQUEST_DEPART_NAME" id="depart-name-hidden">
                                    {{-- <input type="hidden" name="REQUEST_DEPART" id="depart-hidden"> --}}
                                </div>
                                <div class="form-group">
                                    <label>ชื่อผู้แจ้ง</label>
                                    <input type="text" name="REQUEST_EMPNAME"
                                        value="{{ $result->REQUEST_EMPNAME }}" {{ $readonly }}>
                                    {{-- <input type="hidden" name="REQUEST_EMPID" value="{{ $result->REQUEST_EMPID }}"> --}}
                                </div>
                                <div class="form-group">
                                    <label>สถานที่</label>
                                    <input type="text" name="REQUEST_LOCATION"
                                        value="{{ $result->REQUEST_LOCATION }}" {{ $readonly }}>
                                </div>
                                <div class="form-group">
                                    <label>ชื่ออุปกรณ์</label>
                                    <select id="hardware-select" name="REQUEST_HARDWARE" style="width:100%"
                                        {{ $readonly }}></select>
                                </div>
                                <div class="form-group">
                                    <label>ปัญหาที่พบ / ความต้องการ</label>
                                    <textarea name="REQUEST_SYMPTOM" {{ $readonly }}>{{ $result->REQUEST_SYMPTOM }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>หมายเหตุ / รายละเอียด</label>
                                    <textarea name="DESCRIPTION" {{ $readonly }}>{{ $result->DESCRIPTION }}</textarea>
                                </div>
                            </div>
                        </div>
                        @if (isset($officerData) &&
                                isset($result) &&
                                isset($statusMap) &&
                                isset($totalHours) &&
                                isset($remindTimes) &&
                                isset($jobProblemMap))
                            <div class="form-group right">
                                <div class="section-title">ส่วนที่ 2 : สำหรับเจ้าหน้าที่
                                    <div class="form-group">
                                        <label>เจ้าหน้าที่ผู้รับเรื่อง</label>
                                        <select name="officerName" id="officer-select" {{ $readonly }}>
                                            <option selected value="">-- เลือกผู้รับเรื่อง --</option>
                                            {{-- @foreach ($officerData as $officer)
                                        <option value="{{ $officer->emp_code }}"
                                            data-name="{{ $officer->emp_name }}"
                                            {{ $result->OFFICER_EMPID === $officer->emp_code ? 'selected' : '' }}>
                                            {{ $officer->emp_code }} - {{ $officer->emp_name }}
                                            ({{ $officer->position }})
                                        </option>
                                    @endforeach --}}
                                        </select>
                                        <input type="hidden" name="OFFICER_EMPNAME" id="officer-name-hidden">
                                        <input type="hidden" name="OFFICER_EMPID" id="officer-empid-hidden">
                                    </div>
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
                                        <select name="STATUS" id="STATUS"{{ $readonly }}>
                                            @foreach ($statusMap as $code => $name)
                                                <option value="{{ $code }}"
                                                    {{ $result->STATUS === $code ? 'selected' : '' }}>
                                                    {{ $name }}
                                                </option>
                                            @endforeach
                                            <input type="hidden" name="in_status" id="in_status">
                                        </select>
                                    </div>
                                    <div class="form-group" id="form-date-time">
                                        <div class="date-type-container">
                                            <label>วันที่แล้วเสร็จ</label>
                                            <div class="radio-column"> <input type="date" name="FINISH_DATE"
                                                    {{ $readonly }}> </div>
                                            <div class="radio-column"> <input type="time" name="FINISH_TIME"
                                                    {{ $readonly }}> </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>วิธีการดำเนินงาน</label>
                                        <textarea name="OFFICER_METHOD" {{ $readonly }}>{{ $result->OFFICER_METHOD }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>ประเภทงานซ่อม</label>
                                        <div class="radio-group">
                                            <label><input type="radio" name="REQUEST_JOB_TYPE" {{ $readonly }}
                                                    {{ $result->REQUEST_JOB_TYPE == 'ซ่อม' ? 'checked' : '' }}
                                                    value="ซ่อม">
                                                ซ่อม</label>
                                            <label><input type="radio" name="REQUEST_JOB_TYPE" {{ $readonly }}
                                                    {{ $result->REQUEST_JOB_TYPE == 'สร้าง' ? 'checked' : '' }}
                                                    value="สร้าง">
                                                สร้าง</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>สาเหตุที่เกิด</label>
                                        <select name="REQUEST_JOB_PROBLEM" id="REQUEST_JOB_PROBLEM"
                                            {{ $readonly }}>
                                            <option selected value="">-- เลือกสาเหตุปัญหา --
                                            </option>
                                            @foreach ($jobProblemMap as $code => $name)
                                                <option value="{{ $code }}"
                                                    data-name="{{ $name }}"
                                                    {{ $result->REQUEST_JOB_PROBLEM_NAME === $name ? 'selected' : '' }}>
                                                    {{ $code }} - {{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="REQUEST_JOB_PROBLEM_NAME"
                                            id="REQUEST_JOB_PROBLEM_NAME">
                                    </div>
                                </div>
                                @if ($user_login == $result->REQUEST_EMPID)
                                    @if ($status == 'Y')
                                        <div class="section-title section-3">ส่วนที่ 3 : การประเมิณความพึงพอใจ
                                            <div class="form-group disflex">
                                                <label>ผูประเมิน / รับมอบงาน</label>
                                                <select name="EVALUATION_EMPNAME" id="EVALUATION_EMPNAME"
                                                    style="width: 50%;">
                                                    <option selected value="">-- เลือก --</option>
                                                    @foreach ($userDataMap as $code => $name)
                                                        <option value="{{ $code }}"
                                                            data-name="{{ $name }}"
                                                            {{ $result->EVALUATION_EMPID == $code ? 'selected' : '' }}>
                                                            {{ $code }} - {{ $name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="hidden" name="EVALUATION_EMPID"
                                                    id="evaluation-id-hidden">
                                                <input type="hidden" name="EVALUATION_EMPNAME"
                                                    id="evaluation-name-hidden">
                                            </div>
                                            <div class="estimate " style="width: 100%;">
                                                <div class="form-group" id="form-date-time">
                                                    <div class="date-type-container-2" style="width: 50%;">
                                                        <label>วันที่ประเมิน</label>
                                                        <div class="radio-column"> <input type="date"
                                                                name="EVALUATION_DATE"
                                                                value="{{ $result->EVALUATION_DATE ? date('Y-m-d', strtotime($result->EVALUATION_DATE)) : '' }}">
                                                        </div>
                                                        {{-- <div class="radio-column"> <input type="time" name="FINISH_TIME"> </div> --}}
                                                    </div>
                                                </div>
                                                <div class="form-group disflex">
                                                    <label>คะแนนประเมิน</label>
                                                    <select name="EVALUATION_SCORE" id="EVALUATION_SCORE"
                                                        style="width: 40%;">
                                                        @if (empty($result->EVALUATION_SCORE))
                                                            <option value="" selected>เลือก</option>
                                                        @endif
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}"
                                                                {{ $result->EVALUATION_SCORE == $i ? 'selected' : '' }}>
                                                                {{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                    {{-- <input type="hidden" name="REQUEST_DEPART_CODE" id="depart-hidden"> --}}
                                                    <input type="hidden" name="EVALUATION_SCORE"
                                                        id="score-name-hidden">
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                                <div class="button-bar">
                                    <button class="btn-save" type="submit"
                                        {{ $user_login !== $result->REQUEST_EMPID ? 'disabled' : '' }}>บันทึก</button>
                                </div>
                            </div>
                            {{-- picture --}}
                            <div class="image-compare-box">
                                <p>รูปภาพก่อนทำ 1</p>
                                <div class="image-preview" id="preview-before-1">
                                    @if ($picUrls['pic1'])
                                        <a href="{{ $picUrls['pic1'] }}" target="_blank">
                                            <img src="{{ $picUrls['pic1'] }}" alt="ก่อนทำ 1"
                                                style="max-width: 250px; height:250px; ">
                                        </a>
                                    @endif
                                </div>
                                <input type="file" name="before_image_1" id="before_image_1" accept="image/*"
                                    style="display:none">
                                <input type="hidden" name="before_image_1_deleted" id="before_image_1_deleted">
                                <input type="hidden" name="before_image_1_old" value="{{ $result->PIC1 }}">
                                <button type="button" class="btn choose"
                                    onclick="document.getElementById('before_image_1').click()"{{ $user_login !== $result->REQUEST_EMPID ? 'disabled' : '' }}>เลือกรูป</button>
                                <button type="button" class="btn delete"
                                    onclick="clearImage('before_image_1', 'preview-before-1')"{{ $user_login !== $result->REQUEST_EMPID ? 'disabled' : '' }}>ลบรูป</button>
                            </div>
                            <div class="image-compare-box">
                                <p>รูปภาพก่อนทำ 2</p>
                                <div class="image-preview" id="preview-before-2">
                                    @if ($picUrls['pic2'])
                                        <a href="{{ $picUrls['pic2'] }}" target="_blank">
                                            <img src="{{ $picUrls['pic2'] }}" alt="ก่อนทำ 2"
                                                style="max-width: 250px; height:250px; ">
                                        </a>
                                    @endif
                                </div>
                                <input type="file" name="before_image_2" id="before_image_2" accept="image/*"
                                    style="display:none">
                                <input type="hidden" name="before_image_2_deleted" id="before_image_2_deleted">
                                <input type="hidden" name="before_image_2_old" value="{{ $result->PIC2 }}">
                                <button type="button" class="btn choose"
                                    onclick="document.getElementById('before_image_2').click()"{{ $user_login !== $result->REQUEST_EMPID ? 'disabled' : '' }}>เลือกรูป</button>
                                <button type="button" class="btn delete"
                                    onclick="clearImage('before_image_2', 'preview-before-2')"{{ $user_login !== $result->REQUEST_EMPID ? 'disabled' : '' }}>ลบรูป</button>
                            </div>
                        @endif
                    </form>
                    <div class="form-group right">
                        <div class="button-bar">
                            <form method="POST" action="{{ route('ITmaintenance.delete_jobs') }}"
                                onsubmit="return confirm('คุณแน่ใจว่าต้องการลบใช่หรือไม่?')" style="display:inline;">
                                @csrf
                                <input type="hidden" name="REQUEST_ID" value="{{ $result->REQUEST_ID }}">
                                <input type="hidden" name="OFFICER_EMPNAME" id="delete-officer-name">
                                <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
                                @if ($show != true)
                                    <style>
                                        .btn-delete {
                                            display: none;
                                        }
                                    </style>
                                @endif
                                <button class="btn-delete" type="submit">ลบ</button>
                            </form>
                            {{-- <button type="button" class="btn-exit" id="btn-exit"
                        data-url="{{ route('views-detail.ITm') }}">กลับหน้าค้นหา</button> --}}
                        </div>
                    </div>
                </div>
            @endif

        @endif

        @if (session('success'))
            <script>
                if (window.opener) {
                    // ส่งค่าไปแถบหลัก
                    window.opener.postMessage({
                        type: 'updated',
                        message: "{{ session('success') }}",
                        jobStatus: "{{ request('job_status') }}"
                    }, '*');

                    // ปิดแถบตัวเอง
                    window.close();
                }
            </script>
        @endif


        {{-- <div class="button-bar">

        </div> --}}



    </div>
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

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
            //delete
            function setDeleteOfficerName() {
                const select = document.getElementById('officer-select');
                const selected = select.options[select.selectedIndex];
                const empName = selected.getAttribute('data-name');
                document.getElementById('delete-officer-name').value = empName;
            }
            setDeleteOfficerName();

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

            function updateEvaluationName() {
                const select = document.getElementById('EVALUATION_EMPNAME');
                const selected = select.options[select.selectedIndex];

                const empId = selected.value;
                const empName = selected.getAttribute('data-name') || '';

                document.getElementById('evaluation-id-hidden').value = empId;
                document.getElementById('evaluation-name-hidden').value = empName;

            }

            // อัปเดตตอนเปลี่ยน select
            document.getElementById('EVALUATION_EMPNAME').addEventListener('change', updateEvaluationName);


            updateEvaluationName();


            function updateEvaluationScore() {
                const select = document.getElementById('EVALUATION_SCORE');
                const selected = select.options[select.selectedIndex];

                const empId = selected.value;
                // const empName = selected.getAttribute('data-name') || '';

                // document.getElementById('evaluation-id-hidden').value = empId;
                document.getElementById('score-name-hidden').value = empId;

            }

            // อัปเดตตอนเปลี่ยน select
            document.getElementById('EVALUATION_SCORE').addEventListener('change', updateEvaluationScore);


            updateEvaluationScore();

            function updateStatus() {
                const select = document.getElementById('STATUS');
                const selectedValue = select.value;
                // const selected = select.options[select.selectedIndex];

                // const empId = selected.value;
                // const empName = selected.getAttribute('data-name') || '';

                // document.getElementById('evaluation-id-hidden').value = empId;
                document.getElementById('in_status').value = selectedValue;

            }

            const select = document.getElementById('STATUS');
            if (select) {
                select.addEventListener('change', updateStatus);
                updateStatus(); // กำหนดค่าเริ่มต้นให้ hidden input ทันที
            }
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
                if (!input || !preview) return;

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
                if (!input || !preview) return;

                input.value = ''; // ลบไฟล์
                preview.innerHTML = ''; // ลบ preview

                const deletedInput = document.getElementById(inputId + '_deleted');
                if (deletedInput) {
                    deletedInput.value = '1';
                }
            }

            // ตั้ง event listener ให้แต่ละ input (เฉพาะที่มีจริง)
            imageConfigs.forEach(config => {
                const input = document.getElementById(config.inputId);
                if (input) {
                    input.addEventListener('change', () => {
                        previewImage(config.inputId, config.previewId);
                    });
                }
            });

            // ให้ฟังก์ชัน clearImage ใช้ใน inline onclick ได้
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



        // document.getElementById('btn-exit').addEventListener('click', function() {
        //     const jobStatus = document.querySelector('input[name="JOB_STATUS"]').value;
        //     const baseUrl = this.dataset.url;
        //     const url = `${baseUrl}?jobStatus=${encodeURIComponent(jobStatus)}`;
        //     window.location.href = url;
        // });

        // window.onload = function() {
        //     if (window.opener) {
        //         window.opener.postMessage({
        //             type: 'Update_done',
        //             message: 'อัปเดตมูลสำเร็จ',
        //             jobStatus: "{{ $jobStatus }}"
        //         }, '*');
        //     }
        //     window.close();
        // };
    </script>

    <script>
        $(function() {
            const currentVal = @json(old('REQUEST_HARDWARE', $result->REQUEST_HARDWARE));

            $('#hardware-select').select2({
                // placeholder: 'พิมพ์เพื่อค้นหา หรือใส่ค่าใหม่',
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
            if (currentVal) {
                const option = new Option(currentVal, currentVal, true, true);
                $('#hardware-select').append(option).trigger('change');
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const params = new URLSearchParams(location.search);
            const targetClass = params.get('targetClass');
            if (!targetClass) return;

            const el = document.querySelector(`.${targetClass}`);
            if (el) {
                el.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                el.style.outline = '4px solid red';
                setTimeout(() => el.style.outline = '', 1600);
            }
        });
    </script>


</body>

</html>
