<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\transaction_cr_mst;
use Carbon\Carbon;
use DateTime;

class Class_TransactionCRMst extends Controller
{
    /**
     * Read table
     */
    public function show($request)
    {
        // set value variable
        $idCr = '';
        $years = '';
        $dateRequest = '';
        $idDepartemen='';
        $departemen='';
        $idDepartemenRequest='';
        $departemenRequest='';
        $idSubDepartemenRequest='';
        $subDepartemenRequest='';
        $requestName='';
        $email='';
        $telephone='';
        $dateOfUse='';
        $workStart='';
        $workCompleted='';
        $trackStatus='';
        $status='';
        
        // declare variable set
        if (isset($request['id_cr']) && $request['id_cr']!='' ) {$idCr = $request['id_cr'];}
        if (isset($request['years']) && $request['years']!='' ) {$years = $request['years'];}
        if (isset($request['date_request']) && $request['date_request']!='' ) {$dateRequest = $request['date_request'];}
        if (isset($request['id_departemen']) && $request['id_departemen']!='' ) {$idDepartemen = $request['id_departemen'];}
        if (isset($request['departemen']) && $request['departemen']!='' ) {$departemen = $request['departemen'];}
        if (isset($request['id_departemen_request']) && $request['id_departemen_request']!='' ) {$idDepartemenRequest = $request['id_departemen_request'];}
        if (isset($request['departemen_request']) && $request['departemen_request']!='' ) {$departemenRequest = $request['departemen_request'];}
        if (isset($request['id_sub_departemen_request']) && $request['id_sub_departemen_request']!='' ) {$idSubDepartemenRequest = $request['id_sub_departemen_request'];}
        if (isset($request['sub_departemen_request']) && $request['sub_departemen_request']!='' ) {$idSubDepartemenRequest = $request['sub_departemen_request'];}
        if (isset($request['request_name']) && $request['request_name']!='' ) {$requestName = $request['request_name'];}
        if (isset($request['email']) && $request['email']!='' ) {$email = $request['email'];}
        if (isset($request['telephone']) && $request['telephone']!='' ) {$telephone = $request['telephone'];}
        if (isset($request['date_of_use']) && $request['date_of_use']!='' ) {$dateOfUse = $request['date_of_use'];}
        if (isset($request['work_start']) && $request['work_start']!='' ) {$status = $request['work_start'];}
        if (isset($request['work_completed']) && $request['work_completed']!='' ) {$workCompleted = $request['work_completed'];}
        if (isset($request['track_status']) && $request['track_status']!='' ) {$trackStatus = $request['track_status'];}
        if (isset($request['status']) && $request['status']!='' ) {$status = $request['status'];}

        try
        {
            $urlServer = config('app.apiLocal');

            $data_ = DB::table('transaction_cr_mst');   
            $data_->select('id','id_cr','years','date_request','id_departemen','departemen','id_departemen_request','departemen_request',
            'id_sub_departemen_request','sub_departemen_request','id_karyawan','request_name','email','telephone','goals','items','description','date_of_use','kontent','work_start','work_completed','tracK_status','status');
            if($idCr!='')
            {
                $data_->where('id_cr',$idCr);
            }
            if($years!='')
            {
                $data_->where('years',$years);
            }
            if($dateRequest!='')
            {
                $data_->whereBetween('date_request', [
                    $dateRequest . ' 00:00:00',
                    $dateRequest . ' 23:59:59'
                ]);
            }
            if($idDepartemen!='')
            {
                $data_->where('id_departemen',$idDepartemen);
            }
            if($departemen!='')
            {
                $data_->where('departemen',$departemen);
            }
            if($idDepartemenRequest!='')
            {
                $data_->where('id_departemen_request',$idDepartemenRequest);
            }
            if($departemenRequest!='')
            {
                $data_->where('departemen_request',$departemenRequest);
            }
            if($idSubDepartemenRequest!='')
            {
                $data_->where('id_sub_departemen_request',$idSubDepartemenRequest);
            }
            if($subDepartemenRequest!='')
            {
                $data_->where('sub_departemen_request',$subDepartemenRequest);
            }
            if($requestName!='')
            {
                $data_->where('request_name','like','%'.$requestName.'%');
            }
            if($email!='')
            {
                $data_->where('email',$email);
            }
            if($telephone!='')
            {
                $data_->where('telephone',$telephone);
            }
            if($dateOfUse!='')
            {
                $data_->whereBetween('date_of_use', [
                    $dateOfUse . ' 00:00:00',
                    $dateOfUse . ' 23:59:59'
                ]);
            }
            if($workStart!='')
            {
                $data_->where('work_start',$workStart);
            }
            if($workCompleted!='')
            {
                $data_->where('work_completed',$workCompleted);
            }
            if($trackStatus!='')
            {
                $data_->where('tracK_status',$trackStatus);
            }
            if($status!='')
            {
                $data_->where('status',$status);
            }

            if($data_->exists())
            {
                $data_->orderBy('id', 'desc');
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
     * Create table
     */
    public function insert($request)
    {
        // set value variable
        $idCr = '';
        $years = Carbon::now()->format('Y');
        $dateRequest = Carbon::now()->format('Y-m-d');
        $idDepartemen='';
        $departemen='';
        $idDepartemenRequest='';
        $departemenRequest ='';
        $idSubDepartemenRequest='';
        $subDepartemenRequest='';
        $idKaryawan='';
        $requestName='';
        $email='';
        $telephone='';
        $goals='';
        $items='';
        $description='';
        $dateOfUse='';
        $kontent='';
        $trackStatus='0';
        $status='0';
        
        // declare variable set
        if (isset($request['id_cr']) && $request['id_cr']!='' ) {$idCr = $request['id_cr'];}
        if (isset($request['years']) && $request['years']!='' ) {$years = $request['years'];}
        if (isset($request['date_request']) && $request['date_request']!='' ) {$dateRequest = $request['date_request'];}
        if (isset($request['id_departemen']) && $request['id_departemen']!='' ) {$idDepartemen = $request['id_departemen'];}
        if (isset($request['departemen']) && $request['departemen']!='' ) {$departemen = $request['departemen'];}
        if (isset($request['id_departemen_request']) && $request['id_departemen_request']!='' ) {$idDepartemenRequest = $request['id_departemen_request'];}
        if (isset($request['departemen_request']) && $request['departemen_request']!='' ) {$departemenRequest = $request['departemen_request'];}
        if (isset($request['id_sub_departemen_request']) && $request['id_sub_departemen_request']!='' ) {$idSubDepartemenRequest = $request['id_sub_departemen_request'];}
        if (isset($request['sub_departemen_request']) && $request['sub_departemen_request']!='' ) {$subDepartemenRequest = $request['sub_departemen_request'];}
        if (isset($request['id_karyawan']) && $request['id_karyawan']!='' ) {$idKaryawan = $request['id_karyawan'];}
        if (isset($request['request_name']) && $request['request_name']!='' ) {$requestName = $request['request_name'];}
        if (isset($request['email']) && $request['email']!='' ) {$email = $request['email'];}
        if (isset($request['telephone']) && $request['telephone']!='' ) {$telephone = $request['telephone'];}
        if (isset($request['goals']) && $request['goals']!='' ) {$goals = $request['goals'];}
        if (isset($request['items']) && $request['items']!='' ) {$items = $request['items'];}
        if (isset($request['description']) && $request['description']!='' ) {$description = $request['description'];}
        if (isset($request['date_of_use']) && $request['date_of_use']!='' ) {$dateOfUse = $request['date_of_use'];}
        if (isset($request['kontent']) && $request['kontent']!='' ) {$kontent = $request['kontent'];}
        if (isset($request['track_status']) && $request['track_status']!='' ) {$trackStatus = $request['track_status'];}
        if (isset($request['status']) && $request['status']!='' ) {$status = $request['status'];}
        
        try
        {
            // cek data
            $request=[];
            $request['id_cr'] = $idCr;
            $dataTransaction = $this->show($request);
        
            if(isset($dataTransaction))
            {
                // data sudah ada
                return 'double data';
            }
            else
            {
                $data = new transaction_cr_mst();
                $data->id_cr = $idCr;
                $data->years = $years;
                $data->date_request = $dateRequest;
                $data->id_departemen = $idDepartemen;
                $data->departemen = $departemen;
                $data->id_departemen_request = $idDepartemenRequest;
                $data->departemen_request = $departemenRequest; 
                $data->id_sub_departemen_request = $idSubDepartemenRequest; 
                $data->sub_departemen_request = $subDepartemenRequest; 
                $data->id_karyawan = $idKaryawan;
                $data->request_name = $requestName;
                $data->email = $email;
                $data->telephone = $telephone;
                $data->goals = $goals;
                $data->items = $items; 
                $data->description = $description;
                $data->date_of_use = $dateOfUse;
                $data->kontent = $kontent; 
                $data->track_status=$trackStatus;
                $data->status=$status;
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
        $idCr = '';
        $updateData =[];
        try
        {
            // declare variable set
            if (isset($request['id_cr'])) {$idCr = $request['id_cr'];}
            if (isset($request['years']) && $request['years']!='' ) {$updateData['years'] = $request['years'];}
            if (isset($request['date_request']) && $request['date_request']!='' ) {$updateData['date_request'] = $request['date_request'];}
            if (isset($request['id_departemen_request']) && $request['id_departemen_request']!='' ) {$updateData['id_departemen_request'] = $request['id_departemen_request'];}
            if (isset($request['departemen_request']) && $request['departemen_request']!='' ) {$updateData['departemen_request'] = $request['departemen_request'];}
            if (isset($request['id_sub_departemen_request']) && $request['id_sub_departemen_request']!='' ) {$updateData['id_sub_departemen_request'] = $request['id_sub_departemen_request'];}
            if (isset($request['sub_departemen_request']) && $request['sub_departemen_request']!='' ) {$updateData['sub_departemen_request'] = $request['sub_departemen_request'];}
            if (isset($request['request_name']) && $request['request_name']!='' ) {$updateData['request_name'] = $request['request_name'];}
            if (isset($request['email']) && $request['email']!='' ) {$updateData['email'] = $request['email'];}
            if (isset($request['telephone']) && $request['telephone']!='' ) {$updateData['telephone'] = $request['telephone'];}
            if (isset($request['goals']) && $request['goals']!='' ) {$updateData['goals'] = $request['goals'];}
            if (isset($request['items']) && $request['items']!='' ) {$updateData['items'] = $request['items'];}
            if (isset($request['description']) && $request['description']!='' ) {$updateData['description'] = $request['description'];}
            if (isset($request['date_of_use']) && $request['date_of_use']!='' ) {$updateData['date_of_use'] = $request['date_of_use'];}
            if (isset($request['kontent']) && $request['kontent']!='' ) {$updateData['kontent'] = $request['kontent'];}
            if (isset($request['work_start']) && $request['work_start']!='' ) {$updateData['work_start'] = $request['work_start'];}
            if (isset($request['work_completed']) && $request['work_completed']!='' ) {$updateData['work_completed'] = $request['work_completed'];}
            if (isset($request['track_status']) && $request['track_status']!='' ) {$updateData['track_status'] = $request['track_status'];}
            if (isset($request['status']) && $request['status']!='' ) {$updateData['status'] = $request['status'];}
          
            DB::table('transaction_cr_mst')
            ->where('id_cr','=',$idCr)
            ->update($updateData);
            return $updateData;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}