<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\SentWhatsappCRController;
use App\Http\Controllers\API_Service;

class Service_CRRequest extends Controller
{
    public function requestCR(Request $request)
    {
        try
        {
            $classResult = new CRRequest();
            $data = $classResult->requestCR($request); 
    
            $result=response()->json([
                'status' => 'success',
                'message' => 'Insert Request CR Successfuly',
                'data' => $data
            ]);

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    public function getCR(Request $request)
    {
        try
        {
            $idCr = '';
            if (isset($request['id_cr'])) {$idCr = $request['id_cr'];}
         
            // without Detail
            if($idCr!='')
            {
             
                $CRRequest = new CRRequest();
                $data = $CRRequest->getCRRequestTransactionWithDetail($request); 

                $result = response()->json([
                    'status' => 'success',
                    'message' => 'Get Data Creative Request Successfuly',
                    'data' => $data,
                ]);
            }
            else
            {
                $CRRequest = new CRRequest();
                $data = $CRRequest->getCRRequestTransaction($request); 

                $result = response()->json([
                    'status' => 'success',
                    'message' => 'Get Data Creative Request Successfuly',
                    'data' => $data
                ]);
            }

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    public function updateCR(Request $request)
    {
        try
        {      
            $trackStatus = $request['track_status'];
        
            // get service user request
            $requestAPIService=[];
            $requestAPIService['id_karyawan'] = $request['id_karyawan'];
            $APIService = new API_Service();
            $result['get_APIService'] = $APIService->getDataKaryawan($requestAPIService);
            $dataKaryawan = $result['get_APIService'];
            // Access the inner array
            $innerArray = $dataKaryawan[0];
            // Retrieve values by keys
            $nameRequest = $innerArray['name'];

            $activity='-'; $detailAct='-'; // variable log history

            if($trackStatus=='0') // draft
            {
                $requestCRDraft = [];
                $requestCRDraft['id_cr'] = $request['id_cr'];
                $requestCRDraft['id_karyawan'] = $request['id_karyawan'];
                $requestCRDraft['email'] = $request['email'];
                $requestCRDraft['telephone'] = $request['telephone'];
                $requestCRDraft['goals'] = $request['goals'];
                $requestCRDraft['items'] = $request['items'];
                $requestCRDraft['description'] = $request['description'];
                $requestCRDraft['date_of_use'] = $request['date_of_use'];
                $requestCRDraft['kontent'] = $request['kontent'];
                $requestCRDraft['status'] = $request['status'];
                $requestCRDraft['file_upload'] = $request['file_upload'];
                $requestCRDraft['id_session_file_upload'] = $request['id_session_file_upload'];
                $requestCRDraft['track_status'] = '0';
                
                $classTransactionCRMst = new CRRequest();
                $data = $classTransactionCRMst->updateRequestCRDraft($requestCRDraft);
           
                if($request['status']=='0')
                {
                    $activity = 'Update Draft';
                    $detailAct = 'CR ID : '. $request['id_cr'].' telah diupdate';
                }
            }

            if($trackStatus=='1') // approve departemen
            {
                $requestCRApprove=[];
                $requestCRApprove['id_cr'] = $request['id_cr'];
                $requestCRApprove['id_karyawan'] = $request['id_karyawan'];
                $requestCRApprove['status'] = $request['status'];
                if($request['status']=='1') 
                {
                    $trackStatus='1'; // approve
                }
                elseif($request['status']=='2') 
                {
                    $requestCRApprove['status'] = '0';
                    $trackStatus='0'; // back to draft (Revision)
                }
                
                $requestCRApprove['track_status'] = $trackStatus;
                $requestCRApprove['note'] = $request['note'];
              
                $classTransactionCRMst = new CRRequest();
                $data = $classTransactionCRMst->updateRequestCR($requestCRApprove);

                if($request['status']=='1')
                {
                    $activity = 'Approve Departemen';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' diapprove atasan';
                    
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_cr'] = $request['id_cr'];
                    $requestSentWa['type_sentWA'] = '1';
                    $requestSentWa['status'] = '1';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='2')
                {
                    $activity ='Back to Draft';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' dikembalikan ke draft';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_cr'] = $request['id_cr'];
                    $requestSentWa['type_sentWA'] = '1';
                    $requestSentWa['status'] = '2';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
            }

            if($trackStatus=='2') // approve departemen penerima (admin)
            {
                $requestCRApprove=[];
                $requestCRApprove['id_cr'] = $request['id_cr'];
                $requestCRApprove['id_karyawan'] = $request['id_karyawan'];
                $requestCRApprove['work_started'] = $request['work_started'];
                $requestCRApprove['work_completed'] = $request['work_completed'];
                $requestCRApprove['status'] = $request['status'];
                if($request['status']=='1') 
                {
                    $trackStatus='2'; // approve
                }
                elseif($request['status']=='2') 
                {
                    $trackStatus='0'; // Hold back to draft (Revision)
                }
                elseif($request['status']=='9') 
                {
                    $trackStatus='2'; // reject
                }
                $requestCRApprove['track_status'] = $trackStatus;
                $requestCRApprove['note'] = $request['note'];
            
                $classTransactionCRMst = new CRRequest();
                $data = $classTransactionCRMst->updateRequestCR($requestCRApprove);

                if($request['status']=='1')
                {
                    $activity = 'Accepted Departemen';
                    $detailAct = 'CR ID : '. $request['id_cr'].' diterima Departemen';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_cr'] = $request['id_cr'];
                    $requestSentWa['type_sentWA'] = '2';
                    $requestSentWa['status'] = '1';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='2')
                {
                    $activity ='Hold (Back to Departemen Request)';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' di Hold atau dikembalikan ke Departemen Request';
                    
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_cr'] = $request['id_cr'];
                    $requestSentWa['type_sentWA'] = '2';
                    $requestSentWa['status'] = '2';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='9')
                {
                    $activity ='Reject';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' di Reject';
                    
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_cr'] = $request['id_cr'];
                    $requestSentWa['type_sentWA'] = '2';
                    $requestSentWa['status'] = '9';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
            }

            if($trackStatus=='3') // approve executed by
            {
                $requestCRApprove=[];
                $requestCRApprove['id_cr'] = $request['id_cr'];
                $requestCRApprove['id_karyawan'] = $request['id_karyawan'];
                $requestCRApprove['description_of_image'] = $request['description_of_image'];
                $requestCRApprove['description_of_work_order'] = $request['description_of_work_order'];
                $requestCRApprove['work_started'] = $request['work_started'];
                $requestCRApprove['work_completed'] = $request['work_completed'];
                $requestCRApprove['status'] = $request['status'];
                if($request['status']=='1') // approve / done
                {
                    $trackStatus='3'; 

                    $requestCRRequest=[];
                    $requestCRRequest['id_cr'] =  $request['id_cr'];
                    $requestCRRequest['id_karyawan'] = $request['id_karyawan'];
                    $requestCRRequest['subject'] = $request['subject'];
                    $requestCRRequest['file'] = $request['file'];
                    $requestCRRequest['detail_job'] = $request['description_of_cr'];
                  
                    $CRRequest = new CRRequest();
                    $result['insert_detail'] = $CRRequest->addJobDetail($requestCRRequest); 
                }
                elseif($request['status']=='4') // in progress
                {
                    $trackStatus='3'; 
     
                    $requestCRRequest=[];
                    $requestCRRequest['id_cr'] =  $request['id_cr'];
                    $requestCRRequest['id_karyawan'] = $request['id_karyawan'];
                    $requestCRRequest['subject'] = $request['subject'];
                    $requestCRRequest['file'] = $request['file'];
                    $requestCRRequest['detail_job'] = $request['description_of_cr'];
            
                    $CRRequest = new CRRequest();
                    $result['insert_detail'] = $CRRequest->addJobDetail($requestCRRequest); 
                }
                
                $requestCRApprove['track_status'] = $trackStatus ;
                $requestCRApprove['note'] = $request['note'];

                $classTransactionCRMst = new CRRequest();
                $data = $classTransactionCRMst->updateRequestCR($request);

                if($request['status']=='1')
                {
                    $activity = 'Executed Successfully';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' Selesai dikerjakan';
                }
                elseif($request['status']=='4')
                {
                    $activity ='In Progress';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' di masih dalam progress pengerjaan';
                }
            }

            if($trackStatus=='4') // approve checked by
            {
                $requestCRApprove=[];
                $requestCRApprove['id_cr'] = $request['id_cr'];
                $requestCRApprove['id_karyawan'] = $request['id_karyawan'];
                $requestCRApprove['status'] = $request['status'];
                if($request['status']=='1') // approve / done
                {
                    $trackStatus='4'; 
                }
                elseif($request['status']=='2') // Back To Executed
                {
                    $trackStatus='3'; 
                }
                $requestCRApprove['track_status'] = $trackStatus;
                $requestCRApprove['note'] = $request['note'];

                $classTransactionCRMst = new CRRequest();
                $data = $classTransactionCRMst->updateRequestCR($request);

                if($request['status']=='1')
                {
                    $activity = 'Have Been Checked';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' untuk Departemen : '. $request['departemen']. ' telah diperiksa';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_cr'] = $request['id_cr'];
                    $requestSentWa['type_sentWA'] = '4';
                    $requestSentWa['status'] = '1';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='2')
                {
                    $activity ='Back To Executed';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' untuk Departemen : '. $request['departemen']. ' di kembalikan untuk di kerjakan kembali';
                }
            }

            if($trackStatus=='5') // accepted by departemen reqeust
            {
                $requestCRApprove=[];
                $requestCRApprove['id_cr'] = $request['id_cr'];
                $requestCRApprove['id_karyawan'] = $request['id_karyawan'];
                $requestCRApprove['status'] = $request['status'];
               
                $requestCRApprove['status'] = '1';
                if($request['status']=='1') // approve / done
                {
                    $trackStatus='5'; 
                }
                elseif($request['status']=='2') // Back To Departemen
                {
                    $trackStatus='3'; 
                }

                $requestCRApprove['track_status'] = $trackStatus;
                $requestCRApprove['note'] = $request['note'];
              
                $classTransactionCRMst = new CRRequest();
                $data = $classTransactionCRMst->updateRequestCR($request);

                if($request['status']=='1')
                {
                    $activity = 'CR Close Case';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' Sudah Diperiksa dan Diapprove Departemen Request';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_cr'] = $request['id_cr'];
                    $requestSentWa['type_sentWA'] = '5';
                    $requestSentWa['status'] = '1';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='2')
                {
                    $activity ='Back To Departemen Recivier';
                    $detailAct = 'CR ID : '. $request['id_cr']. ' di Kembalikan Untuk di Kerjakan Kembali Oleh Departemen Penerima';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_cr'] = $request['id_cr'];
                    $requestSentWa['type_sentWA'] = '5';
                    $requestSentWa['status'] = '2';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
            }

            // insert history logs
            $requestWoLogs=[];
            $requestWoLogs['id_cr'] = $request['id_cr'];
            $requestWoLogs['user_id'] = $request['id_karyawan'];
            $requestWoLogs['name'] = $nameRequest;
            $requestWoLogs['activity'] = $activity;
            $requestWoLogs['detail_act'] = $detailAct;
       
            $classWoLogs = new Class_CRLogs();
            $result['insert_logs'] = $classWoLogs->insert($requestWoLogs);
         
            $result=response()->json([
                'status' => 'success',
                'message' => 'Update Request CR Successfuly',
                'data' => $result
            ]);

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    private function sentWhatsapp($request)
    {
        $idCr = $request['id_cr'];
        $typeSentWA = $request['type_sentWA'];
        $status = $request['status'];

        // sent Whatsapp
        $requestClass = [];
        $requestClass['id_cr'] = $idCr;
        $class = new Class_TransactionCRMst();
        $resultClass = $class->show($requestClass);
    
        $idDepartemen = ''; $departemen=''; $nipUserCreated=''; $requestName=''; $idDepartemenRequest =''; 
        $departemenRequest=''; $idSubDepartemenRequest=''; $subDepartemenRequest=''; $goals=''; 
        $dateOfUse='';
   
        if (isset($resultClass[0]->id_departemen) && $resultClass[0]->id_departemen!='') {$idDepartemen = $resultClass[0]->id_departemen;}
        if (isset($resultClass[0]->departemen) && $resultClass[0]->departemen!='') {$departemen = $resultClass[0]->departemen;}
        if (isset($resultClass[0]->id_karyawan) && $resultClass[0]->id_karyawan!='') {$nipUserCreated = $resultClass[0]->id_karyawan;}
        if (isset($resultClass[0]->request_name) && $resultClass[0]->request_name!='') {$requestName = $resultClass[0]->request_name;}
        if (isset($resultClass[0]->id_dept_request) && $resultClass[0]->id_dept_request!='') {$idDepartemenRequest = $resultClass[0]->id_dept_request;}
        if (isset($resultClass[0]->departemen_request) && $resultClass[0]->departemen_request!='') {$departemenRequest = $resultClass[0]->departemen_request;}
        if (isset($resultClass[0]->id_sub_dept_request) && $resultClass[0]->id_sub_dept_request!='') {$idSubDepartemenRequest = $resultClass[0]->id_sub_dept_request;}
        if (isset($resultClass[0]->sub_departemen_request) && $resultClass[0]->sub_departemen_request!='') {$subDepartemenRequest = $resultClass[0]->sub_departemen_request;}
        if (isset($resultClass[0]->goals) && $resultClass[0]->goals!='') {$goals = $resultClass[0]->goals;}
        if (isset($resultClass[0]->date_of_use) && $resultClass[0]->date_of_use!='') {$dateOfUse = $resultClass[0]->date_of_use;}
      
        if($typeSentWA=='1') // kirim ke departemen penerima
        {
            if($status=='1') // sent to departemen penerima
            {
                #sent WA SPV Marketing
                $requestClassAPI=[];
                $requestClassAPI['id_departemen'] = $idDepartemen;
                $requestClassAPI['id_sub_departemen'] = 'DS067';
                $requestClassAPI['grade'] = 'spv';
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
    
                if($resultClassAPI!=null)
                {
                    foreach($resultClassAPI as $v)
                    {
                        $statusKaryawan = $v['status'];
                   
                        if($statusKaryawan=='1')
                        {
                            // sent Message
                            $name = $v['name'];
                            $telephone = $v['no_hp'];
                    
                            $requestWA=[];
                            $requestWA['name'] = $name;
                            $requestWA['no_transaction'] = $request['id_cr'];
                            $requestWA['depatemen_request'] = $departemenRequest;
                            $requestWA['goals'] = $goals;
                            $requestWA['date_of_use'] = $dateOfUse;
                            $requestWA['telephone'] = $telephone;

                            $classWhatsapp = new SentWhatsappCRController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestCR($requestWA);
                           
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                        break;
                    }    
                }
                #end
            }
            if($status=='2') // sent to draft (pembuat WO)
            {
                #sent WA
                $requestClassAPI=[];
                $requestClassAPI['nip'] = $nipUserCreated;
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
        
                if($resultClassAPI!=null)
                {
                    foreach($resultClassAPI as $v)
                    {
                        $statusKaryawan = $v['status'];
                        if($statusKaryawan=='1')
                        {
                            // sent Message
                            $name = $v['name'];
                            $telephone = $v['no_hp'];
                    
                            $requestWA=[];
                            $requestWA['name'] = $name;
                            $requestWA['no_transaction'] = $request['id_cr'];
                            $requestWA['depatemen_request'] = $departemenRequest;
                            $requestWA['goals'] = $goals;
                            $requestWA['date_of_use'] = $dateOfUse;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '0';

                            $classWhatsapp = new SentWhatsappCRController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestCRBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                        break;
                    }    
                }
                #end
            }
        }

        if($typeSentWA=='2') // action departemen penerima
        {
            if($status=='1') // wo diterima oleh departemen (sedang di kerjakan)
            {
                #sent WA
                $requestClassAPI=[];
                $requestClassAPI['nip'] = $nipUserCreated;
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
               
                if($resultClassAPI!=null)
                {
                    foreach($resultClassAPI as $v)
                    {
                        $statusKaryawan = $v['status'];
                        if($statusKaryawan=='1')
                        {
                            // sent Message
                            $name = $v['name'];
                            $telephone = $v['no_hp'];

                            $requestWA=[];
                            $requestWA['name'] = $name;
                            $requestWA['no_transaction'] = $request['id_cr'];
                            $requestWA['depatemen_request'] = $departemenRequest;
                            $requestWA['goals'] = $goals;
                            $requestWA['date_of_use'] = $dateOfUse;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '1';

                            $classWhatsapp = new SentWhatsappCRController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestCRBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                        break;
                    }    
                }
                #end
            }
            if($status=='2') // kembalikan ke departemen pembuat (draft)
            {
                #sent WA
                $requestClassAPI=[];
                $requestClassAPI['nip'] = $nipUserCreated;
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);

                if($resultClassAPI!=null)
                {
                    foreach($resultClassAPI as $v)
                    {
                        $statusKaryawan = $v['status'];
                        if($statusKaryawan=='1')
                        {
                            // sent Message
                            $name = $v['name'];
                            $telephone = $v['no_hp'];
                    
                            $requestWA=[];
                            $requestWA['name'] = $name;
                            $requestWA['no_transaction'] = $request['id_cr'];
                            $requestWA['depatemen_request'] = $departemenRequest;
                            $requestWA['goals'] = $goals;
                            $requestWA['date_of_use'] = $dateOfUse;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '0';

                            $classWhatsapp = new SentWhatsappCRController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestCRBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                        break;
                    }    
                }
                #end
            }
            if($status=='9') // kembalikan ke departemen pembuat (reject)
            {
                #sent WA
                $requestClassAPI=[];
                $requestClassAPI['nip'] = $nipUserCreated;
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);

                if($resultClassAPI!=null)
                {
                    foreach($resultClassAPI as $v)
                    {
                        $statusKaryawan = $v['status'];
                        if($statusKaryawan=='1')
                        {
                            // sent Message
                            $name = $v['name'];
                            $telephone = $v['no_hp'];
                    
                            $requestWA=[];
                            $requestWA['name'] = $name;
                            $requestWA['no_transaction'] = $request['id_cr'];
                            $requestWA['depatemen_request'] = $departemenRequest;
                            $requestWA['goals'] = $goals;
                            $requestWA['date_of_use'] = $dateOfUse;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '9';

                            $classWhatsapp = new SentWhatsappCRController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestCRBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                        break;
                    }    
                }
                #end
            }
        }

        if($typeSentWA=='4') // wo dikirim ke departemen pembuat
        {
            if($status=='1') // wo dikirim ke departemen pembuat untuk dicek
            {
                #sent WA
                $requestClassAPI=[];
                $requestClassAPI['nip'] = $nipUserCreated;
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);

                if($resultClassAPI!=null)
                {
                    foreach($resultClassAPI as $v)
                    {
                        $statusKaryawan = $v['status'];
                        if($statusKaryawan=='1')
                        {
                            // sent Message
                            $name = $v['name'];
                            $telephone = $v['no_hp'];
                    
                            $requestWA=[];
                            $requestWA['name'] = $name;
                            $requestWA['no_transaction'] = $request['id_cr'];
                            $requestWA['depatemen_request'] = $departemenRequest;
                            $requestWA['goals'] = $goals;
                            $requestWA['date_of_use'] = $dateOfUse;
                            $requestWA['telephone'] = $telephone;

                            $classWhatsapp = new SentWhatsappCRController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestCR($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                        break;
                    }    
                }
                #end
            }
        }

        if($typeSentWA=='5') // action departemen pembuat
        {
            if($status=='1') // wo sudah di cek dan sudah di setujui (declare close)
            {
                #sent WA SPV Marketing
                $requestClassAPI=[];
                $requestClassAPI['id_departemen'] = $idDepartemen;
                $requestClassAPI['id_sub_departemen'] = 'DS067';
                $requestClassAPI['grade'] = 'spv';
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
    
                if($resultClassAPI!=null)
                {
                    foreach($resultClassAPI as $v)
                    {
                        $statusKaryawan = $v['status'];
                   
                        if($statusKaryawan=='1')
                        {
                            // sent Message
                            $name = $v['name'];
                            $telephone = $v['no_hp'];
                    
                            $requestWA=[];
                            $requestWA['name'] = $name;
                            $requestWA['no_transaction'] = $request['id_cr'];
                            $requestWA['depatemen_request'] = $departemenRequest;
                            $requestWA['goals'] = $goals;
                            $requestWA['date_of_use'] = $dateOfUse;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '3';

                            $classWhatsapp = new SentWhatsappCRController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestCRBack($requestWA);
                           
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                        break;
                    }    
                }
                #end
            }
            if($status=='2') // wo di kembalikan ke departemen yang mengerjakan untuk di cek kembali
            {
                 #sent WA SPV Marketing
                $requestClassAPI=[];
                $requestClassAPI['id_departemen'] = $idDepartemen;
                $requestClassAPI['id_sub_departemen'] = 'DS067';
                $requestClassAPI['grade'] = 'spv';
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
    
                if($resultClassAPI!=null)
                {
                    foreach($resultClassAPI as $v)
                    {
                        $statusKaryawan = $v['status'];
                   
                        if($statusKaryawan=='1')
                        {
                            // sent Message
                            $name = $v['name'];
                            $telephone = $v['no_hp'];
                    
                            $requestWA=[];
                            $requestWA['name'] = $name;
                            $requestWA['no_transaction'] = $request['id_cr'];
                            $requestWA['depatemen_request'] = $departemenRequest;
                            $requestWA['goals'] = $goals;
                            $requestWA['date_of_use'] = $dateOfUse;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '2';

                            $classWhatsapp = new SentWhatsappCRController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestCRBack($requestWA);
                           
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                        break;
                    }    
                }
                #end
            }
        }
        return true;
    }

    public function addJobDetail(Request $request) // belum digunakan
    {
        try
        {
            $CrRequest = new CRRequest();
            $data = $CrRequest->addJobDetail($request); 
            
            $result=response()->json([
                'status' => 'success',
                'message' => 'Insert Job Detail Successfuly',
                'data' => $data
            ]);

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    public function updateJobDetail(Request $request) // belum digunakan
    {
        try
        {
            $CrRequest = new CRRequest();
            $data = $CrRequest->updateJobDetail($request); 
            
            $result=response()->json([
                'status' => 'success',
                'message' => 'Update Job Detail Successfuly',
                'data' => $data
            ]);

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}
