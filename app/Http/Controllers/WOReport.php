<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WOReport extends Controller
{
/**GET Request WO Report 
 * get Wo Request transaction only master ->menampilkan data master request WO
 * get Wo Request transaction with detail and track -> menampilkan data WO request by ID WO
*/
    // get Wo Request Report only master
    public function getWOReport($request)
    {
        try
        {
            $classTransactionWoMst = new Class_ReportWoMst();
            $data = $classTransactionWoMst->show($request); 
            return $data;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    // get Wo Request Report with detail and track
    public function getWOReportWithDetail($request)
    {
        try
        {
            $data=[];
            $classTransactionWoMst = new Class_ReportWoMst();
            $data['transaction'] = $classTransactionWoMst->show($request); 

            $classTransactionWoDetail = new Class_ReportWoDetail();
            $data['detail'] = $classTransactionWoDetail->show($request); 

            $classTransactionTrackStatus = new Class_ReportTrackStatus();
            $data['track_status'] = $classTransactionTrackStatus->show($request); 
            
            return $data;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
// #Endregion
}
