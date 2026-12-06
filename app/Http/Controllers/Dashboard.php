<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Dashboard extends Controller
{

    public function getWoInMonth($request) // custom
    {
        try
        {
            // set value variable
            $idDept=''; $departemen=''; $status='';
            // declare variable set
            if (isset($request['id_dept'])) {$idDept = $request['id_dept'];}
            if (isset($request['departemen'])) {$departemen = $request['departemen'];}
            if (isset($request['status'])) {$status = $request['status'];}

            $rangeStart = Carbon::now()->startOfMonth()->format('Y-m-d');
            $rangeEnd = Carbon::now()->endOfMonth()->format('Y-m-d');

            $result=[];
            $percentage= 0;
            $val1 =0; $val2=0; $val3=0; $val4=0;
            $data_ = DB::table('transaction_wo_mst')
            ->select(DB::raw('COUNT(ID) as total'))
            ->where('track_status','5')
            ->where('status','1');
            if($rangeStart!='' || $rangeEnd!='')
            {
               $data_->whereBetween('date_request', array($rangeStart." 00:00:00", $rangeEnd." 23:59:59"));
            }
            if($status=='1') //WO In
            {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
                   $data_->groupBy('id_dept');
               }
               if($departemen!='')
               {
                   $data_->where('departemen',$departemen);
                   $data_->groupBy('departemen');
               }
               
            }
            if($status=='2') //WO Out
            {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                   $data_->groupBy('id_dept_request');
               }
               if($departemen!='')
               {
                   $data_->where('departemen_request',$departemen);
                   $data_->groupBy('departemen_request');
               }
            }
            $value_ = $data_->first();
            if($value_!=null)
            {
               $percentage = $percentage + $value_->total;
               $val1 = $value_->total;
            }

            $statusTrack=['3','4'];
            $data_ = DB::table('transaction_wo_mst')
            ->select(DB::raw('COUNT(ID) as total'))
            ->whereIn('track_status',$statusTrack);
            if($rangeStart!='' || $rangeEnd!='')
            {
               $data_->whereBetween('date_request', array($rangeStart." 00:00:00", $rangeEnd." 23:59:59"));
            }
            if($status=='1') //WO In
            {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
                   $data_->groupBy('id_dept');
               }
               if($departemen!='')
               {
                   $data_->where('departemen',$departemen);
                   $data_->groupBy('departemen');
               }
            }
            if($status=='2') //WO Out
            {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                   $data_->groupBy('id_dept_request');
               }
               if($departemen!='')
               {
                   $data_->where('departemen_request',$departemen);
                   $data_->groupBy('departemen_request');
               }
            }
            $value_ =  $data_->first();
            if($value_!=null)
            {
               $percentage = $percentage + $value_->total;
               $val2 = $value_->total;
            }

            $statusTrack=['2','0']; // cancel
            $statusWhere=['9','2'];
            $data_ = DB::table('transaction_wo_mst')
            ->select(DB::raw('COUNT(ID) as total'))
            ->whereIn('track_status',$statusTrack)
            ->whereIn('status',$statusWhere);
            if($rangeStart!='' || $rangeEnd!='')
            {
               $data_->whereBetween('date_request', array($rangeStart." 00:00:00", $rangeEnd." 23:59:59"));
            }
            if($status=='1') //WO In
            {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
                   $data_->groupBy('id_dept');
               }
               if($departemen!='')
               {
                   $data_->where('departemen',$departemen);
                   $data_->groupBy('departemen');
               }
            }
            if($status=='2') //WO Out
            {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                   $data_->groupBy('id_dept_request');
               }
               if($departemen!='')
               {
                   $data_->where('departemen_request',$departemen);
                   $data_->groupBy('departemen_request');
               }
            }
            $value_ = $data_->first();
            if($value_!=null)
            {
               $percentage = $percentage + $value_->total;
               $val3=$value_->total;
            }
      
            $data_ = DB::table('transaction_wo_mst')
            ->select(DB::raw('COUNT(ID) as total'))
            ->where('track_status','0');
            if($rangeStart!='' || $rangeEnd!='')
            {
               $data_->whereBetween('date_request', array($rangeStart." 00:00:00", $rangeEnd." 23:59:59"));
            }
            if($status=='1') //WO In
            {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
                   $data_->groupBy('id_dept');
               }
               if($departemen!='')
               {
                   $data_->where('departemen',$departemen);
                   $data_->groupBy('departemen');
               }
            }
            if($status=='2') //WO Out
            {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                   $data_->groupBy('id_dept_request');
               }
               if($departemen!='')
               {
                   $data_->where('departemen_request',$departemen);
                   $data_->groupBy('departemen_request');
               }
            }
            $data_->groupBy('departemen_request');
            $value_ = $data_->first();
            if($value_!=null)
            {
               $percentage = $percentage + $value_->total;
               $val4=$value_->total;  
            }
            if($val1!=0)
            {
               $result['case_closed'] = ($val1/$percentage)*100;
            }
            else
            {
               $result['case_closed'] = 0;
            }

            if($val2!=0)
            {
               $result['in_progress'] = ($val2/$percentage)*100;
            }
            else
            {
               $result['in_progress'] = 0;
            }
           
            if($val3!=0)
            {
               $result['cancel'] = ($val3/$percentage)*100;
            }
            else
            {
               $result['cancel'] = 0;
            }
           
            if($val4!=0)
            {
               $result['no_action'] =  ($val4/$percentage)*100;
            }
            else
            {
               $result['no_action'] = 0;
            }
         
            return $result;
         
        } catch (\Exception $ex) {
            return $ex;
        }
    }

     public function getWoPercentageStatus($request) // custom
     {
         try
         {
             // set value variable
             $idDept=''; $departemen=''; $status='';
             // declare variable set
             if (isset($request['id_dept'])) {$idDept = $request['id_dept'];}
             if (isset($request['departemen'])) {$departemen = $request['departemen'];}
             if (isset($request['status'])) {$status = $request['status'];}

             $result=[];
             $percentage= 0;
             $val1 =0; $val2=0; $val3=0; $val4=0;
             $data_ = DB::table('transaction_wo_mst')
             ->select(DB::raw('COUNT(ID) as total'))
             ->where('track_status','5') // case closed
             ->where('status','1');
             if($status=='1') //WO In
             {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
                   $data_->groupBy('id_dept');
               }
                if($departemen!='')
                {
                    $data_->where('departemen',$departemen);
                    $data_->groupBy('departemen');
                }
             }
             if($status=='2') //WO Out
             {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                   $data_->groupBy('id_dept_request');
               }
                if($departemen!='')
                {
                    $data_->where('departemen_request',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             $value_ = $data_->first();
             if($value_!=null)
             {
                $percentage = $percentage + $value_->total;
                $val1 = $value_->total;
             }

             $statusTrack=['3','4']; // in progress & executed
             $data_ = DB::table('transaction_wo_mst')
             ->select(DB::raw('COUNT(ID) as total'))
             ->whereIn('track_status',$statusTrack);
             if($status=='1') //WO In
             {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
                   $data_->groupBy('id_dept');
               }
                if($departemen!='')
                {
                    $data_->where('departemen',$departemen);
                    $data_->groupBy('departemen');
                }
             }
             if($status=='2') //WO Out
             {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                   $data_->groupBy('id_dept_request');
               }
                if($departemen!='')
                {
                    $data_->where('departemen_request',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             $value_ =  $data_->first();
             if($value_!=null)
             {
                $percentage = $percentage + $value_->total;
                $val2 = $value_->total;
             }
 
             $statusTrack=['2','0']; // cancel
             $statusWhere=['9','2'];
             $data_ = DB::table('transaction_wo_mst')
             ->select(DB::raw('COUNT(ID) as total'))
             ->whereIn('track_status',$statusTrack)
             ->whereIn('status',$statusWhere);
             if($status=='1') //WO In
             {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
                   $data_->groupBy('id_dept');
               }
                if($departemen!='')
                {
                    $data_->where('departemen',$departemen);
                    $data_->groupBy('departemen');
                }
             }
             if($status=='2') //WO Out
             {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                   $data_->groupBy('id_dept_request');
               }
                if($departemen!='')
                {
                    $data_->where('departemen_request',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             $value_ = $data_->first();
       
             if($value_!=null)
             {
                $percentage = $percentage + $value_->total;
                $val3=$value_->total;
             }
       
             $data_ = DB::table('transaction_wo_mst')
             ->select(DB::raw('COUNT(ID) as total'))
             ->where('track_status','0');
             if($status=='1') //WO In
             {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
                   $data_->groupBy('id_dept');
               }
                if($departemen!='')
                {
                    $data_->where('departemen',$departemen);
                    $data_->groupBy('departemen');
                }
             }
             if($status=='2') //WO Out
             {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                   $data_->groupBy('id_dept_request');
               }
                if($departemen!='')
                {
                    $data_->where('departemen_request',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             $data_->groupBy('departemen_request');
             $value_ = $data_->first();
             if($value_!=null)
             {
                $percentage = $percentage + $value_->total;
                $val4=$value_->total;  
             }

             $result['case_closed'] = ($val1/$percentage)*100;
             $result['in_progress'] = ($val2/$percentage)*100;
             $result['cancel'] = ($val3/$percentage)*100;
             $result['no_action'] =  ($val4/$percentage)*100;
             return $result;
         } catch (\Exception $ex) {
             return $ex;
         }
     }

     
     public function woByDept($request) // custom
     {
         try
         {
             // set value variable
             $idDept=''; $departemen=''; $status=''; $rangeStart=''; $rangeEnd='';
             // declare variable set
             if (isset($request['id_dept'])) {$idDept = $request['id_dept'];}
             if (isset($request['departemen'])) {$departemen = $request['departemen'];}
             if (isset($request['status'])) {$status = $request['status'];}
             if (isset($request['by_departemen_range_start'])) {$rangeStart = $request['by_departemen_range_start'];}
             if (isset($request['by_departemen_range_end'])) {$rangeEnd = $request['by_departemen_range_end'];}
         
             $result=[];
             $data_ = DB::table('transaction_wo_mst')
             ->select('departemen','departemen_request',DB::raw('COUNT(ID) as total'))
             ->where('track_status','5')
             ->where('status','1');

             if($rangeStart!='' || $rangeEnd!='')
             {
                $data_->whereBetween('date_request', array($rangeStart." 00:00:00", $rangeEnd." 23:59:59"));
             }
             if($status=='1') //WO In
             {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
               }
                if($departemen!='')
                {
                    $data_->where('departemen',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             if($status=='2') //WO Out
             {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                  
               }
                if($departemen!='')
                {
                    $data_->where('departemen_request',$departemen);
                  //   $data_->groupBy('departemen_request');
                }
             }
             $result['case_close'] = $data_->get();
            
             $statusTrack=['3','4'];
             $data_ = DB::table('transaction_wo_mst')
             ->select('departemen','departemen_request',DB::raw('COUNT(ID) as total'))
             ->whereIn('track_status',$statusTrack);
             if($rangeStart!='' || $rangeEnd!='')
             {
                $data_->whereBetween('date_request', array($rangeStart." 00:00:00", $rangeEnd." 23:59:59"));
             }
             if($status=='1') //WO In
             {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
               }
                if($departemen!='')
                {
                    $data_->where('departemen',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             if($status=='2') //WO Out
             {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                  
               }
                if($departemen!='')
                {
                    $data_->where('departemen_request',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             $result['in_progress'] = $data_->get();

             $statusTrack=['2','9'];
             $data_ = DB::table('transaction_wo_mst')
             ->select('departemen','departemen_request',DB::raw('COUNT(ID) as total'))
             ->whereIn('status',$statusTrack);

             if($rangeStart!='' || $rangeEnd!='')
             {
                $data_->whereBetween('date_request', array($rangeStart." 00:00:00", $rangeEnd." 23:59:59"));
             }
             if($status=='1') //WO In
             {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
               }
                if($departemen!='')
                {
                    $data_->where('departemen',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             if($status=='2') //WO Out
             {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                  
               }
                if($departemen!='')
                {
                    $data_->where('departemen_request',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             $result['cancel'] = $data_->get();
     
             $data_ = DB::table('transaction_wo_mst')
             ->select('departemen','departemen_request',DB::raw('COUNT(ID) as total'))
             ->where('track_status','0');
             if($rangeStart!='' || $rangeEnd!='')
             {
                $data_->whereBetween('date_request', array($rangeStart." 00:00:00", $rangeEnd." 23:59:59"));
             }
             if($status=='1') //WO In
             {
               if($idDept!='')
               {
                   $data_->where('id_dept',$idDept);
               }
                if($departemen!='')
                {
                    $data_->where('departemen',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             if($status=='2') //WO Out
             {
               if($idDept!='')
               {
                   $data_->where('id_dept_request',$idDept);
                   $data_->groupBy('id_dept_request');
               }
                if($departemen!='')
                {
                    $data_->where('departemen_request',$departemen);
                    $data_->groupBy('departemen_request');
                }
             }
             $result['draft'] = $data_->get();

             return $result;
         } catch (\Exception $ex) {
             return $ex;
         }
     }

     public function getWoProgressByPerson($request) // custom
     {
         try
         {
            // set value variable
             $idDept=''; $departemen='';
             // declare variable set
             if (isset($request['id_dept'])) {$idDept = $request['id_dept'];}
             if (isset($request['departemen'])) {$departemen = $request['departemen'];}
         
             $result=[];
             $listWo = DB::table('transaction_wo_mst')
             ->select('id_wo')
             ->where('track_status','3')
             ->where('status','4')
             ->where('id_dept',$idDept)
            //  ->where('departemen',$departemen)
             ->get()->pluck('id_wo')->toArray();
         
             $data_ = DB::table('transaction_track_status')
             ->select('id_wo','pic_name',DB::raw('COUNT(ID) as total'))
             ->where('track','3')
             ->where('status','4')
             ->whereIn('id_wo',$listWo)
             ->groupBy('pic_id');

             $result = $data_->get();
             return $result;
         } catch (\Exception $ex) {
             return $ex;
         }
     }

     public function getWoExecuteByPerson($request) // custom
     {
         try
         {
             // set value variable
             $idDept=''; $departemen='';
             // declare variable set
             if (isset($request['id_dept'])) {$idDept = $request['id_dept'];}
             if (isset($request['departemen'])) {$departemen = $request['departemen'];}
         
             $result=[];
             $listWo = DB::table('transaction_wo_mst')
             ->select('id_wo')
             ->where('track_status','3')
             ->where('status','1')
             ->where('id_dept',$idDept)
            //  ->where('departemen',$departemen)
             ->groupBy('departemen_request')
             ->get()->pluck('id_wo')->toArray();

             $data_ = DB::table('transaction_track_status')
             ->select('id_wo','pic_name',DB::raw('COUNT(ID) as total'))
             ->where('track','3')
             ->where('status','1')
             ->whereIn('id_wo',$listWo)
             ->groupBy('pic_id');

             $result = $data_->get();
             return $result;
         } catch (\Exception $ex) {
            dd($ex);
             return $ex;
         }
     }


}
