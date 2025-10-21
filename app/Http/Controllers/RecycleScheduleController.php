<?php

namespace App\Http\Controllers;


use App\Http\Resources\RecycleScheduleResource;
use App\Models\RecycleCenter;
use App\Models\RecycleSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/*  Default   =   1
    Customer  =   2
    Recycler  =   3   */

class RecycleScheduleController extends Controller
{
    
    public function index(){
        $data = RecycleSchedule::orderBy('updated_at', 'DESC')->paginate(20);
        return RecycleScheduleResource::collection($data);
    }

    public function view($id){
        $data = RecycleSchedule::with(['center'])->find($id);
        return new RecycleScheduleResource($data);
    }

    public function store(Request $request){
        $data = new RecycleSchedule();
        /* ---------- CUSTOMER ---------- */
        $data->customerId = $request->customerId;
        $data->customerName = $request->customerName;
        $data->customerPhone = $request->customerPhone;
        $data->customerAddress = $request->customerAddress;
        $data->customerStatus = $request->customerStatus;
        $data->requestDate = $request->requestDate;
        $data->requestTime = $request->requestTime;
        /* ---------- RECYCLER ---------- */
        $data->recyclerId = $request->recyclerId;
        $data->recyclerStatus = $request->recyclerStatus;
        $data->recyclerName = $request->recyclerName;
        $data->recyclerAddress = $request->recyclerAddress;
        $data->collectionTime = $request->collectionTime;
        $data->collectionDate = $request->collectionDate;
        /* ---------- CENTER ---------- */
        $data->centerId = $request->id;
        $data->centerName = $request->centerName;
        $data->centerPhone = $request->centerPhone;
        $data->created_at = now();
        $data->updated_at = now();
        $data->save();
        return response()->json([
            'message' => 'Data saved successfully.',
            'status' => 1,
            'data' => new RecycleScheduleResource($data)
        ]);
    }

    public function update(Request $request, $id){
        $data = RecycleSchedule::find($id);
        /* ---------- CUSTOMER ---------- */
        $data->customerId = $request->customerId;
        $data->customerName = $request->customerName;
        $data->customerPhone = $request->customerPhone;
        $data->customerAddress = $request->customerAddress;
        $data->customerStatus = $request->customerStatus;
        $data->requestDate = $request->requestDate;
        $data->requestTime = $request->requestTime;
        /* ---------- RECYCLER ---------- */
        $data->recyclerId = $request->recyclerId;
        $data->recyclerStatus = $request->recyclerStatus;
        $data->recyclerName = $request->recyclerName;
        $data->recyclerAddress = $request->recyclerAddress;
        $data->collectionTime = $request->collectionTime;
        $data->collectionDate = $request->collectionDate;
        /* ---------- CENTER ---------- */
        $data->centerId = $request->id;
        $data->centerName = $request->centerName;
        $data->centerPhone = $request->centerPhone;
        $data->updated_at = now();
        $data->save();
        return response()->json([
            'message' => 'Data saved successfully.',
            'status' => 1,
            'data' => new RecycleScheduleResource($data)
        ]);
    }

    public function delete($id){
            $data = RecycleSchedule::find($id)->delete();
            return response()->json([
                'message' => "Data deleted successfully",
                'status' => 1,
                'data' => []
            ]);
    }

    public function searchCustomers($search){
        if(!empty($search)){
            $data = RecycleSchedule::whereNotNull('customerId')
                    ->where('customerName', 'LIKE', '%' . $search . '%')
                    ->orderBy('updated_at', 'DESC')
                    ->paginate(20);
            return RecycleScheduleResource::collection($data);
        } else {
            $data = RecycleSchedule::whereNotNull('customerId')
                    ->orderBy('updated_at', 'DESC')
                    ->paginate(20);
            return RecycleScheduleResource::collection($data);
        }
    }

