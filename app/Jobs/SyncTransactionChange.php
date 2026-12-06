<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

use App\Http\Controllers\Class_TransactionWoMst;
use App\Http\Controllers\Class_TransactionWoDetail;
use App\Http\Controllers\Class_WOLogs;


class SyncTransactionChange implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    protected $action;
    protected $classTransaction;
    
    public function __construct($data, $action, $classTransaction)
    {
        $this->data = $data;
        $this->action = $action;
        $this->classTransaction = $classTransaction;
    }


    public function handle()
    {
        // Kirim ke API service Work Order
        $urlServer = config('app.apiItDesk'). 'sync_from_work_order';
        $client = new \GuzzleHttp\Client();
      
        // cek type class
        if($this->classTransaction=='transactionWoMst')
        {
            if($this->action=='created')
            {
                $result = $this->sentToServiceMst_created();
            }
            if($this->action=='updated')
            {
                $result = $this->sentToServiceMst_updated();
            }
        }
    }

    public function sentToServiceMst_created()
    {
        try
        {
            $urlServer = config('app.apiItDesk'). 'sync_from_work_order';
            $client = new \GuzzleHttp\Client();

            $idWo = $this->data['id_wo'];

            // get Data WO by ID WO
            $classDB = new Class_TransactionWoMst();
            $resultClassDB = $classDB->show(['id_wo' => $idWo]);
            $data = $resultClassDB[0];
            $response = $client->request('POST', $urlServer, [
                'json' => [
                    'action' => 'created',
                    'classTransaction' => 'transactionWoMst',
                    'transaction' => $data,
                ]
            ]);
            $resultResponse = json_decode($response->getBody(), true);
            
            if($resultResponse['status']==true)
            {
                return [
                    'success' => true,
                    'message' => 'Sent Message successful',
                ];
            }
            else
            {
                return [
                    'success' => false,
                    'message' => 'failed response API Whatsapp',
                ];
            }
        }    
        catch (\Exception $ex) {
            return $ex;
        }
    }

    public function sentToServiceMst_updated()
    {
        try
        {
            $urlServer = config('app.apiItDesk'). 'sync_from_work_order';
            $client = new \GuzzleHttp\Client();

            $idWo = $this->data['id_wo'];
            $dataMaster=null; $dataDetail=null; $dataLog=null;
       
            // get Data WO by ID WO
            $classDB = new Class_TransactionWoMst();
            $resultClassDBMaster = $classDB->show(['id_wo' => $idWo]);
            if($resultClassDBMaster!=null)
            {
                $dataMaster = $resultClassDBMaster[0];
            }
         
            $classDB = new Class_TransactionWoDetail();
            $resultClassDBDetail = $classDB->show(['id_wo' => $idWo]);
            if($resultClassDBDetail!=null)
            {
                $dataDetail = $resultClassDBDetail;
            }
        
            $classDB = new Class_WOLogs();
            $resultClassDBLog = $classDB->show(['id_wo' => $idWo]);
            if($resultClassDBLog!=null)
            {
                $dataLog = $resultClassDBLog;
            }
         
            $response = $client->request('POST', $urlServer, [
                'json' => [
                    'action' => 'updated',
                    'classTransaction' => 'transactionWoMst',
                    'transaction' => $dataMaster,
                    'transaction_detail' => $dataDetail,
                    'transaction_log' => $dataLog,
                ]
            ]);

            $resultResponse = json_decode($response->getBody(), true);
    
            if($resultResponse['status']==true)
            {
                return [
                    'success' => true,
                    'message' => 'Sent Message successful',
                ];
            }
            else
            {
                return [
                    'success' => false,
                    'message' => 'failed response API Whatsapp',
                ];
            }
        }    
        catch (\Exception $ex) {
            return $ex;
        }
    }

}