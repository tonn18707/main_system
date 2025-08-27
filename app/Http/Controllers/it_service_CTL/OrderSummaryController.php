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

class OrderSummaryController extends Controller
{

    public function index(Request $request)
    {
        if (!$request->cookie('login_user')) {
            return redirect('/itservice/login');
        }

        $jobStatus = $request->query('job_status');

        // dd($jobStatus);
        //$users = User::all(); // ดึงผู้ใช้ทั้งหมด
        // return view('login_it_service');
        return view('itService.order_summary', compact('jobStatus'));
    }

    public function allRequests(Request $request)
    {

        $endDate   = Carbon::now()->endOfMonth()->endOfDay();      // วันสุดท้ายของเดือน เวลา 23:59:59
        $jobStatus = $request->query('job_status');

        // dd($jobStatus);
        $maxTries = 6; // ย้อนกลับสูงสุด 6 เดือน
        $attempt = 0;
        do {
            $startDate = Carbon::now()->subMonths($attempt)->startOfMonth()->startOfDay();

            $results = DB::connection('PB_NOVA')
                ->table('PB_IT_REQUEST')
                ->select('*')
                ->whereBetween('REQUEST_DATE', [$startDate, $endDate])
                ->where('JOB_STATUS', $jobStatus)
                ->orderBy('REQUEST_ID', 'desc')
                ->limit(10000)
                ->get();

            $attempt++;
        } while ($results->isEmpty() && $attempt <= $maxTries);

        foreach ($results as $item) {
            $filename1 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC1));
            $filename2 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC2));
            $filename3 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC3));
            $filename4 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC4));

            $item->PIC1 = $filename1 ? route('image.summary', ['path' => $filename1]) : null;
            $item->PIC2 = $filename2 ? route('image.summary', ['path' => $filename2]) : null;
            $item->PIC3 = $filename3 ? route('image.summary', ['path' => $filename3]) : null;
            $item->PIC4 = $filename4 ? route('image.summary', ['path' => $filename4]) : null;
        }


        $totalTimes = DB::connection('PB_NOVA')
            ->table('PB_IT_REQUEST as req')
            ->join('PB_IT_REQUEST_TIME as time', 'req.REQUEST_ID', '=', 'time.REQUEST_ID')
            ->where('time.WORK_TIME_TYPE', 'W')
            ->select('req.REQUEST_ID', 'time.OFFICER_EMPNAME', 'time.TOTAL_TIME')
            ->whereBetween('REQUEST_DATE', [$startDate, $endDate])
            ->orderBy('req.REQUEST_DATE', 'desc')
            ->limit(10000) // กำหนด limit ตามความเหมาะสม
            ->get();

        // แปลง totalTimes ให้เป็น map โดยใช้ REQUEST_ID เป็น key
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

        // dd($results);
        return response()->json([
            'results' => $results,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            // 'picUrls' => $picUrls,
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

        foreach ($results as $item) {
            $filename1 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC1));
            $filename2 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC2));
            $filename3 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC3));
            $filename4 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC4));

            $item->PIC1 = $filename1 ? route('image.summary', ['path' => $filename1]) : null;
            $item->PIC2 = $filename2 ? route('image.summary', ['path' => $filename2]) : null;
            $item->PIC3 = $filename3 ? route('image.summary', ['path' => $filename3]) : null;
            $item->PIC4 = $filename4 ? route('image.summary', ['path' => $filename4]) : null;
        }

        return response()->json([
            'results' => $results,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            // 'picUrls' => $picUrls,
        ]);
    }

    public function show($filename)
    {
        // กำหนด path ทั้งสองที่ต้องการเช็ค
        $pathsToCheck = [
            '\\\\10.20.0.7\\new-xampp\\htdocs\\NOVA_ONLINE\\ASSET\\',
            '\\\\10.20.0.7\\new-xampp\\htdocs\\NOVA_ONLINE\\PICTURE\\',
        ];

        $fullPath = null;

        // ไล่เช็คว่าอยู่ path ไหน
        foreach ($pathsToCheck as $basePath) {
            $checkPath = $basePath . $filename;
            if (file_exists($checkPath)) {
                $fullPath = $checkPath;
                break;
            }
        }

        // ถ้าไม่เจอเลย
        if (!$fullPath) {
            abort(404, 'Image not found in ASSET or PICTURE');
        }

        // ส่งกลับรูป
        $mime = mime_content_type($fullPath);
        return Response::make(file_get_contents($fullPath), 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }

    public function print(Request $request)
    {
        // $empName = $request->cookie('login_user');
        // dd($request);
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
        $jobStatus = $request->query('jobStatus');
        // dd($requestId);
        // ดึงข้อมูลหลัก
        $result = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
            ->where('REQUEST_ID', $requestId)
            ->where('JOB_STATUS', $jobStatus)
            ->first();
        //    dd($result);
        // dd($request,$requestId,$empName,$result);
        // dd($empid, $result->CREATEBY);
        // $show = ($empid == $result->CREATEBY && $result->STATUS == 'N');
        // dd($show);
        //  แปลง path UNC จาก DB เป็นชื่อไฟล์ เพื่อใช้กับ route /show-image/{filename}
        $filename1 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC1));
        $filename2 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC2));
        $filename3 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC3));
        $filename4 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->PIC4));

        $picUrls = [
            'pic1' => $filename1 ? route('image.summary', ['path' => $filename1]) : null,
            'pic2' => $filename2 ? route('image.summary', ['path' => $filename2]) : null,
            'pic3' => $filename3 ? route('image.summary', ['path' => $filename3]) : null,
            'pic4' => $filename4 ? route('image.summary', ['path' => $filename4]) : null,
        ];

        // dd($picUrls);
        $statusMap = [
            'N' => 'ใหม่',
            'P' => 'กำลังทำ',
            'Y' => 'เสร็จแล้ว',
            'C' => 'ยกเลิก'
        ];

        $ReqstatusMap = [
            'N' => 'ปกติ',
            'S' => 'ด่วน',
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

        $officerData = DB::connection('PB_NOVA')->table('login as log')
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

        $userData = DB::connection('PB_NOVA')->table('login as log')
            ->join('employee as emp', 'log.emp_id', '=', 'emp.emp_code')
            ->where('log.status', 'Y')
            ->select('log.emp_id', 'emp.emp_name')
            ->distinct()
            ->get();

        $userDataMap = [];
        foreach ($userData as $row) {
            $userDataMap[$row->emp_id] = $row->emp_name;
        }



        // $pendingJobs = DB::connection('PB_NOVA')->table('PB_IT_REQUEST')
        //     ->select('REQUEST_ID', 'REQUEST_SYMPTOM', 'REQUEST_DATE')
        //     ->where('REQUEST_EMPID', $id_user)
        //     ->where('STATUS', 'Y')
        //     ->whereNull('EVALUATION_SCORE',)
        //     ->get();

        $time = DB::connection('PB_NOVA')->table('PB_IT_REQUEST as req')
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

        // dd($totalHours);

        // $officerNameMap = [];
        // foreach ($officerName as $row) {
        //     $officerNameMap[$row->emp_code] = $row->emp_name;
        // }

        return view('itService.print_maintenance', compact(
            'result',
            'statusMap',
            'jobProblemMap',
            'departnameMap',
            'officerData',
            // 'show',
            'picUrls',
            'totalHours',
            'remindTimes',
            'jobStatus',
            'empid',
            'status',
            'user_login',
            'officerDataMap',
            'empName',
            'userDataMap',
            'ReqstatusMap'

        ));
    }

    public function print_sum(Request $request)
    {
        if (!$request->cookie('login_user')) {
            return redirect('/itservice/login');
        }

        $endDate   = Carbon::now()->endOfMonth()->endOfDay();
        $jobStatus = $request->query('jobStatus');

        // dd($request);
        $maxTries = 6;
        $attempt = 0;
        do {

            $startDate = Carbon::parse($request->query('start_date'));
            $results = DB::connection('PB_NOVA')
                ->table('PB_IT_REQUEST')
                ->select('*')
                ->whereBetween('REQUEST_DATE', [$startDate, $endDate])
                ->where('JOB_STATUS', $jobStatus)
                ->orderBy('REQUEST_ID', 'desc')
                ->limit(10000)
                ->get();
            // dd($results);
            $attempt++;
        } while ($results->isEmpty() && $attempt <= $maxTries);



        foreach ($results as $item) {
            $filename1 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC1));
            $filename2 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC2));
            $filename3 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC3));
            $filename4 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $item->PIC4));

            $item->PIC1 = $filename1 ? route('image.summary', ['path' => $filename1]) : null;
            $item->PIC2 = $filename2 ? route('image.summary', ['path' => $filename2]) : null;
            $item->PIC3 = $filename3 ? route('image.summary', ['path' => $filename3]) : null;
            $item->PIC4 = $filename4 ? route('image.summary', ['path' => $filename4]) : null;
        }


        $totalTimes = DB::connection('PB_NOVA')
            ->table('PB_IT_REQUEST as req')
            ->join('PB_IT_REQUEST_TIME as time', 'req.REQUEST_ID', '=', 'time.REQUEST_ID')
            ->where('time.WORK_TIME_TYPE', 'W')
            ->select('req.REQUEST_ID', 'time.OFFICER_EMPNAME', 'time.TOTAL_TIME')
            ->whereBetween('REQUEST_DATE', [$startDate, $endDate])
            ->orderBy('req.REQUEST_DATE', 'desc')
            ->limit(10000) // กำหนด limit ตามความเหมาะสม
            ->get();

        // แปลง totalTimes ให้เป็น map โดยใช้ REQUEST_ID เป็น key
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
        $statusMap = [
            'Y' => "เสร็จแล้ว",
            'A' => "กำลังวิเคราะห์",
            'S' => "กำลังซื้อ",
            'P' => "กำลังทำ",
            'N' => "ใหม่",
            'C' => "ยกเลิก",
        ];
        // dd($results);
        return view('itService.order_summary', [
            'results' => $results,
            'statusMap' => $statusMap,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            // 'picUrls' => $picUrls,
        ]);
    }
}