    public function searchOfRecyclers($search){
        $data = RecycleSchedule::whereNotNull('centerId')
                ->where('centerName', 'LIKE', '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
        return RecycleScheduleResource::collection($data);
    }

    public function searchOfCenters($search){
        $data = RecycleSchedule::where('centerName', 'LIKE', '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
        return RecycleScheduleResource::collection($data);
    }

    /* ---------------------------------
        CUSTOMER
    ----------------------------------- */
    public function indexByCustomerId(){
        $userId = Auth::user()->id;
        $data = RecycleSchedule::where('customerId', $userId)
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
        return RecycleScheduleResource::collection($data);
    }

    public function searchByCustomerId($search){
        $userId = Auth::user()->id;
        if(!empty($search)) {
            $data = RecycleSchedule::where('customerId', $userId)
                ->where('centerName', 'LIKE' , '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
            return RecycleScheduleResource::collection($data);
        }
        $data = RecycleSchedule::where('customerId', $userId)
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
        return RecycleScheduleResource::collection($data);
    }

    /* ---------------------------------
        RECYCLER
    ----------------------------------- */
    public function indexByRecyclerId(){
        $userId = Auth::user()->id;
        $centerIds = RecycleCenter::where('userId', $userId)->pluck('id');
        $data = RecycleSchedule::whereIn('centerId', $centerIds)
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
        return RecycleScheduleResource::collection($data);
    }

    public function searchByRecyclerId($search){
        $userId = Auth::user()->id;
        if(!empty($search)) {
            $centerIds = RecycleCenter::where('userId', $userId)->pluck('id');
            $data = RecycleSchedule::whereIn('centerId', $centerIds)
                ->where('customerName', 'LIKE' , '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
            return RecycleScheduleResource::collection($data);
        }
        $data = RecycleSchedule::where('customerId', $userId)
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
        return RecycleScheduleResource::collection($data);
    }




    public function indexAll(){
        $data = RecycleSchedule::orderBy('updated_at', 'DESC')->get();
        return RecycleScheduleResource::collection($data);
    }

    public function indexByUser(){
            $userId = Auth::user()->id;
            $data = RecycleSchedule::where('customerId', $userId)
                    ->orWhere('recyclerId', $userId)
                    ->orderBy('updated_at', 'DESC')
                    ->paginate(20);
            return RecycleScheduleResource::collection($data);
    }

    public function indexOfCustomers(){
        $data = RecycleSchedule::whereNotNull('customerId')
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
        return RecycleScheduleResource::collection($data);
    }

    public function indexOfRecyclers(){
        $data = RecycleSchedule::whereNotNull('centerId')
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
        return RecycleScheduleResource::collection($data);
    }


    public function storeOfCustomer(Request $request){
        Log::Info('$request');
        Log::Info($request);
        $customerId = Auth::user()->id;
        $data = new RecycleSchedule();
        $data->customerId = $customerId;
        $data->customerName = $request->customerName;
        $data->customerPhone = $request->customerPhone;
        $data->customerAddress = $request->customerAddress;
        $data->customerStatus = $request->customerStatus;
        $data->requestDate = $request->requestDate;
        $data->requestTime = $request->requestTime;
        $data->centerId = $request->centerId;
        $data->centerName = $request->centerName;
        $data->centerPhone = $request->centerPhone;
        $data->centerAddress = $request->centerAddress;
        $data->created_at = now();
        $data->updated_at = now();
        $data->save();
        return response()->json([
            'message' => 'Data saved successfully.',
            'status' => 1,
            'data' => new RecycleScheduleResource($data)
        ]);
    }

    public function updateOfRecycler(Request $request, $id){
        Log::Info('$request');
        Log::Info($request);
        $recyclerId = Auth::user()->id;
        $data = RecycleSchedule::find($id);
        $data->recyclerId = $recyclerId;
        $data->recyclerStatus = $request->recyclerStatus;
        if(!empty($request->customerStatus)){
            $data->customerStatus = $request->customerStatus;
        }
        $data->recyclerName = $request->recyclerName;
        $data->recyclerAddress = $request->recyclerAddress;
        $data->recyclerPhone = $request->recyclerPhone;
        $data->collectionTime = $request->collectionTime;
        $data->collectionDate = $request->collectionDate;
        $data->created_at = now();
        $data->updated_at = now();
        $data->save();
        return response()->json([
            'message' => 'Data saved successfully.',
            'status' => 1,
            'data' => new RecycleScheduleResource($data)
        ]);
    }

    public function updateRecycler(Request $request, $id){
            $data = RecycleSchedule::find($id);
            $data->recyclerId = $request->recyclerId;
            $data->recyclerStatus = $request->recyclerStatus;
            $data->recyclerName = $request->recyclerName;
            $data->recyclerAddress = $request->recyclerAddress;
            $data->collectionTime = $request->collectionTime;
            $data->collectionDate = $request->collectionDate;
            $data->centerId = $request->centerid;
            $data->updated_at = now();
            $data->save();
            return response()->json([
                'message' => 'Data saved successfully.',
                'status' => 1,
                'data' => new RecycleScheduleResource($data)
            ]);
    }

    public function updateCustomer(Request $request, $id){
            $data = RecycleSchedule::find($id);
            $data->customerId = $request->customerId;
            $data->customerName = $request->customerName;
            $data->customerPhone = $request->customerPhone;
            $data->customerAddress = $request->customerAddress;
            $data->customerStatus = $request->customerStatus;
            $data->requestDate = $request->requestDate;
            $data->requestTime = $request->requestTime;
            $data->centerId = $request->centerid;
            $data->updated_at = now();
            $data->save();
            return response()->json([
                'message' => 'Data saved successfully.',
                'status' => 1,
                'data' => new RecycleScheduleResource($data)
            ]);
    }

    public function updateCustomerStatus(Request $request, $id){
            $data = RecycleSchedule::find($id);
            $data->customerStatus = $request->customerStatus;
            $data->updated_at = now();
            $data->save();
            return response()->json([
                'message' => 'Data saved successfully.',
                'status' => 1,
                'data' => new RecycleScheduleResource($data)
            ]);
    }

    public function updateRecyclerStatus(Request $request, $id){
            $data = RecycleSchedule::find($id);
            $data->recyclerStatus = $request->recyclerStatus;
            $data->updated_at = now();
            $data->save();
            return response()->json([
                'message' => 'Data saved successfully.',
                'status' => 1,
                'data' => new RecycleScheduleResource($data)
            ]);
    }

}

