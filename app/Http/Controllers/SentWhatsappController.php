<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\API_Service;

class SentWhatsappController extends Controller
{
    # Get Name Apps
    private function getNamaApps()
    {
        return '*Work Order*';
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
    private function getBodyRequestWorkOrder($request)
    {
            $name=''; $noTransaction=''; $jobName='-'; $departemen=''; $subDepartemen='-'; $dateTransaction='';
            if (isset($request['name'])) {$name = $request['name'];}
            if (isset($request['no_transaction'])) {$noTransaction = $request['no_transaction'];}
            if (isset($request['job_name'])) {$jobName = $request['job_name'];}
            if (isset($request['departemen'])) {$departemen = $request['departemen'];}
            if (isset($request['sub_departemen'])) {$subDepartemen = $request['sub_departemen'];}
            if (isset($request['date_transaction'])) {$dateTransaction = $request['date_transaction'];}
          
            if($dateTransaction!='')
            {
                $carbonDate = Carbon::parse($dateTransaction);
                $dateTransaction = $carbonDate->translatedFormat('l, d F Y H:i:s');
            }

            $message = $this->getNamaApps()." \n\n".
            "Dear Bapak/Ibu *".$name."* \n".
            "Request Work Order dengan data sebagai berikut:"." \n\n".
            "Nomor : \n*".$noTransaction."* \n".
            "Job : \n*".$jobName."* \n\n".
            "Dari Departemen : \n*".$departemen." (".$subDepartemen.")* \n".
            "Tanggal Pengajuan : \n*".$dateTransaction."* \n\n";
            return $message;
    }
    # End Body

    # Sent Message
    public function sentWhatsappRequestWorkOrder($request)
    {
        $telephone='';
        if (isset($request['telephone']) && $request['telephone']!='') {$telephone = $request['telephone'];}
        if($telephone=='')
        {
            return null;   
        }

        $message='';
        $message = $this->getBodyRequestWorkOrder($request).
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

    public function sentWhatsappRequestWorkOrderApprove($request)
    {
        $telephone='';
        if (isset($request['telephone']) && $request['telephone']!='') {$telephone = $request['telephone'];}
        if($telephone=='')
        {
            return null;   
        }

        $message='';
        $message = $this->getBodyRequestWorkOrder($request).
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

    public function sentWhatsappRequestWorkOrderBack($request)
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
        $message = $this->getBodyRequestWorkOrder($request).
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
