<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class Serivce_Dashboard extends Controller
{
    /**GET DASHBOARD
     */
    public function getDashboard(Request $request)
    {
        try
        {
            
            $departemen='';
            // if HOD get ID DepartemenHOD
            if (isset($request['departemen'])) {$departemen = $request['departemen'];}
            if(strtoupper($departemen)=='MANAGEMENT')
            {
                $WORequest = new WORequest();
                $request['departemen'] = $WORequest->getDepartemenHOD($request);

            }

            $requestPercentageByStatus=[];
            $requestPercentageByStatus['id_dept'] = $request['id_dept'];
            $requestPercentageByStatus['departemen'] = $request['departemen'];
            $requestPercentageByStatus['status'] = $request['percentage_by_status'];

            $dashboard = new Dashboard();
            $totPercentageWOStatus = $dashboard->getWoPercentageStatus($requestPercentageByStatus);


            $requestWoDept=[];
            $requestWoDept['id_dept'] = $request['id_dept'];
            $requestWoDept['departemen'] = $request['departemen'];
            $requestWoDept['status'] = $request['wo_by_departemen'];
            $requestWoDept['by_departemen_range_start'] = $request['by_departemen_range_start'];
            $requestWoDept['by_departemen_range_end'] = $request['by_departemen_range_end'];
        
            $dashboard = new Dashboard();
            $totWoDept = $dashboard->woByDept($requestWoDept);

            $requestWoMonth=[];
            $requestWoMonth['id_dept'] = $request['id_dept'];
            $requestWoMonth['departemen'] = $request['departemen'];
            $requestWoMonth['month'] = Carbon::now()->format('Y-m');
            $requestWoMonth['status'] = $request['wo_by_month'];
        
            $dashboard = new Dashboard();
            $totWoMonth = $dashboard->getWoInMonth($requestWoMonth);

            $requestProgressByPerson=[];
            $requestProgressByPerson['id_dept'] = $request['id_dept'];
            $requestProgressByPerson['departemen'] = $request['departemen'];
            $dashboard = new Dashboard();
            $totProgresByPerson = $dashboard->getWoProgressByPerson($requestProgressByPerson);

            $requestExecuteByPerson=[];
            $requestExecuteByPerson['id_dept'] = $request['id_dept'];
            $requestExecuteByPerson['departemen'] = $request['departemen'];
            $dashboard = new Dashboard();
            $totExecuteByPerson = $dashboard->getWoExecuteByPerson($requestExecuteByPerson);
    
            $result = response()->json([
                'status' => 'success',
                'message' => 'Get Dashboard Successfuly',
                'work_order_percentage_status' => $totPercentageWOStatus,
                'total_work_order_departemen' => $totWoDept,
                'total_work_order_month' => $totWoMonth,
                'total_progress_by_person' => $totProgresByPerson,
                'total_execute_by_person' => $totExecuteByPerson
            ]);

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}
