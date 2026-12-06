<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SyncroniseITDesk extends Controller
{
    public function createITDesk(Request $request)
    {
        try
        {
            $woRequest = new WORequest();
            $data = $woRequest->getWORequestTransaction($request); 

            $result=response()->json([
                'status' => 'success',
                'message' => 'Syncronise IT Desk Successfuly',
                'data' => $data
            ]);

            return $result;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}
