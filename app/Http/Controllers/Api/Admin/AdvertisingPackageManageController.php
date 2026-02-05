<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdvertisingPackageStore;
use App\Http\Requests\Admin\CareerStoreRequest;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\Admin\AdvertisingPackageResource;
use App\Http\Resources\Admin\CareerManageResource;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Http\Resources\Admin\WhyAdvertiseWithResource;
use App\Models\AdvertisingPackage;
use App\Models\CareerManage;
use App\Models\CategoryManage;
use App\Models\WhyAdvertiseWith;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdvertisingPackageManageController extends Controller
{
    public function AdvertisingPackageIndex(Request $request)
    {
        // return $request->all();
        $per_page = $request->per_page ?: 10;
        $search = $request->SearchQuery;
        $order = $request->order;
        $page = $request->current_page ?? 1;

        if ($page) {
            // This tells Laravel to use the custom "current_page" param
            Paginator::currentPageResolver(fn() => $page);
        }

        $query = AdvertisingPackage::when($search != "", function ($q) use ($search) {
            return $q->where(function ($query) use ($search) {
                $query->where('title_eng', 'LIKE', '%' . $search . '%')
                    ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
                    ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
                    ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
            });
        })
            ->when($order != "", function ($q) use ($order) {
                return $q->orderBy('id', $order);
            });

        if ($per_page === 'all') {
            $list = $query->get();
        } else {
            $list = $query->paginate($per_page);
        }

        return AdvertisingPackageResource::collection($list);
    }

    public function AdvertisingPackageStore(AdvertisingPackageStore $request)
    {


        $store = new AdvertisingPackage();
        $store->title_eng = $request->title_eng;
        $store->slug = Str::slug($request->title_eng);
        $store->title_ban = $request->title_ban;
        $store->price_eng = $request->price_eng;
        $store->price_ban = $request->price_ban;
        $store->body_eng = $request->body_eng;
        $store->body_ban = $request->body_ban;
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
        $store->sequence = $request->sequence;
        $store->save();

        // $list = Brand::paginate(10);
        return AdvertisingPackageResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }




    public function AdvertisingPackageUpdate(Request $request)
    {


        $store = AdvertisingPackage::find($request->edit_id);
        $store->title_eng = $request->title_eng;
        $store->slug = Str::slug($request->title_eng);
        $store->title_ban = $request->title_ban;
        $store->price_eng = $request->price_eng;
        $store->price_ban = $request->price_ban;
        $store->body_eng = $request->body_eng;
        $store->body_ban = $request->body_ban;
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
        $store->sequence = $request->sequence;
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function AdvertisingPackageMultipleDelete(Request $request)
    {

        // return $request->all();


        $get_id = $request->getIds;

        $list = AdvertisingPackage::whereIn('id', $get_id)->get();

        // Check if no categories were found
        if ($list->isEmpty()) {
            return response()->json([
                'message' => 'No Item found for the given IDs',
                'status' => 404
            ]);
        }

        foreach (@$list as $key => $l) {
            $l->delete();
        }

        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }


    public function AdvertisingPackageEdit($edit_id)
    {

        $list = AdvertisingPackage::where('id', $edit_id)->first();
        return AdvertisingPackageResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function AdvertisingPackageDelete($id)
    {

        AdvertisingPackage::where('id', $id)->delete();
        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }


    public function AdvertisingPackageStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = AdvertisingPackage::where('id', $id)->first();

        $find->status = $status;
        $find->save();
        return response()->json(
            [
                'message' => 'success',
                'status' => 200,
                'data' => $find
            ]
        );
    }
}
