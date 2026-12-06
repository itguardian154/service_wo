<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\transaction_track_status;
use Carbon\Carbon;
use DateTime;

class Class_SyncroniseTransactionReport extends Controller
{
    public function syncroniseTransactionToReportMaster(Request $request)
    {
        $years = $request->years;
        $status = $request->status;
        try
        {
            DB::BeginTransaction();
            // GET Data From Transaction
            $requestTransactionWoMst =[];
            $requestTransactionWoMst['years'] = $years;
            $requestTransactionWoMst['status'] = $status;
            $classTransactionWoMst = new Class_TransactionWoMst();
            $dtTransactionWoMst_ = $classTransactionWoMst->show($requestTransactionWoMst);

            // PULL Data To Report
            if($dtTransactionWoMst_!=null)
            {
                foreach($dtTransactionWoMst_ as $v)
                {
                    $requestReportWoMst=[];
                    $requestReportWoMst['id_wo'] = $v->id_wo;
                    $requestReportWoMst['years'] = $v->years;
                    $requestReportWoMst['date_request'] = $v->date_request;
                    $requestReportWoMst['departemen'] = $v->departemen;
                    $requestReportWoMst['sub_departemen'] = $v->sub_departemen;
                    $requestReportWoMst['id_karyawan'] = $v->id_karyawan;
                    $requestReportWoMst['name_request'] = $v->name_request;
                    $requestReportWoMst['departemen_request'] = $v->departemen_request;
                    $requestReportWoMst['sub_departemen_request'] = $v->sub_departemen_request;
                    $requestReportWoMst['job_image'] = $v->job_image;
                    $requestReportWoMst['job_name'] = $v->job_name;
                    $requestReportWoMst['job_description'] = $v->job_description;
                    $requestReportWoMst['work_location'] = $v->work_location;
                    $requestReportWoMst['description_of_image'] = $v->description_of_image;
                    $requestReportWoMst['description_of_work_order'] = $v->description_of_work_order;
                    $requestReportWoMst['description_of_pic_id'] = $v->description_of_pic_id;
                    $requestReportWoMst['description_of_pic_name'] = $v->description_of_pic_name;
                    $requestReportWoMst['work_started'] = $v->work_started;
                    $requestReportWoMst['work_completed'] = $v->work_completed;
                    $requestReportWoMst['priority'] = $v->priority;
                    $requestReportWoMst['priority_others'] = $v->priority_others;
                    $requestReportWoMst['track_status'] = $v->track_status;
                    $requestReportWoMst['status'] = $v->status;
                    $requestReportWoMst['expied'] = $v->expied;

                    $classReportWoMst = new Class_ReportWoMst();
                    $result = $classReportWoMst->insert($requestReportWoMst);
                }
            }
            DB::Commit();
            return $result;
        } catch (\Exception $ex) {
            DB::RollBack();
            return $ex;
        }
    }

    public function syncroniseTransactionToReportDetail(Request $request)
    {
        $years = $request->years;
        $status = $request->status;
        try
        {
            DB::BeginTransaction();
            // GET Data From Transaction
            $requestTransactionWoDetail =[];
            $requestTransactionWoDetail['years'] = $years;
            $requestTransactionWoDetail['status'] = $status;
            $classTransactionWoDetail = new Class_TransactionWoDetail();
            $dtTransactionWoDetail_ = $classTransactionWoDetail->show($requestTransactionWoDetail);
         
            // PULL Data To Report
            if($dtTransactionWoDetail_!=null)
            {
                foreach($dtTransactionWoDetail_ as $v)
                {
                    $requestReportWoMst=[];
                    $requestReportWoMst['id_wo'] = $v->id_wo;
                    
                    $classReportWoMst = new Class_ReportWoMst();
                    // $result = $classReportWoMst->insert($requestReportWoMst);
                }
            }

            DB::Commit();
            return $result;
        } catch (\Exception $ex) {
            DB::RollBack();
            return $ex;
        }
    }

    public function syncroniseTransactionToReportStatus(Request $request)
    {
        $years = $request->years;
        $status = $request->status;
        try
        {
            DB::BeginTransaction();
            // GET Data From Transaction
            $requestTransactionWoTrackStatus =[];
            $requestTransactionWoTrackStatus['years'] = $years;
            $requestTransactionWoTrackStatus['status'] = $status;
            $classTransactionWoTrackStatus = new Class_TransactionTrackStatus();
            $dtTransactionWoTrackStatus_ = $classTransactionWoTrackStatus->show($requestTransactionWoTrackStatus);
    
            // PULL Data To Report
            if($dtTransactionWoTrackStatus_!=null)
            {
                foreach($dtTransactionWoTrackStatus_ as $v)
                {
                
                    $requestReportWo=[];
                    $requestReportWoMst['id_wo'] = $v->id_wo;
                    $requestReportWoMst['track'] = $v->track;
                    $requestReportWoMst['status'] = $v->status;
                    $requestReportWoMst['pic_id'] = $v->pic_id;
                    $requestReportWoMst['pic_name'] = $v->pic_name;
                    
                    $classReportWoMst = new Class_ReportTrackStatus();
                    $result = $classReportWoMst->insert($requestReportWoMst);
                }
            }

            DB::Commit();
            return $result;
        } catch (\Exception $ex) {
            DB::RollBack();
            return $ex;
        }
    }
}
