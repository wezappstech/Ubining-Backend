<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlbumCategoryStoreRequest;
use App\Http\Resources\Admin\AlbumCategoryResource;
use App\Models\AlbumCategory;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;

class AlbumCategoryManageController extends Controller
{

    public function AlbumCategoryIndex(Request $request)
    {
        $per_page = $request->per_page ?: 10;
        $search = $request->SearchQuery;
        $order = $request->order;
        $page = $request->current_page ?? 1;

        if ($page) {
            // This tells Laravel to use the custom "current_page" param
            Paginator::currentPageResolver(fn() => $page);
        }
        $list = AlbumCategory::query()
            ->when($search != "", function ($q) use ($search) {
                return $q->where(function ($query) use ($search) {
                    $query->where('category_name_eng', 'LIKE', '%' . $search . '%')
                        ->Orwhere('category_name_ban', 'LIKE', '%' . $search . '%')
                        ->Orwhere('body_eng', 'LIKE', '%' . $search . '%')
                        ->Orwhere('body_ban', 'LIKE', '%' . $search . '%');
                });
            })
            ->when($order != "", function ($q) use ($order) {
                return $q->orderBy('id', $order);
            });
        // Handle pagination or full get
        if ($per_page === 'all') {
            $list = $list->get();
        } else {
            $list = $list->paginate($per_page);
        }

        return AlbumCategoryResource::collection($list);
    }

    public function AlbumCategoryStore(AlbumCategoryStoreRequest $request)
    {

        $store = new AlbumCategory();
        $store->category_name_eng = $request->category_name_eng;
        $store->category_name_ban = $request->category_name_ban;
        $store->category_slug = Str::slug($request->category_name_eng);
        $store->body_eng = $request->body_eng;
        $store->body_ban = $request->body_ban;
        $store->sequence = $request->sequence;
        if ($request->hasFile('image')) {
            $this->ImageUpload($store, $request);
        }

        $store->save();

        // $list = Brand::paginate(10);
        return AlbumCategoryResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }



    public function ImageUpload(AlbumCategory $store, Request $request)
    {

        $imageFile = $request->file('image');
        $filename = Str::random(40) . '.' . $imageFile->getClientOriginalExtension();
        $destinationPath = public_path('upload/AlbumCategory/');
        @unlink('upload/AlbumCategory/' . $store->image);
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
        $main_path = 'upload/AlbumCategory/' . $filename;
        $store->image = $main_path;
        $store->save();
    }


    public function AlbumCategoryUpdate(Request $request)
    {

        $store = AlbumCategory::find($request->edit_id);
        $store->category_name_eng = $request->category_name_eng;
        $store->category_name_ban = $request->category_name_ban;
        $store->category_slug = Str::slug($request->category_name_eng);
        $store->body_eng = $request->body_eng;
        $store->body_ban = $request->body_ban;
        $store->sequence = $request->sequence;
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


    public function AlbumCategoryMultipleDelete(Request $request)
    {
        $get_id = $request->getIds;
        $list = AlbumCategory::whereIn('id', $get_id)->get();
        // Check if no Articles were found
        if ($list->isEmpty()) {
            return response()->json(
                [
                    'message' => 'No Category found with the provided IDs',
                    'status' => 404
                ]
            );
        }
        foreach (@$list as $key => $l) {
            @unlink('upload/AlbumCategory/' . $l->image);
            $l->delete();
        }

        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }

    public function AlbumCategoryEdit($edit_id)
    {

        $list = AlbumCategory::where('id', $edit_id)->first();
        return AlbumCategoryResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function AlbumCategoryDelete($id)
    {

        // Find the Article by ID
        $Article = AlbumCategory::find($id);

        // If Article is not found, return a "not found" response
        if (!$Article) {
            return response()->json(
                [
                    'message' => 'Category not found',
                    'status' => 404
                ]
            );
        }

        // Delete the Article if found
        $Article->delete();

        // Return success message
        return response()->json(
            [
                'message' => 'Category deleted successfully',
                'status' => 200
            ]
        );
    }

    public function AlbumCategoryStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = AlbumCategory::where('id', $id)->first();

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
