<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\Admin\CareerTitleResource;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Http\Resources\Admin\ContactInfoResource;
use App\Http\Resources\Admin\OurStatisticsResource;
use App\Http\Resources\Admin\PrivacyResource;
use App\Http\Resources\Admin\TermsResource;
use App\Http\Resources\Admin\WhyWorkUbinigResource;
use App\Models\About;
use App\Models\CareerTitle;
use App\Models\CareerWhyWorkUbinig;
use App\Models\ContactInfo;
use App\Models\OurStatistics;
use App\Models\Privacy;
use App\Models\TermsCondition;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdvertiseOurStatisticsManageController extends Controller
{
    public function OurStatisticsIndex(Request $request)
    {
        // return $request->all();

        $query = OurStatistics::get();

        return OurStatisticsResource::make($query);
    }

  


    public function OurStatisticsUpdate(Request $request)
    {


        $store = OurStatistics::find($request->edit_id);
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function OurStatisticsEdit($edit_id)
    {

        $list = OurStatistics::where('id', $edit_id)->first();
        return OurStatisticsResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


  
}
