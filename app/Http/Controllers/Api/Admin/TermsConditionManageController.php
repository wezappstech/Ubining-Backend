<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Http\Resources\Admin\PrivacyResource;
use App\Http\Resources\Admin\TermsResource;
use App\Models\About;
use App\Models\Privacy;
use App\Models\TermsCondition;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TermsConditionManageController extends Controller
{
    public function TermsIndex(Request $request)
    {
        // return $request->all();

        $query = TermsCondition::where('id',1)->first();

        return TermsResource::make($query);
    }

  


    public function TermsUpdate(Request $request)
    {


        $store = TermsCondition::find($request->edit_id);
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

    public function TermsEdit($edit_id)
    {

        $list = TermsCondition::where('id', $edit_id)->first();
        return TermsResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


  
}
