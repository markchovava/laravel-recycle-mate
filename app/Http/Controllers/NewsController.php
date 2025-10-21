<?php

namespace App\Http\Controllers;

use App\Http\Resources\NewsResource;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    
    private $upload_location = 'storage/news/';
    
    public function search($search) {
        if(!empty($search)){
            $data = News::where('title', 'LIKE', '%' . $search . '%')
                ->orderBy('updated_at', 'DESC')
                ->paginate(20);
            return NewsResource::collection($data);
        }
        $data = News::orderBy('updated_at', 'DESC')
                ->paginate(20);
        return NewsResource::collection($data);
    }

    public function indexAll() {
        $data = News::orderBy('updated_at', 'DESC')
            ->orderBy('title', 'ASC')
            ->get();
        return NewsResource::collection($data);
    }

    public function index() {
        $data = News::orderBy('updated_at', 'DESC')
            ->orderBy('title', 'ASC')
            ->paginate(20);
        return NewsResource::collection($data);
    }

    public function store(Request $request) {
        // Log::info($request);
        $userId = Auth::user()->id ?? $request->userId;
        $data = new News();
        $data->userId = $userId;
        $data->title = $request->title;
        $data->content = $request->content;
        $data->status = $request->status;
        $data->priority = $request->priority;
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
            'message' => 'News saved Successfully!!...',
            'status' => 1,
            'data' => new NewsResource($data),
        ]);
    }

    public function update(Request $request, $id){
        $userId = Auth::user()->id ?? $request->userId;
        $data = News::find($id);
        $data->userId = $userId;
        $data->title = $request->title;
        $data->content = $request->content;
        $data->status = $request->status;
        $data->priority = $request->priority;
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
            'message' => 'News saved Successfully!!...',
            'status' => 1,
            'data' => new NewsResource($data),
        ]);
    }

    public function view($id) {
        $data = News::with(['user'])->find($id);
         return response()->json([
            'message' => 'Recycle Center Data!!...',
            'status' => 1,
            'data' => new NewsResource($data),
        ]);
    }

    public function delete($id) {
        $data = News::find($id);
        if($data->image){
            if(file_exists(public_path($this->upload_location . $data->image))){
                unlink($this->upload_location . $data->image);
            }                   
        }
        $data->delete();
        return response()->json([
            'message' => 'News deleted Successfully!!...',
            'status' => 1,
            'data' => [],
        ]);

    }

}
