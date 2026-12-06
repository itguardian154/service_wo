<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Serivce_Dashboard;
use App\Http\Controllers\Service_WORequest;
use App\Http\Controllers\Service_WOReport;
use App\Http\Controllers\Class_SyncroniseTransactionReport;

use App\Http\Controllers\Service_CRRequest;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::controller(Serivce_Dashboard::class)->group(function () {
    // get data WO Report 
    Route::get('get_dashboard', 'getDashboard');  
});

Route::controller(Service_WORequest::class)->group(function () {
    // insert data request WO
    Route::post('request_wo', 'requestWO');  
    // update data request WO
    Route::post('update_wo_request', 'updateWo');
    // insert job detail
    Route::post('add_job_detail', 'addJobDetail');  
     // Update job detail
     Route::post('update_job_detail', 'updateJobDetail');  

    // get data request WO
    Route::get('get_wo_request', 'getWO');  
});

Route::controller(Service_CRRequest::class)->group(function () {
    // insert data request CR
    Route::post('request_cr', 'requestCR');  
    // update data request CR
    Route::post('update_cr_request', 'updateCR');
    // insert job detail
    Route::post('add_job_detail_cr', 'addJobDetail');  
    // Update job detail
    Route::post('update_job_detail_cr', 'updateJobDetail');  

    // get data request CR
    Route::get('get_cr_request', 'getCR');  
});

Route::controller(Service_WOReport::class)->group(function () {
    // get data WO Report 
    Route::get('get_wo_report', 'getWOReport');  
});

Route::controller(Class_SyncroniseTransactionReport::class)->group(function () {
    Route::post('syncronise_transaction_report', 'syncroniseTransactionToReportMaster');  
    Route::post('syncronise_transaction_report_detail', 'syncroniseTransactionToReportDetail');  
    Route::post('syncronise_transaction_report_track_status', 'syncroniseTransactionToReportStatus');  
});


