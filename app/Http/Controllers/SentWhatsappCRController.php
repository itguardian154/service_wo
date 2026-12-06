<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\API_Service;

class SentWhatsappCRController extends Controller
{
   # Get Name Apps
   private function getNamaApps()
   {
       return '*Creative Request*';
   }
   # End Name Apps

   # Watermark Footer
   private function getWatermarkFooter()
   {   
       return "[sent by Bot Loka]";
   }
   # End Watermark Footer
   
   # Access
   private function getAccess()
   {   
       return "https://salokapark.app/workorder/dashboard";
   }
   # End Access

   # Body
   private function getBodyRequestCR($request)
   {
           $name=''; $requestName=''; $noTransaction=''; $departemenRequest='-'; $goals=''; $dateOfUse='';
           if (isset($request['name'])) {$name = $request['name'];}
           if (isset($request['request_name'])) {$requestName = $request['request_name'];}
           if (isset($request['no_transaction'])) {$noTransaction = $request['no_transaction'];}
           if (isset($request['depatemen_request'])) {$departemenRequest = $request['depatemen_request'];}
           if (isset($request['goals'])) {$goals = $request['goals'];}
           if (isset($request['date_of_use'])) {$dateOfUse = $request['date_of_use'];}

           $message = $this->getNamaApps()." \n\n".
           "Dear Bapak/Ibu *".$name."* \n".
           "Request Creative Request dengan data sebagai berikut:"." \n\n".
           "Nomor : \n*".$noTransaction."* \n".
           "Dari Departemen : \n*".$departemenRequest."* \n".
           "Name : \n*".$requestName."* \n".
           "Goals : \n*".$goals."* \n\n".
           "Tanggal digunakan : \n*".$dateOfUse."* \n\n";
           return $message;
   }
   # End Body

   # Sent Message
   public function sentWhatsappRequestCR($request)
   {
       $telephone='';
       if (isset($request['telephone']) && $request['telephone']!='') {$telephone = $request['telephone'];}
       if($telephone=='')
       {
           return null;   
       }

       $message='';
       $message = $this->getBodyRequestCR($request).
       "Mohon untuk dapat melakukan pengecekan dan Approval/Reject permintaan tersebut."." \n".
       "Matur Nuwun."." \n\n".
       "Access : ".$this->getAccess(). " \n".
       $this->getWatermarkFooter();
     
       $requestClassAPI = [];
       $requestClassAPI['telephone'] = $telephone;
       $requestClassAPI['message'] = $message;
    
       $classAPI = new API_Service();
       $resultClassAPI = $classAPI->sentWhatsapp($requestClassAPI);
       return $resultClassAPI;
   }

   public function sentWhatsappRequestCRApprove($request)
   {
       $telephone='';
       if (isset($request['telephone']) && $request['telephone']!='') {$telephone = $request['telephone'];}
       if($telephone=='')
       {
           return null;   
       }

       $message='';
       $message = $this->getBodyRequestCR($request).
       "Status : *Sudah disetujui.*"." \n\n".
       "Access : ".$this->getAccess(). " \n".
       $this->getWatermarkFooter();
     
       $requestClassAPI = [];
       $requestClassAPI['telephone'] = $telephone;
       $requestClassAPI['message'] = $message;
    
       $classAPI = new API_Service();
       $resultClassAPI = $classAPI->sentWhatsapp($requestClassAPI);
       return $resultClassAPI;
   }

   public function sentWhatsappRequestCRBack($request)
   {
       $telephone=''; $status='';
       if (isset($request['telephone']) && $request['telephone']!='') {$telephone = $request['telephone'];}
       if (isset($request['status']) && $request['status']!='') {$status = $request['status'];}
       if($telephone=='')
       {
           return null;   
       }
       if($status=='0')
       {
           $status='Dikembalikan ke draft.';   
       }
       if($status=='1')
       {
           $status='Diterima Departemen (On Progress).';   
       }
       if($status=='2')
       {
           $status='Dikembalikan untuk diperiksa.';   
       }
       if($status=='3')
       {
           $status='Sudah Diterima Departemen (Approve).';   
       }
       if($status=='9')
       {
           $status='Direject.';   
       }

       $message='';
       $message = $this->getBodyRequestCR($request).
       "Status : *".$status."*"." \n\n".
       "Access : ".$this->getAccess(). " \n".
       $this->getWatermarkFooter();
     
       $requestClassAPI = [];
       $requestClassAPI['telephone'] = $telephone;
       $requestClassAPI['message'] = $message;
    
       $classAPI = new API_Service();
       $resultClassAPI = $classAPI->sentWhatsapp($requestClassAPI);
       return $resultClassAPI;
   }
   
   # End Sent Message
}
