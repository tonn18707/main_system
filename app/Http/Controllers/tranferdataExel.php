<?php

namespace App\Http\Controllers;


use Illuminate\Routing\Controller as BaseController;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
// use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class tranferdataExel extends BaseController
{

    public function importChecklist()
    {
        $inputFile = public_path('FM-MT-003 บันทึกการบำรุงรักษาเครื่องจักร.xlsx');
        $outputFile = public_path('example_data.xlsx');

        $source = IOFactory::load($inputFile);
        $target = IOFactory::load($outputFile);
        $targetSheet = $target->getSheetByName('CheckList');

        $sheetNames = $source->getSheetNames();
        $groupedSheets = [];

        foreach ($sheetNames as $index => $name) {
            $prefix = trim(preg_replace('/\s*\d+$/', '', $name));
            $groupedSheets[$prefix][] = $index;
        }

        dd($groupedSheets);

        $checklistData = [];
        $globalCriteria = []; // ✅ เก็บ criteria_name ทั้งหมดเพื่อป้องกันซ้ำ
        $checkIndex = 1;

        foreach ($groupedSheets as $prefix => $sheetIndexes) {
            foreach ($sheetIndexes as $sheetIndex) {
                $sheet = $source->getSheet($sheetIndex);
                $sheetName = $sheet->getTitle();
                $assetName = trim(preg_replace('/\s+\d{1,2}$/', '', $sheetName));

                // ✅ ตรวจ merged cells ของคอลัมน์ C
                $mergedCells = $sheet->getMergeCells();
                $mergedCRanges = [];

                foreach ($mergedCells as $range) {
                    if (str_starts_with($range, 'C')) {
                        [$start, $end] = explode(':', $range);
                        preg_match('/C(\d+)/', $start, $startRow);
                        preg_match('/C(\d+)/', $end, $endRow);

                        if (isset($startRow[1]) && isset($endRow[1])) {
                            $rawFrequency = trim($sheet->getCell("C{$startRow[1]}")->getValue());
                            $frequency = 30;

                            if (preg_match('/(\d+)\s*สัปดาห์/', $rawFrequency, $match)) {
                                $frequency = (int)$match[1] * 7;
                            } elseif (preg_match('/(\d+)\s*เดือน/', $rawFrequency, $match)) {
                                $frequency = (int)$match[1] * 30;
                            } elseif (preg_match('/(\d+)\s*ปี/', $rawFrequency, $match)) {
                                $frequency = (int)$match[1] * 365;
                            }

                            $mergedCRanges[] = [
                                'start' => (int)$startRow[1],
                                'end' => (int)$endRow[1],
                                'frequency' => $rawFrequency,
                                'frequency_days' => $frequency,
                            ];
                        }
                    }
                }

                $row = 7;
                $checkid = '';
                $checkName = '';
                $item_no = 1;
                $lastCriteriaIndex = null;

                while ($row <= 25) {
                    $a = trim($sheet->getCell("A{$row}")->getValue());
                    $b = trim($sheet->getCell("B{$row}")->getValue());

                    // ดึง frequency ของ row นี้
                    foreach ($mergedCRanges as $range) {
                        if ($row >= $range['start'] && $row <= $range['end']) {
                            $frequency = $range['frequency_days'];
                            break;
                        }
                    }

                    if ($a !== '') {
                        $checkid = 'CHECK' . str_pad($checkIndex++, 3, '0', STR_PAD_LEFT);
                        $checkName = $a;
                        $item_no = 1;

                        if ($b !== '') {
                            $normalized = strtolower(trim($b));
                            if (!in_array($normalized, $globalCriteria)) {
                                $checklistData[] = [
                                    'checkid' => $checkid,
                                    'check_name' => $checkName,
                                    'item_no' => $item_no++,
                                    'criteria_name' => $b,
                                    'frequency' => $frequency
                                ];
                                $globalCriteria[] = $normalized;
                                $lastCriteriaIndex = count($checklistData) - 1;
                            }
                        }
                    } elseif ($a === '' && $b !== '') {
                        if (preg_match('/^[-–]/u', $b)) {
                            $criteria = ltrim($b, '-– ');
                            $normalized = strtolower(trim($criteria));
                            if (!in_array($normalized, $globalCriteria)) {
                                $checklistData[] = [
                                    'checkid' => $checkid,
                                    'check_name' => $checkName,
                                    'item_no' => $item_no++,
                                    'criteria_name' => $criteria,
                                    'frequency' => $frequency
                                ];
                                $globalCriteria[] = $normalized;
                                $lastCriteriaIndex = count($checklistData) - 1;
                            }
                        } else {
                            $isInMergedC = false;
                            foreach ($mergedCRanges as $range) {
                                if ($row >= $range['start'] && $row <= $range['end']) {
                                    $isInMergedC = true;
                                    break;
                                }
                            }

                            if ($isInMergedC && $lastCriteriaIndex !== null) {
                                $checklistData[$lastCriteriaIndex]['criteria_name'] .= ' ' . $b;
                            } else {
                                $normalized = strtolower(trim($b));
                                if (!in_array($normalized, $globalCriteria)) {
                                    $checklistData[] = [
                                        'checkid' => $checkid,
                                        'check_name' => $checkName,
                                        'item_no' => $item_no++,
                                        'criteria_name' => $b,
                                        'frequency' => $frequency
                                    ];
                                    $globalCriteria[] = $normalized;
                                    $lastCriteriaIndex = count($checklistData) - 1;
                                }
                            }
                        }
                    }

                    $row++;
                }
            }
        }

        // 🔄 ล้างข้อมูลใน CheckList sheet
        $targetSheet->removeRow(3, $targetSheet->getHighestRow());
        $startRow = 3;

        // 🔽 วนลูปเขียนข้อมูลใหม่
        foreach ($checklistData as $row) {
            $targetSheet->setCellValue("A{$startRow}", $row['checkid']);
            $targetSheet->setCellValue("B{$startRow}", $row['check_name']);
            $targetSheet->setCellValue("C{$startRow}", $row['item_no']);
            $targetSheet->setCellValue("D{$startRow}", $row['criteria_name']);
            $targetSheet->setCellValue("E{$startRow}", $row['frequency']);
            $startRow++;
        }

        $writer = new Xlsx($target);
        $writer->save($outputFile);

        return response()->json(['status' => 'success', 'message' => 'นำเข้าข้อมูลสำเร็จ']);
    }

    public function generate2025()
    {
        $start = Carbon::create(2025, 1, 1, 0, 0, 0, 'Asia/Bangkok');
        $end   = Carbon::create(2025, 12, 31, 0, 0, 0, 'Asia/Bangkok');

        // ดึงวันหยุดจากตาราง tb_holiday (ค.ศ.) ของปี 2025
        $holidays = DB::table('public_holidays')
            ->whereYear('holiday_date', 2025)
            ->pluck('holiday_date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        $thaiWeekdays = ['วันอาทิตย์', 'วันจันทร์', 'วันอังคาร', 'วันพุธ', 'วันพฤหัสบดี', 'วันศุกร์', 'วันเสาร์'];

        $batch = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            // ข้ามวันหยุดจาก tb_holiday
            if (in_array($d->toDateString(), $holidays, true)) {
                continue;
            }

            $weekday      = $d->dayOfWeek;                         // 0..6 (อา..ส)
            $holidayWeek  = ($weekday === 0 || $weekday === 6) ? 'Y' : 'N';
            $thaiDate     = $d->format('d-m-') . ($d->year + 543); // dd-mm-พ.ศ.

            $batch[] = [
                // id (index_rec) เป็น auto ไม่ต้องใส่
                'work_date'    => $d->toDateString(),              // DATE (ค.ศ.)
                'thai_date'    => $thaiDate,                       // string
                'date_name'    => $thaiWeekdays[$weekday],
                'holiday_week' => $holidayWeek,
                'created_at'   => now(),
                'updated_at'   => now(),
            ];
        }

        // ใช้ upsert ตาม unique(work_date) ใน migration ของคุณ
        DB::table('work_calendar')->upsert(
            $batch,
            ['work_date'],
            ['thai_date', 'date_name', 'holiday_week', 'updated_at']
        );

        return response("Generated " . count($batch) . " records for 2025.", 200);
    }




    public function seed2568()
    {
        $tz   = 'Asia/Bangkok';
        $year = 2025; // พ.ศ. 2568

        // วันหยุดนักขัตฤกษ์ ปี 2568 (ตามประกาศ)
        $holidays = [
            '2025-01-01' => 'วันขึ้นปีใหม่',
            '2025-02-12' => 'วันมาฆบูชา',
            '2025-04-07' => 'วันหยุดชดเชยวันจักรี (6 เม.ย. 2568)',
            '2025-04-14' => 'วันสงกรานต์',
            '2025-04-15' => 'วันสงกรานต์',
            '2025-05-01' => 'วันแรงงานแห่งชาติ',
            '2025-05-05' => 'วันพืชมงคล',
            '2025-05-12' => 'วันหยุดชดเชยวันวิสาขบูชา (11 พ.ค. 2568)',
            '2025-06-03' => 'วันเฉลิมพระชนมพรรษา สมเด็จพระนางเจ้าสุทิดาฯ',
            '2025-07-10' => 'วันอาสาฬหบูชา',
            '2025-07-28' => 'วันเฉลิมพระชนมพรรษา รัชกาลที่ 10',
            '2025-08-12' => 'วันเฉลิมพระชนมพรรษา สมเด็จพระนางเจ้าสิริกิติ์ฯ และวันแม่แห่งชาติ',
            '2025-10-13' => 'วันคล้ายวันสวรรคต รัชกาลที่ 9',
            '2025-10-23' => 'วันปิยมหาราช',
            '2025-12-05' => 'วันชาติ / วันพ่อแห่งชาติ / วันคล้ายวันพระบรมราชสมภพ รัชกาลที่ 9',
            '2025-12-10' => 'วันรัฐธรรมนูญ',
            '2025-12-31' => 'วันสิ้นปี',
        ];

        // ชื่อวันไทย (Carbon: 0=อาทิตย์..6=เสาร์)
        $thaiDays = ['วันอาทิตย์', 'วันจันทร์', 'วันอังคาร', 'วันพุธ', 'วันพฤหัสบดี', 'วันศุกร์', 'วันเสาร์'];

        // ล้างปี 2025 เดิม
        DB::table('work_calendar')->whereYear('work_date', $year)->delete();

        $now   = Carbon::now($tz)->format('Y-m-d H:i:s');
        $start = Carbon::create($year, 1, 1, 0, 0, 0, $tz)->startOfDay();
        $end   = Carbon::create($year, 12, 31, 0, 0, 0, $tz)->endOfDay();

        $rows = [];
        $countN = $countW = $countY = 0;

        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $iso = $d->toDateString(); // YYYY-MM-DD
            $isHoliday  = array_key_exists($iso, $holidays);
            $isWeekend  = $d->isWeekend();

            // เลือกสถานะตามลำดับความสำคัญ: วันหยุดนักขัตฯ > เสาร์อาทิตย์ > วันทำงาน
            if ($isHoliday) {
                $flag = 'Y';
                $name = $holidays[$iso];
                $countY++;
            } elseif ($isWeekend) {
                $flag = 'Y';
                $name = null;
                $countW++;
            } else {
                $flag = 'N';
                $name = null;
                $countN++;
            }

            $rows[] = [
                'work_date'           => $d->format('Y-m-d 00:00:00'),
                'thai_date'           => sprintf('%02d-%02d-%d', $d->day, $d->month, $d->year + 543),
                'date_name'           => $thaiDays[$d->dayOfWeek],
                'public_holiday_name' => $name,
                'holiday_week'        => $flag,     // 'N' 'W' 'Y'
                'created_by'          => 'Boss',
                'created_date'        => $now,
                'modify_by'           => null,
                'modify_date'         => null,
            ];
        }

        // คำนวณ batch size ตามข้อจำกัด 2100 parameters ของ SQL Server
        $colsPerRow = count(array_keys($rows[0] ?? []));         // น่าจะ = 9
        $maxRowsPerBatch = max(1, intdiv(2100 - 10, $colsPerRow)); // เผื่อ buffer 10

        foreach (array_chunk($rows, $maxRowsPerBatch) as $chunk) {
            DB::table('work_calendar')->insert($chunk);
        }

        // ยืนยันว่า 1 ม.ค. ถูกบันทึก (ควรเป็น Y)
        $jan1 = DB::table('work_calendar')->whereDate('work_date', '2025-01-01')->first();

        return response()->json([
            'status'          => 'ok',
            'year_be'         => $year + 543,
            'inserted_total'  => count($rows),
            'count_N_workday' => $countN,
            'count_W_weekend' => $countW,
            'count_Y_holiday' => $countY,
            'jan01'           => $jan1,
            'batch_size'      => $maxRowsPerBatch,
        ]);
    }



    public function test_checklist_new(Request $request)
    {
        $inputFile = public_path('example_data.xlsx'); // เปลี่ยนเป็น path ของคุณ
        $spreadsheet = IOFactory::load($inputFile);

        // เลือกชีทที่ต้องการ เช่น CheckList
        $sheet = $spreadsheet->getSheetByName('CheckList');
        if (!$sheet) {
            return 'ไม่พบชีท CheckList';
        }

        $highestRow = $sheet->getHighestRow();

        $rows = [];
        for ($r = 2; $r <= $highestRow; $r++) {
            $checkid       = trim((string)$sheet->getCell("A{$r}")->getValue());
            $check_name    = trim((string)$sheet->getCell("B{$r}")->getValue());
            $item_no       = $sheet->getCell("C{$r}")->getValue();
            $criteria_name = trim((string)$sheet->getCell("D{$r}")->getValue());
            $frequency     = $sheet->getCell("E{$r}")->getValue();

            // ข้ามแถวว่าง
            if ($checkid === '' && $check_name === '' && $criteria_name === '') {
                continue;
            }

            $rows[] = [
                'checkid'       => $checkid,
                'check_name'    => $check_name,
                'item_no'       => is_numeric($item_no) ? (int)$item_no : null,
                'criteria_name' => $criteria_name,
                'frequency'     => is_numeric($frequency) ? (int)$frequency : null,
                'create_by'     => 'boss',
                'create_date'   => now(),
                'modify_date'   => now(),
            ];
        }

        // โยนลง DB ตรงๆ
        DB::table('pm_checklist_test')->insert($rows);

        return "นำเข้าข้อมูลสำเร็จ " . count($rows) . " แถว";
    }


    public function exportChecklistRows()
    {
        $sourceFile = public_path('FM-MT-003 บันทึกการบำรุงรักษาเครื่องจักร.xlsx'); // ต้นทางหลายชีท
        $targetFile = public_path('example_data.xlsx');                                   // ปลายทางมีชีท CheckList อยู่แล้ว

        $src    = IOFactory::load($sourceFile);
        $target = IOFactory::load($targetFile);
        $targetSheet = $target->getSheetByName('CheckList');
        if (!$targetSheet) {
            return response()->json(['error' => 'ไม่พบชีท CheckList ในไฟล์ปลายทาง'], 400);
        }

        // ===== helpers =====
        $oneLine = fn(string $t) => trim(preg_replace('/\s*\R+\s*/u', ' ', (string)$t));               // รวม \n เป็นช่องว่าง
        $startsBullet = fn(string $t) => preg_match('/^\s*[-–—•]\s*/u', (string)$t) === 1;              // ขึ้นต้นด้วยหัวข้อไหม
        $norm = function (string $t): string {                                                          // ทำหัวข้อให้เป็นรูปแบบเดียว
            $t = preg_replace('/^\s*[-–—•]\s*/u', '– ', $t);
            $t = preg_replace('/\s{2,}/u', ' ', $t);
            return trim($t);
        };
        $parseFreq = function (string $text): int {
            $text = trim($text);
            if ($text === '') return 0;
            preg_match('/(\d+)/u', $text, $m);
            $num = isset($m[1]) ? (int)$m[1] : 1;
            if (mb_strpos($text, 'สัปดาห์') !== false) return $num * 7;
            if (mb_strpos($text, 'เดือน')   !== false) return $num * 30;
            if (mb_strpos($text, 'ปี')      !== false) return $num * 365;
            return 0;
        };
        // ตรวจจับหัวตาราง + หาแถวเริ่มข้อมูล
        $clean = fn($s) => preg_replace('/\s+/u', '', mb_strtolower(trim((string)$s), 'UTF-8'));
        $isHeaderRow = function ($a, $b, $c) use ($clean) {
            $A = $clean($a);
            $B = $clean($b);
            $C = $clean($c);
            $isA = ($A === 'รายการ');
            $isB = ($B === 'เกณฑ์การประเมิน' || mb_strpos($B, 'เกณฑ์') === 0);
            $isC = ($C === 'ความถี่');
            return ($isA && $isB) || ($isA && $isC) || ($isB && $isC);
        };
        $findDataStart = function ($sheet, $maxRow) use ($isHeaderRow) {
            $limit = min($maxRow, 20);
            for ($r = 1; $r <= $limit; $r++) {
                $a = $sheet->getCell("A{$r}")->getCalculatedValue();
                $b = $sheet->getCell("B{$r}")->getCalculatedValue();
                $c = $sheet->getCell("C{$r}")->getCalculatedValue();
                if ($isHeaderRow($a, $b, $c)) return $r + 1;
            }
            return 7; // fallback
        };

        // ===== รวม "รายการ" ข้ามทุกชีท พร้อมรวมเกณฑ์หลายบรรทัดให้เป็นหัวข้อเดียว =====
        // $items['<item>'] = ['order'=>n, 'criteria'=>[ ['text'=>..., 'freq'=>...], ... ]]
        $items = [];
        $order = 0;

        foreach ($src->getSheetNames() as $idx => $name) {
            if ($name === 'CheckList') continue;
            $sheet  = $src->getSheet($idx);
            $maxRow = $sheet->getHighestRow();
            $start  = $findDataStart($sheet, $maxRow);

            $currentItem = null;
            $openIndex   = null; // index ของเกณฑ์ล่าสุดที่กำลัง "ต่อบรรทัด"

            for ($r = $start; $r <= $maxRow; $r++) {
                $aRaw = $sheet->getCell("A{$r}")->getCalculatedValue();
                $bRaw = $sheet->getCell("B{$r}")->getCalculatedValue();
                $cRaw = $sheet->getCell("C{$r}")->getCalculatedValue();

                $a = trim((string)$aRaw);
                $b = trim((string)$bRaw);
                $c = trim((string)$cRaw);
                $freq = $parseFreq($c);

                // กันหัวตารางที่แทรกกลางชีท
                if ($isHeaderRow($a, $b, $c)) {
                    $currentItem = null;
                    $openIndex = null;
                    continue;
                }
                if ($a === '' && $b === '') continue;

                if ($a !== '') {
                    $currentItem = $norm($oneLine($a));
                    if (!isset($items[$currentItem])) {
                        $items[$currentItem] = ['order' => ++$order, 'criteria' => []];
                    }
                    $openIndex = null;

                    if ($b !== '') {
                        // เริ่มเกณฑ์ใหม่ (แถวเดียวกับรายการ)
                        $critText = $norm($oneLine($b));
                        // หาเกณฑ์ที่มีข้อความเท่ากันอยู่แล้ว
                        $existing = null;
                        foreach ($items[$currentItem]['criteria'] as $i => $cRow) {
                            if (mb_strtolower($cRow['text'], 'UTF-8') === mb_strtolower($critText, 'UTF-8')) {
                                $existing = $i;
                                break;
                            }
                        }
                        if ($existing === null) {
                            $items[$currentItem]['criteria'][] = ['text' => $critText, 'freq' => $freq];
                            $openIndex = array_key_last($items[$currentItem]['criteria']);
                        } else {
                            // รวมความถี่ (เลือกค่าที่น้อยกว่า)
                            if ($freq > 0) {
                                $prev = $items[$currentItem]['criteria'][$existing]['freq'];
                                $items[$currentItem]['criteria'][$existing]['freq'] = $prev > 0 ? min($prev, $freq) : $freq;
                            }
                            $openIndex = $existing;
                        }
                    }
                    continue;
                }

                // A ว่าง แต่ B มี
                if ($currentItem !== null && $b !== '') {
                    if ($startsBullet($b)) {
                        // เริ่มหัวข้อใหม่
                        $critText = $norm($oneLine($b));
                        $existing = null;
                        foreach ($items[$currentItem]['criteria'] as $i => $cRow) {
                            if (mb_strtolower($cRow['text'], 'UTF-8') === mb_strtolower($critText, 'UTF-8')) {
                                $existing = $i;
                                break;
                            }
                        }
                        if ($existing === null) {
                            $items[$currentItem]['criteria'][] = ['text' => $critText, 'freq' => $freq];
                            $openIndex = array_key_last($items[$currentItem]['criteria']);
                        } else {
                            if ($freq > 0) {
                                $prev = $items[$currentItem]['criteria'][$existing]['freq'];
                                $items[$currentItem]['criteria'][$existing]['freq'] = $prev > 0 ? min($prev, $freq) : $freq;
                            }
                            $openIndex = $existing;
                        }
                    } else {
                        // ต่อบรรทัดของหัวข้อเดิม
                        if ($openIndex !== null) {
                            $append = $oneLine($b);
                            $items[$currentItem]['criteria'][$openIndex]['text'] =
                                $oneLine($items[$currentItem]['criteria'][$openIndex]['text'] . ' ' . $append);
                            // รวมความถี่ (ถ้ามี) เลือกค่าน้อยกว่า
                            if ($freq > 0) {
                                $prev = $items[$currentItem]['criteria'][$openIndex]['freq'];
                                $items[$currentItem]['criteria'][$openIndex]['freq'] = $prev > 0 ? min($prev, $freq) : $freq;
                            }
                        } // ถ้าไม่มี openIndex ก็ข้าม (บรรทัดหลง)
                    }
                }
            }
        }

        // ===== เขียนผลลัพธ์: 1 CHECK ต่อ 1 รายการ, item_no ไล่ตามจำนวนเกณฑ์ (หลังรวมบรรทัดแล้ว) =====
        uasort($items, fn($a, $b) => $a['order'] <=> $b['order']);

        $rowNo = 2;
        $checkCounter = 0;
        foreach ($items as $itemName => $data) {
            if (empty($data['criteria'])) continue;
            $checkCounter++;
            $checkId = 'CHECK' . str_pad($checkCounter, 3, '0', STR_PAD_LEFT);

            // กันซ้ำขั้นสุดท้ายกรณีข้อความเหมือนกันหลังรวมบรรทัด
            $unique = [];
            foreach ($data['criteria'] as $cRow) {
                $k = mb_strtolower($oneLine($cRow['text']), 'UTF-8');
                if (!isset($unique[$k])) {
                    $unique[$k] = $cRow;
                } else {
                    // รวมความถี่เลือกน้อยกว่า
                    $p = $unique[$k]['freq'];
                    $unique[$k]['freq'] = ($p > 0 && $cRow['freq'] > 0) ? min($p, $cRow['freq']) : max($p, $cRow['freq']);
                }
            }
            $criteriaList = array_values($unique);

            $itemNo = 0;
            foreach ($criteriaList as $crit) {
                $itemNo++;
                $targetSheet->setCellValue("A{$rowNo}", $checkId);
                $targetSheet->setCellValue("B{$rowNo}", $itemName);
                $targetSheet->setCellValue("C{$rowNo}", $itemNo);
                $targetSheet->setCellValue("D{$rowNo}", $crit['text']); // << หลังรวมหลายบรรทัดแล้ว
                $targetSheet->setCellValue("E{$rowNo}", $crit['freq']);
                $rowNo++;
            }
        }

        // บันทึกไฟล์ปลายทาง
        $writer = IOFactory::createWriter($target, 'Xlsx');
        $writer->save($targetFile);

        return response()->json([
            'written_rows' => $rowNo - 2,
            'file'         => basename($targetFile),
        ]);
    }

    public function importFilteredChecklistToDb()
    {
        $file  = public_path('example_data.xlsx');   // <- ไฟล์ที่กรองแล้ว
        $sheetName = 'CheckList';                    // <- ชีทปลายทาง

        $excel = IOFactory::load($file);
        $sheet = $excel->getSheetByName($sheetName) ?? $excel->getActiveSheet();
        $maxRow = $sheet->getHighestRow();
        $now = Carbon::now();

        // ถ้าต้องการล้างตารางก่อน import ให้ uncomment บรรทัดนี้
        // DB::table('pm_checklist')->truncate();

        // ถ้า rec_id ไม่ได้เป็น AUTO_INCREMENT ให้ใช้บรรทัดล่างนี้แทน (และเติมใน payload ตอน insert)
        // $nextId = (int) (DB::table('pm_checklist')->max('rec_id') ?? 0) + 1;

        $batch = [];
        for ($r = 2; $r <= $maxRow; $r++) { // เริ่มจากแถว 2 เพราะแถว 1 เป็นหัวตาราง
            $checkid       = trim((string) $sheet->getCell("A{$r}")->getCalculatedValue());
            $check_name    = trim((string) $sheet->getCell("B{$r}")->getCalculatedValue());
            $item_no       = (int) $sheet->getCell("C{$r}")->getCalculatedValue();
            $criteria_name = trim((string) $sheet->getCell("D{$r}")->getCalculatedValue());
            $frequency     = (int) $sheet->getCell("E{$r}")->getCalculatedValue();

            // ข้ามแถวว่างจริง ๆ
            if ($checkid === '' && $check_name === '' && $criteria_name === '' && $item_no === 0 && $frequency === 0) {
                continue;
            }

            $row = [
                // 'rec_id'       => $nextId++, // ใช้กรณีไม่ AUTO_INCREMENT
                'checkid'       => $checkid,
                'check_name'    => $check_name,
                'item_no'       => $item_no,
                'criteria_name' => $criteria_name,
                'frequency'     => $frequency,
                'create_by'     => 'Boss',
                'created_date'  => $now,
                'modify_by'     => '',
                'modify_date'   => null,
            ];

            $batch[] = $row;

            // แบ่ง batch กันหน่วยความจำ (ปรับได้)
            if (count($batch) >= 500) {
                DB::table('pm_checklist')->insert($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            DB::table('pm_checklist')->insert($batch);
        }

        return response()->json([
            'inserted_rows' => $maxRow - 1, // ประมาณการจากจำนวนแถว (ปรับตามจริงถ้ามีแถวว่าง)
            'table'         => 'pm_checklist',
        ]);
    }
}
