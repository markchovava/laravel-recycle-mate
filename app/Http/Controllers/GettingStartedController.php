<?php

namespace App\Http\Controllers;

use App\Http\Resources\GettingStartedResource;
use App\Models\GettingStarted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GettingStartedController extends Controller
{
    
    public function search($search) {
        if(!empty($search)){
            $data = GettingStarted::with(['user'])
                ->where('title', 'LIKE', '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->paginate(20);
            return GettingStartedResource::collection($data);
        }
        $this->index();
    }

    public function indexAll() {
        $data = GettingStarted::with(['user'])
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();
        return GettingStartedResource::collection($data);
    }

    public function index() {
        $data = GettingStarted::with(['user'])
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate(20);
        return GettingStartedResource::collection($data);
    }

    public function store(Request $request) {
        $userId = Auth::user()->id;
        $data = new GettingStarted();
        $data->userId = $userId;
        $data->title = $request->title;
        $data->content = $request->content;
        $data->updated_at = now();
        $data->created_at = now();
        $data->save();
        /*  */
        return response()->json([
            'message' => 'GettingStarted saved Successfully.',
            'status' => 1,
            'data' => new GettingStartedResource($data)
        ]);
    }

    public function update(Request $request, $id){
        $data = GettingStarted::find($id);
        $userId = Auth::user()->id;
        $data->userId = $userId;
        $data->title = $request->title;
        $data->content = $request->content;
        $data->updated_at = now();
        $data->save();
        /*  */
        return response()->json([
            'message' => 'GettingStarted saved Successfully.',
            'status' => 1,
            'data' => new GettingStartedResource($data)
        ]);
    }

    public function view($id) {
        $data = GettingStarted::with(['user'])->find($id);
        return new GettingStartedResource($data);
    }

    public function delete($id) {
        $data = GettingStarted::find($id);
        $data->delete();
        return response()->json([
            'message' => 'GettingStarted deleted Successfully.',
            'status' => 1,
            'data' => []
        ]);
    }

}
