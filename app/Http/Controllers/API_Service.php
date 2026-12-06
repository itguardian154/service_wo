<?php

namespace App\Http\Controllers;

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

    public function getServiceWhatsapp($telephone, $message, $masterMenuId = 20)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'timeout' => 30,
            ]);

            $baseUrl = rtrim(config('app.notificationBaseUrl'), '/');
            $url = $baseUrl . '/notifications';

            $response = $client->request('POST', $url, [
                'headers' => [
                    'Authorization' => config('app.notificationApiKey'),
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'master_module_id' => 10,
                    'master_menu_id' => $masterMenuId,
                    'recipient_name' => 'Users',
                    'recipient_phone' => $telephone,
                    'type' => 'text',
                    'title' => 'Notification',
                    'message' => $message,
                    'assets' => null,
                    'asset_name' => null,
                    'delay' => 10,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            $success = !is_array($data) || !array_key_exists('status', $data)
                ? true
                : (bool) $data['status'];

            return [
                'success' => $success,
                'message' => $success
                    ? 'Sent notification successful'
                    : 'Failed response API Notifications',
                'data' => $data,
            ];
        } catch (\GuzzleHttp\Exception\RequestException $ex) {
            $response = $ex->getResponse();

            return [
                'success' => false,
                'message' => $ex->getMessage(),
                'error' => $response ? (string) $response->getBody() : null,
            ];
        } catch (\Exception $ex) {
            return [
                'success' => false,
                'message' => $ex->getMessage(),
            ];
        }
    }
}
