<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Http\Resources\Admin\ContactInfoResource;
use App\Http\Resources\Admin\PrivacyResource;
use App\Http\Resources\Admin\TermsResource;
use App\Models\About;
use App\Models\ContactInfo;
use App\Models\Privacy;
use App\Models\TermsCondition;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContactInfoManageController extends Controller
{
    public function ContactInfoIndex(Request $request)
    {
        // return $request->all();

        $query = ContactInfo::where('id',1)->first();

        return ContactInfoResource::make($query);
    }

  


    public function ContactInfoUpdate(Request $request)
    {


        $store = ContactInfo::find($request->edit_id);
        $store->phone_eng = $request->phone_eng;
        $store->phone_ban = $request->phone_ban;
        $store->mobile_eng = $request->mobile_eng;
        $store->mobile_ban = $request->mobile_ban;
        $store->email = $request->email;
        $store->office_time_eng = $request->office_time_eng;
        $store->office_time_ban = $request->office_time_ban;
        $store->dhaka_office_address_eng = $request->dhaka_office_address_eng;
        $store->dhaka_office_address_ban = $request->dhaka_office_address_ban;
        $store->work_address_eng = $request->work_address_eng;
        $store->work_address_ban = $request->work_address_ban;
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function ContactInfoEdit($edit_id)
    {

        $list = ContactInfo::where('id', $edit_id)->first();
        return ContactInfoResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


  
}
