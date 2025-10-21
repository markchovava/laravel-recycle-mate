<?php

namespace App\Http\Controllers;

use App\Http\Resources\AppInfoResource;
use App\Models\AppInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AppInfoController extends Controller
{
    
    public function store(Request $request){
        $userId = Auth::user()->id ?? $request->userId;
        $data = AppInfo::first();
        if(!isset($data)) {
            Log::info("--------- New");
            $data = new AppInfo();
            $data->userId = $userId;
            $data->name = $request->name;
            $data->phone = $request->phone;
            $data->email = $request->email;
            $data->address = $request->address;
            $data->description = $request->description;
            $data->website = $request->website;
            $data->facebook = $request->facebook;
            $data->linkedin = $request->linkedin;
            $data->whatsapp = $request->whatsapp;
            $data->twitter = $request->twitter;
            $data->tiktok = $request->tiktok;
            $data->instagram = $request->instagram;
            $data->updated_at = now();
            $data->created_at = now();
            $data->save();
            /*  */
            return response()->json([
                'status' => 1,
                'message' => 'Data successfully saved.',
                'data' => new AppInfoResource($data),
            ]);
        }
        $userId = Auth::user()->id ?? $request->userId;
        $data = AppInfo::first();
        $data->userId = $userId;
        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->address = $request->address;
        $data->description = $request->description;
        $data->website = $request->website;
        $data->facebook = $request->facebook;
        $data->linkedin = $request->linkedin;
        $data->whatsapp = $request->whatsapp;
        $data->twitter = $request->twitter;
        $data->tiktok = $request->tiktok;
        $data->instagram = $request->instagram;
        $data->updated_at = now();
        $data->save();
        Log::info($data);
        return response()->json([
            'status' => 1,
            'message' => 'Data successfully saved.',
            'data' => new AppInfoResource($data),
        ]);
    }

  
    public function view(){
        $data = AppInfo::with(['user'])->first();
        if(!isset($data)) {
            return response()->json([
                'data' => '' 
            ]);
        }
        return new AppInfoResource($data);
       
    }


}
