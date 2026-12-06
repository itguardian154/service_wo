<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\log_cron;

class Class_LogCron extends Controller
{
    public function insert($request)
    { 
        $_class = $request['class'];
        $_status = $request['status'];
        $_report = $request['report'];
        try
        {
            $data = new log_cron();
            $data->class = $_class;
            $data->status = $_status;
            $data->report = $_report;
            $data->save();
        } catch (\Exception $ex) {
            return $ex;
        }
   }
}
