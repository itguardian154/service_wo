<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\transaction_wo_detail;
use Carbon\Carbon;
use DateTime;


class Class_TransactionWoDetail extends Controller
{
     /**
     * Read table Transaction WO Detail
     */
    public function show($request)
    {
        // set value variable
        $idWo = ''; $subject=''; $description='';
        
        // declare variable set
        if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
        if (isset($request['subject'])) {$subject = $request['subject'];}
        if (isset($request['description'])) {$description = $request['description'];}

        try
        {
            $urlServer = config('app.apiLocal');
            $data_ = DB::table('transaction_wo_detail');

            $data_->select('id_wo','subject','description', 
            DB::raw("CONCAT('".$urlServer."storage/work_order_detail/',file) as file"),
            'pic_id','pic_name','created_at','updated_at');
            if($idWo!='') 
            {
                $data_->where('id_wo',$idWo);
            }
            if($subject!='') 
            {
                $data_->where('subject','like','%'.$subject.'%');
            }
            if($description!='') 
            {
                $data_->where('description','like','%'.$description.'%');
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
        $idWo = ''; $subject=''; $description=''; $file=''; $picId=''; $picName=''; 
        
        // declare variable set
        if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
        if (isset($request['subject'])) {$subject = $request['subject'];}
        if (isset($request['description'])) {$description = $request['description'];}
        if (isset($request['file'])) {$file = $request['file'];}
        if (isset($request['pic_id'])) {$picId = $request['pic_id'];}
        if (isset($request['pic_name'])) {$picName = $request['pic_name'];}
    
        try
        {
            // cek data
            // $request=[];
            // $request['id_detail'] = $idDetail;
            // $dataTransaction = $this->show($request);
            // if(isset($dataTransaction))
            // {
            //     // data sudah ada
            //     return 'double data';
            // }
            // else
            // {
                $data = new transaction_wo_detail();
                $data->id_wo = $idWo;
                $data->subject = $subject;
                $data->description = $description;
                $data->file = $file;
                $data->pic_id = $picId;
                $data->pic_name = $picName;
                $data->save();
            // }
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
        $id = '';
        $updateData =[];
        try
        {
            // declare variable set
            if (isset($request['id'])) {$id = $request['id'];}
            if (isset($request['subject'])) {$updateData['subject'] = $request['subject'];}
            if (isset($request['description'])) {$updateData['description'] = $request['description'];}
            if (isset($request['file']) || $request['file']!='') {$updateData['file'] = $request['file'];}
            if (isset($request['pic_id'])) {$updateData['pic_id'] = $request['pic_id'];}
            if (isset($request['pic_name'])) {$updateData['pic_name'] = $request['pic_name'];}

            DB::table('transaction_wo_detail')
            ->where('id','=',$id)
            ->update($updateData);

            return 'success';
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}
