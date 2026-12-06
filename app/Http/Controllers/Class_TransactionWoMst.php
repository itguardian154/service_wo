<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\transaction_wo_mst;
use Carbon\Carbon;
use DateTime;

class Class_TransactionWoMst extends Controller
{
    /**
     * Read table
     */
    public function show($request)
    {
        // set value variable
        $idWo = '';
        $years = '';
        $dateRequest = '';
        $idDept = '';
        $departemen = '';
        $subDepartemen = '';
        $idSubDept='';
        $idKaryawan = '';
        $nameRequest = '';
        $idDeptRequest='';
        $departemenRequest = '';
        $idSubDeptRequest= '';
        $subDepartemenRequest = '';
        $jobName = '';
        $priority = '';
        $expied = '';
        $trackStatus = '';
        $status = '';
        $asset='';
        
        // declare variable set
        if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
        if (isset($request['years'])) {$years = $request['years'];}
        if (isset($request['date_request'])) {$dateRequest = $request['date_request'];}
        if (isset($request['id_dept'])) {$idDept = $request['id_dept'];}
        if (isset($request['departemen'])) {$departemen = $request['departemen'];}
        if (isset($request['id_sub_dept'])) {$idSubDept = $request['id_sub_dept'];}
        if (isset($request['sub_departemen'])) {$subDepartemen = $request['sub_departemen'];}
        if (isset($request['id_karyawan'])) {$idKaryawan = $request['id_karyawan'];}
        if (isset($request['name_request'])) {$nameRequest = $request['name_request'];}
        if (isset($request['id_dept_request'])) {$idDeptRequest = $request['id_dept_request'];}
        if (isset($request['departemen_request'])) {$departemenRequest = $request['departemen_request'];}
        if (isset($request['id_sub_dept_request'])) {$idSubDeptRequest = $request['id_sub_dept_request'];}
        if (isset($request['sub_departemen_request'])) {$subDepartemenRequest = $request['sub_departemen_request'];}
        if (isset($request['job_name'])) {$jobName = $request['job_name'];}
        if (isset($request['priority'])) {$priority = $request['priority'];}
        if (isset($request['expied'])) {$expied = $request['expied'];}
        if (isset($request['track_status'])) {$trackStatus = $request['track_status'];}
        if (isset($request['status'])) {$status = $request['status'];}
        if (isset($request['asset'])) {$asset = $request['asset'];}

        try
        {
            $data_ = DB::table('transaction_wo_mst');
           
            $data_->select('id','id_wo','years','date_request','id_dept','departemen','id_sub_dept','sub_departemen',
            'id_karyawan','name_request','id_dept_request','departemen_request','id_sub_dept_request','sub_departemen_request', 
            DB::raw("CONCAT('https://servicewo.salokapark.app/storage/work_order_master/',job_image) as job_image"),
            'job_name','job_description','work_location','asset',
            DB::raw("CONCAT('https://servicewo.salokapark.app/storage/work_order_master/',description_of_image) as description_of_image"),
            'description_of_work_order',
            'description_of_pic_id','description_of_pic_name','work_started','work_completed','priority','priority_others',
            'track_status','status','expied','created_at','updated_at');
            if($idWo!='') //unique
            {
                $data_->where('id_wo',$idWo);
            }
            else // shorting query by variable set
            {
           
                if($years!='')
                {
                    $data_->where('years',$years);
                }
                if($dateRequest!='')
                {
                    $data_->where('date_request', 'like' ,'%'.$dateRequest.'%');
                }
                if($idDept!='')
                {
                    $data_->where('id_dept',$idDept);
                }
                if($departemen!='')
                {
                    $data_->where('departemen',$departemen);
                }
                if($idSubDept!='')
                {
                    $data_->where('id_sub_dept',$idSubDept);
                }
                if($subDepartemen!='')
                {
                    $data_->where('sub_departemen',$subDepartemen);
                }
                if($idKaryawan!='')
                {
                    $data_->where('id_karyawan',$idKaryawan);
                }
                if($nameRequest!='')
                {
                    $data_->where('name_request','like','%'.$nameRequest.'%');
                }
                if($idDeptRequest!='')
                {
                    $data_->where('id_dept_request',$idDeptRequest);
                }
                if($departemenRequest!='')
                {
                    $data_->where('departemen_request',$departemenRequest);
                }
                if($idSubDeptRequest!='')
                {
                    $data_->where('id_sub_dept_request',$idSubDeptRequest);
                }
                if($subDepartemenRequest!='')
                {
                    $data_->where('sub_departemen_request',$subDepartemenRequest);
                }
                if($jobName!='')
                {
                    $data_->where('job_name','like','%'.$jobName.'%');
                }
                if($priority!='')
                {
                    $data_->where('priority',$priority);
                }
                if($expied!='')
                {
                    $data_->where('expied',$expied);
                }
                if($trackStatus!='')
                {
                    $data_->where('track_status',$trackStatus);
                }
                if($status!='')
                {
                    $data_->where('status',$status);
                }
                if($asset!='')
                {
                    $data_->where('asset','like','%'.$asset.'%');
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
            dd($ex);
            return $ex;
        }
    }

    /**
     * Create table
     */
    public function insert($request)
    {
        // set value variable
        $idWo = '';
        $years = '';
        $dateRequest = '';
        $idDept = '';
        $departemen = '';
        $idSubDept = '';
        $subDepartemen = '';
        $idKaryawan = '';
        $nameRequest = '';
        $idDeptRequest = '';
        $departemenRequest = '';
        $idSubDeptRequest = '';
        $subDepartemenRequest = '';
        $jobImage = '';
        $jobName = '';
        $jobDescription = '';
        $workLocation = '';
        $asset='';
        $priority = '';
        $priorityOthers = '';
        $expied = null;

        // declare variable set
        if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
        if (isset($request['years'])) {$years = $request['years'];}
        if (isset($request['date_request'])) {$dateRequest = $request['date_request'];}
        if (isset($request['id_dept'])) {$idDept = $request['id_dept'];}
        if (isset($request['departemen'])) {$departemen = $request['departemen'];}
        if (isset($request['id_sub_dept'])) {$idSubDept = $request['id_sub_dept'];}
        if (isset($request['sub_departemen'])) {$subDepartemen = $request['sub_departemen'];}
        if (isset($request['id_karyawan'])) {$idKaryawan = $request['id_karyawan'];}
        if (isset($request['name_request'])) {$nameRequest = $request['name_request'];}
        if (isset($request['id_dept_request'])) {$idDeptRequest = $request['id_dept_request'];}
        if (isset($request['departemen_request'])) {$departemenRequest = $request['departemen_request'];}
        if (isset($request['id_sub_dept_request'])) {$idSubDeptRequest = $request['id_sub_dept_request'];}
        if (isset($request['sub_departemen_request'])) {$subDepartemenRequest = $request['sub_departemen_request'];}
        if (isset($request['job_image'])) {$jobImage = $request['job_image'];}
        if (isset($request['job_name'])) {$jobName = $request['job_name'];}
        if (isset($request['job_description'])) {$jobDescription = $request['job_description'];}
        if (isset($request['work_location'])) {$workLocation = $request['work_location'];}
        if (isset($request['asset'])) {$asset = $request['asset'];}
        if (isset($request['priority'])) {$priority = $request['priority'];}
        if (isset($request['priority_others'])) {$priorityOthers = $request['priority_others'];}
        if (isset($request['expied'])) {$expied = $request['expied'];}
        
        try
        {
            // cek data
            $request=[];
            $request['id_wo'] = $idWo;
            $dataTransaction = $this->show($request);
            if(isset($dataTransaction))
            {
                // data sudah ada
                return 'double data';
            }
            else
            {
                $data = new transaction_wo_mst();
                $data->id_wo = $idWo;
                $data->years = $years;
                $data->date_request = $dateRequest;
                $data->id_dept = $idDept;
                $data->departemen = $departemen;
                $data->id_sub_dept = $idSubDept;
                $data->sub_departemen = $subDepartemen; 
                $data->id_karyawan = $idKaryawan; 
                $data->name_request = $nameRequest; 
                $data->id_dept_request = $idDeptRequest;
                $data->departemen_request = $departemenRequest;
                $data->id_sub_dept_request = $idSubDeptRequest;
                $data->sub_departemen_request = $subDepartemenRequest;
                $data->job_image = $jobImage; 
                $data->job_name = $jobName;
                $data->job_description = $jobDescription;
                $data->work_location = $workLocation; 
                $data->asset=$asset;    
                $data->priority = $priority;
                $data->priority_others = $priorityOthers;
                $data->track_status = 0; // 0= draft; 1= departemen request; 2= departemen recipient; 3= execute departemen recipient; 4= checked departemen recipient; 5= checked departemen request;
                $data->status = 0; // 0=process; 1=done; 2=reject
                $data->expied = $expied;
                $data->save();
            }
            return $data;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    /**
     * Update table
     */
    public function update($request)
    {
        // set value variable
        $idWo = '';
        $updateData =[];
        try
        {
            // declare variable set
            if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
            if (isset($request['id_dept'])) {$updateData['id_dept'] = $request['id_dept'];}
            if (isset($request['departemen'])) {$updateData['departemen'] = $request['departemen'];}
            if (isset($request['id_sub_dept'])) {$updateData['id_sub_dept'] = $request['id_sub_dept'];}
            if (isset($request['sub_departemen'])) {$updateData['sub_departemen'] = $request['sub_departemen'];}
            if (isset($request['id_karyawan'])) {$updateData['id_karyawan'] = $request['id_karyawan'];}
            if (isset($request['name_request'])) {$updateData['name_request'] = $request['name_request'];}
            if (isset($request['id_dept_request'])) {$updateData['id_dept_request'] = $request['id_dept_request'];}
            if (isset($request['departemen_request'])) {$updateData['departemen_request'] = $request['departemen_request'];}
            if (isset($request['id_sub_dept_request'])) {$updateData['id_sub_dept_request'] = $request['id_sub_dept_request'];}
            if (isset($request['sub_departemen_request'])) {$updateData['sub_departemen_request'] = $request['sub_departemen_request'];}
            
            if (isset($request['job_image'])) {$updateData['job_image'] = $request['job_image'];}
            if (isset($request['job_name'])) {$updateData['job_name'] = $request['job_name'];}
            if (isset($request['job_description'])) {$updateData['job_description'] = $request['job_description'];}
            if (isset($request['work_location'])) {$updateData['work_location'] = $request['work_location'];}
            if (isset($request['asset'])) {$updateData['asset'] = $request['asset'];}

            if (isset($request['description_of_image'])) {$updateData['description_of_image'] = $request['description_of_image'];}     
            if (isset($request['description_of_work_order'])) {$updateData['description_of_work_order'] = $request['description_of_work_order'];}     
            if (isset($request['description_of_pic_id'])) {$updateData['description_of_pic_id'] = $request['description_of_pic_id'];}     
            if (isset($request['description_of_pic_name'])) {$updateData['description_of_pic_name'] = $request['description_of_pic_name'];}     

            if (isset($request['work_started'])) {$updateData['work_started'] = $request['work_started'];}        
            if (isset($request['work_completed'])) {$updateData['work_completed'] = $request['work_completed'];}
            if (isset($request['priority'])) {$updateData['priority'] = $request['priority'];}
            if (isset($request['priority_others'])) {$updateData['priority_others'] = $request['priority_others'];}
            if (isset($request['track_status'])) {$updateData['track_status'] = $request['track_status'];}
            if (isset($request['status'])) {$updateData['status'] = $request['status'];}
            if (isset($request['expied'])) {$updateData['expied'] = $request['expied'];} 

            DB::table('transaction_wo_mst')
            ->where('id_wo','=',$idWo)
            ->update($updateData);
            return 'success';
        } catch (\Exception $ex) {
            return $ex;
        }
    }

}