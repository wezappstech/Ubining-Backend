<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\Admin\AdvertiseContactResource;
use App\Http\Resources\Admin\AdvertiseTitleResource;
use App\Http\Resources\Admin\CareerTitleResource;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Http\Resources\Admin\ContactInfoResource;
use App\Http\Resources\Admin\PrivacyResource;
use App\Http\Resources\Admin\TermsResource;
use App\Models\About;
use App\Models\AdvertiseContact;
use App\Models\AdvertiseTitle;
use App\Models\CareerTitle;
use App\Models\ContactInfo;
use App\Models\Privacy;
use App\Models\TermsCondition;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdvertiseContactManageController extends Controller
{
    public function AdvertiseContactIndex(Request $request)
    {
     
        $query = AdvertiseContact::where('id',1)->first();

        return AdvertiseContactResource::make($query);
    }

  


    public function AdvertiseContactUpdate(Request $request)
    {


        $store = AdvertiseContact::find($request->edit_id);
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
        $store->email = $request->email;
        $store->phone_eng = $request->phone_eng;
        $store->phone_ban = $request->phone_ban;
        $store->office_time_eng = $request->office_time_eng;
        $store->office_time_ban = $request->office_time_ban;
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function AdvertiseContactEdit($edit_id)
    {

        $list = AdvertiseTitle::where('id', $edit_id)->first();
        return AdvertiseTitleResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


  
}
