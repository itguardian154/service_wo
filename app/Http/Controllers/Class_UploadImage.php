<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use DateTime;

class Class_UploadImage extends Controller
{
    // WO
    public function uploadImageRequestWo(UploadedFile $image,$idWo)
    {
        try
        {
            // cek if pdf
            if($image->getClientOriginalExtension() =='pdf')
            {
                
                $imageName = 'PDF_REQUEST_'.$idWo.'.'. $image->getClientOriginalExtension();
                $path = 'work_order_master' . '/' . $imageName;
                // $image->move(public_path('storage' . DIRECTORY_SEPARATOR . $path));

                // Save the PDF to the public storage path
                $image->move(public_path('storage/work_order_master'), $imageName);
                
            }
            else
            {
                
                $imageName = 'IMG_REQUEST_'.$idWo.'.'. $image->getClientOriginalExtension();
                $image = Image::make($image)->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                });

                $path = 'work_order_master' . '/' . $imageName;
                $image->save(public_path('storage' . DIRECTORY_SEPARATOR . $path));
                
            }
          
            return  $imageName;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    public function uploadImageResultWo(UploadedFile $image,$idWo)
    {
        try
        {
               // cek if pdf
               if($image->getClientOriginalExtension() =='pdf')
               {
                   
                   $imageName = 'PDF_REQUEST_'.$idWo.'.'. $image->getClientOriginalExtension();
                   $path = 'work_order_master' . '/' . $imageName;
                   // $image->move(public_path('storage' . DIRECTORY_SEPARATOR . $path));
   
                   // Save the PDF to the public storage path
                   $image->move(public_path('storage/work_order_master'), $imageName);
                   
               }
               else
               {
                    $imageName = 'PDF_RESULT_'.$idWo.'.'. $image->getClientOriginalExtension();
                    $image = Image::make($image)->resize(800, null, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    $path = 'work_order_master' . '/' . $imageName;
                    $image->save(public_path('storage' . DIRECTORY_SEPARATOR . $path));
               }
         
            return  $imageName;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    public function uploadImageRequestWoDetail(UploadedFile $image,$idWo,$idKaryawan)
    {
        try
        {
            $randomNumber = rand(100, 999);
            // cek if pdf
            if($image->getClientOriginalExtension() =='pdf')
            {
                $imageName = 'PDF_RESULT_'.$idWo.'-'.$idKaryawan.'-'.$randomNumber.'.'. $image->getClientOriginalExtension();
                $path = 'work_order_detail' . '/' . $imageName;
                // $image->move(public_path('storage' . DIRECTORY_SEPARATOR . $path));

                // Save the PDF to the public storage path
                $image->move(public_path('storage/work_order_detail'), $imageName);
            }
            else
            {                
                $imageName = 'PDF_RESULT_'.$idWo.'-'.$idKaryawan.'-'.$randomNumber.'.'. $image->getClientOriginalExtension();
                $image = Image::make($image)->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                });

                $path = 'work_order_detail' . '/' . $imageName;
                $image->save(public_path('storage' . DIRECTORY_SEPARATOR . $path));   
            }
          
            return  $imageName;
        } catch (\Exception $ex) {
            dd($ex);
            return $ex;
        }
    }

    // CR
    public function uploadImageRequestCr(UploadedFile $image,$idCr)
    {
        try
        {
            // cek if pdf
            if($image->getClientOriginalExtension() =='pdf')
            {
                
                $imageName = 'PDF_REQUEST_'.$idCr.'.'. $image->getClientOriginalExtension();
                $path = 'creative_request_master' . '/' . $imageName;
                // $image->move(public_path('storage' . DIRECTORY_SEPARATOR . $path));

                // Save the PDF to the public storage path
                $image->move(public_path('storage/work_order_master'), $imageName);
            }
            else
            {
                
                $imageName = 'IMG_REQUEST_'.$idCr.'.'. $image->getClientOriginalExtension();
                $image = Image::make($image)->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
        
                $path = 'creative_request_master' . '/' . $imageName;
                $image->save(public_path('storage' . DIRECTORY_SEPARATOR . $path));
            }
          
            return  $imageName;
        } catch (\Exception $ex) {
            return $ex;
        }
    }

    public function uploadImageRequestCRDetail(UploadedFile $image,$idCr,$idKaryawan)
    {
        try
        {
            $randomNumber = rand(100, 999);
            // cek if pdf
            if($image->getClientOriginalExtension() =='pdf')
            {
                $imageName = 'PDF_RESULT_'.$idCr.'-'.$idKaryawan.'-'.$randomNumber.'.'. $image->getClientOriginalExtension();
                $path = 'creative_request_detail' . '/' . $imageName;
                // $image->move(public_path('storage' . DIRECTORY_SEPARATOR . $path));

                // Save the PDF to the public storage path
                $image->move(public_path('storage/creative_request_detail'), $imageName);
            }
            else
            {                
                $imageName = 'IMG_RESULT_'.$idCr.'-'.$idKaryawan.'-'.$randomNumber.'.'. $image->getClientOriginalExtension();
                $image = Image::make($image)->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                });

                $path = 'creative_request_detail' . '/' . $imageName;
                $image->save(public_path('storage' . DIRECTORY_SEPARATOR . $path));   
            }
          
            return  $imageName;
        } catch (\Exception $ex) {
            return $ex;
        }
    }
}
