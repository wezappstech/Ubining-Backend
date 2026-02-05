<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CareerStoreRequest;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\Admin\CareerManageResource;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Models\CareerManage;
use App\Models\CategoryManage;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CareerManageController extends Controller
{
    public function CareerIndex(Request $request)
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

        $query = CareerManage::when($search != "", function ($q) use ($search) {
            return $q->where(function($query) use($search){
                $query->where('title_eng', 'LIKE', '%' . $search . '%')
                ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
                ->Orwhere('category_ban', 'LIKE', '%' . $search . '%')
                ->Orwhere('location_eng', 'LIKE', '%' . $search . '%')
                ->Orwhere('type_eng', 'LIKE', '%' . $search . '%')
                ->Orwhere('category_eng', 'LIKE', '%' . $search . '%');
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

        return CareerManageResource::collection($list);
    }

    public function CareerStore(CareerStoreRequest $request)
    {


        $store = new CareerManage();
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
        $store->slug = Str::slug($request->title_eng);
        $store->category_eng = $request->category_eng;
        $store->category_ban = $request->category_ban;
        $store->location_eng = $request->location_eng;
        $store->location_ban = $request->location_ban;
        $store->type_eng = $request->type_eng;
        $store->type_ban = $request->type_ban;
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
        $store->body_eng = $request->body_eng;
        $store->body_ban = $request->body_ban;
        $store->save();

        // $list = Brand::paginate(10);
        return CareerManageResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }




    public function CareerUpdate(Request $request)
    {


        $store = CareerManage::find($request->edit_id);
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
        $store->slug = Str::slug($request->title_eng);
        $store->category_eng = $request->category_eng;
        $store->category_ban = $request->category_ban;
        $store->location_eng = $request->location_eng;
        $store->location_ban = $request->location_ban;
        $store->type_eng = $request->type_eng;
        $store->type_ban = $request->type_ban;
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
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

    public function CareerMultipleDelete(Request $request)
    {

        // return $request->all();


        $get_id = $request->getIds;

        $list = CareerManage::whereIn('id', $get_id)->get();

        // Check if no categories were found
        if ($list->isEmpty()) {
            return response()->json([
                'message' => 'No Career found for the given IDs',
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


    public function CareerEdit($edit_id)
    {

        $list = CareerManage::where('id', $edit_id)->first();
        return CareerManageResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function CareerDelete($id)
    {

        CareerManage::where('id', $id)->delete();
        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }

    public function CareerStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = CareerManage::where('id', $id)->first();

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
