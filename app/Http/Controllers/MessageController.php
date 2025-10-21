<?php

namespace App\Http\Controllers;

use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function search($search) {
        if(!empty($search)){
            $data = Message::where('name', 'LIKE', '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->paginate(20);
            return MessageResource::collection($data);
        }
        $this->index();
    }

    public function indexAll() {
        $data = Message::orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();
        return MessageResource::collection($data);
    }

    public function index() {
        $data = Message::orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate(20);
        return MessageResource::collection($data);
    }

    public function store(Request $request) {
        $data = new Message();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->title = $request->title;
        $data->message = $request->message;
        $data->status = $request->status;
        $data->updated_at = now();
        $data->created_at = now();
        $data->save();
        /*  */
        return response()->json([
            'message' => 'Message saved Successfully.',
            'status' => 1,
            'data' => new MessageResource($data)
        ]);
    }

    public function update(Request $request, $id){
        $data = Message::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->title = $request->title;
        $data->message = $request->message;
        $data->status = $request->status;
        $data->updated_at = now();
        $data->save();
        /*  */
        return response()->json([
            'message' => 'Message saved Successfully.',
            'status' => 1,
            'data' => new MessageResource($data)
        ]);
    }

    public function view($id) {
        $data = Message::find($id);
        return new MessageResource($data);
    }

    public function delete($id) {
        $data = Message::find($id);
        $data->delete();
        return response()->json([
            'message' => 'Message deleted Successfully.',
            'status' => 1,
            'data' => []
        ]);

    }
}
