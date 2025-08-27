<?php

namespace App\Http\Controllers\it_service_CTL;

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

class ITserviceController extends Controller
{

    public function index(Request $request)
    {
        // dd($request);
        if (!$request->cookie('login_user')) {
            return redirect('/itservice/login');
        }

        $jobStatus = $request->query('job_status');

        // dd($jobStatus);
        //$users = User::all(); // ดึงผู้ใช้ทั้งหมด
        // return view('login_it_service');
        return view('itService.dashboard_it_service', compact('jobStatus'));
    }

    // เข้าสู่ระบบ
    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $username = $request->input('USER');
            $password = $request->input('PASSWORD');

            $user = DB::connection('PB_NOVA')
                ->table('login')
                ->where('user_name', $username)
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
                    return redirect('/main-menu')
                        ->withCookie(cookie('login_user', $user->user_name, 1440))
                        ->withCookie(cookie('login_empname', $user->emp_name, 1440))
                        ->withCookie(cookie('login_empid', $user->emp_id, 1440))
                        ->withCookie(cookie('permission', $user->permission, 1440))
                        ->withCookie(cookie('type-login', "itservice", 540))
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
        $jobStatus = $request->query('job_status');
        $maxTries = 6; // ย้อนกลับสูงสุด 6 เดือน
        $attempt = 0;
        $endDate = Carbon::now()->subMonths($attempt)->endOfMonth()->endOfDay();
        do {
            $startDate = Carbon::now()->subMonths($attempt)->startOfMonth()->startOfDay();

            $results = DB::connection('PB_NOVA')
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

        return response()->json([
            'results' => $results,
            'job_status' => $jobStatus,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
        ]);
    }


