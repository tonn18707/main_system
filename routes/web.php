<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TempleController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogOutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BigdataController;
use App\Http\Controllers\telesaleController;
use App\Http\Controllers\TranferDbController;
use App\Http\Controllers\tranferdataExel;
use App\Http\Controllers\it_service_CTL\ITserviceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controller\CheckDataController;
use App\Http\Controllers\it_service_CTL\OrderSummaryController;
use Laravel\Sanctum\Sanctum;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use App\Http\Controllers\It_maintenance_CTL\MaintenanceController;
use App\Http\Controllers\It_maintenance_CTL\MaintenanceSummaryController;
use App\Http\Controllers\pre_main_CTL\Pre_MainController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// routes/web.php
// Route::middleware('web')->get('/csrf-token', function () {
//     return response()->json([
//         'token' => csrf_token()
//     ]);
// });



// Route::get('/', [TempleController::class, 'index'])->name('temple.index');


Route::get('/login', function () {
    return view('login_nova');
})->name('login');
// Route::post('/login_checks', [LoginController::class, 'login_check'])->name('login.login_check');

// pack dashboard
Route::get('/telesale', [telesaleController::class, 'telesale']);

//tranfer data
Route::get('/tranferdb_inx', [TranferDbController::class, 'index']);
Route::get('/tranferdb_sec', [TranferDbController::class, 'secondline']);
Route::get('/tranferdb_export', [TranferDbController::class, 'exportCsv']);
Route::get('/tranfer_manual', function () {
    return view('tranferdata');
})->name('tranferdata-manual');
Route::match(['get', 'post'], '/transfer_data_manual', [TranferDbController::class, 'transfer_data_manual']);
Route::match(['get', 'post'], '/auto-Tranfer-By-Current-Date', [TranferDbController::class, 'autoTranferByCurrentDate']);


// Route::match(['get', 'post'],'/get-table-first-load', [BigdataController::class, 'GetTableFirstLoad']);
// Route::get('/CheckData', [CheckDataController::class, 'index']);

// Route::post('/login_check', [LoginController::class, 'login_check'])->name('login_check');
// Route::post('/register', [LoginController::class, 'register'])->name('login.register');

// itsevice
Route::match(['get', 'post'], '/itservice/login', function () {
    return view('itService.login_it_service');
})->name('login_it_service');
Route::post('/login_check', [ITserviceController::class, 'login'])->name('login_check.index');
Route::post('/logout_it_service', [ITserviceController::class, 'logout'])->name('logout_it_service.logout');


// mainternance
Route::match(['get', 'post'], '/ITmaintenance/login', function () {
    return view('It_Maintenance.login_ITmaintenance');
})->name('login_ITmaintenance');

Route::post('/ITmaintenance/login_check', [MaintenanceController::class, 'login'])->name('ITmaintenance.login_check');

Route::get('/ITmaintenance/logout_ITmaintenance', [MaintenanceController::class, 'logout'])->name('logout_ITmaintenance.logout');


// preventive maintenance
Route::post('/pm/logout', [Pre_MainController::class, 'logout'])->name('pm.logout');

Route::match(['get', 'post'], '/pm/login', function () {
    return view('pre_main_view.loginPM');
})->name('loginPM.view');

Route::post('/pm/login-check', [Pre_MainController::class, 'login'])->name('pm.login_check');



