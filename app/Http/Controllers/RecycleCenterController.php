<?php

namespace App\Http\Controllers;

use App\Http\Resources\RecycleCenterResource;
use App\Models\RecycleCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RecycleCenterController extends Controller
{

    private $upload_location = 'storage/center/';
    
    public function search($search) {
        if(!empty($search)){
            $data = RecycleCenter::where('name', 'LIKE', '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
            return RecycleCenterResource::collection($data);
        }
        $data = RecycleCenter::orderBy('updated_at', 'DESC')
                ->paginate(20);
        return RecycleCenterResource::collection($data);
    }

    public function indexAll() {
        $data = RecycleCenter::orderBy('updated_at', 'DESC')
            ->orderBy('name', 'ASC')
            ->get();
        return RecycleCenterResource::collection($data);
    }

    public function index() {
        $data = RecycleCenter::orderBy('updated_at', 'DESC')
            ->orderBy('name', 'ASC')
            ->paginate(20);
        return RecycleCenterResource::collection($data);
    }

    public function store(Request $request) {
        // Log::info($request);
        $userId = Auth::user()->id ?? $request->userId;
        $data = new RecycleCenter();
        $data->userId = $userId;
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->postalCode = $request->postalCode;
        $data->description = $request->description;
        $data->address = $request->address;
        $data->latitude = $request->latitude;
        $data->longitude = $request->longitude;
        $data->city = $request->city;
        $data->province = $request->province;
        $data->weekdayOpenTime = $request->weekdayOpenTime;
        $data->weekdayCloseTime = $request->weekdayCloseTime;
        $data->weekendOpenTime = $request->weekendOpenTime;
        $data->weekendCloseTime = $request->weekendCloseTime;
        $data->holidayOpenTime = $request->holidayOpenTime;
        $data->holidayCloseTime = $request->holidayCloseTime;
        $data->updated_at = now();
        $data->created_at = now();
        if( $request->file('image') ) {
            $image = $request->file('image');
            $image_extension = strtolower($image->getClientOriginalExtension());
            $image_name = date('YmdHi'). '.' . $image_extension;
            if (!file_exists($this->upload_location)) {
                mkdir($this->upload_location, 0755, true);
            }
            $image->move($this->upload_location, $image_name);
            $data->image = $this->upload_location . $image_name;
        }
        $data->save();
        /*  */
        return response()->json([
            'message' => 'RecycleCenter saved Successfully!!...',
            'status' => 1,
            'data' => new RecycleCenterResource($data),
        ]);
    }

    public function update(Request $request, $id){
        // Log::info($request);
        $userId = Auth::user()->id ?? $request->userId;
        $data = RecycleCenter::find($id);
        $data->name = $request->name;
        $data->userId = $userId;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->postalCode = $request->postalCode;
        $data->description = $request->description;
        $data->address = $request->address;
        $data->latitude = $request->latitude ?? "";
        $data->longitude = $request->longitude ?? "";
        $data->city = $request->city;
        $data->province = $request->province;
        $data->weekdayOpenTime = $request->weekdayOpenTime;
        $data->weekdayCloseTime = $request->weekdayCloseTime;
        $data->weekendOpenTime = $request->weekendOpenTime;
        $data->weekendCloseTime = $request->weekendCloseTime;
        $data->holidayOpenTime = $request->holidayOpenTime;
        $data->holidayCloseTime = $request->holidayCloseTime;
        $data->updated_at = now();
         if( $request->file('image') ) {
            $image = $request->file('image');
            $image_extension = strtolower($image->getClientOriginalExtension());
            $image_name = date('YmdHi'). '.' . $image_extension;
            if($data->image){
                if(file_exists(public_path($this->upload_location . $data->image))){
                    unlink($this->upload_location . $data->image);
                }
                $image->move($this->upload_location, $image_name);
                $data->image = $this->upload_location . $image_name;                    
            }else{
                $image->move($this->upload_location, $image_name);
                $data->image = $this->upload_location . $image_name;
            }              
        }
        $data->save();
        /*  */
        return response()->json([
            'message' => 'RecycleCenter saved Successfully!!...',
            'status' => 1
        ]);
    }


    public function view($id) {
        $data = RecycleCenter::with(['user'])->find($id);
         return response()->json([
            'message' => 'Recycle Center Data!!...',
            'status' => 1,
            'data' => new RecycleCenterResource($data),
        ]);
    }

    public function delete($id) {
        $data = RecycleCenter::find($id);
        if($data->image){
            if(file_exists(public_path($this->upload_location . $data->image))){
                unlink($this->upload_location . $data->image);
            }                   
        }
        $data->delete();
        return response()->json([
            'message' => 'RecycleCenter deleted Successfully!!...',
            'status' => 1,
            'data' => [],
        ]);

    }

}
