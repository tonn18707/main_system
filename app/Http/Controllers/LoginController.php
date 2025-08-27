<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\FullfilmentUserModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // public function index(){
    //     return view('login_nova');
    // }
    // public function register(Request $request)
    // {

    //     $validated = $request->validate([
    //         'username' => 'required|string|max:255|unique:users',
    //         'email' => 'required|string|email|max:255|unique:users',
    //         'password' => 'required|string|min:6',
    //         'first_name' => 'required|string|max:255',
    //         'last_name' => 'required|string|max:255',
    //     ]);
    //     try {
    //         $user = User::create([
    //             'username' => $validated['username'],
    //             'email' => $validated['email'],
    //             'password' => Hash::make($validated['password']),
    //             'first_name' => $validated['first_name'],
    //             'last_name' => $validated['last_name'],
    //         ]);

    //         Auth::login($user);

    //         session()->flash('success', 'เข้าสู่ระบบสำเร็จ');
    //         return redirect()->route('index');
    //     } catch (\Exception $e) {
    //         session()->flash('error', 'เกิดข้อผิดพลาดในการลงทะเบียน กรุณาลองใหม่อีกครั้ง');
    //         return redirect()->back();
    //     }
    // }

    // public function login(Request $request) {
    //     try {
    //         // ตรวจสอบความถูกต้องของข้อมูล
    //         $credentials = $request->validate([
    //             'username' => 'required|string',
    //             'password' => 'required|string',
    //         ]);

    //         // ตรวจสอบการล็อกอิน พร้อมตัวเลือก 'remember me'
    //         if (Auth::attempt($credentials, $request->filled('remember'))) {
    //             // ป้องกัน Session Fixation
    //             $request->session()->regenerate();

    //             // ล้างการนับจำนวนครั้งที่ล็อกอินผิดพลาด (ถ้ามี)
    //             if ($request->session()->has('login_attempts')) {
    //                 $request->session()->forget('login_attempts');
    //             }

    //             // ส่งกลับไปยังหน้าที่ต้องการ หรือหน้าหลัก
    //             session()->flash('success', 'เข้าสู่ระบบสำเร็จ');
    //             return redirect()->intended(route('index'));
    //         }

    //         // เพิ่มการนับจำนวนครั้งที่ล็อกอินผิดพลาด
    //         $attempts = $request->session()->get('login_attempts', 0) + 1;
    //         $request->session()->put('login_attempts', $attempts);

    //         // ถ้าล็อกอินผิดพลาดเกิน 5 ครั้ง
    //         if ($attempts >= 5) {
    //             session()->flash('error', 'คุณได้พยายามเข้าสู่ระบบหลายครั้งเกินไป กรุณารอสักครู่แล้วลองใหม่อีกครั้ง');
    //             return redirect()->back();
    //         }

    //         session()->flash('error', 'เกิดข้อผิดพลาดในการเข้าสู่ระบบ กรุณาลองใหม่อีกครั้ง');
    //         return redirect()->back();

    //     } catch (\Exception $e) {
    //         session()->flash('error', 'เกิดข้อผิดพลาดในการเข้าสู่ระบบ กรุณาลองใหม่อีกครั้ง');
    //         return redirect()->back();
    //     }
    // }
    public function login_check(Request $request)
    {

        $user = FullfilmentUserModel::where('USERNAME', $request->USERNAME)->first();
        if ($user && trim($request->PASSWORD) === trim($user->PASSWORD)) {
            session(['user' => $user]);
            session()->regenerate();
            Auth::login($user);

            return redirect()->route('D.dashboard');
        } else {
            return redirect()->route('login')  // หรือหน้าอื่นที่คุณต้องการ redirect
                ->withErrors(['login' => 'Invalid username or password'])
                ->withInput();  // เพิ่ม withInput เพื่อเก็บค่าข้อมูลในฟอร์ม
        }
    }
}

// Illuminate\Support\Collection Object
// (
//     [items:protected] => Array
//         (
//             [0] => stdClass Object
//                 (
//                     [RECID] => 1
//                     [EMPLOYEECODE] => 001
//                     [USERNAME] => ADMIN
//                     [EMPNAME] => ADMIN
//                     [PASSWORD] => 1234
//                     [STATUS] => 1
//                     [PERMISSIONS] => 1
//                     [CREATEBY] => admin
//                     [CREATEDATE] => 2025-01-21 11:50:23.707
//                     [MODIFYBY] => admin
//                     [MODIFYDATE] => 2025-01-21 11:50:23.707
//                 )
