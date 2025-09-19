<?php

namespace App\Http\Controllers\pre_main_CTL;

use App\Http\Controllers\Controller;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;
// use Maatwebsite\Excel\Excel as ExcelFormat;
use Illuminate\Support\Arr;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx\Rels;

class Pre_MainController extends Controller
{


    public function index(Request $request)
    {
        if (!$request->cookie('login_user')) {
            return redirect()->route('loginPM.view');
        }
        return view('pre_main_view.dashboard');
    }


    public function pm_plan(Request $request)
    {
        if (!$request->cookie('login_user')) {
            return redirect()->route('loginPM.view');
        }
        $mapPlanStatus = [
            'Y' => 'ตรวจสอบแล้ว',
            'N' => 'รอตรวจสอบ',
        ];

        $machines = DB::table('pm_plan_test')
            // ->orderBy('plan_date', 'asc')
            ->limit(100)
            ->get()
            ->map(function ($r) use ($mapPlanStatus) {
                $status = strtoupper((string)($r->plan_status ?? ''));
                $r->status_text = $mapPlanStatus[$status] ?? 'ไม่ทราบสถานะ';
                return $r;
            });

        // dd($machines);

        return view('pre_main_view.planPM_mangement', compact('machines'));
    }

    public function login(Request $request)
    {

        // dd($request);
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
                    // logger('✅ SESSION AFTER LOGIN:', session()->all());
                    // หลัง login สำเร็จ
                    return redirect('/preve-main')
                        ->withCookie(cookie('login_user', $user->user_name, 540))
                        ->withCookie(cookie('login_empname', $user->emp_name, 540))
                        ->withCookie(cookie('login_empid', $user->emp_id, 540))
                        ->withCookie(cookie('permission', $user->permission, 540))
                        ->withCookie(cookie('type-login', "pm", 540))
                        ->with('success', 'เข้าสู่ระบบสำเร็จ!');
                } else {
                    return back()->withErrors(['loginPM.view' => 'รหัสผ่านไม่ถูกต้อง']);
                }
            } else {
                return back()->withErrors(['loginPM.view' => 'ไม่พบชื่อผู้ใช้นี้']);
            }
        }

        // return view('itService.itservice_main_menu');
    }

    public function logout(Request $request)
    {
        // ล้าง session ทั้งหมด
        $request->session()->flush();

        // ล้าง cookie login_user
        $response = redirect('/pm/login');
        $response->withCookie(cookie()->forget('login_user'));
        $response->withCookie(cookie()->forget('login_empname'));
        $response->withCookie(cookie()->forget('login_empid'));
        $response->withCookie(cookie()->forget('permission'));
        $response->withCookie(cookie()->forget('type-login'));
        $response->with('success', 'ออกจากระบบสำเร็จ');
        return $response;
    }

    public function apiIndex(Request $r)
    {

        $assetNo = $r->query('asset_no');
        $assetRow = DB::table('asset')
            ->select('check_id')
            ->where('asset_no', $assetNo)
            ->first();
        // ดึงทั้งหมด; จะกรองเป็นแผนก/เครื่องก็เติม where ได้
        if (!$assetRow || trim((string)$assetRow->check_id) === '') {
            return response()->json([]); // หรือ $rows = collect();
        }

        // แปลง CSV เป็นอาเรย์ และล้างช่องว่าง/ซ้ำ
        $ids = collect(preg_split('/\s*,\s*/', $assetRow->check_id, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($x) => trim($x))
            ->filter()
            ->unique()
            ->values()
            ->all();

        // ----- เรียงผลลัพธ์ตามลำดับใน CSV (SQL Server: ORDER BY CASE) -----
        $caseSql   = 'CASE';
        $bindings  = [];
        foreach ($ids as $i => $id) {
            $caseSql   .= ' WHEN checkid = ? THEN ' . $i;
            $bindings[] = $id;
        }

        $caseSql .= ' ELSE 9999 END';

        // ดึงเฉพาะ checkid ที่ต้องการ + เรียงตาม CSV แล้วค่อยเรียง item_no ในแต่ละกลุ่ม
        $rows = DB::table('pm_checklist')
            ->select('checkid', 'check_name', 'item_no', 'criteria_name', 'frequency')
            ->whereIn('checkid', $ids)
            ->orderByRaw($caseSql, $bindings)
            ->orderBy('item_no')
            ->get();

        // (ถ้าต้องการส่งให้หน้าบ้านแบบ group-by checkid)
        $data = [];
        foreach ($rows as $x) {
            $cid = $x->checkid;
            if (!isset($data[$cid])) {
                $data[$cid] = [
                    'checkid'    => $cid,
                    'check_name' => $x->check_name,
                    'criteria'   => [],
                ];
            }
            $data[$cid]['criteria'][] = [
                'item_no'       => (int)$x->item_no,
                'criteria_name' => $x->criteria_name,
                'frequency'     => (int)$x->frequency,
            ];
        }

        return response()->json(array_values($data));
    }

    // public function apiAssets(Request $r)
    // {
    //     $mode = $r->query('mode', 'flat'); // flat | grouped

    //     // 1) ดึงทุกเครื่องที่มีค่า check_id
    //     $assets = DB::table('asset')
    //         ->select('asset_no', 'asset_name', 'check_id')
    //         ->whereNotNull('check_id')
    //         ->where('check_id', '!=', '')
    //         ->orderBy('asset_no')
    //         ->get();


    //     if ($assets->isEmpty()) {
    //         return response()->json([]);
    //     }

    //     // 2) รวบ checkid ทั้งหมดจากทุกเครื่อง (uppercase + trim)
    //     $allIds = [];
    //     foreach ($assets as $row) {
    //         $ids = preg_split('/\s*,\s*/', (string)$row->check_id, -1, PREG_SPLIT_NO_EMPTY);
    //         foreach ($ids as $raw) {
    //             $id = strtoupper(trim($raw));
    //             if ($id !== '') $allIds[$id] = true;
    //         }
    //     }
    //     $uniqueIds = array_keys($allIds);

    //     // 3) ดึงชื่อรายการครั้งเดียว (map: checkid => check_name)
    //     //    *เปลี่ยนชื่อ table ให้ตรงกับของคุณ: pm_check_template / pm_checklist ฯลฯ*
    //     $nameMap = DB::table('pm_checklist')
    //         ->whereIn('checkid', $uniqueIds)
    //         ->pluck('check_name', 'checkid', 'frequency'); // Collection keyed by checkid

    //     // 4) สร้างผลลัพธ์ตาม mode
    //     if ($mode === 'grouped') {
    //         // การ์ดละเครื่อง
    //         $out = [];
    //         foreach ($assets as $row) {
    //             $seen = [];
    //             $checks = [];

    //             $ids = preg_split('/\s*,\s*/', (string)$row->check_id, -1, PREG_SPLIT_NO_EMPTY);
    //             foreach ($ids as $raw) {
    //                 $id = strtoupper(trim($raw));
    //                 if ($id === '' || isset($seen[$id])) continue; // กันซ้ำ + คงลำดับ CSV
    //                 $seen[$id] = true;

    //                 $checks[] = [
    //                     'checkid'    => $id,
    //                     'check_name' => $nameMap->get($id), // อาจเป็น null ถ้าไม่มีใน template
    //                 ];
    //             }

    //             $out[] = [
    //                 'asset_no'   => $row->asset_no,
    //                 'asset_name' => $row->asset_name,
    //                 'frequency'   => $row->frequency,
    //                 'checks'     => $checks, // << ใช้ที่ฝั่งหน้าเว็บ loop สร้าง box checkid
    //             ];
    //         }


    //         // dd($out);
    //         return response()->json($out);
    //     }

    //     // flat: แถวละ (asset + checkid)
    //     $out = [];
    //     foreach ($assets as $row) {
    //         $seen = [];
    //         $ids = preg_split('/\s*,\s*/', (string)$row->check_id, -1, PREG_SPLIT_NO_EMPTY);
    //         foreach ($ids as $raw) {
    //             $id = strtoupper(trim($raw));
    //             if ($id === '' || isset($seen[$id])) continue;
    //             $seen[$id] = true;

    //             $out[] = [
    //                 'asset_no'   => $row->asset_no,
    //                 'asset_name' => $row->asset_name,
    //                 // 'frequency'   => $row->frequency,
    //                 'checkid'    => $id,
    //                 'check_name' => $nameMap->get($id),
    //             ];
    //         }
    //     }

    //     return response()->json($out);
    // }


    public function apiAssets(Request $r)
    {
        $mode = $r->query('mode', 'flat'); // flat | grouped
        $tz   = 'Asia/Bangkok';
        $year = (int)($r->query('year') ?: now($tz)->year); // ไม่ต้องส่งมาก็ได้: ดีฟอลต์ = ปีปัจจุบัน

        // 1) ดึงทุกเครื่องที่มีค่า check_id
        $assets = DB::table('asset')
            ->select('asset_no', 'asset_name', 'check_id')
            ->whereNotNull('check_id')
            ->where('check_id', '!=', '')
            ->orderBy('asset_no')
            ->get();

        if ($assets->isEmpty()) {
            return response()->json([]);
        }

        // 2) unique checkid ทั้งหมดจากทุกเครื่อง
        $uniqueIds = collect($assets)->flatMap(function ($row) {
            return collect(preg_split('/\s*,\s*/', (string)$row->check_id, -1, PREG_SPLIT_NO_EMPTY))
                ->map(fn($x) => strtoupper(trim($x)));
        })->filter()->unique()->values()->all();

        // 3) map checkid => check_name
        $nameMap = DB::table('pm_checklist')
            ->whereIn('checkid', $uniqueIds)
            ->pluck('check_name', 'checkid'); // ใช้ 2 อาร์กิวเมนต์เท่านั้น

        // ===== helper: คำนวณสถานะรายปีต่อ (asset_no, checkid) =====
        $computePlanStatus = function (string $assetNo, string $checkid) use ($year) {
            $base = DB::table('pm_plan_test')
                ->where('asset_no', $assetNo)
                ->where('checkid',  $checkid)
                ->whereYear('plan_date', $year);

            // เดือนที่มีแผน (เลขเดือน 1..12)
            $months = (clone $base)
                ->selectRaw('DISTINCT MONTH(plan_date) as m')
                ->orderByRaw('1')
                ->pluck('m')
                ->map(fn($v) => (int)$v)
                ->values()
                ->all();

            // min/max plan_date ภายในปี
            $mm = (clone $base)
                ->selectRaw('MIN(plan_date) as min_date, MAX(plan_date) as max_date')
                ->first();

            $hasAny   = !empty($months);
            $isFull   = count($months) === 12;

            $firstPlan = $mm?->min_date ? (string)$mm->min_date : null;
            $lastPlan  = $mm?->max_date ? (string)$mm->max_date : null;

            $haveFirstMonth = $hasAny ? min($months) : null;
            $haveLastMonth  = $hasAny ? max($months) : null;

            $all = range(1, 12);
            $missing = array_values(array_diff($all, $months));
            $missFirstMonth = $missing ? min($missing) : null;
            $missLastMonth  = $missing ? max($missing) : null;

            // ป้ายพร้อมใช้
            $pad2 = fn($n) => str_pad((string)$n, 2, '0', STR_PAD_LEFT);

            $labelHave    = $hasAny
                ? "สร้างแล้ว จากเดือน " . $pad2($haveFirstMonth) . " - เดือน " . $pad2($haveLastMonth)
                : "ยังไม่มีแผน PM";

            $labelMissing = $isFull
                ? "มีแผนครบทั้งปีแล้ว"
                : ($missing
                    ? ("เดือนที่ยังไม่มีแผน : " . $pad2($missFirstMonth) . " - " . $pad2($missLastMonth))
                    : "—");

            return [
                'year'               => $year,
                'has_any'            => $hasAny,
                'is_full_year'       => $isFull,
                'first_plan_date'    => $firstPlan,         // มีแผนบางเดือน: ส่งวันแรก
                'last_plan_date'     => $lastPlan,          // และวันล่าสุด
                'months_have'        => $months,            // [1,5,8,...] (ถ้าอยากใช้ละเอียด)
                'missing_first_month' => $missFirstMonth,    // null ถ้าครบปี
                'missing_last_month' => $missLastMonth,     // null ถ้าครบปี
                'label_have'         => $labelHave,         // "สร้างแล้ว จากเดือน 01 - เดือน 08" หรือ "ยังไม่มีแผน PM"
                'label_missing'      => $labelMissing,      // "เดือนที่ยังไม่มีแผน : 09 - 12" หรือ "มีแผนครบทั้งปีแล้ว"
            ];
        };

        // 4) สร้างผลลัพธ์ตาม mode (คงโครงสร้างเดิม) + เพิ่ม plan_status เข้าไป
        if ($mode === 'grouped') {
            $out = [];
            foreach ($assets as $row) {
                $seen   = [];
                $checks = [];

                $ids = preg_split('/\s*,\s*/', (string)$row->check_id, -1, PREG_SPLIT_NO_EMPTY);
                foreach ($ids as $raw) {
                    $id = strtoupper(trim($raw));
                    if ($id === '' || isset($seen[$id])) continue; // กันซ้ำ + คงลำดับ CSV
                    $seen[$id] = true;

                    $checks[] = [
                        'checkid'     => $id,
                        'check_name'  => $nameMap[$id] ?? null,
                        'plan_status' => $computePlanStatus($row->asset_no, $id),
                    ];
                }

                $out[] = [
                    'asset_no'   => $row->asset_no,
                    'asset_name' => $row->asset_name,
                    // 'location'   => $row->location,
                    'checks'     => $checks,
                ];
            }

            return response()->json($out); // ← โครง return เดิม
        }

        // flat: 1 แถวต่อ (asset + checkid)
        $out = [];
        foreach ($assets as $row) {
            $seen = [];
            $ids = preg_split('/\s*,\s*/', (string)$row->check_id, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($ids as $raw) {
                $id = strtoupper(trim($raw));
                if ($id === '' || isset($seen[$id])) continue;
                $seen[$id] = true;

                $out[] = [
                    'asset_no'    => $row->asset_no,
                    'asset_name'  => $row->asset_name,
                    // 'location'    => $row->location,
                    'checkid'     => $id,
                    'check_name'  => $nameMap[$id] ?? null,
                    'plan_status' => $computePlanStatus($row->asset_no, $id),
                ];
            }
        }

        return response()->json($out); // ← โครง return เดิม
    }


    public function apiNextPlanDate(Request $r)
    {
        $tz   = 'Asia/Bangkok';
        $freq = max(0, (int) $r->input('frequency', 0));
        $baseInput = $r->input('base_date'); // 'YYYY-MM-DD' (optional)

        // ถ้าไม่ส่ง base_date -> ใช้วันนี้
        $base = $baseInput
            ? Carbon::parse($baseInput, $tz)->startOfDay()
            : Carbon::now($tz)->startOfDay();

        // dump($base);
        // วันเริ่มต้น = base + frequency
        $candidate = $base->copy()->addDays($freq);

        $skipped = 0;
        // กัน loop เกิน (fail-safe)
        for ($i = 0; $i < 730; $i++) {
            $wc = DB::table('work_calendar')
                ->whereDate('work_date', $candidate->toDateString())
                ->first();

            // ถ้ามี record และเป็นวันหยุดนักขัตฯ ให้ขยับ +1 วัน
            if ($wc && strtoupper($wc->holiday_week) === 'Y') {
                $candidate->addDay();
                $skipped++;
                continue;
            }
            // ถ้าไม่พบ record หรือ holiday_week != 'Y' ถือเป็นวันทำงานที่ใช้ได้
            break;
        }

        $thaiDate = sprintf('%02d-%02d-%d', $candidate->day, $candidate->month, $candidate->year + 543);

        return response()->json([
            'plan_date'            => $candidate->format('Y-m-d'),
            'thai_date'            => $thaiDate,
            'base_date'            => $base->format('Y-m-d'),
            'frequency'            => $freq,
            'skipped_days'         => $skipped,
            'public_holiday_name'  => isset($wc) ? ($wc->public_holiday_name ?? null) : null,
            'holiday_flag'         => isset($wc) ? ($wc->holiday_week ?? null) : null,
        ]);
    }

    public function checkDetail(Request $r)
    {
        $assetNo = (string) $r->query('asset_no', '');
        $checkid = strtoupper((string) $r->query('checkid', ''));
        // dd($r);
        if ($assetNo === '' || $checkid === '') {
            return response()->json(['message' => 'asset_no และ checkid จำเป็น'], 422);
        }

        // 1) ตรวจว่า asset มีอยู่จริง
        $asset = DB::table('asset')
            ->select('asset_no', 'asset_name', 'check_id')
            ->where('asset_no', $assetNo)
            ->first();

        if (!$asset) {
            return response()->json(['message' => 'ไม่พบเครื่องจักร'], 404);
        }

        // 2) ยืนยันว่า checkid ตัวนี้ผูกกับ asset นี้จริง (check_id เป็น CSV)
        $allow = collect(preg_split('/\s*,\s*/', (string) $asset->check_id, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($x) => strtoupper(trim($x)))
            ->filter()
            ->unique()
            ->contains($checkid);

        if (!$allow) {
            return response()->json(['message' => 'checkid นี้ไม่ได้ผูกกับเครื่องจักรนี้'], 400);
        }

        // 3) ดึงชื่อชุดตรวจ
        //   *ถ้าตารางชื่อจริงของคุณไม่ใช่ pm_check_template ให้เปลี่ยนให้ตรง*
        $checkName = DB::table('pm_checklist')
            ->where('checkid', $checkid)
            ->value('check_name');

        // 4) ดึง criteria พร้อม override ต่อเครื่อง (ถ้ามี)
        //   ตารางตัวอย่าง:
        //   - pm_check_item(checkid, item_no, criteria_name, default_frequency)
        //   - pm_asset_item_override(asset_no, checkid, item_no, criteria_override, frequency_override, is_enabled)
        $rows = DB::table('pm_checklist as i')
            ->where('i.checkid', $checkid)
            ->orderBy('i.item_no')
            ->get([
                'i.item_no',
                'i.criteria_name',
                // ถ้าคอลัมน์จริงชื่อ 'frequency' ให้ใช้ i.frequency แทน
                DB::raw('i.frequency as frequency'),
                DB::raw('1 as is_enabled'),
            ]);


        $criteria = collect($rows)->map(fn($x) => [
            'item_no'       => (int) $x->item_no,
            'criteria_name' => (string) $x->criteria_name,
            'frequency'     => (int) $x->frequency,
            'is_enabled'    => (int) $x->is_enabled === 1,
        ])
            ->filter(fn($x) => $x['is_enabled'])   // แสดงเฉพาะที่เปิดใช้งาน
            ->values();

        // (กรณีไม่มีใน template และไม่มี criteria เลย)
        if ($checkName === null && $criteria->isEmpty()) {
            return response()->json(['message' => 'ไม่พบรายการ'], 404);
        }

        return response()->json([
            'asset_no'   => $asset->asset_no,
            'asset_name' => $asset->asset_name,
            // 'location'   => $asset->location,
            'checkid'    => $checkid,
            'check_name' => $checkName,
            'criteria'   => $criteria,
        ]);
    }


    public function storePlan(Request $r)
    {
        // 1) Validate + รับค่าเบื้องต้น

        $r->validate([
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
            'assets'     => ['required', 'array'], // assets[ASSET_NO][asset_no, asset_name, location?]
            'last_pm'    => ['sometimes', 'array'], // last_pm[asset_no][checkid] => Y-m-d
        ]);

        $tz        = 'Asia/Bangkok';
        $startDate = Carbon::parse($r->input('start_date'), $tz)->startOfDay();
        $endDate   = Carbon::parse($r->input('end_date'),   $tz)->endOfDay();
        $now       = now($tz);
        $createBy  = auth()->user()->name ?? 'system';

        // 2) Normalized assets (รองรับทั้ง keyed-by-asset_no และ array ลำดับ)
        $assetReq = $r->input('assets', []);
        $assetList = []; // ['MC12-0001' => ['asset_no'=>..,'asset_name'=>..,'location'=>..], ...]
        foreach ($assetReq as $k => $row) {
            if (!is_array($row)) continue;
            $assetNo   = $row['asset_no']   ?? (is_string($k) ? $k : '');
            // dd($assetNo);
            if ($assetNo === '') continue;
            $assetName = $row['asset_name'] ?? '';
            // $location  = $row['location']   ?? '';
            $assetList[$assetNo] = compact('assetNo', 'assetName');
        }
        if (empty($assetList)) {
            return response()->json(['message' => 'assets ว่าง'], 422);
        }

        // last_pm[asset_no][checkid] => Y-m-d
        $lastPm = $r->input('last_pm', []);

        // ===== CONFIG =====
        $DAILY_CAP           = $r->type_cal_mc;    // วันละไม่เกิน 5 เครื่อง (distinct asset_no)
        $extraMonthsHorizon  = 12;   // ช่วง extras ต่อจาก endDate (เดือน)
        $extrasFreqSet       = [30, 60, 90, 120, 180, 365]; // ความถี่ที่จะทำ extras
        $makeExtras          = true;
        //    dd($DAILY_CAP);
        // 3) วันหยุด (ขยายเผื่อไปถึง extras)
        $holidayHorizon = (clone $endDate)->addMonths(max(2, $extraMonthsHorizon + 2));
        $offDays = DB::table('work_calendar')
            ->whereBetween('work_date', [$startDate->toDateString(), $holidayHorizon->toDateString()])
            ->where('holiday_week', 'Y')
            ->pluck('work_date')
            ->map(fn($d) => Carbon::parse($d, $tz)->toDateString())
            ->flip(); // set-like

        $isOff = function (Carbon $d) use ($offDays) {
            return $offDays->has($d->toDateString());
        };

        // 4) Helpers: หา plan ถัดไป (ในช่วงหลัก)
        $nextPlanDays = function (Carbon $prev, int $frequency) use ($isOff, $endDate) {
            $candidate = $prev->copy()->addDays($frequency);
            if ($candidate->gt($endDate)) return null;

            // เลื่อนตามจำนวนวันหยุดระหว่าง prev..candidate
            $count  = 0;
            $cursor = $prev->copy()->addDay();
            while ($cursor->lte($candidate)) {
                if ($isOff($cursor)) $count++;
                $cursor->addDay();
            }
            $planDate = $candidate->copy()->addDays($count);
            while ($isOff($planDate)) $planDate->addDay();

            if ($planDate->gt($endDate)) return null;
            return $planDate;
        };

        // แบบรายปี: 7 วันก่อนสิ้นปี (24 ธ.ค.) แล้วเลี่ยงวันหยุด
        $nextPlanYearly = function (Carbon $prev) use ($tz, $isOff, $endDate) {
            $y = $prev->year;
            $target = Carbon::createFromDate($y, 12, 24, $tz)->startOfDay();
            if ($target->lte($prev)) $target->addYear();
            while ($isOff($target)) $target->addDay();
            if ($target->gt($endDate)) return null;
            return $target;
        };

        // Helpers: นอกกรอบ (สำหรับ extras)
        $nextPlanDaysAny = function (Carbon $prev, int $frequency) use ($isOff) {
            $candidate = $prev->copy()->addDays($frequency);
            $count  = 0;
            $cursor = $prev->copy()->addDay();
            while ($cursor->lte($candidate)) {
                if ($isOff($cursor)) $count++;
                $cursor->addDay();
            }
            $planDate = $candidate->copy()->addDays($count);
            while ($isOff($planDate)) $planDate->addDay();
            return $planDate;
        };
        $nextPlanYearlyAny = function (Carbon $prev) use ($tz, $isOff) {
            $y = $prev->year;
            $target = Carbon::createFromDate($y, 12, 24, $tz)->startOfDay();
            if ($target->lte($prev)) $target->addYear();
            while ($isOff($target)) $target->addDay();
            return $target;
        };

        // 5) ดึง check_id (CSV) ของเครื่องทั้งหมด แล้วแตกเป็นอาร์เรย์
        $assetNos = array_keys($assetList);
        $assetRows = DB::table('asset')
            ->select('asset_no', 'check_id')
            ->whereIn('asset_no', $assetNos)
            ->get()
            ->keyBy('asset_no');

        $assetChecksMap = []; // asset_no => [CHECK001, CHECK002, ...]
        $allCheckIds = [];
        foreach ($assetList as $assetNo => &$aMeta) {
            $dbRow = $assetRows[$assetNo] ?? null;
            $csv   = $dbRow?->check_id ?? '';
            // ถ้าไม่ได้ส่ง location มา ให้ fallback จาก DB
            // if (($aMeta['location'] ?? '') === '' && $dbRow && isset($dbRow->location)) {
            //     $aMeta['location'] = (string)$dbRow->location;
            // }
            $ids = array_values(array_unique(array_filter(array_map(
                fn($x) => strtoupper(trim($x)),
                preg_split('/\s*,\s*/', (string)$csv, -1, PREG_SPLIT_NO_EMPTY)
            ))));
            $assetChecksMap[$assetNo] = $ids;
            foreach ($ids as $cid) $allCheckIds[$cid] = true;
        }
        unset($aMeta);
        $allCheckIds = array_keys($allCheckIds);
        if (empty($allCheckIds)) {
            return response()->json(['message' => 'ไม่พบ check_id ของเครื่องใดเลย'], 422);
        }

        // 6) โหลด template pm_checklist ทีเดียว (ทุก checkid)
        //    คาด schema: checkid, check_name, item_no, criteria_name, frequency (หรือ default_frequency)
        $tplRows = DB::table('pm_checklist')
            ->whereIn('checkid', $allCheckIds)
            ->orderBy('checkid')
            ->orderBy('item_no')
            ->get();

        $tplByCheck = [];   // checkid => [ [item_no, criteria_name, frequency], ... ]
        $nameByCheck = [];  // checkid => check_name
        foreach ($tplRows as $row) {
            $cid   = (string)$row->checkid;
            $cname = (string)($row->criteria_name ?? '');
            $freq  = (int)   ($row->frequency ?? ($row->default_frequency ?? 0));
            $item  = (int)   ($row->item_no ?? 0);
            $tplByCheck[$cid][] = [
                'item_no'       => $item,
                'criteria_name' => $cname,
                'frequency'     => $freq,
            ];
            if (!isset($nameByCheck[$cid])) {
                $nameByCheck[$cid] = (string)($row->check_name ?? '');
            }
        }

        // 7) Capacity Map: วันละไม่เกิน 5 เครื่อง (prefill จาก DB)
        //    และกันแทรกรายการซ้ำ (asset+checkid+item_no+plan_date)
        $capacityMap   = []; // 'YYYY-MM-DD' => ['MCxx' => true, ...]
        $existingPlans = []; // 'date|asset|checkid|item' => true

        $prefill = DB::table('pm_plan_test')
            ->select('plan_date', 'asset_no', 'checkid', 'item_no')
            ->whereBetween('plan_date', [$startDate->toDateString(), $holidayHorizon->toDateString()])
            ->get();

        foreach ($prefill as $row) {
            $kDate = Carbon::parse($row->plan_date, $tz)->toDateString();
            $capacityMap[$kDate] ??= [];
            $capacityMap[$kDate][$row->asset_no] = true;

            $key = $kDate . '|' . $row->asset_no . '|' . $row->checkid . '|' . $row->item_no;
            $existingPlans[$key] = true;
        }

        // ตัวช่วยจองวัน: เลี่ยงวันหยุดและบังคับเพดาน 5 เครื่อง/วัน
        $allocateDate = function (Carbon $desired, string $assetNo, Carbon $limit) use (&$capacityMap, $isOff, $DAILY_CAP) {
            $d = $desired->copy();
            while (true) {
                if ($d->gt($limit)) return null;
                while ($isOff($d)) {
                    $d->addDay();
                    if ($d->gt($limit)) return null;
                }
                $key = $d->toDateString();
                $capacityMap[$key] ??= [];
                $set = &$capacityMap[$key];

                // จองได้ถ้า: ยังไม่เต็ม หรือ วันนั้นมีเครื่องนี้อยู่แล้ว (กันนับซ้ำ)
                if (count($set) < $DAILY_CAP || isset($set[$assetNo])) {
                    $set[$assetNo] = true;
                    return $d->copy();
                }
                $d->addDay();
            }
        };

        // 8) รวบ "งาน" (cursors) ของทุกเครื่อง/ทุก checkid/ทุกข้อ
        $cursors = []; // งานทั้งหมดรวมระบบ

        foreach ($assetList as $assetNo => $aMeta) {
            $assetName = $aMeta['assetName'] ?? '';
            $location  = $aMeta['location']   ?? '';

            $checkIds = $assetChecksMap[$assetNo] ?? [];
            foreach ($checkIds as $checkid) {
                $tpl = $tplByCheck[$checkid] ?? null;
                if (!$tpl) continue; // ไม่มี template ข้าม

                $checkName = $nameByCheck[$checkid] ?? '';
                $lastDate  = Arr::get($lastPm, $assetNo . '.' . $checkid); // Y-m-d หรือ null
                $prevBase  = $lastDate ? Carbon::parse($lastDate, $tz)->startOfDay() : $startDate->copy();
                // dd($assetName);
                foreach ($tpl as $row) {
                    $freq = (int)$row['frequency'];
                    if ($freq <= 0) continue;

                    $mode = ($freq === 365) ? 'yearly' : 'days';

                    $cursors[] = [
                        'asset_no'      => $assetNo,
                        'asset_name'    => $assetName,
                        'location'      => $location,
                        'checkid'       => $checkid,
                        'check_name'    => $checkName,
                        'item_no'       => (int)$row['item_no'],
                        'criteria_name' => (string)$row['criteria_name'],
                        'frequency'     => $freq,
                        'plan_status'  => 'N',
                        'remark'        => null,
                        'prev'          => $prevBase->copy(),   // ฐานเริ่มต้นของข้อนี้
                        'mode'          => $mode,
                        'done'          => false,
                    ];
                }
            }
        }

        // 9) วนรอบ-โรบินภายในช่วงหลัก + บังคับเพดานรายวัน + กันซ้ำ
        $rows = [];
        do {
            $produced = false;

            foreach ($cursors as &$c) {
                if ($c['done']) continue;

                $planDate = ($c['mode'] === 'yearly')
                    ? $nextPlanYearly($c['prev'])
                    : $nextPlanDays($c['prev'], $c['frequency']);

                if ($planDate === null) {
                    $c['done'] = true;
                    continue;
                }

                $alloc = $allocateDate($planDate, $c['asset_no'], $endDate);
                if ($alloc === null) {
                    $c['done'] = true;
                    continue;
                }
                // dd($c['plan_status']);
                $keyDup = $alloc->toDateString() . '|' . $c['asset_no'] . '|' . $c['checkid'] . '|' . $c['item_no'];
                if (!isset($existingPlans[$keyDup])) {
                    $rows[] = [
                        'asset_no'      => $c['asset_no'],
                        'asset_name'    => $c['asset_name'],
                        'checkid'       => $c['checkid'],
                        'check_name'    => $c['check_name'],
                        'item_no'       => $c['item_no'],
                        'criteria_name' => $c['criteria_name'],
                        'plan_date'     => $alloc->toDateString(),
                        'pm_date'       => null,
                        'late_date'     => null,
                        'result_check'  => null,
                        'remark'        => $c['remark'],
                        'pic_1'         => null,
                        'pic_2'         => null,
                        'pic_3'         => null,
                        'pic_4'         => null,
                        'officer_id'    => null,
                        'officer_name'  => null,
                        'plan_status'  => $c['plan_status'],
                        'location'      => null,
                        'frequency'     => $c['frequency'],
                        'adjusted_days' => null,
                        'adjust_reason' => null,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                        'create_by'     => $createBy,
                        'modify_by'     => null,
                        'recheck_by'    => null,
                        'remark_recheck' => null,
                        'recheck_date'  => null,
                        'recheck_modify_by' => null,
                    ];
                    $existingPlans[$keyDup] = true;
                }

                $c['prev'] = $alloc->copy();
                $produced  = true;

                if (count($rows) >= 20) {
                    DB::table('pm_plan_test')->insert($rows);
                    $rows = [];
                }
            }
            unset($c);

            if (!$produced) break;
        } while (true);

        if (!empty($rows)) {
            DB::table('pm_plan_test')->insert($rows);
            $rows = [];
        }

        // 10) (ออปชัน) สร้าง EXTRAS หลัง endDate ด้วยเพดานรายวันเหมือนเดิม
        if ($makeExtras) {
            $extrasLimit = $endDate->copy()->addMonths($extraMonthsHorizon);
            $extraRows   = [];

            foreach ($cursors as $c) {
                if (!in_array($c['frequency'], $extrasFreqSet, true)) continue;

                $prev = $c['prev']->copy(); // จากช่วงหลักล่าสุด
                while (true) {
                    $planDate = ($c['mode'] === 'yearly')
                        ? $nextPlanYearlyAny($prev)
                        : $nextPlanDaysAny($prev, $c['frequency']);

                    // ข้ามให้หลุด endDate ไปก่อน (กันซ้ำ)
                    if ($planDate->lte($endDate)) {
                        $prev = $planDate;
                        continue;
                    }
                    if ($planDate->gt($extrasLimit)) break;

                    $alloc = $allocateDate($planDate, $c['asset_no'], $extrasLimit);
                    if ($alloc === null) break;

                    $keyDup = $alloc->toDateString() . '|' . $c['asset_no'] . '|' . $c['checkid'] . '|' . $c['item_no'];
                    if (!isset($existingPlans[$keyDup])) {
                        $extraRows[] = [
                            'asset_no'      => $c['asset_no'],
                            'asset_name'    => $c['asset_name'],
                            'checkid'       => $c['checkid'],
                            'check_name'    => $c['check_name'],
                            'item_no'       => $c['item_no'],
                            'criteria_name' => $c['criteria_name'],
                            'plan_date'     => $alloc->toDateString(),
                            'pm_date'       => null,
                            'late_date'     => null,
                            'result_check'  => null,
                            'remark'        => $c['remark'],
                            'pic_1'         => null,
                            'pic_2'         => null,
                            'pic_3'         => null,
                            'pic_4'         => null,
                            'officer_id'    => null,
                            'officer_name'  => null,
                            'plan_status'  => $c['plane_status'],
                            'location'      => null,
                            'frequency'     => $c['frequency'],
                            'adjusted_days' => null,
                            'adjust_reason' => null,
                            'created_at'    => $now,
                            'updated_at'    => $now,
                            'create_by'     => $createBy,
                            'modify_by'     => null,
                            'recheck_by'    => null,
                            'remark_recheck' => null,
                            'recheck_date'  => null,
                            'recheck_modify_by' => null,
                        ];
                        $existingPlans[$keyDup] = true;
                    }

                    $prev = $alloc;
                    if (count($extraRows) >= 20) {
                        DB::table('pm_plan_test')->insert($extraRows);
                        $extraRows = [];
                    }
                }
            }

            if (!empty($extraRows)) {
                DB::table('pm_plan_test')->insert($extraRows);
            }
        }
        return redirect()->back()->with('success', 'บันทึกแผน PM สำเร็จ');


        // return response()->json([
        //     'status'        => 'ok',
        //     'note'          => 'inserted main plans + extras (if enabled)',
        //     'from'          => $startDate->toDateString(),
        //     'to'            => $endDate->toDateString(),
        //     'extras_until'  => $endDate->copy()->addMonths($extraMonthsHorizon)->toDateString(),
        //     'daily_cap'     => $DAILY_CAP,
        //     'assets_count'  => count($assetList),
        //     'checkids_total' => count($allCheckIds),
        // ]);
    }

    public function edit_item(Request $r)
    {
        $data = $r->validate([
            'asset_no'  => ['required', 'string'],
            'plan_date' => ['required', 'date'], // ควรส่งรูปแบบ YYYY-MM-DD
            'checkid'   => ['required', 'string'],
            'item_no'   => ['required', 'numeric'],
        ]);

        // 2) เตรียมค่า (แปลง date ให้อยู่รูปแบบ YYYY-MM-DD ตามฐานข้อมูล)
        $tz        = 'Asia/Bangkok';
        $assetNo   = $data['asset_no'];
        $planDate  = Carbon::parse($data['plan_date'], $tz)->toDateString();
        $checkid   = $data['checkid'];
        $itemNo    = (int) $data['item_no'];

        // dd($planDate);

        // 3) map สถานะ -> ข้อความ
        $mapPlanStatus = ['Y' => 'ตรวจสอบแล้ว', 'N' => 'รอตรวจสอบ'];

        // 4) ดึงแถวเดียวจาก pm_plan_test
        //    ถ้า plan_date เป็น DATETIME ใช้ whereDate; ถ้าเป็น DATE ปกติใช้ whereDate ได้เช่นกัน
        $row = DB::table('pm_plan_test')
            ->select([
                'asset_no',
                'asset_name',
                'checkid',
                'check_name',
                'item_no',
                'criteria_name',
                'plan_date',
                'pm_date',
                'late_date',
                'result_check',
                'remark',
                'pic_1',
                'pic_2',
                'pic_3',
                'pic_4',
                'officer_id',
                'officer_name',
                'plan_status',
                'location',
                'frequency',
                'adjusted_days',
                'adjust_reason',
                'created_at',
                'updated_at',
                'create_by',
                'modify_by',
                'recheck_by',
                'remark_recheck',
                'recheck_date',
                'recheck_modify_by',
            ])
            ->where('asset_no', $assetNo)
            ->whereDate('plan_date', $planDate)
            ->where('checkid', $checkid)
            ->where('item_no', $itemNo)
            ->first();

        if (!$row) {
            return response()->json(['message' => 'Not found'], 404);
        }

        // 5) เติม status_text ให้ฝั่งหน้า
        $status = strtoupper((string)($row->plan_status ?? ''));
        $row->status_text = $mapPlanStatus[$status] ?? 'ไม่ทราบสถานะ';

        return response()->json($row);
    }

    public function editRange(Request $r)
    {
        // Log::info('editRange payload', $r->all());
        // dd($r);
        // 1) validate เบื้องต้น
        $validated = $r->validate([
            'asset_no' => ['required', 'string'],
            'from'     => ['nullable', 'date_format:Y-m-d'],
            'to'       => ['nullable', 'date_format:Y-m-d'],
        ], [
            'asset_no.required' => 'กรุณาระบุรหัสเครื่องจักร',
            'from.date_format'  => 'รูปแบบวันที่ from ต้องเป็น Y-m-d',
            'to.date_format'    => 'รูปแบบวันที่ to ต้องเป็น Y-m-d',
        ]);

        // 2) parse ช่วงวันที่ (ถ้าไม่ส่งมา จะ default: วันนี้ → +365 วัน)
        $from = $validated['from'] ?? Carbon::today('Asia/Bangkok')->format('Y-m-d');
        $to   = $validated['to']   ?? Carbon::today('Asia/Bangkok')->addDays(365)->format('Y-m-d');

        // ถ้าผู้ใช้ส่ง from > to ให้สลับ
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $assetNo = $validated['asset_no'];

        // 3) ดึงข้อมูลช่วงวันที่ (รองรับ plan_date เป็น DATETIME หรือ DATE)
        //    เลือกเฉพาะคอลัมน์ที่ Year Panel ใช้
        $rows = DB::table('pm_plan_test')
            // ->select([
            //     'plan_date',
            //     'checkid',
            //     'check_name',
            //     'item_no',
            //     'criteria_name',
            //     'result_check',
            //     'pm_date',
            //     'late_date',
            //     'plan_status',
            //     'remark',
            // ])
            ->where('asset_no', $assetNo)
            // ->whereBetween(DB::raw('DATE(plan_date)'), [$from, $to])
            ->orderBy('plan_date', 'asc')
            ->orderBy('checkid', 'asc')
            ->orderBy('item_no', 'asc')
            ->limit(2000) // กันยิงหนักเกินไป ปรับตามระบบจริงได้
            ->get();

        // 4) จัดรูปแบบวันที่ให้เป็น 'Y-m-d' (สำหรับ input[type=date])
        $fmt = function ($v) {
            if (empty($v)) return null;
            try {
                return Carbon::parse($v)->timezone('Asia/Bangkok')->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        };

        $out = $rows->map(function ($r) use ($fmt) {
            // เคสค่าว่าง ให้เป็น '' เพื่อไม่พังตอนผูกกับ input
            return [
                'plan_date'     => $fmt($r->plan_date),
                'checkid'       => (string)($r->checkid ?? ''),
                'check_name'    => (string)($r->check_name ?? ''),
                'item_no'       => is_null($r->item_no) ? '' : (string)$r->item_no,
                'criteria_name' => (string)($r->criteria_name ?? ''),
                'result_check'  => (string)($r->result_check ?? ''),
                'pm_date'       => $fmt($r->pm_date),
                'late_date'     => $fmt($r->late_date),
                'plan_status'   => strtoupper((string)($r->plan_status ?? '')), // 'Y'/'N' หรือ ''
                'remark'        => (string)($r->remark ?? ''),
            ];
        })->values();

        return response()->json($out, 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function update_list_tolist(Request $r)
    {

        $assetNo = $r->asset_no;
        $planDate = Carbon::parse($r->plan_date);
        $checkid = $r->checkid;
        $item_no = $r->item_no;
        $adjusted = (int) $r->adjusted_days;
        $old_date = $r->h_plan_date;
        $data = [];
        // dd($r);
        if ($r->adjusted_days != null) {
            $newDate = $planDate->copy()->addDays($adjusted);

            // helper: วันหยุด?
            $isOffDay = function (Carbon $d): bool {
                $status = DB::table('work_calendar')
                    ->whereDate('work_date', $d->toDateString())
                    ->value('holiday_week'); // 'N' = วันทำงาน
                return ($status === null || strtoupper($status) !== 'N');
            };

            // helper: คีย์ซ้ำ?
            $isDuplicate = function (string $assetNo, string $checkid, int $item_no, Carbon $d, Carbon $originalPlan) {
                return DB::table('pm_plan_test')
                    ->where('asset_no', $assetNo)
                    ->where('checkid',  $checkid)
                    ->where('item_no',  $item_no)
                    ->whereDate('plan_date', $d->toDateString())
                    ->whereDate('plan_date', '!=', $originalPlan->toDateString())
                    ->exists();
            };

            $direction = $adjusted >= 0 ? 1 : -1;
            $guard = 0;
            $maxLoop = 180;
            while ($isOffDay($newDate) || $isDuplicate($assetNo, $checkid, $item_no, $newDate, $planDate)) {
                $newDate->addDay($direction);
                $adjusted += $direction;
                if (++$guard > $maxLoop) {
                    throw new \RuntimeException('หา “วันทำงานที่ไม่ซ้ำ” ไม่เจอ (loop guard).');
                }
            }
            // echo 'in if';
            $data = [
                'plan_date' => $newDate ?? null,
                'adjusted_days' => $adjusted ?? null,
                'adjust_reason' => $r->adjust_reason ?? null
            ];

            DB::table('pm_plan_test')
                ->where('asset_no', $assetNo)
                ->where('checkid', $checkid)
                ->where('item_no', $item_no)
                ->where('plan_date', $planDate)
                ->update($data);

            return redirect()->back()->with('Success', 'แก้ไขข้อมูลสำเร็จ');
        } else {
            // echo 'in else';
            // $planDate =
            $data = [
                'plan_date' => $planDate ?? null,
                'adjusted_days' => $r->adjusted_days ?? null,
                'adjust_reason' => $r->adjust_reason ?? null
            ];
            //   dd($data);
            DB::table('pm_plan_test')
                ->where('asset_no', $assetNo)
                ->where('checkid', $checkid)
                ->where('item_no', $item_no)
                ->where('plan_date', $old_date)
                ->update($data);

            return redirect()->back()->with('Success', 'แก้ไขข้อมูลสำเร็จ');
        }

        // $data =  array_merge($data, [
        //     'adjust_reason' => $r->adjust_reason ?? null
        // ]);

        //  $check = DB::table('pm_plan_test')
        //         ->where('asset_no', $assetNo)
        //         ->where('checkid', $checkid)
        //         ->where('item_no', $item_no)
        //         ->where('plan_date', $planDate)
        //         ->first();
        // ->update($data);

        // dd($check);


        // dd($newDate);



    }

    public function cal_pm(Request $r)
    {
        $startDate = $r->start_date;
        $endDate = $r->end_date;

        $result = DB::table('pm_plan_test')
            ->whereBetween('plan_date', [$startDate, $endDate])
            ->get();

        $uniqueAssets = $result->pluck('asset_no')->unique()->values();

        $emp = DB::table('login')
            ->where('permission', 'ADMIN')
            ->whereNotIn('emp_id', ['66010029', '68050143', '65060192'])
            ->where('status', 'Y')
            ->get();



        // $empList = $emp->pluck('emp_name', 'emp_id')
        // ->values()
        // ;
        // dd($empList);
        $empList = $emp->map(function ($e) {
            return [
                'emp_id'   => $e->emp_id,
                'emp_name' => $e->emp_name,
            ];
        })->values();

        $assignments = [];

        foreach ($uniqueAssets as $i => $assetNo) {
            $empIndex = $i % $empList->count();
            $emp = $empList[$empIndex];


            $assignments[] = [
                'asset_no' => $assetNo,
                'emp_id' => $emp['emp_id'],
                'emp_name' => $emp['emp_name'],
            ];
        }

        foreach ($assignments as $assign) {
            DB::table('pm_plan_test')
                ->where('asset_no', $assign['asset_no'])
                ->whereBetween('plan_date', [$startDate, $endDate])
                ->update([
                    'officer_id' => $assign['emp_id'],
                    'officer_name' => $assign['emp_name']
                ]);
        }

        return back()->with('success', 'กระจายงานและอัปเดตผู้รับผิดชอบเรียบร้อยแล้ว');
    }

    public function check_pm(Request $request)
    {
        $officer_id = $request->cookie('login_empid');
        $today = Carbon::now()->toDateString();
        $result = DB::table('pm_plan_test')
            ->where('officer_id', $officer_id)
            ->where('plan_status', 'N')
            // ->where('plan_date', $today)
            ->get();

        $old_result = DB::table('pm_plan_test')
            ->where('officer_id', $officer_id)
            ->where('plan_date', '<=', $today)
            ->where('plan_status', 'N')
            ->get();

        $total_old = count($old_result);

        // dd($total_old);
        //   dd($result);
        return view('pre_main_view.maintenance', compact('result', 'old_result', 'total_old'));
    }

    public function listOldDATA(Request $request)
    {
        $json = $request->json;
        // logger('✅ request:', $json);
        // dd($request);
        $officer_id = $request->cookie('login_empid');
        $today = Carbon::now()->toDateString();
        $old_result = DB::table('pm_plan_test')
            ->where('officer_id', $officer_id)
            ->where('plan_date', '<=', $today)
            ->get();

        // dd($old_result);

        return response()->json($old_result);
    }


    public function show_img_pm($filename)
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

    public function update_pm_list(Request $request)
    {

        // $empid = $request->cookie('login_empid');
        // dd($request);
        // exit();
        $savedImages = [];

        // รายชื่อ field name จาก form
        $imageFields = [
            'before_image_1' => ['column' => 'pic_1', 'prefix' => 'Before', 'index' => '1'],
            'before_image_2' => ['column' => 'pic_2', 'prefix' => 'Before', 'index' => '2'],
            'after_image_1'  => ['column' => 'pic_3', 'prefix' => 'After',  'index' => '1'],
            'after_image_2'  => ['column' => 'pic_4', 'prefix' => 'After',  'index' => '2'],
        ];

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

        $tz   = 'Asia/Bangkok';
        $plan = Carbon::parse($request->plan_date, $tz)->startOfDay();
        $pm   = Carbon::parse($request->pm_date,   $tz)->startOfDay();

        $lateDaysSigned = $plan->diffInDays($pm, false);

        $lateDays = max(0, $lateDaysSigned);

        // dd($request->allFiles());
        // dd($lateDays);
        $data = [
            // "asset_no" => $request->asset_no,
            // "asset_name" => $request->asset_name,
            // "plan_date" => $request->plan_date,
            "pm_date" => $request->pm_date,
            "late_date" => $lateDays,
            // "checkid" => $request->checkid,
            // "check_name" => $request->check_name,
            // "item_no" => $request->item_no,
            // "criteria_name" => $request->criteria_name,
            // "officer_id" => $request->officer_id,
            // "officer_name" => $request->officer_name,
            "pic_1" => $savedImages['pic_1'] ?? null,
            "pic_2" => $savedImages['pic_2'] ?? null,
            "pic_3" => $savedImages['pic_3'] ?? null,
            "pic_4" => $savedImages['pic_4'] ?? null,
            "plan_status" => $request->plan_status,
            "result_check" => $request->result_check,
            "remark" => $request->remark,
        ];

        // dd($data);
        DB::connection('PB_MAINTENANCE')->table('pm_plan_test')
            ->where('asset_no', $request->asset_no)
            ->where('checkid', $request->checkid)
            ->where('item_no', $request->item_no)
            ->where('officer_id', $request->officer_id)
            ->where('plan_date', $request->plan_date)
            ->update($data);

        return redirect()->back();
        // dd($data);
    }

    public function update_pm_recheck(Request $request) {

    }

    public function getDetail(Request $request)
    {

        $asset_no = $request->query('asset_no');
        $planDate = $request->query('plan_date');
        $checkid = $request->query('check_id');
        $item_no = $request->query('item_no');
        $result = DB::table('pm_plan_test')
            ->where('asset_no', $asset_no)
            ->where('plan_date', $planDate)
            ->where('checkid', $checkid)
            ->where('item_no', $item_no)
            ->first();

        $filename1 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->pic_1));
        $filename2 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->pic_2));
        $filename3 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->pic_3));
        $filename4 = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $result->pic_4));

        $picUrls = [
            'pic_1' => $filename1 ? route('pm.show', ['path' => $filename1]) : null,
            'pic_2' => $filename2 ? route('pm.show', ['path' => $filename2]) : null,
            'pic_3' => $filename3 ? route('pm.show', ['path' => $filename3]) : null,
            'pic_4' => $filename4 ? route('pm.show', ['path' => $filename4]) : null,
        ];

        $statusMap = [
            'Y' => "เสร็จแล้ว",
            'W' => "รอตรวจสอบ",
            'L' => "เลื่อน",
            'C' => "ยกเลิก",
        ];



        return response()->json([
            // 'result' => $result,
            'picUrls' => $picUrls,
            'statusMap' => $statusMap,
            'data' => $result,
        ]);
    }

    public function result_pm()
    {
        $result = DB::table('pm_plan_test')
            ->where('officer_id', '68060170')
            ->where('plan_status', '!=', 'N')
            ->limit(100)
            ->get();

        $planStatusMap = [
            'N' => 'รอการตรวจสอบ',
            'Y' => 'ตรวจแล้ว',
            'P' => 'เลื่อน',
            'C' => 'ยกเลิก',
        ];

        $result->transform(function ($row) use ($planStatusMap) {
            $code = strtoupper(trim((string)($row->plan_status ?? '')));
            $row->plan_status_text = $planStatusMap[$code] ?? 'ไม่ระบุ';
            return $row;
        });

        return view('pre_main_view.resultPM_dashboard', compact('result'));
    }

    public function result_pm_detail(Request $request)
    {
        // dd($request)
        $result = DB::table('pm_plan_test')
            ->where('officer_id', '68060170')
            ->limit(100)
            ->get();
    }

    public function listmc()
    {

        $listmc = DB::table('asset')
            ->limit(100)
            ->get();

        return view('pre_main_view.list_machine', compact('listmc'));
    }

    public function listcheck()
    {

        $listcheckid = DB::table('pm_checklist')
            ->limit(100)
            ->get();

        return view('pre_main_view.checklist_management', compact('listcheckid'));
    }

    public function listcheck_detail(Request $r)
    {
        $checkid = $r->checkid;
        $itemNo = $r->item_no;

        $listcheckid = DB::table('pm_checklist')
            ->where('checkid', $checkid)
            ->where('item_no', $itemNo)
            // ->limit(100)
            ->first();

        return response()->json($listcheckid);
    }

    public function update_listcheck(Request $r)
    {

        // dd($r->cookie());
        $empid = $r->cookie('login_empid');
        $empName = $r->cookie('login_empname');
        $today = Carbon::now()->toDateString();

        $data = [
            "checkid" => $r->checkid,
            "check_name" => $r->check_name,
            "item_no" => $r->item_no,
            "criteria_name" => $r->criteria_name,
            "frequency" => $r->frequency,
            "modify_by_id" => $empid,
            "modify_by_name" => $empName,
            "modify_date" => $today,
        ];

        DB::table('pm_checklist')
            ->where('checkid', $r->checkid)
            ->where('item_no', $r->item_no)
            ->update($data);

        return redirect()->back()->with('success', 'แก้ไขเรียบร้อย');
    }

    public function work_date()
    {
        $workDate = DB::table('work_calendar')
            ->limit(100)
            ->get();
        // dd($workDate);

        return view('pre_main_view.workDate_management', compact('workDate'));
    }

    public function date_status(Request $r)
    {
        // dd($r);
        $date = $r->query('thai_date');
        $workDate = DB::table('work_calendar')
            ->where('thai_date', $date)
            ->first();
        // dd($workDate);

        return response()->json($workDate);
    }

    public function date_status_update(Request $r)
    {
        $status = $r->holiday_week;
        $date = $r->thai_date;
        $data = [
            'holiday_week' => $status,
        ];
        DB::table('work_calendar')
            ->where('thai_date', $date)
            ->update($data);

        return redirect()->back();
    }

    public function get_detail_mc(Request $r)
    {
        $asNo = $r->asset_no;

        $data = DB::table('asset')
            ->where('asset_no', $asNo)
            ->first();

        return response()->json($data);
    }


    public function update_planDate_year() {}

    public function link_view()
    {
        return view('pre_main_view.test');
    }
}
