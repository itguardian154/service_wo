<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class API_Service extends Controller
{
    public function getDataKaryawan($request)
    {
       
        $idDepartemen=''; $idSubDepartemen=''; $idKaryawan=''; $grade=''; $pos=''; $nip='';
      
        if (isset($request['id_departemen']) && $request['id_departemen']!='') {$idDepartemen = $request['id_departemen'];}
        if (isset($request['id_sub_departemen']) && $request['id_sub_departemen']!='') {$idSubDepartemen = $request['id_sub_departemen'];}
        if (isset($request['id_karyawan']) && $request['id_karyawan']!='') {$idKaryawan = $request['id_karyawan'];}
        if (isset($request['grade']) && $request['grade']!='') {$grade = $request['grade'];}
        if (isset($request['pos']) && $request['pos']!='') {$pos = $request['pos'];}
        if (isset($request['nip']) && $request['nip']!='') {$nip = $request['nip'];}
        try
        {
            $result=[];
      
            $urlServerLokaHR = config('app.apiLokaHR');
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', $urlServerLokaHR.'get_karyawan_byID', [
                'json' => [
                    'id_departemen' => $idDepartemen,
                    'id_sub_departemen' => $idSubDepartemen,
                    'id_karyawan' => $idKaryawan,
                    'grade' => $grade,
                    'pos' => $pos,
                    'nip' => $nip,
                ],
            ]);  
            $jsonData = json_decode($response->getBody(), true);
       
            if($jsonData['status']=='success' && $jsonData['data']!=null)
            {
                $result = $jsonData['data'];
            }
            else
            {
                $result=null;
            }
       
            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    public function sentWhatsapp($request)
    {
        $telephone=''; $message='';
        if (isset($request['telephone']) && $request['telephone']!='') {$telephone = $request['telephone'];}
        if (isset($request['message']) && $request['message']!='') {$message = $request['message'];}
        // $telephone='085941304991';
        try
        {
            $urlServer = config('app.apiWhatsapp');
            $client = new \GuzzleHttp\Client();

            $response = $client->request('POST', $urlServer, [
                'headers' => [
                    // 'Authorization' => '+PkfUaYYGfR1+gRCx9no',
                    'Authorization' => '2RhqkkL3Vrp8FkRFcRpi',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'target' => $telephone,
                    'message' => $message
                ],
            ]);
            $data = json_decode($response->getBody(), true);
            if($data['status']==true)
            {
                return [
                    'success' => true,
                    'message' => 'Sent Message successful',
                    'data' => $data['detail']
                ];
            }
            else
            {
                return [
                    'success' => false,
                    'message' => 'failed response API Whatsapp',
                    'data' =>''
                ];
            }
            return $result;
        } catch (\Exception $ex) {
            return [
                'success' => false,
                'message' => $ex->getMessage()
            ];
        }
    }
}