Route::middleware(['ensure.auth'])->group(function () {
    // itsevice
    Route::get('/itservice', [ITserviceController::class, 'index'])->name('itservice.index');
    Route::get('/itservice/order-summary', [OrderSummaryController::class, 'index'])->name('order-summary.index');
    Route::get('/itservice/search', [ITserviceController::class, 'search'])->name('itservice.search');
    Route::match(['get', 'post'], '/main-menu', function () {
        return view('itService.itservice_main_menu');
    })->name('itservice_main_menu');
    Route::get('/itservice/insert_view', [ITserviceController::class, 'insert_view'])->name('insert_jobs.view');
    Route::post('/itservice/insert_jobs', [ITserviceController::class, 'insert_jobs'])->name('itservice.insert');
    Route::get('/itservice/save_worktime', [ITserviceController::class, 'save_worktime_view'])->name('save-worktime.view');
    Route::post('/itservice/save_worktime_insert', [ITserviceController::class, 'save_worktime'])->name('save-worktime.insert');
    Route::get('/itservice/delete_worktime', [ITserviceController::class, 'delete_worktime'])->name('delete-worktime');
    // แสดงหน้า edit
    Route::get('/itservice/edit', [ITserviceController::class, 'edit'])->name('itservice.edit');
    // รับการ submit การแก้ไข
    Route::post('/itservice/update', [ITserviceController::class, 'update'])->name('itservice.update');
    //อัพรูป
    Route::post('/upload-images', [ITserviceController::class, 'uploadImages'])->name('upload.route');
    Route::get('/show-image/{path}', [ITserviceController::class, 'show'])->name('image.show');
    Route::get('/summary-image/{path}', [OrderSummaryController::class, 'show'])->name('image.summary');
    //graph-report
    Route::get('/itservice/graph-report', [ITserviceController::class, 'report_graph'])->name('report_graph.view');
    Route::post('/itservice/graph-report-search', [ITserviceController::class, 'search_report_graph'])->name('report_graph.search');
    Route::post('/itservice/delete_jobs', [ITserviceController::class, 'delete_jobs'])->name('itservice.delete_jobs');
    Route::get('/itservice/delete_user/{id}', [ITserviceController::class, 'delete_user'])->name('itservice.delete_user');
    Route::post('/filter-request', [ITserviceController::class, 'search']);
    Route::post('/filter-request-order-sum', [OrderSummaryController::class, 'search']);
    // Route::get('/check-dbs', [ITserviceController::class, 'testAllConnections']);
    Route::get('/all-it-requests', [ITserviceController::class, 'allRequests']);
    Route::get('/all-it-requests-order-sum', [OrderSummaryController::class, 'allRequests']);
    Route::get('/back-to-dashboard', function () {
        return redirect('/itservice');
    })->name('back.dashboard');
    Route::get('/itservice/print-sum', [OrderSummaryController::class, 'print_sum'])->name('itservice.print_sum');

    Route::get('/itservice/print', [OrderSummaryController::class, 'print'])->name('itservice.print');


    // mainternance

    Route::match(['get', 'post'], '/ITmaintenance/print', function () {
        return view('It_Maintenance.print_maintenance');
    })->name('print');

    Route::get('/ITmaintenance', [MaintenanceController::class, 'index'])->name('ITmaintenance.dash');

    Route::get('/ITmaintenance/views-detail', [MaintenanceController::class, 'detail'])->name('views-detail.ITm');

    Route::get('/ITmaintenance/show-image/{path}', [MaintenanceController::class, 'show'])->name('ITmaintenance.image.show');

    Route::get('/ITmaintenance/all-maintenance-requests', [MaintenanceController::class, 'allRequests']);

    Route::post('/ITmaintenance/filter-maintenance', [MaintenanceController::class, 'search']);

    Route::get('/ITmaintenance/insert_view', [MaintenanceController::class, 'insert_view'])->name('ITmaintenance.insert_jobs.view');

    Route::post('/ITmaintenance/insert_jobs', [MaintenanceController::class, 'insert_jobs'])->name('ITmaintenance.insert');

    Route::post('/ITmaintenance/upload-images', [MaintenanceController::class, 'uploadImages'])->name('ITmaintenance.upload.route');

    Route::get('/ITmaintenance/edit', [MaintenanceController::class, 'edit'])->name('ITmaintenance.edit');

    Route::post('/ITmaintenance/update', [MaintenanceController::class, 'update'])->name('ITmaintenance.update');

    Route::post('/ITmaintenance/delete_jobs', [MaintenanceController::class, 'delete_jobs'])->name('ITmaintenance.delete_jobs');

    Route::get('/show-ITmaintenance/{path}', [MaintenanceController::class, 'show'])->name('ITmaintenance.show');

    Route::get('/ITmaintenance/pending-jobs', [MaintenanceController::class, 'getPendingJobs'])->name('ITmaintenance.pending-jobs');

    Route::post('/ITmaintenance/ad-problem', [MaintenanceController::class, 'insert_problem'])->name('ITmaintenance.ad-problem');

    Route::post('/ITmaintenance/edit-problem', [MaintenanceController::class, 'edit_problem'])->name('ITmaintenance.edit-problem');

    Route::get('/ITmaintenance/get-problem', [MaintenanceController::class, 'get_problem_list'])->name('ITmaintenance.get-problem');

    Route::post('/ITmaintenance/delete-problem', [MaintenanceController::class, 'delete_problem_list'])->name('ITmaintenance.delete-problem');

    Route::get('/api/hardware-options', [MaintenanceController::class, 'hardwareOptions']);

    Route::get('/ITmaintenance/order-summary', [MaintenanceSummaryController::class, 'index'])->name('ITmaintenance.order-summary.index');

    Route::get('/ITmaintenance/summary-image/{path}', [MaintenanceSummaryController::class, 'show'])->name('ITmaintenance.image.summary');

    Route::post('/ITmaintenance/filter-request-order-sum', [MaintenanceSummaryController::class, 'search']);

    Route::get('/ITmaintenance/all-it-requests-order-sum', [MaintenanceSummaryController::class, 'allRequests']);

    Route::get('/ITmaintenance/print-sum', [MaintenanceSummaryController::class, 'print_sum'])->name('ITmaintenance.print_sum');

    Route::get('/ITmaintenance/print', [MaintenanceSummaryController::class, 'print'])->name('ITmaintenance.print');






    // preventive maintenance

    Route::get('/preve-main', [Pre_MainController::class, 'index'])->name('preve-main.index');

    Route::get('/pm-data', [Pre_MainController::class, 'fetch_plane'])->name('pm-data');

    Route::get('/pm/get-detail', [Pre_MainController::class, 'getDetail']);

    // Route::get('/pm-plan', [Pre_MainController::class, 'pm_plan'])->name('preve-main.pm_plan');

    // Route::get('/create-calendar', [tranferdataExel::class, 'generate2025']);

    // Route::get('/create-holiday', [tranferdataExel::class, 'seed2568']);

    // Route::get('/test-checklist', [tranferdataExel::class, 'seed2568']);

    Route::get('/api/pm-checklist', [Pre_MainController::class, 'apiIndex'])
        ->name('api.pm_checklist');

    Route::get('/api/assets', [Pre_MainController::class, 'apiAssets'])
        ->name('api.assets');

    Route::post('/api/next-plan-date', [Pre_MainController::class, 'apiNextPlanDate'])
        ->name('api.next_plan_date');

    Route::post('/api/insert-plan', [Pre_MainController::class, 'storePlan'])
        ->name('api.insert-plan');

    Route::get('/api/check-detail', [Pre_MainController::class, 'checkDetail'])
        ->name('api.check-detail');

    Route::post('/api/edit-item', [Pre_MainController::class, 'edit_item'])
        ->name('api.edit-item');

    Route::post('/api/edit-range', [Pre_MainController::class, 'editRange'])
        ->name('api.edit-range');

    Route::post('/api/update-to-list', [Pre_MainController::class, 'update_list_tolist'])
        ->name('api.update-to-list');

    Route::post('/api/update-range', [Pre_MainController::class, 'update_planDate_year'])
        ->name('api.update-range');

    Route::post('/api/cal-pm', [Pre_MainController::class, 'cal_pm'])
        ->name('api.cal-pm');

    Route::get('/view', [Pre_MainController::class, 'link_view'])
        ->name('api.link_view');

    Route::get('/pm-plan', [Pre_MainController::class, 'pm_plan'])->name('pm.plan');

    Route::match(['get', 'post'], '/pm-holiday', function () {
        return view('pre_main_view.workDate_management');
    })->name('workDate.view');

    Route::match(['get', 'post'], '/pm-checklist-dash', function () {
        return view('pre_main_view.checklist_management');
    })->name('checklist.view');

    Route::get('/pm-checklist-dash', [Pre_MainController::class, 'listcheck'])->name('pm.checklist-dash');

    Route::get('/pm/checklist-detail', [Pre_MainController::class, 'listcheck_detail'])->name('pm.listcheck-detail');

    Route::post('/pm/update-listcheck', [Pre_MainController::class, 'update_listcheck'])->name('pm.update-listcheck');

    Route::get('/pm-work-date', [Pre_MainController::class, 'work_date'])->name('pm.work-date');

    Route::get('/pm/date-status', [Pre_MainController::class, 'date_status'])->name('pm.date-status');

    Route::post('/pm/date-update', [Pre_MainController::class, 'date_status_update'])->name('pm.date-update');

    Route::get('/pm/get-detail-mc', [Pre_MainController::class, 'get_detail_mc'])->name('pm.get-detail-mc');



    // Route::match(['get', 'post'], '/check-pm', function () {
    //     return view('pre_main_view.maintenance');
    // })->name('maintenance.view');

    Route::get('/show-img-pm/{path}', [Pre_MainController::class, 'show_img_pm'])->name('pm.show');

    Route::get('/check-pm', [Pre_MainController::class, 'check_pm'])->name('pm.check-pm');

    Route::post('/detail-check-pm', [Pre_MainController::class, 'listOldDATA'])->name('pm.detail-check-pm');

    Route::post('/preve/update-pm-list', [Pre_MainController::class, 'update_pm_list'])->name('api.update-pm-list');

    Route::post('/preve/update-pm-recheck', [Pre_MainController::class, 'update_pm_recheck'])->name('api.update-pm-recheck');

    Route::get('/result-pm', [Pre_MainController::class, 'result_pm'])->name('pm.result-pm');

    // Route::match(['get', 'post'], '/pm-machine', function () {
    //     return view('pre_main_view.list_machine');
    // })->name('list_machine.view');

    Route::get('/pm-machine', [Pre_MainController::class, 'listmc'])->name('pm.machine');

    Route::match(['get', 'post'], '/pm-history', function () {
        return view('pre_main_view.historyMaintenance');
    })->name('history.view');

    Route::match(['get', 'post'], '/pm-report', function () {
        return view('pre_main_view.reportMaintenance');
    })->name('report.view');

    Route::match(['get', 'post'], '/pm-user', function () {
        return view('pre_main_view.userMaintenance');
    })->name('user.view');


    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('D.dashboard');

    // Route::get('/temples/alltemples', [TempleController::class, 'alltemples'])->name('temples.alltemples');
    // Route::resource('temples', TempleController::class);
    // Route::get('/index', [TempleController::class, 'mainContent'])->name('index');
    // Route::get('/search', [TempleController::class, 'search'])->name('search');
    // Route::post('/temples', [TempleController::class, 'store'])->name('temples.store');
    // Route::delete('/temples/{id}', [TempleController::class, 'destroy'])->name('temples.destroy');
    // Route::get('/temples/{id}/edit', [TempleController::class, 'edit'])->name('temples.edit');
    // Route::put('/temples/{id}', [TempleController::class, 'update'])->name('temples.update');
    // Route::get('/temples/create', [TempleController::class, 'create'])->name('temples.create');
    // Route::get('/temples/{id}', [TempleController::class, 'show'])->name('temples.show');

    // Route::get('/report/report_day', [ReportController::class, 'report_day'])->name('report.report_day');
    // Route::get('/report/report_month', [ReportController::class, 'report_month'])->name('report.report_month');

    // Route::post('/logout', [LogOutController::class, 'logout'])->name('logout');

    // Route::get('/user', [UserController::class, 'detail'])->name('user.detail');
    // Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    // Route::post('/user/search', [UserController::class, 'search'])->name('user.search');
    // Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
    // Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});
