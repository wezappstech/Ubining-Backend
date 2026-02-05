<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AboutManageController extends Controller
{
    public function AboutIndex(Request $request)
    {
        // return $request->all();

        $query = About::where('id',1)->first();

        return CategoryStoreResource::make($query);
    }

  


    public function AboutUpdate(Request $request)
    {


        $store = About::find($request->edit_id);
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
        $store->body_eng = $request->body_eng;
        $store->body_ban = $request->body_ban;
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function AboutEdit($edit_id)
    {

        $list = About::where('id', $edit_id)->first();
        return CategoryStoreResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


  
}
