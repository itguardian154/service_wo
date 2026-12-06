<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\log_activity;

class Class_LogActivity extends Controller
{
    public function insert($request)
    { 
        $tipe = $request['tipe'];
        $menu = $request['menu'];
        $module = $request['module'];
        $keterangan = $request['keterangan'];
        $pic = $request['pic'];
        try
        {
            $data = new log_activity();
            $data->tipe = $tipe;
            $data->menu = $menu;
            $data->module = $module;
            $data->keterangan = $keterangan;
            $data->pic = $pic;
            $data->save();
        } catch (\Exception $ex) {
            return $ex;
        }
   }
}
