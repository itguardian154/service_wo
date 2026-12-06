<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\report_wo_detail;
use Carbon\Carbon;
use DateTime;

class Class_ReportWoDetail extends Controller
{
    /**
     * Read table Transaction WO Detail
     */
    public function show($request)
    {
        // set value variable
        $idWo = '';
        $idDetail = '';
        $jobName = '';
        
        // declare variable set
        if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
        if (isset($request['id_detail'])) {$idDetail = $request['id_detail'];}
        if (isset($request['job_name'])) {$jobName = $request['job_name'];}

        try
        {
            $data_ = DB::table('report_wo_detail');
            if($idDetail!='') //unique
            {
                $data_->where('id_detail',$idDetail);
            }
            else // shorting query by variable set
            {
                if($idWo!='')
                {
                    $data_->where('id_wo',$idWo);
                }
                if($jobName!='')
                {
                    $data_->where('job_name',$jobName);
                }
            }
            if($data_->exists())
            {
                $data = $data_->get();
            }
            else
            {
                $data = null;
            }
            return $data;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

        /**
     * Create table Transaction WO Detail
     */
    public function insert($request)
    {
        // set value variable
        $idWo = '';
        $idDetail = '';
        $image = '';
        $jobName = '';
        $jobDescription = '';
        $status = '';
        $picId = '';
        $picName = '';

        // declare variable set
        if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
        if (isset($request['id_detail'])) {$idDetail = $request['id_detail'];}
        if (isset($request['image'])) {$image = $request['image'];}
        if (isset($request['job_name'])) {$jobName = $request['job_name'];}
        if (isset($request['job_description'])) {$jobDescription = $request['job_description'];}
        if (isset($request['status'])) {$status = $request['status'];}
        if (isset($request['pic_id'])) {$picId = $request['pic_id'];}
        if (isset($request['pic_name'])) {$picName = $request['pic_name'];}
        
        try
        {
            // cek data
            $request=[];
            $request['id_detail'] = $idDetail;
            $dataTransaction = $this->show($request);
            if(isset($dataTransaction))
            {
                // data sudah ada
                return 'double data';
            }
            else
            {
                $data = new transaction_wo_detail();
                $data->id_wo = $idWo;
                $data->id_detail = $idDetail;
                $data->image = $image;
                $data->job_name = $jobName;
                $data->job_description = $jobDescription;
                $data->status = $status;
                $data->pic_id = $picId;
                $data->pic_name = $picName;
                $data->save();
            }
            return $data;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}
