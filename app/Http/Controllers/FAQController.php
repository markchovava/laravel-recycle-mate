<?php

namespace App\Http\Controllers;

use App\Http\Resources\FAQResource;
use App\Models\FAQ;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FAQController extends Controller
{
    public function search($search) {
        if(!empty($search)){
            $data = FAQ::with(['user'])
                ->where('question', 'LIKE', '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->paginate(20);
            return FAQResource::collection($data);
        }
        $this->index();
    }

    public function indexAll() {
        $data = FAQ::with(['user'])
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();
        return FAQResource::collection($data);
    }

    public function index() {
        $data = FAQ::with(['user'])
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate(20);
        return FAQResource::collection($data);
    }

    public function store(Request $request) {
        Log::info($request);
        $userId = Auth::user()->id;
        $data = new FAQ();
        $data->userId = $userId;
        $data->question = $request->question;
        $data->answer = $request->answer;
        $data->updated_at = now();
        $data->created_at = now();
        $data->save();
        /*  */
        return response()->json([
            'message' => 'FAQ saved Successfully.',
            'status' => 1,
            'data' => new FAQResource($data)
        ]);
    }

    public function update(Request $request, $id){
        $data = FAQ::find($id);
        $userId = Auth::user()->id;
        $data->userId = $userId;
        $data->question = $request->question;
        $data->answer = $request->answer;
        $data->updated_at = now();
        $data->save();
        /*  */
        return response()->json([
            'message' => 'FAQ saved Successfully.',
            'status' => 1,
            'data' => new FAQResource($data)
        ]);
    }

    public function view($id) {
        $data = FAQ::with(['user'])->find($id);
        return new FAQResource($data);
    }

    public function delete($id) {
        $data = FAQ::find($id);
        $data->delete();
        return response()->json([
            'message' => 'FAQ deleted Successfully.',
            'status' => 1,
            'data' => []
        ]);

    }

}
