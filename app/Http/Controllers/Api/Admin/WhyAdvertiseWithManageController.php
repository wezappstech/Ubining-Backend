<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CareerStoreRequest;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\Admin\CareerManageResource;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Http\Resources\Admin\WhyAdvertiseWithResource;
use App\Models\CareerManage;
use App\Models\CategoryManage;
use App\Models\WhyAdvertiseWith;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WhyAdvertiseWithManageController extends Controller
{
    public function WhyAdvertiseWithIndex(Request $request)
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

        $query = WhyAdvertiseWith::when($search != "", function ($q) use ($search) {
            return $q->where(function($query) use($search){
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

        return WhyAdvertiseWithResource::collection($list);
    }

    public function WhyAdvertiseStore(CareerStoreRequest $request)
    {


        $store = new WhyAdvertiseWith();
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
        $store->sequence = $request->sequence;
        $store->save();

        // $list = Brand::paginate(10);
        return WhyAdvertiseWithResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }




    public function WhyAdvertiseWithUpdate(Request $request)
    {


        $store = WhyAdvertiseWith::find($request->edit_id);
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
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

    public function WhyAdvertiseWithMultipleDelete(Request $request)
    {

        // return $request->all();


        $get_id = $request->getIds;

        $list = WhyAdvertiseWith::whereIn('id', $get_id)->get();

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


    public function WhyAdvertiseWithEdit($edit_id)
    {

        $list = WhyAdvertiseWith::where('id', $edit_id)->first();
        return WhyAdvertiseWithResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function WhyAdvertiseWithDelete($id)
    {

        WhyAdvertiseWith::where('id', $id)->delete();
        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }

  
}
