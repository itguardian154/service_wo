<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Service_WOReport extends Controller
{
    /**GET REPORT WO TRANSACTION
     * PARAM REQUEST : 
     * id_wo, years, date_request, departemen, sub_departemen, id_karyawan, name_request, job_name, priority, expired
     */
    public function getWOReport(Request $request)
    {
        try
        {
            $idWo = '';
            if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
    
            // without Detail
            if($idWo!='')
            {
             
                $woReport = new WOReport();
                $data = $woReport->getWOReportWithDetail($request); 

                $result = response()->json([
                    'status' => 'success',
                    'message' => 'Get Report Work Order Successfuly',
                    'data' => $data,
                ]);
            }
            else
            {
                $woReport = new WOReport();
                $data = $woReport->getWOReport($request); 

                $result = response()->json([
                    'status' => 'success',
                    'message' => 'Get Report Work Order Successfuly',
                    'data' => $data
                ]);
            }

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    
}
