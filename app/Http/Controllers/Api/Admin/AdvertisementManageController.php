<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdvertisementStoreRequest;
use App\Http\Resources\Admin\AdvertisementResource;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdvertisementManageController extends Controller
{
    public function AdvertisementIndex(Request $request)
    {
        // return $request->all();
        $per_page = $request->per_page ?: 10;
        $search = $request->SearchQuery;
        $order = $request->order;
        $lan = $request->lan;
        $page = $request->current_page ?? 1;

        if ($page) {
            // This tells Laravel to use the custom "current_page" param
            Paginator::currentPageResolver(fn() => $page);
        }

        $query = Advertisement::when($search != "", function ($q) use ($search) {
            return $q->where(function ($query) use ($search) {
                $query->where('ads_name', 'LIKE', '%' . $search . '%')
                    ->Orwhere('ads_slug', 'LIKE', '%' . $search . '%');
            });
        })
            ->when($lan != "", function ($q) use ($lan) {
                return $q->where('lan', $lan);
            })
            ->when($order != "", function ($q) use ($order) {
                return $q->orderBy('id', $order);
            });

        if ($per_page === 'all') {
            $list = $query->get();
        } else {
            $list = $query->paginate($per_page);
        }

        return AdvertisementResource::collection($list);
    }

    public function AdvertisementStore(AdvertisementStoreRequest $request)
    {


        $store = new Advertisement();
        $store->ads_name = $request->ads_name;
        $store->ads_slug = Str::slug($request->ads_name);
        $store->sequence = $request->sequence;
        $store->code = $request->code;
        $store->lan = $request->lan;
        $store->save();

        // $list = Brand::paginate(10);
        return AdvertisementResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }




    public function AdvertisementUpdate(Request $request)
    {


        $store = Advertisement::find($request->edit_id);
        $store->ads_name = $request->ads_name;
        $store->ads_slug = Str::slug($request->ads_name);
        $store->sequence = $request->sequence;
        $store->lan = $request->lan;
        $store->code = $request->code;
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function AdvertisementMultipleDelete(Request $request)
    {

        // return $request->all();


        $get_id = $request->getIds;

        $list = Advertisement::whereIn('id', $get_id)->get();

        // Check if no categories were found
        if ($list->isEmpty()) {
            return response()->json([
                'message' => 'No Advertisement found for the given IDs',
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


    public function AdvertisementEdit($edit_id)
    {

        $list = Advertisement::where('id', $edit_id)->first();
        return AdvertisementResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function AdvertisementDelete($id)
    {

        Advertisement::where('id', $id)->delete();
        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }

    public function AdvertisementStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = Advertisement::where('id', $id)->first();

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
