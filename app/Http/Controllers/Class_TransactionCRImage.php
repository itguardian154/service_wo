<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\transaction_cr_image;
use Carbon\Carbon;
use DateTime;

class Class_TransactionCRImage extends Controller
{
   /**
     * Read table Transaction CR Detail
     */
    public function show($request)
    {
        // set value variable
        $idCr = ''; $idSession=''; $subject=''; $description='';
      
        // declare variable set
        if (isset($request['id_cr']) && $request['id_cr']!='' ) {$idCr = $request['id_cr'];}
        if (isset($request['id_session']) && $request['id_session']!='' ) {$idSession = $request['id_session'];} if (isset($request['subject']) && $request['subject']!='' ) {$subject = $request['subject'];}
        if (isset($request['description']) && $request['description']!='' ) {$description = $request['description'];}

        try
        {
            $urlServer = config('app.apiLocal');
            $data_ = DB::table('transaction_cr_image');

            $data_->select('id','id_cr','id_session','title', 'description',
            DB::raw("CONCAT('".$urlServer."storage/creative_request_master/',file) as file"),
            'reff','created_at','updated_at');
            if($idCr!='') 
            {
                $data_->where('id_cr',$idCr);
            }
            if($idSession!='') 
            {
                $data_->where('id_session',$idSession);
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
     * Create table Transaction CR Detail
     */
    public function insert($request)
    {
        // set value variable
        $idCr = '-'; $idSession=''; $title='-'; $description='-'; $file='-'; $reff='-'; 
        
        // declare variable set
        if (isset($request['id_cr']) && $request['id_cr']!='' ) {$idCr = $request['id_cr'];}
        if (isset($request['id_session']) && $request['id_session']!='' ) {$idSession = $request['id_session'];}
        if (isset($request['title']) && $request['title']!='' ) {$title = $request['title'];}
        if (isset($request['description']) && $request['description']!='' ) {$description = $request['description'];}
        if (isset($request['file']) && $request['file']!='' ) {$file = $request['file'];}
        if (isset($request['reff']) && $request['reff']!='' ) {$reff = $request['reff'];}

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
                $data = new transaction_cr_image();
                $data->id_cr = $idCr;
                $data->id_session = $idSession;
                $data->title = $title;
                $data->description = $description;
                $data->file = $file;
                $data->reff = $reff;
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
            if (isset($request['id']) && $request['id']!='') {$id = $request['id'];}
            if (isset($request['id_cr']) && $request['id_cr']!='') {$updateData['id_cr'] = $request['id_cr'];}
            if (isset($request['title']) && $request['title']!='') {$updateData['title'] = $request['title'];}
            if (isset($request['description']) && $request['description']!='') {$updateData['description'] = $request['description'];}
            if (isset($request['file']) && $request['file']!='') {$updateData['file'] = $request['file'];}
            if (isset($request['reff']) && $request['reff']!='') {$updateData['reff'] = $request['reff'];}

            DB::table('transaction_cr_image')
            ->where('id','=',$id)
            ->update($updateData);
     
            return 'success';
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}
