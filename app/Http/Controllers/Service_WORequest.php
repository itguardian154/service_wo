<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\SentWhatsappController;
use App\Http\Controllers\API_Service;
use App\Traits\SyncToServiceWorkOrder;

class Service_WORequest extends Controller
{
    use SyncToServiceWorkOrder;
    /**CREATE REQUEST WO TRANSACTION
     * PARAM REQUEST : 
     * id_karyawan,departemen, job_image, job_name, job_description, work_location, work_started, work_completed, priority, priority_others, expired, detail_request
     */
    public function requestWO(Request $request)
    {
        try
        {
            $woRequest = new WORequest();
            $data = $woRequest->requestWO($request); 
            
            $result=response()->json([
                'status' => 'success',
                'message' => 'Insert Request WO Successfuly',
                'data' => $data
            ]);

            if (isset($request['id_dept']) && $request['id_dept']=='DP011') // syncronise to IT Desk
            {
                $requestData=[];
                if(isset($data['insert_TransactionWoMst']['id_wo']) && $data['insert_TransactionWoMst']['id_wo'] != null)
                {
                    $requestData['id_wo'] = $data['insert_TransactionWoMst']['id_wo'];
                }
        
                $this->syncToServiceWorkOrder($requestData,'created', 'transactionWoMst');
            }

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    /**GET REQUEST WO TRANSACTION MAX 3 MONTH
     * PARAM REQUEST : 
     * id_wo, years, date_request, departemen, sub_departemen, id_karyawan, name_request, job_name, priority, expired
     */
    public function getWO(Request $request)
    {
        try
        {
            $idWo = '';
            if (isset($request['id_wo'])) {$idWo = $request['id_wo'];}
         
            // without Detail
            if($idWo!='')
            {
             
                $woRequest = new WORequest();
                $data = $woRequest->getWORequestTransactionWithDetail($request); 

                $result = response()->json([
                    'status' => 'success',
                    'message' => 'Get Data Work Order Successfuly',
                    'data' => $data,
                ]);
            }
            else
            {
                $woRequest = new WORequest();
                $data = $woRequest->getWORequestTransaction($request); 

                $result = response()->json([
                    'status' => 'success',
                    'message' => 'Get Data Work Order Successfuly',
                    'data' => $data
                ]);
            }

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    /**UPDATE REQUEST WO TRANSACTION
     * PARAM REQUEST :
     * id_wo, id_karyawan, job_image, job_name, job_description, priority, priority_others, expired, detail_request
     */
    public function updateWo(Request $request)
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
            $nameReqeust = $innerArray['name'];

            $activity='-'; $detailAct='-'; // variable log history

            if($trackStatus=='0') // draft
            {
                $requestWoDraft = [];
                $requestWoDraft['id_wo'] = $request['id_wo'];
                $requestWoDraft['id_karyawan'] = $request['id_karyawan'];
                $requestWoDraft['id_dept'] = $request['id_dept'];
                $requestWoDraft['departemen'] = $request['departemen'];
                $requestWoDraft['job_image'] = $request['job_image'];
                $requestWoDraft['job_name'] = $request['job_name'];
                $requestWoDraft['job_description'] = $request['job_description'];
                $requestWoDraft['work_location'] = $request['work_location'];
                $requestWoDraft['asset'] = $request['asset'];
                $requestWoDraft['priority'] = $request['priority'];
                $requestWoDraft['priority_others'] = $request['priority_others'];
                $requestWoDraft['expired'] = $request['expired'];
                $requestWoDraft['detail_request'] = $request['detail_request'];
                $requestWoDraft['status'] = $request['status'];
                $requestWoDraft['track_status'] = '0';
             
                $classTransactionWoMst = new WORequest();
                $data = $classTransactionWoMst->updateRequestWODraft($requestWoDraft);

                if($request['status']=='0')
                {
                    $activity = 'Update Draft';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' telah diupdate';
                }
            }

            if($trackStatus=='1') // approve departemen
            {
                $requestWoApprove=[];
                $requestWoApprove['id_wo'] = $request['id_wo'];
                $requestWoApprove['id_karyawan'] = $request['id_karyawan'];
                $requestWoApprove['status'] = $request['status'];
                if($request['status']=='1') 
                {
                    $trackStatus='1'; // approve
                }
                elseif($request['status']=='2') 
                {
                    $requestWoApprove['status'] = '0';
                    $trackStatus='0'; // back to draft (Revision)
                }
                
                $requestWoApprove['track_status'] = $trackStatus;
                $requestWoApprove['note'] = $request['note'];
              
                $classTransactionWoMst = new WORequest();
                $data = $classTransactionWoMst->updateRequestWO($requestWoApprove);

                if($request['status']=='1')
                {
                    $activity = 'Approve Departemen';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' diapprove atasan';
                    
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_wo'] = $request['id_wo'];
                    $requestSentWa['type_sentWA'] = '1';
                    $requestSentWa['status'] = '1';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='2')
                {
                    $activity ='Back to Draft';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' dikembalikan ke draft';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_wo'] = $request['id_wo'];
                    $requestSentWa['type_sentWA'] = '1';
                    $requestSentWa['status'] = '2';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
            }

            if($trackStatus=='2') // approve departemen penerima (admin)
            {
             
                $requestWoApprove=[];
                $requestWoApprove['id_wo'] = $request['id_wo'];
                $requestWoApprove['id_karyawan'] = $request['id_karyawan'];
                $requestWoApprove['id_sub_dept'] = $request['id_sub_dept'];
                $requestWoApprove['sub_departemen'] = $request['sub_departemen'];
                $requestWoApprove['description_of_image'] = $request['description_of_image'];
                $requestWoApprove['description_of_work_order'] = $request['description_of_work_order'];
                $requestWoApprove['work_started'] = $request['work_started'];
                $requestWoApprove['work_completed'] = $request['work_completed'];
                $requestWoApprove['status'] = $request['status'];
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
                $requestWoApprove['track_status'] = $trackStatus;
                $requestWoApprove['note'] = $request['note'];
             
                $classTransactionWoMst = new WORequest();
                $data = $classTransactionWoMst->updateRequestWO($requestWoApprove);

                if($request['status']=='1')
                {
                    $activity = 'Accepted Departemen';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' diterima Departemen';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_wo'] = $request['id_wo'];
                    $requestSentWa['type_sentWA'] = '2';
                    $requestSentWa['status'] = '1';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='2')
                {
                    $activity ='Hold (Back to Departemen Request)';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' di Hold atau dikembalikan ke Departemen Reqeust';
                    
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_wo'] = $request['id_wo'];
                    $requestSentWa['type_sentWA'] = '2';
                    $requestSentWa['status'] = '2';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='9')
                {
                    $activity ='Reject';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' di Reject';
                    
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_wo'] = $request['id_wo'];
                    $requestSentWa['type_sentWA'] = '2';
                    $requestSentWa['status'] = '9';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
            }

            if($trackStatus=='3') // approve executed by
            {
                $requestWoApprove=[];
                $requestWoApprove['id_wo'] = $request['id_wo'];
                $requestWoApprove['id_karyawan'] = $request['id_karyawan'];
                $requestWoApprove['description_of_image'] = $request['description_of_image'];
                $requestWoApprove['description_of_work_order'] = $request['description_of_work_order'];
                $requestWoApprove['work_started'] = $request['work_started'];
                $requestWoApprove['work_completed'] = $request['work_completed'];
                $requestWoApprove['status'] = $request['status'];
                if($request['status']=='1') // approve / done
                {
                    $trackStatus='3'; 

                    $requestWoRequest=[];
                    $requestWoRequest['id_wo'] =  $request['id_wo'];
                    $requestWoRequest['id_karyawan'] = $request['id_karyawan'];
                    $requestWoRequest['subject'] = '-';
                    $requestWoRequest['description_of_image'] = $request['description_of_image'];
                    $requestWoRequest['detail_job'] = $request['description_of_work_order'];
                  
                    $woRequest = new WORequest();
                    $result['insert_detail'] = $woRequest->addJobDetail($requestWoRequest); 
                }
                elseif($request['status']=='4') // in progress
                {
                    $trackStatus='3'; 
     
                    $requestWoRequest=[];
                    $requestWoRequest['id_wo'] =  $request['id_wo'];
                    $requestWoRequest['id_karyawan'] = $request['id_karyawan'];
                    $requestWoRequest['subject'] = '-';
                    $requestWoRequest['description_of_image'] = $request['description_of_image'];
                    $requestWoRequest['detail_job'] = $request['description_of_work_order'];
            
                    $woRequest = new WORequest();
                    $result['insert_detail'] = $woRequest->addJobDetail($requestWoRequest); 
                }
                
                $requestWoApprove['track_status'] = $trackStatus ;
                $requestWoApprove['note'] = $request['note'];

                $classTransactionWoMst = new WORequest();
                $data = $classTransactionWoMst->updateRequestWO($request);

                if($request['status']=='1')
                {
                    $activity = 'Executed Successfully';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' Selesai dikerjakan';
                }
                elseif($request['status']=='4')
                {
                    $activity ='In Progress';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' di masih dalam progress pengerjaan';
                }
            }

            if($trackStatus=='4') // approve checked by
            {
                $requestWoApprove=[];
                $requestWoApprove['id_wo'] = $request['id_wo'];
                $requestWoApprove['id_karyawan'] = $request['id_karyawan'];
                $requestWoApprove['status'] = $request['status'];
                if($request['status']=='1') // approve / done
                {
                    $trackStatus='4'; 
                }
                elseif($request['status']=='2') // Back To Executed
                {
                    $trackStatus='3'; 
                }
                $requestWoApprove['track_status'] = $trackStatus;
                $requestWoApprove['note'] = $request['note'];

                $classTransactionWoMst = new WORequest();
                $data = $classTransactionWoMst->updateRequestWO($request);

                if($request['status']=='1')
                {
                    $activity = 'Have Been Checked';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' telah diperiksa';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_wo'] = $request['id_wo'];
                    $requestSentWa['type_sentWA'] = '4';
                    $requestSentWa['status'] = '1';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='2')
                {
                    $activity ='Back To Executed';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' di kembalikan untuk di kerjakan kembali';
                }
            }

            if($trackStatus=='5') // accepted by departemen reqeust
            {
                $requestWoApprove=[];
                $requestWoApprove['id_wo'] = $request['id_wo'];
                $requestWoApprove['id_karyawan'] = $request['id_karyawan'];
                $requestWoApprove['status'] = $request['status'];
               
                $requestWoApprove['status'] = '1';
                if($request['status']=='1') // approve / done
                {
                    $trackStatus='5'; 
                }
                elseif($request['status']=='2') // Back To Departemen
                {
                    $trackStatus='3'; 
                }

                $requestWoApprove['track_status'] = $trackStatus;
                $requestWoApprove['note'] = $request['note'];
              
                $classTransactionWoMst = new WORequest();
                $data = $classTransactionWoMst->updateRequestWO($request);

                if($request['status']=='1')
                {
                    $activity = 'WO Close Case';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' Sudah Diperiksa dan Diapprove Departemen Request';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_wo'] = $request['id_wo'];
                    $requestSentWa['type_sentWA'] = '5';
                    $requestSentWa['status'] = '1';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
                elseif($request['status']=='2')
                {
                    $activity ='Back To Departemen Recivier';
                    $detailAct = 'WO Job Name : '. $request['job_name']. ' untuk Departemen : '. $request['departemen']. ' di Kembalikan Untuk di Kerjakan Kembali Oleh Departemen Penerima';
                
                    // sent Whatsapp
                    $requestSentWa=[];
                    $requestSentWa['id_wo'] = $request['id_wo'];
                    $requestSentWa['type_sentWA'] = '5';
                    $requestSentWa['status'] = '2';
                    $result['sent_whatsapp'] = $this->sentWhatsapp($requestSentWa);
                }
            }

            // insert history logs
            $requestWoLogs=[];
            $requestWoLogs['id_wo'] = $request['id_wo'];
            $requestWoLogs['user_id'] = $request['id_karyawan'];
            $requestWoLogs['name'] = $nameReqeust;
            $requestWoLogs['activity'] = $activity;
            $requestWoLogs['detail_act'] = $detailAct;

            $classWoLogs = new Class_WOLogs();
            $result['insert_logs'] = $classWoLogs->insert($requestWoLogs);

            $requestData=[];
            if(isset($request['id_wo']) && $request['id_wo'] != null)
            {
                $requestData['id_wo'] = $request['id_wo'];
                $resultClass =new Class_TransactionWoMst();
                $data = $resultClass->show($requestData);
                if($data[0]->id_dept=='DP011') // syncronise to IT Desk
                {
                    $this->syncToServiceWorkOrder($requestData,'updated', 'transactionWoMst');
                }
            }
         
            $result=response()->json([
                'status' => 'success',
                'message' => 'Update Request WO Successfuly',
                'data' => $data
            ]);

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    private function sentWhatsapp($request)
    {
        $idWo = $request['id_wo'];
        $typeSentWA = $request['type_sentWA'];
        $status = $request['status'];

        // sent Whatsapp
        $requestClass = [];
        $requestClass['id_wo'] = $idWo;
        $class = new Class_TransactionWoMst();
        $resultClass = $class->show($requestClass);

        $idDepartemen = ''; $departemen=''; $idSubDepartemen =''; $subDepartemen=''; $nipUserCreated=''; $idDepartemenRequest =''; 
        $departemenRequest=''; $idSubDepartemenRequest=''; $subDepartemenRequest='';$dateTransacion=''; $jobName='';
       
        if (isset($resultClass[0]->id_dept) && $resultClass[0]->id_dept!='') {$idDepartemen = $resultClass[0]->id_dept;}
        if (isset($resultClass[0]->departemen) && $resultClass[0]->departemen!='') {$departemen = $resultClass[0]->departemen;}
        if (isset($resultClass[0]->id_sub_dept) && $resultClass[0]->id_sub_dept!='') {$idSubDepartemen = $resultClass[0]->id_sub_dept;}
        if (isset($resultClass[0]->sub_departemen) && $resultClass[0]->sub_departemen!='') {$subDepartemen = $resultClass[0]->sub_departemen;}
        if (isset($resultClass[0]->id_karyawan) && $resultClass[0]->id_karyawan!='') {$nipUserCreated = $resultClass[0]->id_karyawan;}
        if (isset($resultClass[0]->id_dept_request) && $resultClass[0]->id_dept_request!='') {$idDepartemenRequest = $resultClass[0]->id_dept_request;}
        if (isset($resultClass[0]->departemen_request) && $resultClass[0]->departemen_request!='') {$departemenRequest = $resultClass[0]->departemen_request;}
        if (isset($resultClass[0]->id_sub_dept_request) && $resultClass[0]->id_sub_dept_request!='') {$idSubDepartemenRequest = $resultClass[0]->id_sub_dept_request;}
        if (isset($resultClass[0]->sub_departemen_request) && $resultClass[0]->sub_departemen_request!='') {$subDepartemenRequest = $resultClass[0]->sub_departemen_request;}
        if (isset($resultClass[0]->date_request) && $resultClass[0]->date_request!='') {$dateTransacion = $resultClass[0]->date_request;}
        if (isset($resultClass[0]->job_name) && $resultClass[0]->job_name!='') {$jobName = $resultClass[0]->job_name;}
      
        if($typeSentWA=='1') // kirim ke departemen penerima
        {
            if($status=='1') // sent to departemen penerima
            {
                #sent WA
                $requestClassAPI=[];
                $requestClassAPI['id_departemen'] = $idDepartemen;
                $requestClassAPI['pos'] = 'admin';
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
                if($idDepartemen=='DP011')
                {
                    $requestClassAPI=[];
                    $requestClassAPI['id_karyawan'] = '1747';
                    $ApiService = new API_Service();
                    $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
                }
                if($resultClassAPI==null)
                {
                    $requestClassAPI=[];
                    $requestClassAPI['id_departemen'] = $idDepartemen;
                    $requestClassAPI['grade'] = 'spv';
                    $ApiService = new API_Service();
                    $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
                }
                if($resultClassAPI==null)
                {
                    return false;
                }
              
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
                            $requestWA['no_transaction'] = $request['id_wo'];
                            $requestWA['job_name'] = $jobName;
                            $requestWA['departemen'] = $departemenRequest;
                            $requestWA['sub_departemen'] = $subDepartemenRequest;
                            $requestWA['date_transaction'] = $dateTransacion;
                            $requestWA['telephone'] = $telephone;
                            
                            $classWhatsapp = new SentWhatsappController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestWorkOrder($requestWA);
                           
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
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
                            $requestWA['no_transaction'] = $request['id_wo'];
                            $requestWA['job_name'] = $jobName;
                            $requestWA['departemen'] = $departemenRequest;
                            $requestWA['sub_departemen'] = $subDepartemenRequest;
                            $requestWA['date_transaction'] = $dateTransacion;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '0';

                            $classWhatsapp = new SentWhatsappController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestWorkOrderBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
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
                            $requestWA['no_transaction'] = $request['id_wo'];
                            $requestWA['job_name'] = $jobName;
                            $requestWA['departemen'] = $departemenRequest;
                            $requestWA['sub_departemen'] = $subDepartemenRequest;
                            $requestWA['date_transaction'] = $dateTransacion;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '1';

                            $classWhatsapp = new SentWhatsappController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestWorkOrderBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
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
                            $requestWA['no_transaction'] = $request['id_wo'];
                            $requestWA['job_name'] = $jobName;
                            $requestWA['departemen'] = $departemenRequest;
                            $requestWA['sub_departemen'] = $subDepartemenRequest;
                            $requestWA['date_transaction'] = $dateTransacion;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '0';

                            $classWhatsapp = new SentWhatsappController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestWorkOrderBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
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
                            $requestWA['no_transaction'] = $request['id_wo'];
                            $requestWA['job_name'] = $jobName;
                            $requestWA['departemen'] = $departemenRequest;
                            $requestWA['sub_departemen'] = $subDepartemenRequest;
                            $requestWA['date_transaction'] = $dateTransacion;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '9';

                            $classWhatsapp = new SentWhatsappController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestWorkOrderBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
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
                            $requestWA['no_transaction'] = $request['id_wo'];
                            $requestWA['job_name'] = $jobName;
                            $requestWA['departemen'] = $departemenRequest;
                            $requestWA['sub_departemen'] = $subDepartemenRequest;
                            $requestWA['date_transaction'] = $dateTransacion;
                            $requestWA['telephone'] = $telephone;

                            $classWhatsapp = new SentWhatsappController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestWorkOrder($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                    }    
                }
                #end
            }
        }

        if($typeSentWA=='5') // action departemen pembuat
        {
            if($status=='1') // wo sudah di cek dan sudah di setujui (declare close)
            {
                #sent WA
                $requestClassAPI=[];
                $requestClassAPI['id_departemen'] = $idDepartemen;
                $requestClassAPI['id_sub_departemen'] = $idSubDepartemen;
                $requestClassAPI['pos'] = 'admin';
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
                if($idDepartemen=='DP011')
                {
                    $requestClassAPI=[];
                    $requestClassAPI['id_karyawan'] = '1747';
                    $ApiService = new API_Service();
                    $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
                }

                if($resultClassAPI==null)
                {
                    $requestClassAPI=[];
                    $requestClassAPI['id_departemen'] = $idDepartemen;
                    $requestClassAPI['id_sub_departemen'] = $idSubDepartemen;
                    $requestClassAPI['grade'] = 'spv';
                    $ApiService = new API_Service();
                    $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
                }
                if($resultClassAPI==null)
                {
                    return false;
                }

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
                            $requestWA['no_transaction'] = $request['id_wo'];
                            $requestWA['job_name'] = $jobName;
                            $requestWA['departemen'] = $departemenRequest;
                            $requestWA['sub_departemen'] = $subDepartemenRequest;
                            $requestWA['date_transaction'] = $dateTransacion;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '3';

                            $classWhatsapp = new SentWhatsappController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestWorkOrderBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                    }    
                }
                #end
            }
            if($status=='2') // wo di kembalikan ke departemen yang mengerjakan untuk di cek kembali
            {
                #sent WA
                $requestClassAPI=[];
                $requestClassAPI['id_departemen'] = $idDepartemen;
                $requestClassAPI['id_sub_departemen'] = $idSubDepartemen;
                $requestClassAPI['pos'] = 'admin';
                $ApiService = new API_Service();
                $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);

                if($resultClassAPI==null)
                {
                    $requestClassAPI=[];
                    $requestClassAPI['id_departemen'] = $idDepartemen;
                    $requestClassAPI['id_sub_departemen'] = $idSubDepartemen;
                    $requestClassAPI['grade'] = 'spv';
                    $ApiService = new API_Service();
                    $resultClassAPI = $ApiService->getDataKaryawan($requestClassAPI);
                }
                else
                {
                    return false;
                }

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
                            $requestWA['no_transaction'] = $request['id_wo'];
                            $requestWA['job_name'] = $jobName;
                            $requestWA['departemen'] = $departemenRequest;
                            $requestWA['sub_departemen'] = $subDepartemenRequest;
                            $requestWA['date_transaction'] = $dateTransacion;
                            $requestWA['telephone'] = $telephone;
                            $requestWA['status'] = '2';

                            $classWhatsapp = new SentWhatsappController();
                            $resultclassWA = $classWhatsapp->sentWhatsappRequestWorkOrderBack($requestWA);
                            $result['status_sentWhatsapp'] = $resultclassWA;
                        }
                    }    
                }
                #end
            }
        }
        return true;
    }

    public function addJobDetail(Request $request)
    {
        try
        {
            $woRequest = new WORequest();
            $data = $woRequest->addJobDetail($request); 
            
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

    public function updateJobDetail(Request $request)
    {
        try
        {
            $woRequest = new WORequest();
            $data = $woRequest->updateJobDetail($request); 
            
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
                $request=[];
                $request['id_wo'] = $idWo;
 
                $woRequest = new WORequest();
                $data = $woRequest->getWORequestTransactionWithDetail($request); 

                $result = response()->json([
                    'status' => 'success',
                    'message' => 'Get Data Work Order Successfuly',
                    'data' => $data,
                ]);
            }
            else
            {
                $woRequest = new WORequest();
                $data = $woRequest->getWORequestTransaction($request); 

                $result = response()->json([
                    'status' => 'success',
                    'message' => 'Get Data Work Order Successfuly',
                    'data' => $data
                ]);
            }

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}
