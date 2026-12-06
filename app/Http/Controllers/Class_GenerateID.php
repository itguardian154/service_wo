<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// package external
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Carbon\Carbon;

class Class_GenerateID extends Controller
{
    public function getIDWORequest($request)
    {
        $valueReqeust = $request['value'];
        $id='-';
        $prefix = 'WO-'.$valueReqeust.'-'.date('ymd');
        $prefixSubs = substr($prefix,0,11);

        $count = DB::table('transaction_wo_mst')
        ->select(DB::raw('COUNT(ID) as count'))
        ->where('id_wo','like','%'.$prefixSubs.'%')
        ->first();
        $formattedNumber = str_pad($count->count, 6, '0', STR_PAD_LEFT);
      
        $id = $prefix.'-'.$formattedNumber;
        return $id;
    }

    public function getIDCRRequest($request)
    {
        $valueReqeust = $request['value'];
        $id='-';
        $prefix = 'CR-'.$valueReqeust.'-'.date('ymd');
        $prefixSubs = substr($prefix,0,11);

        $count = DB::table('transaction_cr_mst')
        ->select(DB::raw('COUNT(ID) as count'))
        ->where('id_cr','like','%'.$prefixSubs.'%')
        ->first();
        $formattedNumber = str_pad($count->count, 6, '0', STR_PAD_LEFT);
      
        $id = $prefix.'-'.$formattedNumber;
        return $id;
    }
}
