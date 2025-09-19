<?php

namespace App\Http\Controllers\It_maintenance_CTL;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
// use App\Models\FullfilmentUserModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MaintenanceController  extends Controller
{

    public function index(Request $request)
    {
        if (!$request->cookie('login_user')) {
            return redirect()->route('login_ITmaintenance');
        }

        $empid = $request->cookie('login_empid');

        $jobStatus = 'GENERAL';

        $problem = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST_PROBLEM')
            ->distinct()
            ->orderBy('PROBLEM_ID', 'asc')
            ->get();

        return view('It_Maintenance.dashboard', compact('jobStatus', 'problem'));
    }

    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $username = $request->input('username');
            $password = $request->input('password');

            $user = DB::connection('PB_MAINTENANCE')
                ->table('login')
                ->where('user_name', $username)
                ->where('password', $password)
                ->where('status', 'Y') // ตรวจสอบว่าผู้ใช้ active
                ->first();

            if ($user) {
                // ถ้า password ไม่ได้เข้ารหัส (plain text)
                if ($user->password === $password) {
                    // เก็บข้อมูลใน session
                    session([
                        'user_id'   => $user->recid,
                        'username'  => $user->user_name,
                        'emp_id'    => $user->emp_id,
                        'emp_name'  => $user->emp_name,
                        'permission' => $user->permission
                    ]);
                    logger('✅ SESSION AFTER LOGIN:', session()->all());
                    // หลัง login สำเร็จ
                    return redirect('/ITmaintenance')
                        ->withCookie(cookie('login_user', $user->user_name, 540))
                        ->withCookie(cookie('login_empname', $user->emp_name, 540))
                        ->withCookie(cookie('login_empid', $user->emp_id, 540))
                        ->withCookie(cookie('permission', $user->permission, 540))
                        ->withCookie(cookie('type-login', "maintenance", 540))
                        ->with('success', 'เข้าสู่ระบบสำเร็จ!');
                } else {
                    return back()->withErrors(['login_it_service' => 'รหัสผ่านไม่ถูกต้อง']);
                }
            } else {
                return back()->withErrors(['login_it_service' => 'ไม่พบชื่อผู้ใช้นี้']);
            }
        }

        // return view('itService.itservice_main_menu');
    }

    public function allRequests(Request $request)
    {
        // dd($request);
        //         $empName = $request->cookie('login_user');
        // dd($empName);
        $jobStatus = $request->query('jobStatus');
        $maxTries = 6; // ย้อนกลับสูงสุด 6 เดือน
        $attempt = 0;
        $endDate = Carbon::now()->subMonths($attempt)->endOfMonth()->endOfDay();
        do {
            $startDate = Carbon::now()->subMonths($attempt)->startOfMonth()->startOfDay();

            $results = DB::connection('PB_MAINTENANCE')
                ->table('PB_IT_REQUEST')
                ->select('*')
                ->whereBetween('REQUEST_DATE', [$startDate, $endDate])
                ->where('JOB_STATUS', $jobStatus)
                // ->where('STATUS_S', 'N')
                ->orderBy('REQUEST_ID', 'desc')
                ->limit(10000)
                ->get();

            $attempt++;
        } while ($results->isEmpty() && $attempt <= $maxTries);

        // dd(count($results));
        // dd($results);
        // if ($results->isEmpty()) {
        //     return back()->with('error', 'ไม่พบข้อมูลย้อนหลัง');
        // }


        $totalTimes = DB::connection('PB_NOVA')
            ->table('PB_IT_REQUEST as req')
            ->join('PB_IT_REQUEST_TIME as time', 'req.REQUEST_ID', '=', 'time.REQUEST_ID')
            ->where('time.WORK_TIME_TYPE', 'W')
            ->select('req.REQUEST_ID', 'time.OFFICER_EMPNAME', 'time.TOTAL_TIME')
            ->whereBetween('REQUEST_DATE', [$startDate, $endDate])
            ->orderBy('req.REQUEST_DATE', 'desc')
            ->limit(10000)
            ->get();


        $timeMap = [];

        foreach ($totalTimes as $time) {
            if (preg_match('/\(([^)]+)\)/', $time->OFFICER_EMPNAME, $matches)) {
                $cleanName = strtoupper(trim($matches[1]));
            } else {
                $cleanName = strtoupper(trim($time->OFFICER_EMPNAME));
            }

            $key = trim($time->REQUEST_ID) . '|' . $cleanName;

            if (!isset($timeMap[$key])) {
                $timeMap[$key] = [
                    'total_seconds' => 0,
                    'record_count' => 0
                ];
            }

            $timeMap[$key]['total_seconds'] += (int) $time->TOTAL_TIME;
            $timeMap[$key]['record_count'] += 1;
        }


        // รวม TOTAL_TIME เข้าไปในแต่ละ request
        foreach ($results as $item) {
            $key = trim($item->REQUEST_ID) . '|' . strtoupper(trim($item->OFFICER_EMPNAME));

            if (isset($timeMap[$key])) {
                $seconds = $timeMap[$key]['total_seconds'];
                $hours = floor($seconds / 3600);

                $item->TOTAL_TIME = $hours;
                $item->RECORD_COUNT = $timeMap[$key]['record_count'];
            } else {
                $item->TOTAL_TIME = 0;
                $item->RECORD_COUNT = 0;
            }
        }

        $id_user = $request->cookie('login_empid');
        // dd($id_user);
        $pendingJobs = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            ->select('REQUEST_ID', 'REQUEST_SYMPTOM', 'REQUEST_DATE')
            ->where('REQUEST_EMPID', $id_user)
            ->where('STATUS', 'Y')
            ->whereNull('EVALUATION_SCORE',)
            ->get();

        $officerData = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST as req')
            ->join('employee as emp', 'req.OFFICER_EMPID', '=', 'emp.emp_code')
            ->select('emp.emp_code', 'emp.emp_name', 'emp.position')
            // ->where('req.REQUEST_ID', $requestId)
            ->distinct()
            ->get();
        // dd($pendingJobs);

        return response()->json([
            'results' => $results,
            'pendingJobs' => $pendingJobs,
            'jobStatus' => $jobStatus,
            'officerData' => $officerData,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
        ]);
    }

    public function detail(Request $request)
    {
        // dd($request);
        $jobStatus = $request->query('jobStatus');

        if (!$request->cookie('login_user')) {
            return redirect('login_ITmaintenance');
        }

        return view('It_Maintenance.mmstbView', compact('jobStatus'));
    }

    public function search(Request $request)
    {
        // dd($request);
        Log::info('🔍 Payload from JS:', $request->all());
        $startDate = Carbon::parse($request->input('start_date'));
        $endDate = Carbon::parse($request->input('end_date'));
        $keyword = $request->input('keyword');
        $status = $request->input('status');
        $assignee = $request->input('assignee');
        $type = $request->input('type');
        $jobStatus = $request->input('job_status');


        $results = DB::connection('PB_MAINTENANCE')
            ->table('PB_IT_REQUEST')
            ->select('*')
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('REQUEST_DATE', [$startDate, $endDate]);
            })
            ->when(!empty($status) && $status !== 'ทั้งหมด', function ($query) use ($status) {
                $query->where('STATUS', $status);
            })
            ->when(!empty($assignee) && $assignee !== 'ทั้งหมด', function ($query) use ($assignee) {
                $query->where('OFFICER_EMPID', $assignee);
            })
            ->when(!empty($type) && $type !== 'ทั้งหมด', function ($query) use ($type) {
                $query->where('REQUEST_TYPE', $type);
            })
            ->when(!empty($keyword), function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('REQUEST_ID', 'like', '%' . $keyword . '%')
                        ->orWhere('REQUEST_TYPE', 'like', '%' . $keyword . '%')
                        ->orWhere('REQUEST_EMPNAME', 'like', '%' . $keyword . '%')
                        ->orWhere('REQUEST_SYMPTOM', 'like', '%' . $keyword . '%')
                        ->orWhere('OFFICER_EMPNAME', 'like', '%' . $keyword . '%');
                });
            })
            ->where('JOB_STATUS', $jobStatus)
            ->orderBy('REQUEST_DATE', 'desc')
            ->limit(200)
            ->get();

        $requestIds = $results->pluck('REQUEST_ID')->toArray();

        $totalTimes = DB::connection('PB_MAINTENANCE')
            ->table('PB_IT_REQUEST_TIME')
            ->whereIn('REQUEST_ID', $requestIds)
            // ->where('OFFICER_EMPNAME')
            ->where('WORK_TIME_TYPE', 'W')
            ->select('REQUEST_ID', 'OFFICER_EMPNAME', 'TOTAL_TIME')
            ->limit(200)
            ->get();


        // แปลงเป็น map สำหรับจับคู่
        $timeMap = [];

        foreach ($totalTimes as $time) {
            if (preg_match('/\(([^)]+)\)/', $time->OFFICER_EMPNAME, $matches)) {
                $cleanName = strtoupper(trim($matches[1]));
            } else {
                $cleanName = strtoupper(trim($time->OFFICER_EMPNAME));
            }

            $key = trim($time->REQUEST_ID) . '|' . $cleanName;

            if (!isset($timeMap[$key])) {
                $timeMap[$key] = [
                    'total_seconds' => 0,
                    'record_count' => 0
                ];
            }

            $timeMap[$key]['total_seconds'] += (int) $time->TOTAL_TIME;
            $timeMap[$key]['record_count'] += 1;
        }


        // รวม TOTAL_TIME เข้าไปในแต่ละ request
        foreach ($results as $item) {
            $key = trim($item->REQUEST_ID) . '|' . strtoupper(trim($item->OFFICER_EMPNAME));

            if (isset($timeMap[$key])) {
                $seconds = $timeMap[$key]['total_seconds'];
                $hours = floor($seconds / 3600);

                $item->TOTAL_TIME = $hours;
                $item->RECORD_COUNT = $timeMap[$key]['record_count'];
            } else {
                $item->TOTAL_TIME = 0;
                $item->RECORD_COUNT = 0;
            }
        }

        $id_user = $request->cookie('login_empid');

        $pendingJobs = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            ->select('REQUEST_ID', 'REQUEST_SYMPTOM')
            ->where('REQUEST_EMPID', $id_user)
            ->whereNull('EVALUATION_SCORE',)
            ->get();

        $officerData = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST as req')
            ->join('employee as emp', 'req.OFFICER_EMPID', '=', 'emp.emp_code')
            ->select('emp.emp_code', 'emp.emp_name', 'emp.position')
            // ->where('req.REQUEST_ID', $requestId)
            ->distinct()
            ->get();

        return response()->json([
            'results' => $results,
            'jobStatus' => $jobStatus,
            'pendingJobs' => $pendingJobs,
            'officerData' => $officerData,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
        ]);
    }

    public function insert_view(Request $request)
    {

        if (!$request->cookie('login_user')) {
            return redirect()->route('login_ITmaintenance');
        }
        // dd($request);

        $empName = request()->cookie('login_empname');
        $result = "";
        $statusMap = [
            'Y' => "เสร็จแล้ว",
            'A' => "กำลังวิเคราะห์",
            'S' => "กำลังซื้อ",
            'P' => "กำลังทำ",
            'N' => "ใหม่",
            'C' => "ยกเลิก",
        ];
        $jobStatus = $request->query('jobStatus');

        $req_id = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            ->select('REQUEST_ID')
            ->whereNotNull('REQUEST_ID')
            ->distinct()
            ->orderByDesc('REQUEST_ID')
            ->first();

        // dd($req_id);
        if ($req_id && preg_match('/^(MA\d{2})(\d{6})$/', $req_id->REQUEST_ID, $matches)) {
            $prefix = $matches[1]; // เช่น IT23
            $number = (int)$matches[2]; // 000001 → 1
            $newNumber = str_pad($number + 1, 6, '0', STR_PAD_LEFT); // → 000002
            $newRequestId = $prefix . $newNumber; // → IT23000002
            // dd($newRequestId);
        }

        $jobProblemRaw = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST_PROBLEM')
            ->select('PROBLEM_ID', 'PROBLEM_NAME')
            // ->whereNotNull('REQUEST_JOB_PROBLEM')
            ->distinct()
            ->get();

        $jobProblemMap = [];
        foreach ($jobProblemRaw as $row) {
            $jobProblemMap[$row->PROBLEM_ID] = $row->PROBLEM_NAME;
        }


        $departname = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            ->select('REQUEST_DEPART', 'REQUEST_DEPART_NAME')
            ->whereNotNull('REQUEST_DEPART')
            ->distinct()
            ->get();
        // dd($departname);
        $departnameMap = [];
        foreach ($departname as $row) {
            $departnameMap[$row->REQUEST_DEPART] = $row->REQUEST_DEPART_NAME;
        }

        $userData = DB::connection('PB_MAINTENANCE')->table('login')
            ->select('emp_id', 'emp_name')
            ->where('status', 'Y')
            // ->whereRaw("ISNULL(emp_name, '') != ''")
            ->distinct()
            ->get();
        // dd($departname);

        $userDataMap = [];
        foreach ($userData as $row) {
            $userDataMap[$row->emp_id] = $row->emp_name;
        }

        $officerData = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST as req')
            ->join('employee as emp', 'req.OFFICER_EMPID', '=', 'emp.emp_code')
            ->select('emp.emp_code', 'emp.emp_name', 'emp.position')
            // ->where('req.REQUEST_ID', $requestId)
            ->distinct()
            ->get();

        return view('It_Maintenance.itservice_insert_view', compact('result', 'statusMap', 'jobProblemMap', 'departnameMap', 'officerData', 'newRequestId', 'jobStatus', 'empName', 'userDataMap'));
    }

    public function insert_jobs(Request $request)
    {

        // dd($request);
        if (!$request->cookie('login_user')) {
            return redirect('/itservice/login');
        }
        // dd($request);

        // $jobStatus = $request->JOB_STATUS;

        // $request_depart = $request->REQUEST_DEPART_NAME;

        // dd($request_depart);
        $jobStatus = $request->input('JOB_STATUS');

        $savedImages = [];

        // รายชื่อ field name จาก form
        $imageFields = [
            'before_image_1' => ['column' => 'PIC1', 'prefix' => 'Before', 'index' => '1'],
            'before_image_2' => ['column' => 'PIC2', 'prefix' => 'Before', 'index' => '2'],
            'after_image_1'  => ['column' => 'PIC3', 'prefix' => 'After',  'index' => '1'],
            'after_image_2'  => ['column' => 'PIC4', 'prefix' => 'After',  'index' => '2'],
        ];

        // UNC path ที่คุณต้องการเก็บ
        // $uncPathPrefix = '\\\\10.20.0.7\\new-xampp\\htdocs\\NOVA_ONLINE\\PICTURE\\';

        // Path จริงในเครื่อง (สำหรับย้ายไฟล์)
        // $physicalPath = 'D:\\new-xampp\\htdocs\\NOVA_ONLINE\\PICTURE\\';

        foreach ($imageFields as $inputName => $info) {
            if ($request->hasFile($inputName)) {

                $file = $request->file($inputName);
                $filename = $info['prefix'] . '_' . $request->REQUEST_ID . '_' . $info['index'] . '.' . $file->getClientOriginalExtension();

                $destinationPath = '\\\\172.16.30.199\\htdocs\\MMS\\ppp-cmms\\uploads\\workorder_photo\\';

                $file->move($destinationPath, $filename);
                $savedImages[$info['column']] = $filename;
            } else {

                //  ถ้า user คลิกปุ่ม "ลบรูป" และส่ง input_deleted มาด้วย
                if ($request->has($inputName . '_deleted') === '1') {

                    $filename = $request->input($inputName . '_old');
                    $uncFilePath = '\\\\172.16.30.199\\htdocs\\MMS\\ppp-cmms\\uploads\\workorder_photo\\' . $filename;

                    if (file_exists($uncFilePath)) {
                        unlink($uncFilePath);
                    }

                    $savedImages[$info['column']] = null;
                }
                //  ถ้าไม่มีการลบ ก็ใช้ path เดิมจาก hidden input
                elseif ($request->has($inputName . '_old')) {
                    $savedImages[$info['column']] = $request->input($inputName . '_old');
                }
                //  กรณีที่ไม่มีอะไรเลย (เช่นพังหรือ form ไม่ส่งค่า) ก็เก็บ null
                else {
                    $savedImages[$info['column']] = null;
                }
            }
        }



        $empid = request()->cookie('login_empid');
        $create_by = $empid;
        $create_date = now()->setTimezone('Asia/Bangkok');
        // dd($create_by,$create_date);
        // $status_req_map = [
        //     'ปกติ' => 'N',
        //     'ด่วน' => 'S'
        // ];
        $statusMap = [
            'Y' => "เสร็จแล้ว",
            'A' => "กำลังวิเคราะห์",
            'S' => "กำลังซื้อ",
            'P' => "กำลังทำ",
            'N' => "ใหม่",
            'C' => "ยกเลิก",
        ];


        $status_req = request('REQUEST_STATUS');
        // $request_reg =  $status_req_map[$status_req] ?? 'ไม่ทราบสถานะ';
        $status = request('STATUS');
        // dd($status_req);
        $status_s = $statusMap[$status] ?? 'ไม่ทราบสถานะ';
        $status = request('STATUS');
        // dd($status_s);
        if ($request->REQUEST_DATE) {
            $fixedDatetime = str_replace('T', ' ', $request->REQUEST_DATE);
        } else {
            $fixedDatetime = null;
        }
        if ($request->REQUEST_TIME) {
            $timeOnly = Carbon::parse($request->REQUEST_TIME)->format('H:i:s');
        } else {
            $timeOnly = null;
        }
        if ($request->OFFICER_DATE) {
            $officerDate = str_replace('T', ' ', $request->OFFICER_DATE) ?? null;
        } else {
            $officerDate = null;
        }
        if ($request->OFFICER_TIME) {
            $officerTime = Carbon::parse($request->OFFICER_TIME)->format('H:i:s');
        } else {
            $officerTime = null;
        }
        if ($request->FINISH_DATE) {
            $finish_date = str_replace('T', ' ', $request->FINISH_DATE);
        } else {
            $finish_date = null;
        }
        if ($request->FINISH_TIME) {
            $finish_time = Carbon::parse($request->FINISH_TIME)->format('H:i:s');
        } else {
            $finish_time = null;
        }
        // try {
        // $updated =
        $data = [
            'REQUEST_ID'           => $request->REQUEST_ID ?? '',
            'REQUEST_DATE'         => $fixedDatetime ?? null,
            'REQUEST_TIME'         => $timeOnly ?? null,
            'REQUEST_TYPE'         => $request->REQUEST_TYPE ?? '',
            'REQUEST_STATUS'       => $status_req ?? '',
            'REQUEST_DATE_REQ'     => $request->REQUEST_DATE_REQ ?? '',
            'REQUEST_DEPART'       => $request->REQUEST_DEPART ?? '',
            'REQUEST_DEPART_NAME'  => $request->REQUEST_DEPART_NAME ?? '',
            'PIC1' => $savedImages['PIC1'] ?? '',
            'PIC2' => $savedImages['PIC2'] ?? '',
            'PIC3' => $savedImages['PIC3'] ?? '',
            'PIC4' => $savedImages['PIC4'] ?? '',
            'REQUEST_EMPID'        => $empid ?? '',
            'REQUEST_EMPNAME'      => $request->REQUEST_EMPNAME ?? '',
            'REQUEST_LOCATION'     => $request->REQUEST_LOCATION ?? '',
            'REQUEST_HARDWARE'     => $request->REQUEST_HARDWARE ?? '',
            'REQUEST_SYMPTOM'      => $request->REQUEST_SYMPTOM ?? '',
            'DESCRIPTION'          => $request->DESCRIPTION ?? '',
            'OFFICER_EMPID'        => $request->OFFICER_EMPID ?? '',
            'OFFICER_EMPNAME'      => $request->OFFICER_EMPNAME ?? null,
            'OFFICER_DATE'         => $officerDate ?? null,
            'OFFICER_TIME'         => $officerTime ?? null,
            'STATUS'               => $request->STATUS ?? '',
            'STATUS_S'             => $status_s ?? '',
            'FINISH_DATE'          => $finish_date ?? null,
            'FINISH_TIME'          => $finish_time ?? null,
            'ESTIMATE_TIME'        => $request->ESTIMATE_TIME,
            'GRAPH_SUM1'           => $request->GRAPH_SUM1 ?? '0',
            'OFFICER_METHOD'       => $request->OFFICER_METHOD ?? '',
            'REQUEST_JOB_TYPE'     => $request->REQUEST_JOB_TYPE ?? '',
            'REQUEST_JOB_PROBLEM'  => $request->REQUEST_JOB_PROBLEM ?? '',
            'REQUEST_JOB_PROBLEM_NAME'  => $request->REQUEST_JOB_PROBLEM_NAME ?? '',
            'CREATEBY'             => $create_by ?? '',
            'CREATEDATE'           => $create_date ?? null,
            'JOB_STATUS'           => $jobStatus ?? '',
            'EVALUATION_EMPID'     => $request->EVALUATION_EMPID ?? '',
            'EVALUATION_EMPNAME'   => $request->EVALUATION_EMPNAME ?? '',
            'EVALUATION_DATE'      => $request->EVALUATION_DATE ?? null,
            'EVALUATION_TIME'      => $request->EVALUATION_TIME ?? null,
            'EVALUATION_SCORE'     => $request->EVALUATION_SCORE ?? null,
        ];

        // dd($data);

        // logger('📝 Data before insert', $data);

        $insert = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            // ->where('REQUEST_ID', $request->REQUEST_ID)
            // ->where('OFFICER_EMPNAME', $request->OFFICER_EMPNAME)
            ->insert($data);

        // logger('✅ insert result:', ['insert' => $insert]);

        return view('It_Maintenance.insert_success',  [
            'jobStatus' => $jobStatus,
            'message' => 'insert_success'
        ]);
    }

    // แก้ไขข้อมูล jobs
    public function edit(Request $request)
    {
        // $empName = $request->cookie('login_user');
        // dd($request);
        if (!$request->cookie('login_user')) {
            return redirect()->route('login_ITmaintenance');
        }
        // dd($request);
        // $username = request()->cookie('login_user');
        $empid = request()->cookie('login_empid');
        // $d_off_code = request()->cookie('login_empid');
        // dd($request);

        $requestId = $request->query('request_id');
        $empName = $request->query('officer_empname');
        $jobStatus = $request->query('jobStatus');
        // dd($requestId);
        // ดึงข้อมูลหลัก
        $result = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            ->where('REQUEST_ID', $requestId)
            ->where('JOB_STATUS', $jobStatus)
            ->first();
        //    dd($result);
        // dd($request,$requestId,$empName,$result);
        // dd($empid, $result->CREATEBY);
        $show = ($empid == $result->CREATEBY && $result->STATUS == 'N');
        // dd($show);
        //  แปลง path UNC จาก DB เป็นชื่อไฟล์ เพื่อใช้กับ route /show-image/{filename}
        $filename1 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC1));
        $filename2 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC2));
        $filename3 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC3));
        $filename4 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC4));

        $picUrls = [
            'pic1' => $filename1 ? route('ITmaintenance.show', ['path' => $filename1]) : null,
            'pic2' => $filename2 ? route('ITmaintenance.show', ['path' => $filename2]) : null,
            'pic3' => $filename3 ? route('ITmaintenance.show', ['path' => $filename3]) : null,
            'pic4' => $filename4 ? route('ITmaintenance.show', ['path' => $filename4]) : null,
        ];

        // dd($picUrls);
        $statusMap = [
            'Y' => "เสร็จแล้ว",
            'A' => "กำลังวิเคราะห์",
            'S' => "กำลังซื้อ",
            'P' => "กำลังทำ",
            'N' => "ใหม่",
            'C' => "ยกเลิก",
        ];

        // 2. ดึง Job Problem Map
        $jobProblemRaw = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST_PROBLEM')
            ->select('PROBLEM_ID', 'PROBLEM_NAME')
            // ->whereNotNull('REQUEST_JOB_PROBLEM')
            ->distinct()
            ->get();

        $jobProblemMap = [];
        foreach ($jobProblemRaw as $row) {
            $jobProblemMap[$row->PROBLEM_ID] = $row->PROBLEM_NAME;
        }

        $departname = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            ->select('REQUEST_DEPART', 'REQUEST_DEPART_NAME')
            ->whereNotNull('REQUEST_DEPART')
            ->distinct()
            ->get();
        // dd($departname);
        $departnameMap = [];
        foreach ($departname as $row) {
            $departnameMap[$row->REQUEST_DEPART] = $row->REQUEST_DEPART_NAME;
        }

        $officerData = DB::connection('PB_MAINTENANCE')->table('login as log')
            ->join('employee as emp', 'log.emp_id', '=', 'emp.emp_code')
            ->where('log.status', 'Y')
            ->where('log.permission', 'ADMIN')
            ->select('log.emp_id', 'emp.emp_name', 'emp.position')
            ->distinct()
            ->get();

        $officerDataMap = [];
        foreach ($officerData as $row) {
            $officerDataMap[$row->emp_id] = $row->emp_name;
        }

        $userData = DB::connection('PB_MAINTENANCE')->table('login as log')
            ->join('employee as emp', 'log.emp_id', '=', 'emp.emp_code')
            ->where('log.status', 'Y')
            ->select('log.emp_id', 'emp.emp_name')
            ->distinct()
            ->get();

        $userDataMap = [];
        foreach ($userData as $row) {
            $userDataMap[$row->emp_id] = $row->emp_name;
        }



        $hardwareOptions  = DB::connection('PB_MAINTENANCE')->table('asset')
            ->select('asset_no', 'asset_name')
            // ->where('REQUEST_EMPID', $id_user)
            // ->where('STATUS', 'Y')
            // ->whereNull('EVALUATION_SCORE',)
            ->get();

        $time = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST as req')
            ->join('PB_IT_REQUEST_TIME as time', 'req.REQUEST_ID', '=', 'time.REQUEST_ID')
            ->where('time.REQUEST_ID', $requestId)
            ->select('time.TOTAL_TIME')
            // ->where('req.REQUEST_ID', $requestId)
            // ->distinct()
            ->get();

        // ดึงเฉพาะ field TOTAL_TIME แล้วรวม
        $totalSeconds = $time->sum('TOTAL_TIME');

        $estimateTime = $result->ESTIMATE_TIME;

        // แปลงเป็นชั่วโมง
        $totalHours = $totalSeconds / 3600;


        $remindTimes = $estimateTime - $totalHours;

        $status = $result->STATUS;

        $user_login = $request->cookie('login_empid');



        $permission = $request->cookie('permission');

        // dd($permission);
        // dd($totalHours);

        // $officerNameMap = [];
        // foreach ($officerName as $row) {
        //     $officerNameMap[$row->emp_code] = $row->emp_name;
        // }

        return view('It_Maintenance.itservice_update', compact(
            'result',
            'statusMap',
            'jobProblemMap',
            'departnameMap',
            'officerData',
            'show',
            'picUrls',
            'totalHours',
            'remindTimes',
            'jobStatus',
            'empid',
            'status',
            'permission',
            'user_login',
            'officerDataMap',
            'empName',
            'userDataMap',
            'hardwareOptions'

        ));
    }


    public function show($filename)
    {
        // ตำแหน่ง UNC path ที่เก็บไฟล์จริง
        $uncBasePath = '\\\\172.16.30.199\\htdocs\\MMS\\ppp-cmms\\uploads\\workorder_photo\\';
        $fullPath = $uncBasePath . $filename;

        // ตรวจสอบว่ามีไฟล์จริงไหม
        if (!file_exists($fullPath)) {
            abort(404, 'Image not found');
        }
        // dd($fullPath);
        // อ่านไฟล์ภาพและส่งกลับเป็น response
        $mime = mime_content_type($fullPath);
        return Response::make(file_get_contents($fullPath), 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }


    public function update(Request $request)
    {

        // dd($request);
        // logger('🔥 Update started');
        // logger($request->all());
        $jobStatus = $request->JOB_STATUS;
        // dd($jobStatus);
        $validated = $request->validate([
            'REQUEST_ID' => 'required',
            // สามารถเพิ่ม validation เพิ่มเติมได้
        ]);
        $savedImages = [];


        // รายชื่อ field name จาก form
        $imageFields = [
            'before_image_1' => ['column' => 'PIC1', 'prefix' => 'Before', 'index' => '1'],
            'before_image_2' => ['column' => 'PIC2', 'prefix' => 'Before', 'index' => '2'],
            'after_image_1'  => ['column' => 'PIC3', 'prefix' => 'After',  'index' => '1'],
            'after_image_2'  => ['column' => 'PIC4', 'prefix' => 'After',  'index' => '2'],
        ];

        // UNC path ที่ต้องการเก็บ


        // Path จริงในเครื่อง (สำหรับย้ายไฟล์)
        // $physicalPath = 'D:\\new-xampp\\htdocs\\NOVA_ONLINE\\PICTURE\\';

        foreach ($imageFields as $inputName => $info) {
            if ($request->hasFile($inputName)) {

                $file = $request->file($inputName);
                $filename = $info['prefix'] . '_' . $request->REQUEST_ID . '_' . $info['index'] . '.' . $file->getClientOriginalExtension();

                $destinationPath = '\\\\172.16.30.199\\htdocs\\MMS\\ppp-cmms\\uploads\\workorder_photo\\';

                $file->move($destinationPath, $filename);
                $savedImages[$info['column']] = $filename;
            } else {

                //  ถ้า user คลิกปุ่ม "ลบรูป" และส่ง input_deleted มาด้วย
                if ($request->input($inputName . '_deleted') === '1') {

                    $filename = $request->input($inputName . '_old');
                    $uncFilePath = '\\\\172.16.30.199\\htdocs\\MMS\\ppp-cmms\\uploads\\workorder_photo\\' . $filename;

                    if (file_exists($uncFilePath)) {
                        unlink($uncFilePath);
                    }

                    $savedImages[$info['column']] = null;
                }
                //  ถ้าไม่มีการลบ ก็ใช้ path เดิมจาก hidden input
                elseif ($request->has($inputName . '_old')) {
                    $savedImages[$info['column']] = $request->input($inputName . '_old');
                }
                //  กรณีที่ไม่มีอะไรเลย (เช่นพังหรือ form ไม่ส่งค่า) ก็เก็บ null
                else {
                    $savedImages[$info['column']] = null;
                }
            }
        }

        // dd($savedImages);

        $empid = request()->cookie('login_empid');
        // $request_depart = $request->REQUEST_DEPART_NAME;
        // dd($request_depart);
        $status_req_map = [
            'N' => 'ปกติ',
            'S' => 'ด่วน'
        ];
        $statusMap = [
            'Y' => "เสร็จแล้ว",
            'A' => "กำลังวิเคราะห์",
            'S' => "กำลังซื้อ",
            'P' => "กำลังทำ",
            'N' => "ใหม่",
            'C' => "ยกเลิก",
        ];
        // $sss = $request->OFFICER_METHOD;

        // dd($sss);
        $status_req = request('REQUEST_STATUS');

        $request_reg =  $status_req_map[$status_req] ?? null;
        //   dd($request);
        $status = request('STATUS');

        $status_s = $statusMap[$status] ?? null;
        if ($request->REQUEST_DATE) {
            $fixedDatetime = str_replace('T', ' ', $request->REQUEST_DATE);
        } else {
            $fixedDatetime = null;
        }
        if ($request->REQUEST_TIME) {
            $timeOnly = Carbon::parse($request->REQUEST_TIME)->format('H:i:s');
        } else {
            $timeOnly = null;
        }
        if ($request->OFFICER_DATE) {
            $officerDate = str_replace('T', ' ', $request->OFFICER_DATE) ?? null;
        } else {
            $officerDate = null;
        }
        if ($request->OFFICER_TIME) {
            $officerTime = Carbon::parse($request->OFFICER_TIME)->format('H:i:s');
        } else {
            $officerTime = null;
        }
        if ($request->FINISH_DATE) {
            $finish_date = str_replace('T', ' ', $request->FINISH_DATE);
        } else {
            $finish_date = null;
        }
        if ($request->FINISH_TIME) {
            $finish_time = Carbon::parse($request->FINISH_TIME)->format('H:i:s');
        } else {
            $finish_time = null;
        }
        $modify_by = $empid;
        $modify_date = now()->setTimezone('Asia/Bangkok');
        // try {
        // $updated =

        $data = [
            'REQUEST_ID'           => $request->REQUEST_ID ?? '',
            'REQUEST_DATE'         => $fixedDatetime ?? null,
            'REQUEST_TIME'         => $timeOnly ?? null,
            'REQUEST_TYPE'         => $request->REQUEST_TYPE ?? '',
            'REQUEST_STATUS'       => $status_req ?? '',
            'REQUEST_DATE_REQ'     => $request->REQUEST_DATE_REQ ?? '',
            'REQUEST_DEPART'       => $request->REQUEST_DEPART ?? '',
            'REQUEST_DEPART_NAME'  => $request->REQUEST_DEPART_NAME ?? '',
            'PIC1' => $savedImages['PIC1'] ?? '',
            'PIC2' => $savedImages['PIC2'] ?? '',
            'PIC3' => $savedImages['PIC3'] ?? '',
            'PIC4' => $savedImages['PIC4'] ?? '',
            // 'REQUEST_EMPID'        => $empid ?? '',
            'REQUEST_EMPNAME'      => $request->REQUEST_EMPNAME ?? '',
            'REQUEST_LOCATION'     => $request->REQUEST_LOCATION ?? '',
            'REQUEST_HARDWARE'     => $request->REQUEST_HARDWARE ?? '',
            'REQUEST_SYMPTOM'      => $request->REQUEST_SYMPTOM ?? '',
            'DESCRIPTION'          => $request->DESCRIPTION ?? '',
            'OFFICER_EMPID'        => $request->OFFICER_EMPID ?? '',
            'OFFICER_EMPNAME'      => $request->OFFICER_EMPNAME ?? null,
            'OFFICER_DATE'         => $officerDate ?? null,
            'OFFICER_TIME'         => $officerTime ?? null,
            'STATUS'               => $status ?? '',
            'STATUS_S'             => $status_s ?? '',
            'FINISH_DATE'          => $finish_date ?? null,
            'FINISH_TIME'          => $finish_time ?? null,
            'ESTIMATE_TIME'        => $request->ESTIMATE_TIME,
            'GRAPH_SUM1'           => $request->GRAPH_SUM1 ?? '0',
            'OFFICER_METHOD'       => $request->OFFICER_METHOD ?? '',
            'REQUEST_JOB_TYPE'     => $request->REQUEST_JOB_TYPE ?? '',
            'REQUEST_JOB_PROBLEM'  => $request->REQUEST_JOB_PROBLEM ?? '',
            'REQUEST_JOB_PROBLEM_NAME'  => $request->REQUEST_JOB_PROBLEM_NAME ?? '',
            'MODIFYBY'             => $modify_by,
            'MODIFYDATE'           => $modify_date,
            'EVALUATION_EMPID'     => $request->EVALUATION_EMPID ?? '',
            'EVALUATION_EMPNAME'   => $request->EVALUATION_EMPNAME ?? '',
            'EVALUATION_DATE'      => $request->EVALUATION_DATE ?? null,
            'EVALUATION_TIME'      => $request->EVALUATION_TIME ?? null,
            'EVALUATION_SCORE'     => $request->EVALUATION_SCORE ?? null,
        ];
        // dd($data);

        // logger('📝 Data before update', $data);

        $updated = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            ->where('REQUEST_ID', $request->REQUEST_ID)
            ->where('JOB_STATUS', 'GENERAL')
            ->update($data);

        //     logger('✅ Update result:', [
        //         'updated' => $updated,
        // ]);

        // return redirect()->route('itservice.index', ['job_status' => $jobStatus])->with('success', 'อัปเดตสำเร็จ');
        return view('It_Maintenance.update_success', [
            'jobStatus' => $jobStatus,
            'message' => 'อัปเดตมูลสำเร็จ'
        ]);
        // return view('itservice_update', compact('result'));
    }




    public function delete_jobs(Request $request)
    {
        // dd($request);
        $requestId = $request->REQUEST_ID;
        $officerName = $request->OFFICER_EMPNAME;
        $jobStatus = $request->JOB_STATUS;

        // Log หรือทำอะไรก็ได้ก่อนลบ
        DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            ->where('REQUEST_ID', $requestId)
            ->where('JOB_STATUS', $jobStatus)
            ->delete();
        // DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST_TIME')
        //     ->where('REQUEST_ID', $requestId)
        //     ->where('JOB_STATUS', $jobStatus)
        //     ->delete();

        return redirect()->route('views-detail.ITm', ['jobStatus' => $jobStatus])->with('success', "ลบคำขอ $requestId โดย $officerName แล้ว");
    }

    public function logout(Request $request)
    {
        // ล้าง session ทั้งหมด
        $request->session()->flush();

        // ล้าง cookie login_user
        $response = redirect('/ITmaintenance/login');
        $response->withCookie(cookie()->forget('login_user'));
        $response->withCookie(cookie()->forget('login_empname'));
        $response->withCookie(cookie()->forget('login_empid'));
        $response->withCookie(cookie()->forget('permission'));
        $response->withCookie(cookie()->forget('type-login'));
        $response->with('success', 'ออกจากระบบสำเร็จ');
        return $response;
    }

    public function getPendingJobs(Request $request)
    {
        $id_user = $request->cookie('login_empid');
        // dd($id_user);
        $pendingJobs = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST')
            ->select('REQUEST_ID', 'REQUEST_SYMPTOM', 'REQUEST_DATE','OFFICER_EMPNAME')
            ->where('REQUEST_EMPID', $id_user)
            ->whereNull('EVALUATION_SCORE',)
            ->get();
// dd($pendingJobs);
        return response()->json($pendingJobs);
    }

    public function insert_problem(Request $request)
    {
        $problemId = $request->PROBLEM_ID;
        $problemName = $request->PROBLEM_NAME;

        $exists = DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST_PROBLEM')
            ->where('PROBLEM_ID', $problemId)
            ->orWhere('PROBLEM_NAME', $problemName)
            ->exists();

        if ($exists) {
            // ✅ ถ้ามีอยู่แล้ว return response กลับ
            return response()->json([
                'status' => 'duplicate',
            ], 409); // 409 Conflict
        }
        // $lastId = isset($req_id->PROBLEM_ID) ? (int)$req_id->PROBLEM_ID : 0;
        // $newRequestId = str_pad($lastId + 1, 2, '0', STR_PAD_LEFT);
        // dd($newRequestId);

        $user_login = $request->cookie('login_empid');
        $thaiTime = Carbon::now('Asia/Bangkok');

        $data = [
            'PROBLEM_ID'    => $request->PROBLEM_ID ?? '',
            'PROBLEM_NAME'  => $request->PROBLEM_NAME ?? '',
            'REMARK'        => $request->REMARK ?? '',
            'CREATEBY'      => $user_login,
            'CREATEDATE'    => $thaiTime,
        ];

        // dd($data);

        DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST_PROBLEM')
            ->insert($data);

        return redirect()->back();
    }

    public function edit_problem(Request $request)
    {

        // Log::info('Problem ID: ' . $request->PROBLEM_ID);
        // Log::info('Problem Name: ' . $request->PROBLEM_NAME);
        // Log::info('Remark: ' . $request->REMARK);

        // dd($request);
        $prom_id = $request->PROBLEM_ID;
        $thaiTime = Carbon::now('Asia/Bangkok');
        $user_login = $request->cookie('login_empid');
        $data = [
            'PROBLEM_ID'    => $prom_id ?? '',
            'PROBLEM_NAME'  => $request->PROBLEM_NAME ?? '',
            'REMARK'        => $request->REMARK ?? '',
            'MODIFYBY'      => $user_login,
            'MODIFYDATE'    => $thaiTime,
        ];

        DB::connection('PB_MAINTENANCE')->table('PB_IT_REQUEST_PROBLEM')
            ->where('PROBLEM_ID', $prom_id)
            ->update($data);

        return redirect()->back();
    }

    public function get_problem_list()
    {
        $data = DB::connection('PB_MAINTENANCE')
            ->table('PB_IT_REQUEST_PROBLEM')
            ->orderBy('PROBLEM_ID', 'asc')
            ->get();

        return response()->json(['problems' => $data]);
    }

    public function delete_problem_list(Request $request)
    {
        $prom_id = $request->PROBLEM_ID;
        $data = DB::connection('PB_MAINTENANCE')
            ->table('PB_IT_REQUEST_PROBLEM')
            ->where('PROBLEM_ID', $prom_id)
            ->delete();
    }

    public function hardwareOptions(Request $r)
    {
        $q = $r->query('q', '');

        $items = DB::connection('PB_MAINTENANCE')->table('asset')
            ->when($q, fn($qq) => $qq->where('asset_name', 'like', "%{$q}%"))
            ->whereNotNull('asset_name')
            ->where('asset_name', '!=', '')
            ->distinct()
            // ->orderBy('REQUEST_HARDWARE')
            ->limit(30)
            ->pluck('asset_name')
            ->toArray();

        return response()->json($items);
    }
}
