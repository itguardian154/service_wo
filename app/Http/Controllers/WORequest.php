<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class WORequest extends Controller
{
    /**Created Request WO FROM
     * Get User Data Request From Service LOKAHR
     * Insert to Table Transaction WO MST
     * Insert to Table Transaction WO Detail (optional)
     * Insert to Table Transaction Track Status
     */
    public function requestWO($request)
    {
        try
        {
            DB::beginTransaction();
            // fill decclare variable reqeust
            $idKaryawan = $request['id_karyawan'];
            $idDept = $request['id_dept'];
            $departemen = $request['departemen'];
            $jobName = $request['job_name'];
            $jobDescription = $request['job_description'];
            $workLocation = $request['work_location'];
            $asset = $request['asset'];
            $workStarted = $request['work_started'];
            $workCompleted = $request['work_completed'];
            $priority = $request['priority'];
            $priorityOthers = $request['priority_others'];
            $expired = $request['expired'];
            $detailRequest = '';
            $urlPathImgProfile = '';
            if (isset($request['detail_request'])) {$detailRequest = $request['detail_request'];}
   
            $result=[];
            /**Service API FROM LOKARYAWAN 
             * Get ID User Request From Service 
            */
            $requestAPIService=[];
            $requestAPIService['id_karyawan']=$idKaryawan;
            $APIService = new API_Service();
            $result['get_APIService'] = $APIService->getDataKaryawan($requestAPIService);
            $dataKaryawan = $result['get_APIService'];
            // Access the inner array
            $innerArray = $dataKaryawan[0];
            // Retrieve values by keys
        
            $idDeptRequest = $innerArray['id_departemen'];
            $departemenRequest = $innerArray['departemen'];
            $idSubDeptRequest = $innerArray['id_departemen_sub'];
            $subDepartemenRequest = $innerArray['sub_departemen'];
            $nip = $innerArray['username'];
            $nameReqeust = $innerArray['name'];
            // #EndRegion
         
            $requestGenerateID=[];
            $requestGenerateID['value'] = $idDeptRequest;
            $classGenerateID = new Class_GenerateID(); 
            $idWo = $classGenerateID->getIDWORequest($requestGenerateID); // GET ID WO by Departemen
      
            // insert image job
            if($request->file('job_image') !=null) {
                // call class upload Image
                $classUploadImage = new Class_UploadImage();
                $urlPathImgProfile = $classUploadImage->uploadImageRequestWo($request->file('job_image'),$idWo);
            } 
    
            // Insert to Table Transaction WO MST
            $requestTransactionWoMst = [];
            $requestTransactionWoMst['id_wo'] = $idWo;
            $requestTransactionWoMst['years'] = Carbon::now()->format('Y');
            $requestTransactionWoMst['date_request'] = Carbon::now()->format('Y-m-d H:i:s');
            $requestTransactionWoMst['id_dept'] = $idDept;
            $requestTransactionWoMst['departemen'] = $departemen;
            $requestTransactionWoMst['sub_departemen'] = ''; 
            $requestTransactionWoMst['id_karyawan'] = $nip;
            $requestTransactionWoMst['name_request'] = $nameReqeust;
            $requestTransactionWoMst['id_dept_request'] = $idDeptRequest;
            $requestTransactionWoMst['departemen_request'] = $departemenRequest;
            $requestTransactionWoMst['id_sub_dept_request'] = $idSubDeptRequest;
            $requestTransactionWoMst['sub_departemen_request'] = $subDepartemenRequest;
            $requestTransactionWoMst['job_image'] = $urlPathImgProfile; 
            $requestTransactionWoMst['job_name'] = $jobName;
            $requestTransactionWoMst['job_description'] = $jobDescription;
            $requestTransactionWoMst['work_location'] = $workLocation;
            $requestTransactionWoMst['asset'] = $asset;
            $requestTransactionWoMst['priority'] = $priority;
            $requestTransactionWoMst['priority_others'] = $priorityOthers;
            $requestTransactionWoMst['expied'] = $expired;
            $classTransactionWoMst = new Class_TransactionWoMst();
    
            $result['insert_TransactionWoMst'] = $classTransactionWoMst->insert($requestTransactionWoMst); 
       
       
            $requestMasterStatusTracking=[];
            $requestMasterStatusTracking['is_dell'] ='0'; // 0=is active; 1=non active
            $classMasterStatusTracking = new Class_MasterStatusTracking();
            $result['get_MasterStatusTracking'] = $classMasterStatusTracking->show($requestMasterStatusTracking);
       
            $listMasterStatusTracking = null;
            $listMasterStatusTracking = $result['get_MasterStatusTracking'];
            $firstLoad = true;
            // Insert to Table Transaction Track Status
            if(isset($listMasterStatusTracking))
            {
                foreach($listMasterStatusTracking as $v)
                {
                    // Insert to Table Transaction Track Status
                    $requestTransactionTrackStatus=[];
                    $requestTransactionTrackStatus['id_wo'] = $idWo;
                    $requestTransactionTrackStatus['track'] = $v->id_status_tracking;
                   
                    if($firstLoad==true)
                    {
                        $firstLoad=false;
                        $requestTransactionTrackStatus['pic_id'] = $idKaryawan;
                        $requestTransactionTrackStatus['pic_name'] = $nameReqeust;
                        $requestTransactionTrackStatus['status'] = '1';
                    }
                    else
                    {
                        $requestTransactionTrackStatus['pic_id'] = '-';
                        $requestTransactionTrackStatus['pic_name'] = '-';
                    }
                    $classTransactionTrackStatus = new Class_TransactionTrackStatus();
                    $result['insert_TransactionTrackStatus'] = $classTransactionTrackStatus->insert($requestTransactionTrackStatus);
                }
                $result['insert_TransactionTrackStatus']='success';
            }
            
            if($detailRequest!='')
            {
                // Insert to Table Transaction WO Detail    
                $classTransactionWoDetail = new Class_TransactionWoDetail();
                $result['insert_TransactionWoDetail'] = $classTransactionWoDetail->insert($request); 
            }

            // insert history logs
            $requestWoLogs=[];
            $requestWoLogs['id_wo'] = $idWo;
            $requestWoLogs['user_id'] = $idKaryawan;
            $requestWoLogs['name'] = $nameReqeust;
            $requestWoLogs['activity'] = 'Request';
            $requestWoLogs['detail_act'] = 'Request WO Job Name : '. $jobName. ' untuk Departemen : '. $departemen;
            $classWoLogs = new Class_WOLogs();
            $result['insert_logs'] = $classWoLogs->insert($requestWoLogs);
            DB::commit();
            return $result;
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
        }
    }
    // #Endregion

    /**GET Request WO Transaction 
     * get Wo Request transaction only master ->menampilkan data master request WO
     * get Wo Request transaction with detail and track -> menampilkan data WO request by ID WO
    */
    // get Wo Request transaction only master
    public function getWORequestTransaction($request)
    {
        try
        {
            $departemen='';
            // WO IN
            // if HOD get ID DepartemenHOD
            if (isset($request['departemen'])) {$departemen = $request['departemen'];}

            if(strtoupper($departemen)=='MANAGEMENT')
            {
                $request['departemen'] = $this->getDepartemenHOD($request);
            }
            $departemen='';
            // WO OUT
            if (isset($request['departemen_request'])) {$departemen = $request['departemen_request'];}
            if(strtoupper($departemen)=='MANAGEMENT')
            {
                $request['departemen_request'] = $this->getDepartemenHOD($request);
            }
      
            $classTransactionWoMst = new Class_TransactionWoMst();
            $data = $classTransactionWoMst->show($request); 
            return $data;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    public function getDepartemenHOD($request)
    {
        $result=[];
        /**Service API FROM LOKARYAWAN 
         * Get ID User Request From Service 
        */
        if($request['username']=='1905') 
        {
            return 'Marketing & Partenership';
        }
        
        $requestAPIService=[];
        $requestAPIService['id_karyawan']=$request['username'];
        $APIService = new API_Service();
        $result['get_APIService'] = $APIService->getDataKaryawan($requestAPIService);
        $dataKaryawan = $result['get_APIService'];
        // Access the inner array
        $innerArray = $dataKaryawan[0];
        // Retrieve values by keys
        $idDepartemen = $innerArray['id_departemen'];
        $departemenRequest = $innerArray['departemen'];
        $subDepartemenRequest = $innerArray['sub_departemen'];
        $nip = $innerArray['username'];
        $nameReqeust = $innerArray['name'];
        // #EndRegion
        return $subDepartemenRequest;
    }
    
    // get Wo Request transaction with detail and track
    public function getWORequestTransactionWithDetail($request)
    {
        try
        {
            $data=[];
            $classTransactionWoMst = new Class_TransactionWoMst();
            $data['transaction'] = $classTransactionWoMst->show($request); 

            $classTransactionWoDetail = new Class_TransactionWoDetail();
            $data['detail'] = $classTransactionWoDetail->show($request); 

            $classTransactionTrackStatus = new Class_TransactionTrackStatus();
            $data['track_status'] = $classTransactionTrackStatus->show($request); 

            $request['order_by']='desc';
        
            $classWoLogs = new Class_WOLogs();
            $data['wo_logs'] = $classWoLogs->show($request); 

            return $data;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
    // #Endregion

    /**UPDATE Request WO */
    public function updateRequestWODraft($request)
    {
        try
        {
            DB::beginTransaction();   
            /**Service API FROM LOKARYAWAN 
             * Get ID User Request From Service 
            */
            $requestAPIService=[];
            $requestAPIService['id_karyawan'] = $request['id_karyawan'];
            $APIService = new API_Service();
            $result['get_APIService'] = $APIService->getDataKaryawan($requestAPIService);
            $dataKaryawan = $result['get_APIService'];
            // Access the inner array
            $innerArray = $dataKaryawan[0];
            // Retrieve values by keys
            $idDepartemen = $innerArray['id_departemen'];
            $departemen = $innerArray['departemen'];
            $subDepartemen = $innerArray['sub_departemen'];
            $nip = $innerArray['username'];
            $nameReqeust = $innerArray['name'];
            // #EndRegion
           
            $requestTransactionWoMst=[];
            $requestTransactionWoMst['id_wo'] = $request['id_wo'];
            $requestTransactionWoMst['id_dept'] = $request['id_dept'];
            $requestTransactionWoMst['departemen'] = $request['departemen'];
            $requestTransactionWoMst['job_name'] = $request['job_name'];
            $requestTransactionWoMst['job_description'] = $request['job_description'];
            $requestTransactionWoMst['work_location'] = $request['work_location'];
            $requestTransactionWoMst['asset'] = $request['asset'];
            $requestTransactionWoMst['priority'] = $request['priority'];
            $requestTransactionWoMst['priority_others'] = $request['priority_others'];
            $requestTransactionWoMst['expired'] = $request['expired'];
            $requestTransactionWoMst['track_status'] = $request['track_status']; 
            $requestTransactionWoMst['status'] = $request['status']; 

            $urlPathImg ='';
            // insert image job
            if($request['job_image'] !=null) {
                // call class upload Image
                $classUploadImage = new Class_UploadImage();
                $urlPathImg = $classUploadImage->uploadImageRequestWo($request['job_image'] ,$request['id_wo']);
                $requestTransactionWoMst['job_image'] = $urlPathImg;
            } 
            
            $classTransactionWoMst = new Class_TransactionWoMst(); // update table Transaction WO MST
            $result['update_transactionWoMst'] = $classTransactionWoMst->update($requestTransactionWoMst);
            
            $detailRequest = '';
            if (isset($request['detail_request'])) {$detailRequest = $request['detail_request'];}
            if($detailRequest!='')
            {
                // update table detail Transaction
            }
    
            $requestTransactionTrackStatus=[];
            $requestTransactionTrackStatus['id_wo'] = $request['id_wo'];
            $requestTransactionTrackStatus['track_status'] = $request['track_status'];
            $requestTransactionTrackStatus['status'] =  $request['status'];
            $requestTransactionTrackStatus['pic_id'] = $request['id_karyawan'];
            $requestTransactionTrackStatus['pic_name'] = $nameReqeust;
         
            $classTransactionTrackStatus = new Class_TransactionTrackStatus(); // update table Transaction Track Status
            $result['update_transactionTrackStatus'] = $classTransactionTrackStatus->update($requestTransactionTrackStatus);
        
            DB::commit();
            return $result;
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
        }
    }

    public function updateRequestWO($request)
    {
        try
        {
            DB::beginTransaction();   
            /**Service API FROM LOKARYAWAN 
             * Get ID User Request From Service 
            */
         
            $requestAPIService=[];
            $requestAPIService['id_karyawan'] = $request['id_karyawan'];
            $APIService = new API_Service();
            $result['get_APIService'] = $APIService->getDataKaryawan($requestAPIService);
            $dataKaryawan = $result['get_APIService'];
            // Access the inner array
            $innerArray = $dataKaryawan[0];
            // Retrieve values by keys
            $idDepartemen = $innerArray['id_departemen'];
            $departemen = $innerArray['departemen'];
            $subDepartemen = $innerArray['sub_departemen'];
            $nip = $innerArray['username'];
            $nameReqeust = $innerArray['name'];
            // #EndRegion
           
            $updateData =[];
            // Declare Variable Update
            if (isset($request['id_wo'])) {$updateData['id_wo'] = $request['id_wo'];}
            if (isset($request['id_sub_dept'])) {$updateData['id_sub_dept'] = $request['id_sub_dept'];}
            if (isset($request['sub_departemen'])) {$updateData['sub_departemen'] = $request['sub_departemen'];}
            
            if (isset($request['description_of_work_order'])) {$updateData['description_of_work_order'] = $request['description_of_work_order'];}
            if (isset($request['description_of_pic_id'])) {$updateData['description_of_pic_id'] = $request['description_of_pic_id'];}
            if (isset($request['description_of_pic_name'])) {$updateData['description_of_pic_name'] = $request['description_of_pic_name'];}
            if (isset($request['priority_others'])) {$updateData['priority_others'] = $request['priority_others'];}
            if (isset($request['work_started'])) {$updateData['work_started'] = $request['work_started'];}
            if (isset($request['work_completed'])) {$updateData['work_completed'] = $request['work_completed'];}
            if (isset($request['track_status'])) {$updateData['track_status'] = $request['track_status'];}
            if (isset($request['status'])) {$updateData['status'] = $request['status'];}

            $urlPathImg ='';
            // insert image job
            if (isset($request['description_of_image']))
            {
                // call class upload Image
                $classUploadImage = new Class_UploadImage();
                $urlPathImg = $classUploadImage->uploadImageResultWo($request['description_of_image'] ,$request['id_wo']);
                $updateData['description_of_image'] = $urlPathImg;
            } 
        
            $classTransactionWoMst = new Class_TransactionWoMst();
            $result['update_transactionWoMst'] = $classTransactionWoMst->update($updateData);
    
            $requestTransactionTrackStatus=[];
            $requestTransactionTrackStatus['id_wo'] = $request['id_wo'];
            $requestTransactionTrackStatus['track_status'] = $request['track_status'];
            $requestTransactionTrackStatus['status'] = $request['status'];
            $requestTransactionTrackStatus['pic_id'] = $request['id_karyawan'];
            $requestTransactionTrackStatus['pic_name'] = $nameReqeust;
            $requestTransactionTrackStatus['note'] = $request['note'];
             
            $classTransactionTrackStatus = new Class_TransactionTrackStatus();
            $result['update_transactionTrackStatus'] = $classTransactionTrackStatus->update($requestTransactionTrackStatus);    

            DB::commit();
            return $result;
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
    }
    }
    // #Endregion

    public function addJobDetail($request)
    {
        try
        {
            DB::beginTransaction();
            // fill decclare variable reqeust
            $idWo = ''; $idKaryawan=''; $subject=''; $detailJob=''; $file=''; 
            
            if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
            if (isset($request['id_karyawan'])) {$idKaryawan = $request['id_karyawan'];}
            if (isset($request['subject'])) {$subject = $request['subject'];}
            if (isset($request['detail_job'])) {$detailJob = $request['detail_job'];}
         
            $result=[];
            /**Service API FROM LOKARYAWAN 
             * Get ID User Request From Service 
            */
            $requestAPIService=[];
            $requestAPIService['id_karyawan']=$idKaryawan;
            $APIService = new API_Service();
            $result['get_APIService'] = $APIService->getDataKaryawan($requestAPIService);
            $dataKaryawan = $result['get_APIService'];
            // Access the inner array
            $innerArray = $dataKaryawan[0];
            // Retrieve values by keys
          
            $idDepartemen = $innerArray['id_departemen'];
            $departemenRequest = $innerArray['departemen'];
            $subDepartemenRequest = $innerArray['sub_departemen'];
            $nip = $innerArray['username'];
            $nameReqeust = $innerArray['name'];
            // #EndRegion
    
            // insert image job
            $urlPathImg='';
            
            if(isset($request['description_of_image'])) 
            {
                $files= $request['description_of_image'];
                
                // call class upload Image
                $classUploadImage = new Class_UploadImage();
                $urlPathImg = $classUploadImage->uploadImageRequestWoDetail($files,$idWo,$idKaryawan);
            }

            // Insert to Table Transaction WO Detail
            $RequestTransactionWoDetail = [];
            $RequestTransactionWoDetail['id_wo'] = $idWo;
            $RequestTransactionWoDetail['subject'] = $subject;
            $RequestTransactionWoDetail['description'] = $detailJob; 
            $RequestTransactionWoDetail['file'] = $urlPathImg;
            $RequestTransactionWoDetail['pic_id'] = $idKaryawan;
            $RequestTransactionWoDetail['pic_name'] = $nameReqeust;
       
            $classTransactionWoDetail = new Class_TransactionWoDetail();
            $result['insert_TransactionWoDetail'] = $classTransactionWoDetail->insert($RequestTransactionWoDetail); 

            // insert history logs
            $requestWoLogs=[];
            $requestWoLogs['id_wo'] = $idWo;
            $requestWoLogs['user_id'] = $idKaryawan;
            $requestWoLogs['name'] = $nameReqeust;
            $requestWoLogs['activity'] = 'Add Job Detail';
            $requestWoLogs['detail_act'] = 'Menambahkan Job Detail ID WO : '. $idWo;

            $classWoLogs = new Class_WOLogs();
          
            $result['insert_logs'] = $classWoLogs->insert($requestWoLogs);
            DB::commit();
            return $result;
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
        }
    }

    public function updateJobDetail($request)
    {
        try
        {
            DB::beginTransaction();
            // fill decclare variable reqeust
            $id=''; $idWo = ''; $idKaryawan=''; $subject=''; $detailJob=''; $file=''; 
            
            if (isset($request['id'])) {$id = $request['id'];}
            if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
            if (isset($request['id_karyawan'])) {$idKaryawan = $request['id_karyawan'];}
            if (isset($request['subject'])) {$subject = $request['subject'];}
            if (isset($request['detail_job'])) {$detailJob = $request['detail_job'];}
         
            $result=[];
            /**Service API FROM LOKARYAWAN 
             * Get ID User Request From Service 
            */
            $requestAPIService=[];
            $requestAPIService['id_karyawan']=$idKaryawan;
            $APIService = new API_Service();
            $result['get_APIService'] = $APIService->getDataKaryawan($requestAPIService);
            $dataKaryawan = $result['get_APIService'];
            // Access the inner array
            $innerArray = $dataKaryawan[0];
            // Retrieve values by keys
          
            $idDepartemen = $innerArray['id_departemen'];
            $departemenRequest = $innerArray['departemen'];
            $subDepartemenRequest = $innerArray['sub_departemen'];
            $nip = $innerArray['username'];
            $nameReqeust = $innerArray['name'];
            // #EndRegion

            $requestGenerateID=[];
            $requestGenerateID['value'] = $idDepartemen;
            $classGenerateID = new Class_GenerateID(); 
            $idWo = $classGenerateID->getIDWORequest($requestGenerateID); // GET ID WO by Departemen
    
            // insert image job
            $urlPathImg='';
            if($request->file('file') !=null) {
                // call class upload Image
                $classUploadImage = new Class_UploadImage();
                $urlPathImg = $classUploadImage->uploadImageRequestWoDetail($request->file('file'),$idWo,$idKaryawan);
            } 
            
            // Insert to Table Transaction WO Detail
            $RequestTransactionWoDetail = [];
            $RequestTransactionWoDetail['id'] = $id;
            $RequestTransactionWoDetail['id_wo'] = $idWo;
            $RequestTransactionWoDetail['subject'] = $subject;
            $RequestTransactionWoDetail['description'] = $detailJob; 
            $RequestTransactionWoDetail['file'] = $urlPathImg;
            $RequestTransactionWoDetail['pic_id'] = $idKaryawan;
            $RequestTransactionWoDetail['pic_name'] = $nameReqeust;
           
            $classTransactionWoDetail = new Class_TransactionWoDetail();
            $result['insert_TransactionWoDetail'] = $classTransactionWoDetail->update($RequestTransactionWoDetail); 

            // insert history logs
            $requestWoLogs=[];
            $requestWoLogs['id_wo'] = $idWo;
            $requestWoLogs['user_id'] = $idKaryawan;
            $requestWoLogs['name'] = $nameReqeust;
            $requestWoLogs['activity'] = 'Update Job Detail';
            $requestWoLogs['detail_act'] = 'Melakukan Update Job Detail ID WO : '. $idWo. ' nomor ID : '. $id;

            $classWoLogs = new Class_WOLogs();
          
            $result['insert_logs'] = $classWoLogs->insert($requestWoLogs);
            DB::commit();
            return $result;
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
        }
    }
    
}
