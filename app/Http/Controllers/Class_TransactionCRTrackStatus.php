<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\transaction_cr_track_status;
use Carbon\Carbon;
use DateTime;

class Class_TransactionCRTrackStatus extends Controller
{
   /**
     * Read table
     */
    public function show($request)
    {
        // set value variable
        $idCr = '';
        $track = '';
        $status = '';
        $picId = '';
        $picName = '';
        $note = '';
        
        // declare variable set
        if (isset($request['id_cr']) && $request['id_cr']!='' ) {$idCr = $request['id_cr'];}
        if (isset($request['track']) && $request['track']!='' ) {$track = $request['track'];}
        if (isset($request['status']) && $request['status']!='' ) {$status = $request['status'];}
        if (isset($request['pic_id']) && $request['pic_id']!='' ) {$picId = $request['pic_id'];}
        if (isset($request['pic_name']) && $request['pic_name']!='' ) {$picName = $request['pic_name'];}
        if (isset($request['note']) && $request['note']!='' ) {$note = $request['note'];}
        

        try
        {
            $data_ = DB::table('transaction_cr_track_status');
            if($idCr!='')
            {
                $data_->where('id_cr',$idCr);
            }
            if($track!='')
            {
                $data_->where('track',$track);
            }
            if($status!='')
            {
                $data_->where('status',$status);
            }
            if($picId!='')
            {
                $data_->where('pic_id',$picId);
            }
            if($picName!='')
            {
                $data_->where('pic_name',$picName);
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
        $idCr = '';
        $track = '';
        $status = '';
        $picId = '';
        $picName = '';
        $note ='';
       
        // declare variable set  
        if (isset($request['id_cr']) && $request['id_cr']!='' ) {$idCr = $request['id_cr'];}
        if (isset($request['track']) && $request['track']!='' ) {$track = $request['track'];}
        if (isset($request['status']) && $request['status']!='' ) {$status = $request['status'];}
        if (isset($request['pic_id']) && $request['pic_id']!='' ) {$picId = $request['pic_id'];}
        if (isset($request['pic_name']) && $request['pic_name']!='' ) {$picName = $request['pic_name'];}
        if (isset($request['note']) && $request['note']!='' ) {$note = $request['note'];}
        
        try
        {
            // cek data
            $request=[];
            $request['id_cr'] = $idCr;
            $request['track'] = $track;
            $request['status'] = $status;
            $dataTransaction = $this->show($request);
     
            if(isset($dataTransaction))
            {
                // data sudah ada
                return 'double data';
            }
            else
            {
                $data = new transaction_cr_track_status();
                $data->id_cr = $idCr;
                $data->track = $track;
                $data->status = $status;
                $data->pic_id = $picId; 
                $data->pic_name = $picName; 
                $data->note = $note;     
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
        $track = '';
        $updateData =[];
        try
        {
            // declare variable set
            if (isset($request['id_cr'])) {$idCr = $request['id_cr'];}
            if (isset($request['track_status'])) {$track = $request['track_status'];}
            if (isset($request['status']) && $request['status']!='' ) {$updateData['status'] = $request['status'];}
            if (isset($request['pic_id']) && $request['pic_id']!='' ) {$updateData['pic_id'] = $request['pic_id'];}
            if (isset($request['pic_name']) && $request['pic_name']!='' ) {$updateData['pic_name'] = $request['pic_name'];}
            if (isset($request['note']) && $request['note']!='' ) {$updateData['note'] = $request['note'];}
       
            DB::table('transaction_cr_track_status')
            ->where('id_cr','=',$idCr)
            ->where('track','=',$track)
            ->update($updateData);

            return $updateData;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}
