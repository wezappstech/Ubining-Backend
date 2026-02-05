<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdvertisingPackageStore;
use App\Http\Requests\Admin\CareerStoreRequest;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Requests\Admin\VideoArticleStoreRequest;
use App\Http\Resources\Admin\AdvertisingPackageResource;
use App\Http\Resources\Admin\CareerManageResource;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Http\Resources\Admin\VideoArticleResource;
use App\Http\Resources\Admin\WhyAdvertiseWithResource;
use App\Models\AdvertisingPackage;
use App\Models\CareerManage;
use App\Models\CategoryManage;
use App\Models\VideoArticle;
use App\Models\WhyAdvertiseWith;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VideoArticleManageController extends Controller
{
    public function VideoArticleIndex(Request $request)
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

        $query = VideoArticle::when($search != "", function ($q) use ($search) {
            return $q->where(function ($query) use ($search) {
                $query->where('title_eng', 'LIKE', '%' . $search . '%')
                    ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
                    ->Orwhere('video_date_eng', 'LIKE', '%' . $search . '%')
                    ->Orwhere('video_date_ban', 'LIKE', '%' . $search . '%');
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

        return VideoArticleResource::collection($list);
    }

    public function VideoArticleStore(VideoArticleStoreRequest $request)
    {

        $store = new VideoArticle();
        $store->title_eng = $request->title_eng;
        $store->slug = Str::slug($request->title_eng);
        $store->title_ban = $request->title_ban;
        $store->video_date_eng = $request->video_date_eng;
        $store->video_date_ban = $request->video_date_ban;
        $store->video_url = $request->video_url;
        $store->save();

        // $list = Brand::paginate(10);
        return VideoArticleResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }




    public function VideoArticleUpdate(Request $request)
    {


        $store = VideoArticle::find($request->edit_id);
        $store->title_eng = $request->title_eng;
        $store->slug = Str::slug($request->title_eng);
        $store->title_ban = $request->title_ban;
        $store->video_date_eng = $request->video_date_eng;
        $store->video_date_ban = $request->video_date_ban;
        $store->video_url = $request->video_url;
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function VideoArticleMultipleDelete(Request $request)
    {

        // return $request->all();


        $get_id = $request->getIds;

        $list = VideoArticle::whereIn('id', $get_id)->get();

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


    public function VideoArticleEdit($edit_id)
    {

        $list = VideoArticle::where('id', $edit_id)->first();
        return VideoArticleResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function VideoArticleDelete($id)
    {

        VideoArticle::where('id', $id)->delete();
        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }


    public function VideoArticleStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = VideoArticle::where('id', $id)->first();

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
