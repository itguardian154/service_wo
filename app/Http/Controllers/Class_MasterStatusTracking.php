<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Class_MasterStatusTracking extends Controller
{

    /**
     * Read table
     */
    public function show($request)
    {
        // set value variable
        $isDell = '';

        // declare variable set
        if (isset($request['is_dell'])) {$isDell = $request['is_dell'];}

        try
        {
            $data_ = DB::table('master_status_tracking')
            ->select('id_status_tracking','tracking','note')
            ->where('isDell',$isDell); // 0=active; 1=nonActive;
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
}
