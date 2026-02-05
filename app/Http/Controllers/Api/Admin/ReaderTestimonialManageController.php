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
use App\Models\ReaderTestimonial;
use App\Models\WhyAdvertiseWith;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReaderTestimonialManageController extends Controller
{
    public function ReaderTestimonialIndex(Request $request)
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

        $query = ReaderTestimonial::when($search != "", function ($q) use ($search) {
            return $q->where(function ($query) use ($search) {
                $query->where('name_eng', 'LIKE', '%' . $search . '%')
                    ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
                    ->Orwhere('designation_eng', 'LIKE', '%' . $search . '%')
                    ->Orwhere('name_ban', 'LIKE', '%' . $search . '%')
                    ->Orwhere('short_ban', 'LIKE', '%' . $search . '%')
                    ->Orwhere('designation_ban', 'LIKE', '%' . $search . '%');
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

    public function ReaderTestimonialIndexStore(Request $request)
    {

        $store = new ReaderTestimonial();
        $store->name_eng = $request->name_eng;
        $store->short_eng = $request->short_eng;
        $store->designation_eng = $request->designation_eng;
        $store->date_eng = $request->date_eng;
        $store->short_ban = $request->short_ban;
        $store->name_ban = $request->name_ban;
        $store->designation_ban = $request->designation_ban;
        $store->date_ban = $request->date_ban;
         if ($request->hasFile('image')) {
            $this->ImageUpload($store, $request);
        }
        $store->save();

        // $list = Brand::paginate(10);
        return VideoArticleResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }



   public function ImageUpload(ReaderTestimonial $store, Request $request)
    {

        $imageFile = $request->file('image');
        $filename = Str::random(40) . '.' . $imageFile->getClientOriginalExtension();
        $destinationPath = public_path('upload/ReaderTestimonial/');
        @unlink('upload/ReaderTestimonial/' . $store->image);
        // Create the directory if it doesn't exist
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        // Read and resize the image
        $img = imagecreatefromstring(file_get_contents($imageFile));
        $width = imagesx($img);
        $height = imagesy($img);
        $newWidth = 750;
        $newHeight = 750;
        $tmpImg = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($tmpImg, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        // Save the resized image
        $savePath = $destinationPath . $filename;
        switch ($imageFile->getClientOriginalExtension()) {
            case 'jpeg':
            case 'jpg':
                imagejpeg($tmpImg, $savePath);
                break;
            case 'png':
                imagepng($tmpImg, $savePath);
                break;
            case 'PNG':
                imagepng($tmpImg, $savePath);
                break;
            case 'gif':
                imagegif($tmpImg, $savePath);
                break;
            case 'svg':
                // SVG resizing needs a different approach since it's vector-based
                // Here we'll just save it without resizing as a placeholder
                file_put_contents($savePath, file_get_contents($imageFile));
                break;
            default:
                // Handle other extensions or throw an error
                throw new \Exception('Unsupported image type');
        }

        // Free up memory
        imagedestroy($img);
        imagedestroy($tmpImg);
        $main_path = 'upload/ReaderTestimonial/' . $filename;
        $store->image = $main_path;
        $store->save();
    }


    public function ReaderTestimonialIndexUpdate(Request $request)
    {


        $store = ReaderTestimonial::find($request->edit_id);
        $store->name_eng = $request->name_eng;
        $store->short_eng = $request->short_eng;
        $store->designation_eng = $request->designation_eng;
        $store->date_eng = $request->date_eng;
        $store->short_ban = $request->short_ban;
        $store->name_ban = $request->name_ban;
        $store->designation_ban = $request->designation_ban;
        $store->date_ban = $request->date_ban;
         if ($request->hasFile('image')) {
            $this->ImageUpload($store, $request);
        }
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function ReaderTestimonialIndexMultipleDelete(Request $request)
    {

        // return $request->all();


        $get_id = $request->getIds;

        $list = ReaderTestimonial::whereIn('id', $get_id)->get();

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


    public function ReaderTestimonialIndexEdit($edit_id)
    {

        $list = ReaderTestimonial::where('id', $edit_id)->first();
        return VideoArticleResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function ReaderTestimonialIndexDelete($id)
    {

        ReaderTestimonial::where('id', $id)->delete();
        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }


    public function ReaderTestimonialIndexStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = ReaderTestimonial::where('id', $id)->first();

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