    // ค้นหาผู้ใช้
    public function search(Request $request)
    {
        //    Log::info('🔍 Payload from JS:', $request->all());
        $startDate = Carbon::parse($request->input('start_date'));
        $endDate = Carbon::parse($request->input('end_date'));
        $keyword = $request->input('keyword');
        $status = $request->input('status');
        $assignee = $request->input('assignee');
        $type = $request->input('type');
        $jobStatus = $request->input('job_status');


        $results = DB::connection('PB_NOVA')
            ->table('PB_IT_REQUEST')
            ->select('*')
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('REQUEST_DATE', [$startDate, $endDate]);
            })
            ->when(!empty($status) && $status !== 'ทั้งหมด', function ($query) use ($status) {
                $query->where('STATUS', $status);
            })
            ->when(!empty($assignee) && $assignee !== 'ทั้งหมด', function ($query) use ($assignee) {
                $query->where('OFFICER_EMPNAME', $assignee);
            })
            ->when(!empty($type) && $type !== 'ALL', function ($query) use ($type) {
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

        $totalTimes = DB::connection('PB_NOVA')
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



        return response()->json([
            'results' => $results,
            'job_status' => $jobStatus,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
        ]);
    }

    public function report_graph(Request $request)
    {
        // dd($request);
        if (!$request->cookie('login_user')) {
            return redirect('/itservice/login');
        }

        $jobStatus = $request->input('JOB_STATUS');
        $offName = DB::connection('PB_NOVA')->table('login')
            ->select('emp_id', 'emp_name')
            ->get();

        return view('itService.graphView', compact('offName', 'jobStatus'));
    }


    public function search_report_graph(Request $request)
    {
        if (!$request->cookie('login_user')) {
            return redirect('/itservice/login');
        }

        // เริ่มแบบไม่มีข้อมูลก่อน
        $typeSummary = collect();
        $officerSummary = collect();
        $status = collect();
        $poblem = collect();
        $jobStatus = $request->input('JOB_STATUS');
        // กรณีมีการส่ง form (เช่นจาก method POST หรือ GET)
        if ($request->filled(['start-date', 'end-date'])) {
            $startDate = $request->input('start-date');
            $endDate   = $request->input('end-date');
            $jobType   = $request->input('job-type');
            $officer   = $request->input('officer');
            // dd($officer);
            $query = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
                ->whereBetween('REQUEST_DATE', [$startDate, $endDate]);

            if ($jobType !== 'all') {
                $query->where('REQUEST_TYPE', $jobType);
            }

            if ($officer !== 'all') {
                $query->where('OFFICER_EMPID', $officer);
            }

            $typeSummary = clone $query;
            $officerSummary = clone $query;
            $statusQuery = clone $query;
            $poblemQuery = clone $query;

            $typeSummary = $typeSummary->select('REQUEST_TYPE', DB::raw('count(*) as total'))
                ->groupBy('REQUEST_TYPE')->get();

            $officerSummary = $officerSummary->select('OFFICER_EMPID', DB::raw('count(*) as total'))
                ->groupBy('OFFICER_EMPID')->get();

            $officerNames = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
                ->select('OFFICER_EMPID', 'OFFICER_EMPNAME')
                ->pluck('OFFICER_EMPNAME', 'OFFICER_EMPID');

            $officer = $officerSummary->map(function ($item) use ($officerNames) {
                return [
                    'OFFICER_EMPID' => $item->OFFICER_EMPID,
                    'OFFICER_EMPNAME' => $officerNames[$item->OFFICER_EMPID] ?? 'ไม่ทราบ',
                    'total' => $item->total,
                ];
            });

            $status = $statusQuery->select('STATUS', DB::raw('count(*) as total'))
                ->groupBy('STATUS')->get();


            $poblem = $poblemQuery->select('REQUEST_JOB_PROBLEM', DB::raw('count(*) as total'))
                ->groupBy('REQUEST_JOB_PROBLEM')
                ->get();


            $problemNames = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
                ->select('REQUEST_JOB_PROBLEM', 'REQUEST_JOB_PROBLEM_NAME')
                ->pluck('REQUEST_JOB_PROBLEM_NAME', 'REQUEST_JOB_PROBLEM');

            $poblem = $poblem->map(function ($item) use ($problemNames) {
                return [
                    'problem_code' => $item->REQUEST_JOB_PROBLEM,
                    'problem_name' => $problemNames[$item->REQUEST_JOB_PROBLEM] ?? 'ไม่ทราบ',
                    'total' => $item->total,
                ];
            });


            $statusMap = [
                'Y' => "เสร็จแล้ว",
                'A' => "กำลังวิเคราะห์",
                'S' => "กำลังซื้อ",
                'P' => "กำลังทำ",
                'N' => "ใหม่",
                'C' => "ยกเลิก",
            ];

            $status = $status->map(function ($row) use ($statusMap) {
                $row->status_name = $statusMap[$row->STATUS] ?? 'ไม่ทราบสถานะ';
                return $row;
            });
        }

        // รายชื่อพนักงาน (ใช้ตลอด)
        $offName = DB::connection('PB_NOVA')->table('login')
            ->select('emp_id', 'emp_name')
            ->get();

        // dd( $endDate,$status,$startDate,$officer);

        return view('itService.graphView', [
            'by_type' => $typeSummary,
            'by_officer' => $officer,
            'status' => $status,
            'offName' => $offName,
            'problem' => $poblem,
            'jobStatus' => $jobStatus,
            // 'startDate' => $startDate,
            // 'endDate' => $endDate,
        ]);
    }





    // public function testAllConnections()
    // {
    //     $connections = ['nova_crm', 'BIGDATA', 'PB_FULFILLMENT', 'PB_NOVA'];
    //     $results = [];

    //     foreach ($connections as $name) {
    //         try {
    //             DB::connection($name)->getPdo();
    //             $results[$name] = '✅ Connected';
    //         } catch (\Exception $e) {
    //             $results[$name] = '❌ Failed: ' . $e->getMessage();
    //         }
    //     }

    //     return response()->json($results);
    // }


    //insert_jobs
    public function insert_view(Request $request)
    {

        if (!$request->cookie('login_user')) {
            return redirect('/itservice/login');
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
        $jobStatus = $request->query('job_status');

        $req_id = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            ->select('REQUEST_ID')
            ->whereNotNull('REQUEST_ID')
            ->distinct()
            ->orderByDesc('REQUEST_ID')
            ->first();

        if ($req_id && preg_match('/^(IT\d{2})(\d{6})$/', $req_id->REQUEST_ID, $matches)) {
            $prefix = $matches[1]; // เช่น IT23
            $number = (int)$matches[2]; // 000001 → 1
            $newNumber = str_pad($number + 1, 6, '0', STR_PAD_LEFT); // → 000002
            $newRequestId = $prefix . $newNumber; // → IT23000002
        }

        $jobProblemRaw = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            ->select('REQUEST_JOB_PROBLEM', 'REQUEST_JOB_PROBLEM_NAME')
            ->whereNotNull('REQUEST_JOB_PROBLEM')
            ->distinct()
            ->get();

        $jobProblemMap = [];
        foreach ($jobProblemRaw as $row) {
            $jobProblemMap[$row->REQUEST_JOB_PROBLEM] = $row->REQUEST_JOB_PROBLEM_NAME;
        }


        $departname = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            ->select('REQUEST_DEPART', 'REQUEST_DEPART_NAME')
            ->whereNotNull('REQUEST_DEPART')
            ->distinct()
            ->get();
        // dd($departname);
        $departnameMap = [];
        foreach ($departname as $row) {
            $departnameMap[$row->REQUEST_DEPART] = $row->REQUEST_DEPART_NAME;
        }

        $officerData = DB::connection('PB_NOVA')->table('PB_IT_REQUEST as req')
            ->join('employee as emp', 'req.OFFICER_EMPID', '=', 'emp.emp_code')
            ->select('emp.emp_code', 'emp.emp_name', 'emp.position')
            // ->where('req.REQUEST_ID', $requestId)
            ->distinct()
            ->get();

        return view('itService.itservice_insert_view', compact('result', 'statusMap', 'jobProblemMap', 'departnameMap', 'officerData', 'newRequestId', 'jobStatus', 'empName'));
    }

    public function insert_jobs(Request $request)
    {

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
        $uncPathPrefix = '\\\\10.20.0.7\\new-xampp\\htdocs\\NOVA_ONLINE\\PICTURE\\';

        // Path จริงในเครื่อง (สำหรับย้ายไฟล์)
        $physicalPath = 'D:\\new-xampp\\htdocs\\NOVA_ONLINE\\PICTURE\\';

        foreach ($imageFields as $inputName => $info) {
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);

                // ตั้งชื่อไฟล์: Before_IT25000512_1.jpg
                $filename = $info['prefix'] . '_' . $request->REQUEST_ID . '_' . $info['index'] . '.' . $file->getClientOriginalExtension();

                // ย้ายไฟล์ไปที่ปลายทาง
                $file->move($physicalPath, $filename);

                // เก็บ path UNC ลง DB
                $savedImages[$info['column']] = $uncPathPrefix . $filename;
            } else {
                $savedImages[$info['column']] = null;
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
        // dd($status);
        $status_s = $statusMap[$status] ?? 'ไม่ทราบสถานะ';
        $status = request('STATUS');
        // dd($status_s);
        $fixedDatetime = str_replace('T', ' ', $request->REQUEST_DATE);
        $timeOnly = Carbon::parse($request->REQUEST_TIME)->format('H:i:s');
        $officerDate = str_replace('T', ' ', $request->OFFICER_DATE);
        // $officerTime = Carbon::parse($request->OFFICER_TIME)->format('H:i:s');
        $finish_date = str_replace('T', ' ', $request->OFFICER_DATE);
        $finish_time = Carbon::parse($request->OFFICER_TIME)->format('H:i:s');
        // try {
        // $updated =
        $data = [
            'REQUEST_ID'           => $request->REQUEST_ID,
            'REQUEST_DATE'         => $fixedDatetime,
            'REQUEST_TIME'         => $timeOnly,
            'REQUEST_TYPE'         => $request->REQUEST_TYPE,
            'REQUEST_STATUS'       => $status_req,
            'REQUEST_DATE_REQ'     => $request->REQUEST_DATE_REQ,
            'REQUEST_DEPART'       => $request->REQUEST_DEPART,
            'REQUEST_EMPID'        => $empid,
            'REQUEST_DEPART_NAME'  => $request->REQUEST_DEPART_NAME,
            'REQUEST_EMPNAME'      => $request->REQUEST_EMPNAME,
            'PIC1' => $savedImages['PIC1'] ?? '',
            'PIC2' => $savedImages['PIC2'] ?? '',
            'PIC3' => $savedImages['PIC3'] ?? '',
            'PIC4' => $savedImages['PIC4'] ?? '',
            'REQUEST_LOCATION'     => $request->REQUEST_LOCATION,
            'REQUEST_HARDWARE'     => $request->REQUEST_HARDWARE,
            'REQUEST_SYMPTOM'      => $request->REQUEST_SYMPTOM,
            'DESCRIPTION'          => $request->DESCRIPTION,
            'OFFICER_EMPID'        => $request->OFFICER_EMPID,
            'OFFICER_EMPNAME'      => $request->OFFICER_EMPNAME,
            'OFFICER_DATE'         => $officerDate,
            // 'OFFICER_TIME'         => $officerTime,
            'STATUS'               => $status,
            'STATUS_S'             => $status_s,
            'FINISH_DATE'          => $finish_date,
            'FINISH_TIME'          => $finish_time,
            'ESTIMATE_TIME'        => $request->ESTIMATE_TIME,
            'GRAPH_SUM1'           => $request->GRAPH_SUM1 ?? '0',
            'OFFICER_METHOD'       => $request->OFFICER_METHOD,
            'REQUEST_JOB_TYPE'     => $request->REQUEST_JOB_TYPE,
            'REQUEST_JOB_PROBLEM'  => $request->REQUEST_JOB_PROBLEM,
            'REQUEST_JOB_PROBLEM_NAME'  => $request->REQUEST_JOB_PROBLEM_NAME,
            'CREATEBY'             => $create_by,
            'CREATEDATE'           => $create_date,
            'JOB_STATUS'           => $jobStatus,
        ];

        // dd($data);

        // logger('📝 Data before insert', $data);

        $insert = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            // ->where('REQUEST_ID', $request->REQUEST_ID)
            // ->where('OFFICER_EMPNAME', $request->OFFICER_EMPNAME)
            ->insert($data);

        // logger('✅ insert result:', ['insert' => $insert]);

        return view('itService.insert_success',  [
            'jobStatus' => $jobStatus,
            'message' => 'insert_success'
        ]);
    }

    public function save_worktime_view(Request $request)
    {
        if (!$request->cookie('login_user')) {
            return redirect('/itservice/login');
        }

        $jobStatus = $request->query('job_status');
        // dd($jobStatus);
        $requestId = $request->query('REQUEST_ID');
        $emp_id = Cookie::get('login_empid');
        $emp_name = Str::replaceFirst('คุณ', '', Cookie::get('login_empname'));
        $empName = $request->query('empName');
        $page = $request->input('page');
        // $ = $request->query('job_status');

        $result = DB::connection('PB_NOVA')->table('PB_IT_REQUEST_TIME')
            ->where('REQUEST_ID', $requestId)
            ->whereNotNull('REQUEST_ID')
            ->distinct()
            ->orderByDesc('WORK_DATE')
            ->get();

        return view('itService.jobsInsertTime', compact('emp_id', 'emp_name', 'requestId', 'result', 'jobStatus', 'empName', 'page'));
    }


    public function save_worktime(Request $request)
    {

        $requestId = $request->input('REQUEST_ID');   // ✅ เป็น string เดียว
        $empId     = $request->input('emp_code');
        $empName   = $request->input('emp_name');

        $dates    = $request->input('work_date');
        $starts   = $request->input('start_time');
        $ends     = $request->input('end_time');
        // $jobStatus    = $request->input('JOB_STATUS');
        // $workFromInt = convertTimeToInt($starts);
        // $workToInt   = convertTimeToInt($ends);
        // $totalSec    = strtotime($starts) - strtotime($ends);
        // if ($totalSec < 0) {
        //     $totalSec += 24 * 3600;
        // }

        $hrs      = $request->input('sum_hr');
        $types    = $request->input('type');
        $details  = $request->input('detail');
        $methods  = $request->input('method');

        $now      = now();
        $createBy = $empId;
        // $status   = 'บันทึกแล้ว';

        $dataToInsert = [];

        foreach ($dates as $i => $date) {
            $fromTime = isset($starts[$i]) ? str_replace(':', '', $starts[$i]) : null;
            $toTime   = isset($ends[$i]) ? str_replace(':', '', $ends[$i]) : null;
            $totalSeconds = (int) ((float) ($hrs[$i] ?? 0) * 3600);
            $row = [
                'REQUEST_ID'       => $requestId,
                'WORK_DATE'        => $date,
                'WORK_FROM_TIME'   => $fromTime,
                'WORK_TO_TIME'     => $toTime,
                'TOTAL_TIME'       => $totalSeconds,
                'DESCRIPTION'      => $details[$i] ?? null,
                // 'STATUS'           => $status,
                'OFFICER_EMPID'    => $empId,
                'OFFICER_EMPNAME'  => $empName,
                'OFFICER_METHOD'   => $methods[$i] ?? null,
                'WORK_TIME_TYPE'   => $types[$i] ?? null,
                'CREATEBY'         => $createBy,
                'CREATEDATE'       => $now,
                'MODIFYBY'         => $createBy,
                'MODIFYDATE'       => $now,
            ];

            $exists = DB::connection('PB_NOVA')->table('PB_IT_REQUEST_TIME')
                ->where([
                    ['REQUEST_ID', '=', $requestId],
                    ['WORK_DATE', '=', $date],
                    ['WORK_FROM_TIME', '=', $fromTime],
                    ['WORK_TO_TIME', '=', $toTime],
                    ['OFFICER_EMPID', '=', $empId],
                    ['WORK_TIME_TYPE', '=', $types[$i] ?? null],
                ])
                ->exists();

            if (!$exists) {
                $dataToInsert[] = $row;
            }
        }
        // dd($exists,$dataToInsert);
        //  dd($dataToInsert);
        if (!empty($dataToInsert)) {
            DB::connection('PB_NOVA')->table('PB_IT_REQUEST_TIME')->insert($dataToInsert);
        }

        return redirect()->back()->with('success', 'บันทึกเวลาทำงานเรียบร้อยแล้ว');
    }

    public function delete_worktime(Request $request)
    {

        $recid = $request->query('RECID');
        // dd($recid);
        DB::connection('PB_NOVA')->table('PB_IT_REQUEST_TIME')
            ->where('RECID', $recid)
            ->delete();

        return redirect()->back()->with('success', 'ลบข้อมูลสำเร็จ');
    }





    // แก้ไขข้อมูล jobs
    public function edit(Request $request)
    {
        if (!$request->cookie('login_user')) {
            return redirect('/itservice/login');
        }
        // dd($request);
        // $username = request()->cookie('login_user');
        $empid = request()->cookie('login_empid');
        // $d_off_code = request()->cookie('login_empid');
        // dd($request);

        $requestId = $request->query('request_id');
        $empName = $request->query('officer_empname');
        $jobStatus = $request->query('job_status');
        // dd($jobStatus);
        // ดึงข้อมูลหลัก
        $result = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            ->where('REQUEST_ID', $requestId)
            ->where('JOB_STATUS', $jobStatus)
            ->first();

        // dd($request,$requestId,$empName,$result);
        // dd($empid, $result->CREATEBY);
        // dd($result);
        $show = ($empid == $result->CREATEBY && $result->STATUS == 'N');
        // dd($show);
        //  แปลง path UNC จาก DB เป็นชื่อไฟล์ เพื่อใช้กับ route /show-image/{filename}
        $filename1 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC1));
        $filename2 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC2));
        $filename3 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC3));
        $filename4 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC4));

        $picUrls = [
            'pic1' => $filename1 ? route('image.show', ['path' => $filename1]) : null,
            'pic2' => $filename2 ? route('image.show', ['path' => $filename2]) : null,
            'pic3' => $filename3 ? route('image.show', ['path' => $filename3]) : null,
            'pic4' => $filename4 ? route('image.show', ['path' => $filename4]) : null,
        ];

        // dd($result);
        $statusMap = [
            'Y' => "เสร็จแล้ว",
            'A' => "กำลังวิเคราะห์",
            'S' => "กำลังซื้อ",
            'P' => "กำลังทำ",
            'N' => "ใหม่",
            'C' => "ยกเลิก",
        ];

        // 2. ดึง Job Problem Map
        $jobProblemRaw = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            ->select('REQUEST_JOB_PROBLEM', 'REQUEST_JOB_PROBLEM_NAME')
            ->whereNotNull('REQUEST_JOB_PROBLEM')
            ->distinct()
            ->get();

        $jobProblemMap = [];
        foreach ($jobProblemRaw as $row) {
            $jobProblemMap[$row->REQUEST_JOB_PROBLEM] = $row->REQUEST_JOB_PROBLEM_NAME;
        }

        $departname = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            ->select('REQUEST_DEPART', 'REQUEST_DEPART_NAME')
            ->whereNotNull('REQUEST_DEPART')
            ->distinct()
            ->get();
        // dd($departname);
        $departnameMap = [];
        foreach ($departname as $row) {
            $departnameMap[$row->REQUEST_DEPART] = $row->REQUEST_DEPART_NAME;
        }

        $officerData = DB::connection('PB_NOVA')->table('PB_IT_REQUEST as req')
            ->join('employee as emp', 'req.OFFICER_EMPID', '=', 'emp.emp_code')
            ->select('emp.emp_code', 'emp.emp_name', 'emp.position')
            // ->where('req.REQUEST_ID', $requestId)
            ->distinct()
            ->get();

        $time = DB::connection('PB_NOVA')->table('PB_IT_REQUEST as req')
            ->join('PB_IT_REQUEST_TIME as time', 'req.REQUEST_ID', '=', 'time.REQUEST_ID')
            ->where('time.REQUEST_ID', $requestId)
            ->select('time.TOTAL_TIME')
            // ->where('req.REQUEST_ID', $requestId)
            // ->distinct()
            ->get();

        $user_req = $result->REQUEST_EMPID;
        $req_name = DB::connection('PB_NOVA')->table('PB_IT_REQUEST as req')
            ->join('employee as emp', 'req.OFFICER_EMPID', '=', 'emp.emp_code')
            ->select('emp.emp_code', 'emp.emp_name', 'emp.position')
            ->where('emp.emp_code', $user_req)
            // ->distinct()
            ->first();

        // dd($req_name);

        // ดึงเฉพาะ field TOTAL_TIME แล้วรวม
        $totalSeconds = $time->sum('TOTAL_TIME');

        $estimateTime = $result->ESTIMATE_TIME;

        // แปลงเป็นชั่วโมง
        $totalHours = $totalSeconds / 3600;


        $remindTimes = $estimateTime - $totalHours;

        $permission = $request->cookie('permission');

        // dd($permission);

        // $officerNameMap = [];
        // foreach ($officerName as $row) {
        //     $officerNameMap[$row->emp_code] = $row->emp_name;
        // }

        return view('itService.itservice_update', compact(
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
            'permission',
            'req_name',
            'empName'
        ));
    }


    public function show($filename)
    {
        // ตำแหน่ง UNC path ที่เก็บไฟล์จริง
        $uncBasePath = '\\\\10.20.0.7\\new-xampp\\htdocs\\NOVA_ONLINE\\PICTURE\\';
        $fullPath = $uncBasePath . $filename;

        // ตรวจสอบว่ามีไฟล์จริงไหม
        if (!file_exists($fullPath)) {
            abort(404, 'Image not found');
        }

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
        $uncPathPrefix = '\\\\10.20.0.7\\new-xampp\\htdocs\\NOVA_ONLINE\\PICTURE\\';

        // Path จริงในเครื่อง (สำหรับย้ายไฟล์)
        $physicalPath = 'D:\\new-xampp\\htdocs\\NOVA_ONLINE\\PICTURE\\';

        foreach ($imageFields as $inputName => $info) {
            if ($request->hasFile($inputName)) {

                $file = $request->file($inputName);
                $filename = $info['prefix'] . '_' . $request->REQUEST_ID . '_' . $info['index'] . '.' . $file->getClientOriginalExtension();
                $file->move($physicalPath, $filename);
                $savedImages[$info['column']] = $uncPathPrefix . $filename;
            }
        }

        // dd($savedImages);

        $empid = request()->cookie('login_empid');
        // $request_depart = $request->REQUEST_DEPART_NAME;
        // dd($request_depart);
        // $status_req_map = [
        //     'N' => 'ปกติ',
        //     'S' => 'ด่วน'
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
        // dd($request_reg );
        $status = request('STATUS');
        $status_s = $statusMap[$status] ?? 'ไม่ทราบสถานะ';
        $fixedDatetime = str_replace('T', ' ', $request->REQUEST_DATE);
        $timeOnly = Carbon::parse($request->REQUEST_TIME)->format('H:i:s');
        $officerDate = str_replace('T', ' ', $request->OFFICER_DATE);
        $officerTime = Carbon::parse($request->OFFICER_TIME)->format('H:i:s');
        $finish_date = str_replace('T', ' ', $request->OFFICER_DATE);
        $finish_time = Carbon::parse($request->OFFICER_TIME)->format('H:i:s');
        $modify_by = $empid;
        $modify_date = now()->setTimezone('Asia/Bangkok');
        // try {
        // $updated =
        $data = [
            'REQUEST_ID'           => $request->REQUEST_ID,
            'REQUEST_DATE'         => $fixedDatetime,
            'REQUEST_TIME'         => $timeOnly,
            'REQUEST_TYPE'         => $request->REQUEST_TYPE,
            'REQUEST_STATUS'       => $status_req,
            'REQUEST_DATE_REQ'     => $request->REQUEST_DATE_REQ,
            'REQUEST_DEPART'       => $request->REQUEST_DEPART,
            'REQUEST_DEPART_NAME'  => $request->REQUEST_DEPART_NAME,
            'PIC1' => $savedImages['PIC1'] ?? '',
            'PIC2' => $savedImages['PIC2'] ?? '',
            'PIC3' => $savedImages['PIC3'] ?? '',
            'PIC4' => $savedImages['PIC4'] ?? '',
            'REQUEST_EMPID'        => $empid,
            'REQUEST_EMPNAME'      => $request->REQUEST_EMPNAME,
            'REQUEST_LOCATION'     => $request->REQUEST_LOCATION,
            'REQUEST_HARDWARE'     => $request->REQUEST_HARDWARE,
            'REQUEST_SYMPTOM'      => $request->REQUEST_SYMPTOM,
            'DESCRIPTION'          => $request->DESCRIPTION,
            'OFFICER_EMPID'        => $request->OFFICER_EMPID,
            'OFFICER_EMPNAME'      => $request->OFFICER_EMPNAME,
            'OFFICER_DATE'         => $officerDate,
            'OFFICER_TIME'         => $officerTime,
            'STATUS'               => $request->STATUS,
            'STATUS_S'             => $status_s,
            'FINISH_DATE'          => $finish_date,
            'FINISH_TIME'          => $finish_time,
            'ESTIMATE_TIME'        => $request->ESTIMATE_TIME,
            'GRAPH_SUM1'           => $request->GRAPH_SUM1 ?? '0',
            'OFFICER_METHOD'       => $request->OFFICER_METHOD,
            'REQUEST_JOB_TYPE'     => $request->REQUEST_JOB_TYPE,
            'REQUEST_JOB_PROBLEM'  => $request->REQUEST_JOB_PROBLEM,
            'REQUEST_JOB_PROBLEM_NAME'  => $request->REQUEST_JOB_PROBLEM_NAME,
            'MODIFYBY'             => $modify_by,
            'MODIFYDATE'           => $modify_date,
        ];
        // dd($data);

        // logger('📝 Data before update', $data);

        $updated = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            ->where('REQUEST_ID', $request->REQUEST_ID)
            ->where('OFFICER_EMPNAME', $request->OFFICER_EMPNAME)
            ->update($data);

        //     logger('✅ Update result:', [
        //         'updated' => $updated,
        // ]);

        // return redirect()->route('itservice.index', ['job_status' => $jobStatus])->with('success', 'อัปเดตสำเร็จ');
        return view('itService.update_success', [
            'jobStatus' => $jobStatus,
            'message' => 'อัปเดตมูลสำเร็จ'
        ]);
        // return view('itservice_update', compact('result'));
    }



    public function delete_jobs(Request $request)
    {
        $requestId = $request->REQUEST_ID;
        $officerName = $request->OFFICER_EMPNAME;
        $jobStatus = $request->input('JOB_STATUS');

        // Log หรือทำอะไรก็ได้ก่อนลบ
        DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            ->where('REQUEST_ID', $requestId)
            ->where('OFFICER_EMPNAME', $officerName)
            ->delete();
        DB::connection('PB_NOVA')->table('PB_IT_REQUEST_TIME')
            ->where('REQUEST_ID', $requestId)
            ->where('OFFICER_EMPNAME', $officerName)
            ->delete();

        return redirect()->route('itservice.index', ['job_status' => $jobStatus])->with('success', "ลบคำขอ $requestId โดย $officerName แล้ว");
    }



    public function logout(Request $request)
    {
        // ล้าง session ทั้งหมด
        $request->session()->flush();

        // ล้าง cookie login_user
        $response = redirect('/itservice/login');
        $response->withCookie(cookie()->forget('login_user'));
        $response->withCookie(cookie()->forget('login_empname'));
        $response->withCookie(cookie()->forget('login_empid'));
        $response->withCookie(cookie()->forget('permission'));
        $response->withCookie(cookie()->forget('type-login'));
        $response->with('success', 'ออกจากระบบสำเร็จ');
        return $response;
    }

    // ลบผู้ใช้
    public function delete_user($id)
    {

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('itservice.index')->with('success', 'User deleted successfully.');
    }
}
