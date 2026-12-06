<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\wo_logs;
use Carbon\Carbon;
use DateTime;

class Class_WOLogs extends Controller
{
    /**
     * Read table
     */
    public function show($request)
    {
        // set value variable
        $idWo = '';
        $userId = '';
        $name = '';
        $activity = '';
        $detailAct = '';
        $orderBy='';
      
        // declare variable set
        if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
        if (isset($request['user_id'])) {$userId = $request['user_id'];}
        if (isset($request['name'])) {$name = $request['name'];}
        if (isset($request['activity'])) {$activity = $request['activity'];}
        if (isset($request['detail_act'])) {$detailAct = $request['detail_act'];}
        if (isset($request['order_by'])) {$orderBy = $request['order_by'];}
        
        try
        {
            $data_ = DB::table('wo_logs');
            if($idWo!='')
            {
                $data_->where('id_wo',$idWo);
            }
            if($userId!='')
            {
                $data_->where('user_id',$userId);
            }
            if($name!='')
            {
                $data_->where('name','like','%'.$name.'%');
            }
            if($activity!='')
            {
                $data_->where('activity',$activity);
            }
            if($detailAct!='')
            {
                $data_->where('detail_act','like','%'.$detailAct.'%');
            }
            if($orderBy!='')
            {
                $data_->orderBy('created_at',$orderBy);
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
     * Create table
     */
    public function insert($request)
    {
        // set value variable
        $idWo = '';
        $userId = '';
        $name = '';
        $activity = '';
        $detailAct = '';
  
        // declare variable set
        if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
        if (isset($request['user_id'])) {$userId = $request['user_id'];}
        if (isset($request['name'])) {$name = $request['name'];}
        if (isset($request['activity'])) {$activity = $request['activity'];}
        if (isset($request['detail_act'])) {$detailAct = $request['detail_act'];}
       
        try
        {
            // cek data
            // $request=[];
            // $request['id_wo'] = $idWo;
            // $request['user_id'] = $userId;
            // $request['status'] = $status;
            // $dataTransaction = $this->show($request);
     
            // if(isset($dataTransaction))
            // {
            //     // data sudah ada
            //     return 'double data';
            // }
            // else
            // {
                $data = new wo_logs();
                $data->id_wo = $idWo;
                $data->user_id = $userId;
                $data->name = $name;
                $data->activity = $activity; 
                $data->detail_act = $detailAct;   
                $data->save();
            // }
            return $data;
        } catch (\Exception $ex) {
            dd($ex);
            return $ex;
        }
    }
}
