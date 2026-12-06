<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class CRRequest extends Controller
{
    public function requestCR($request)
    {
        try
        {
            $result=[];
        
            if ($request->hasFile('file_upload') && $request->filled('id_session_file_upload')) 
            {
              $result['upload_image'] = $this->insertImageCR($request);
            }

            DB::beginTransaction();
            // fill decclare variable reqeust
            $idKaryawan=''; $dateRequest=''; $idDepartemen=''; $departemen=''; $idDepartemenRequest=''; $departemenRequest=''; $idSubDeptRequest=''; $subDepartemenRequest=''; 
            $requestName=''; $email=''; $telephone=''; $goals=''; $items=''; $description=''; $dateOfUse=''; $kontent=''; $status='';
            $fileUpload=''; $idSeesionFileUpload='';

            if (isset($request['id_karyawan']) && $request['id_karyawan']!='') {$idKaryawan = $request['id_karyawan'];}
            else{return 'id_karyawan not found';}
            if (isset($request['id_departemen']) && $request['id_departemen']!='') {$idDepartemen = $request['id_departemen'];}
            if (isset($request['departemen']) && $request['departemen']!='') {$departemen = $request['departemen'];}
            if (isset($request['email']) && $request['email']!='') {$email = $request['email'];}
            if (isset($request['telephone']) && $request['telephone']!='') {$telephone = $request['telephone'];}
            if (isset($request['goals']) && $request['goals']!='') {$goals = $request['goals'];}
            if (isset($request['items']) && $request['items']!='') {$items = $request['items'];}
            if (isset($request['description']) && $request['description']!='') {$description = $request['description'];}
            if (isset($request['date_of_use']) && $request['date_of_use']!='') {$dateOfUse = $request['date_of_use'];}
            if (isset($request['kontent']) && $request['kontent']!='') {$kontent = $request['kontent'];}
            if (isset($request['file_upload']) && $request['file_upload']!='') {$fileUpload = $request['file_upload'];}
            if (isset($request['id_session_file_upload']) && $request['id_session_file_upload']!='') {$idSeesionFileUpload = $request['id_session_file_upload'];}
       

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
        
            $idDepartemenRequest = $innerArray['id_departemen'];
            $departemenRequest = $innerArray['departemen'];
            $idSubDeptRequest = $innerArray['id_departemen_sub'];
            $subDepartemenRequest = $innerArray['sub_departemen'];
            $nip = $innerArray['username'];
            $requestName = $innerArray['name'];
            // #EndRegion

            $requestGenerateID=[];
            $requestGenerateID['value'] = $idDepartemenRequest;
            $classGenerateID = new Class_GenerateID(); 
            $idCR = $classGenerateID->getIDCRRequest($requestGenerateID); // GET ID CR by Departemen
   
            // Insert to Table Transaction CR MST
            $requestClass = [];
            $requestClass['id_cr'] = $idCR;
            $requestClass['years'] = Carbon::now()->format('Y');
            $requestClass['date_request'] = Carbon::now()->format('Y-m-d H:i:s');
            $requestClass['id_departemen'] = $idDepartemen;
            $requestClass['departemen'] = $departemen;
            $requestClass['id_departemen_request'] = $idDepartemenRequest; 
            $requestClass['departemen_request'] = $departemenRequest;
            $requestClass['id_sub_departemen_request'] = $idSubDeptRequest;
            $requestClass['sub_departemen_request'] = $subDepartemenRequest;
            $requestClass['id_karyawan'] = $nip;
            $requestClass['request_name'] = $requestName;
            $requestClass['email'] = $email;
            $requestClass['telephone'] = $telephone;
            $requestClass['goals'] = $goals; 
            $requestClass['items'] = $items;
            $requestClass['description'] = $description;
            $requestClass['date_of_use'] = $dateOfUse;
            $requestClass['kontent'] = $kontent;
       
            $classTransactionCRMst = new Class_TransactionCRMst();
            $result['insert_TransactionCRMst'] = $classTransactionCRMst->insert($requestClass); 
      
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
                    $requestTransactionTrackStatus['id_cr'] = $idCR;
                    $requestTransactionTrackStatus['track'] = $v->id_status_tracking;
                   
                    if($firstLoad==true)
                    {
                        $firstLoad=false;
                        $requestTransactionTrackStatus['pic_id'] = $idKaryawan;
                        $requestTransactionTrackStatus['pic_name'] = $requestName;
                        $requestTransactionTrackStatus['status'] = '1';
                    }
                    else
                    {
                        $requestTransactionTrackStatus['pic_id'] = '-';
                        $requestTransactionTrackStatus['pic_name'] = '-';
                    }
                    $classTransactionTrackStatus = new Class_TransactionCRTrackStatus();
                    $result['insert_TransactionTrackStatus'] = $classTransactionTrackStatus->insert($requestTransactionTrackStatus);
                }
                $result['insert_TransactionTrackStatus']='success';
            }

            // get data transaction CR Image
            $requestClass = [];
            $requestClass['id_session'] = $idSeesionFileUpload;
            $classRequest = new Class_TransactionCRImage();
            $result['get_TransactionCRImage'] = $classRequest->show($requestClass);
        
            if($result['get_TransactionCRImage']!=null)
            {
                $listFileUpload = $result['get_TransactionCRImage'];
                foreach($listFileUpload as $v)
                {
                
                    // update transaction CR Image
                    $requestClass = [];
                    $requestClass['id'] = $v->id;
                    $requestClass['id_cr'] = $idCR;
                    $classTransactionCRMst = new Class_TransactionCRImage();        
                    $result['update_TransactionCRImage'] = $classTransactionCRMst->update($requestClass);
                }    
            }
      
            // insert history logs
            $requestClass=[];
            $requestClass['id_cr'] = $idCR;
            $requestClass['user_id'] = $idKaryawan;
            $requestClass['name'] = $requestName;
            $requestClass['activity'] = 'Request';
            $requestClass['detail_act'] = 'Request CR dari Departemen : '. $departemenRequest;
            $resultClass = new Class_CRLogs();
            $result['insert_logs'] = $resultClass->insert($requestClass);

            DB::commit();
            return $result;
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
        }
    }

   public function insertImageCR($request)
    {
        try {
            $results = [];
            $randomNumber = rand(1000, 9999);
            $classUploadImage = new Class_UploadImage();
            $classRequest = new Class_TransactionCRImage();
    
            // Pastikan file_upload adalah array
            $files = is_array($request['file_upload']) ? $request['file_upload'] : [$request['file_upload']];
      
            foreach ($files as $index => $file) {
                $fileRandom = $randomNumber . '-' . $index;
    
                // Upload image
                $urlPathImg = $classUploadImage->uploadImageRequestCr($file, $request['id_session_file_upload'] . '-' . $fileRandom);
    
                // Prepare data
                $requestClass = [];
                $requestClass['file'] = $urlPathImg;
    
                if (!empty($request['id_session_file_upload'])) {
                    $requestClass['id_session'] = $request['id_session_file_upload'];
                }
    
                if (!empty($request['reff'])) {
                    $requestClass['reff'] = $request['reff'];
                }
    
                if (!empty($request['id_cr'])) {
                    $requestClass['id_cr'] = $request['id_cr'];
                }
    
                // Simpan ke database
                $result = $classRequest->insert($requestClass);
                $results[] = $result;
            }
    
            return $results;
        } catch (\Exception $ex) {
            return $ex;
        }
    }


    // public function getCRRequestTransaction($request)
    // {
    //     try
    //     {
    //         $departemen='';
    //         // CR IN
    //         // if HOD get ID DepartemenHOD
    //         if (isset($request['departemen'])) {$departemen = $request['departemen'];}
    //         if(strtoupper($departemen)=='MANAGEMENT')
    //         {
    //             $request['departemen'] = $this->getDepartemenHOD($request);
    //         }
    //         $departemen='';
    //         // CR OUT
    //         if (isset($request['departemen_request'])) {$departemen = $request['departemen_request'];}
    //         if(strtoupper($departemen)=='MANAGEMENT')
    //         {
    //             $request['departemen_request'] = $this->getDepartemenHOD($request);
    //         }
      
    //         $classTransactionCRMst = new Class_TransactionCRMst();
    //         $data = $classTransactionCRMst->show($request); 
    //         return $data;
    //     } catch (\Exception $ex) {
    //         return $ex;
    //     }
    // }
    
    public function getCRRequestTransaction($request)
    {
        try {
            // ===== CR IN =====
            if (isset($request['departemen'])) {
                if (strtoupper($request['departemen']) === 'MANAGEMENT') {
                    $request['departemen'] = $this->getDepartemenHOD($request);
                }
            }
    
            // ===== CR OUT =====
            if (isset($request['departemen_request'])) {
                if (strtoupper($request['departemen_request']) === 'MANAGEMENT') {
                    $request['departemen_request'] = $this->getDepartemenHOD($request);
                }
            }
            
            unset($request['departemen']);
            unset($request['departemen_request']);
            
            $classTransactionCRMst = new Class_TransactionCRMst();
            return $classTransactionCRMst->show($request);
    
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
        $nameRequest = $innerArray['name'];
        // #EndRegion
        return $subDepartemenRequest;
    }
    
    // get CR Request transaction with detail and track
    public function getCRRequestTransactionWithDetail($request)
    {
        try
        {
            $data=[];
            $classTransactionCRMst = new Class_TransactionCRMst();
            $data['transaction'] = $classTransactionCRMst->show($request); 

            $classTransactionCRDetail = new Class_TransactionCRDetail();
            $data['detail'] = $classTransactionCRDetail->show($request); 

            $classTransactionImage = new Class_TransactionCRImage();
            $data['file'] = $classTransactionImage->show($request); 

            $classTransactionTrackStatus = new Class_TransactionCRTrackStatus();
            $data['track_status'] = $classTransactionTrackStatus->show($request); 

            $request['order_by']='desc';
        
            $classCrLogs = new Class_CRLogs();
            $data['cr_logs'] = $classCrLogs->show($request); 

            return $data;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
    // #Endregion

    /**UPDATE Request CR */
    public function updateRequestCRDraft($request)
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
            $nameRequest = $innerArray['name'];
            // #EndRegion
           
            $requestClass=[];
            $requestClass['id_cr'] = $request['id_cr'];
            $requestClass['email'] = $request['email'];
            $requestClass['telephone'] = $request['telephone'];
            $requestClass['goals'] = $request['goals'];
            $requestClass['items'] = $request['items'];
            $requestClass['description'] = $request['description'];
            $requestClass['date_of_use'] = $request['date_of_use'];
            $requestClass['kontent'] = $request['kontent'];
            $requestClass['track_status'] = $request['track_status']; 
            $classTransactionCRMst = new Class_TransactionCRMst(); // update table Transaction CR MST
            $result['update_transactionCRMst'] = $classTransactionCRMst->update($requestClass);
         
            if ($request['file_upload']!=null) 
            {
                $result['upload_image'] = $this->insertImageCR($request);
            }
           
            $requestTransactionCRTrackStatus=[];
            $requestTransactionCRTrackStatus['id_cr'] = $request['id_cr'];
            $requestTransactionCRTrackStatus['track_status'] = $request['track_status'];
            $requestTransactionCRTrackStatus['status'] =  $request['status'];
            $requestTransactionCRTrackStatus['pic_id'] = $request['id_karyawan'];
            $requestTransactionCRTrackStatus['pic_name'] = $nameRequest;
     
            $classTransactionTrackStatus = new Class_TransactionCRTrackStatus(); // update table Transaction Track Status
            $result['update_transactionTrackStatus'] = $classTransactionTrackStatus->update($requestTransactionCRTrackStatus);
        
            DB::commit();
            return $result;
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
        }
    }

    public function updateRequestCR($request)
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
            $nameRequest = $innerArray['name'];
            // #EndRegion
           
            $updateData =[];
            // Declare Variable Update
            if (isset($request['id_cr'])) {$updateData['id_cr'] = $request['id_cr'];} 
            if (isset($request['work_start'])) {$updateData['work_start'] = $request['work_start'];}
            if (isset($request['work_completed'])) {$updateData['work_completed'] = $request['work_completed'];}
            if (isset($request['track_status'])) {$updateData['track_status'] = $request['track_status'];}
            if (isset($request['status'])) {$updateData['status'] = $request['status'];}
          
            $classTransactionCRMst = new Class_TransactionCRMst();
            $result['update_transactionCRMst'] = $classTransactionCRMst->update($updateData);
          
            $requestTransactionTrackStatus=[];
            $requestTransactionTrackStatus['id_cr'] = $request['id_cr'];
            $requestTransactionTrackStatus['track_status'] = $request['track_status'];
            $requestTransactionTrackStatus['status'] = $request['status'];
            $requestTransactionTrackStatus['pic_id'] = $request['id_karyawan'];
            $requestTransactionTrackStatus['pic_name'] = $nameRequest;
            $requestTransactionTrackStatus['note'] = $request['note'];
    
            $classTransactionTrackStatus = new Class_TransactionCRTrackStatus();
            $result['update_transactionCRTrackStatus'] = $classTransactionTrackStatus->update($requestTransactionTrackStatus);    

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
            $idCR = ''; $idKaryawan=''; $subject=''; $detailJob=''; $file=''; 
            
            if (isset($request['id_cr'])) {$idCR = $request['id_cr'];}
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
            $nameRequest = $innerArray['name'];
            // #EndRegion
    
            // insert image job
            $urlPathImg='';
            
            if(isset($request['file'])) 
            {
                $files= $request['file'];
                
                // call class upload Image
                $classUploadImage = new Class_UploadImage();
                $urlPathImg = $classUploadImage->uploadImageRequestCRDetail($files,$idCR,$idKaryawan);
            }

            // Insert to Table Transaction CR Detail
            $RequestTransactionCRDetail = [];
            $RequestTransactionCRDetail['id_cr'] = $idCR;
            $RequestTransactionCRDetail['subject'] = $subject;
            $RequestTransactionCRDetail['description'] = $detailJob; 
            $RequestTransactionCRDetail['file'] = $urlPathImg;
            $RequestTransactionCRDetail['pic_id'] = $idKaryawan;
            $RequestTransactionCRDetail['pic_name'] = $nameRequest;
       
            $classTransactionCRDetail = new Class_TransactionCRDetail();
            $result['insert_TransactionCRDetail'] = $classTransactionCRDetail->insert($RequestTransactionCRDetail); 

            // insert history logs
            $requestCRLogs=[];
            $requestCRLogs['id_cr'] = $idCR;
            $requestCRLogs['user_id'] = $idKaryawan;
            $requestCRLogs['name'] = $nameRequest;
            $requestCRLogs['activity'] = 'Add Job Detail';
            $requestCRLogs['detail_act'] = 'Menambahkan Job Detail ID CR : '. $idCR;

            $classCRLogs = new Class_CRLogs();
          
            $result['insert_logs'] = $classCRLogs->insert($requestCRLogs);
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
            $id=''; $idCR = ''; $idKaryawan=''; $subject=''; $detailJob=''; $file=''; 
            
            if (isset($request['id'])) {$id = $request['id'];}
            if (isset($request['id_cr'])) {$idCR = $request['id_cr'];}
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
            $nameRequest = $innerArray['name'];
            // #EndRegion

            $requestGenerateID=[];
            $requestGenerateID['value'] = $idDepartemen;
            $classGenerateID = new Class_GenerateID(); 
            $idCR = $classGenerateID->getIDCRRequest($requestGenerateID); // GET ID CR by Departemen
    
            // insert image job
            $urlPathImg='';
            if($request->file('file') !=null) {
                // call class upload Image
                $classUploadImage = new Class_UploadImage();
                $urlPathImg = $classUploadImage->uploadImageRequestCRDetail($request->file('file'),$idCR,$idKaryawan);
            } 
            
            // Insert to Table Transaction CR Detail
            $RequestTransactionCRDetail = [];
            $RequestTransactionCRDetail['id'] = $id;
            $RequestTransactionCRDetail['id_cr'] = $idCR;
            $RequestTransactionCRDetail['subject'] = $subject;
            $RequestTransactionCRDetail['description'] = $detailJob; 
            $RequestTransactionCRDetail['file'] = $urlPathImg;
            $RequestTransactionCRDetail['pic_id'] = $idKaryawan;
            $RequestTransactionCRDetail['pic_name'] = $nameRequest;
           
            $classTransactionCRDetail = new Class_TransactionCRDetail();
            $result['insert_TransactionCRDetail'] = $classTransactionCRDetail->update($RequestTransactionCRDetail); 

            // insert history logs
            $requestCRLogs=[];
            $requestCRLogs['id_cr'] = $idCR;
            $requestCRLogs['user_id'] = $idKaryawan;
            $requestCRLogs['name'] = $nameRequest;
            $requestCRLogs['activity'] = 'Update Job Detail';
            $requestCRLogs['detail_act'] = 'Melakukan Update Job Detail ID CR : '. $idCR. ' nomor ID : '. $id;

            $classCRLogs = new Class_CRLogs();
          
            $result['insert_logs'] = $classCRLogs->insert($requestCRLogs);
            DB::commit();
            return $result;
        } catch (\Exception $ex) {
            DB::rollBack();
            return $ex;
        }
    } 
}
