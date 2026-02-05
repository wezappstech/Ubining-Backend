<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlbumStoreRequest;
use App\Http\Resources\Admin\AlbumResource;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;


class AlbumManageController extends Controller
{


    public function AlbumIndex(Request $request)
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

        $list = Album::query()
            ->when($search != "", function ($q) use ($search) {
                return $q->where(function ($query) use ($search) {
                    $query->where('title_eng', 'LIKE', '%' . $search . '%')
                        ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
                        ->Orwhere('body_eng', 'LIKE', '%' . $search . '%')
                        ->Orwhere('body_ban', 'LIKE', '%' . $search . '%')
                        ->Orwhere('author_eng', 'LIKE', '%' . $search . '%')
                        ->Orwhere('author_ban', 'LIKE', '%' . $search . '%');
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

        return AlbumResource::collection($list);
    }

    public function AlbumStore(AlbumStoreRequest $request)
    {

        $store = new Album();
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
        $store->slug = Str::slug($request->title_eng);
        $store->cat_id = $request->cat_id;
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
        $store->body_eng = $request->body_eng;
        $store->body_ban = $request->body_ban;
        if ($request->hasFile('image')) {
            $this->ImageUpload($store, $request);
        }
        if ($request->pdf) {
            $this->PdfUpload($store, $request);
        }
        $store->save();

        // $list = Brand::paginate(10);
        return AlbumResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }

    public function PdfUpload(Album $store, Request $request)
    {

        @unlink('upload/AlbumPdf/' . $store->pdf);
        $imageName = time() . '.' . request()->pdf->getClientOriginalExtension();
        request()->pdf->move(public_path('upload/AlbumPdf/'), $imageName);
        $store->pdf = 'upload/AlbumPdf/' . $imageName;
        $store->save();
    }

    public function ImageUpload(Album $store, Request $request)
    {

        $imageFile = $request->file('image');
        $filename = Str::random(40) . '.' . $imageFile->getClientOriginalExtension();
        $destinationPath = public_path('upload/Album/');
        @unlink('upload/Album/' . $store->image);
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
        $main_path = 'upload/Album/' . $filename;
        $store->image = $main_path;
        $store->save();
    }


    public function AlbumUpdate(Request $request)
    {

        $store = Album::find($request->edit_id);
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
        $store->slug = Str::slug($request->title_eng);
        $store->cat_id = $request->cat_id;
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
        $store->body_eng = $request->body_eng;
        $store->body_ban = $request->body_ban;
        if ($request->hasFile('image')) {
            $this->ImageUpload($store, $request);
        }
        if ($request->pdf) {
            $this->PdfUpload($store, $request);
        }
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }


    public function AlbumMultipleDelete(Request $request)
    {
        $get_id = $request->getIds;
        $list = Album::whereIn('id', $get_id)->get();
        // Check if no Albums were found
        if ($list->isEmpty()) {
            return response()->json(
                [
                    'message' => 'No Albums found with the provided IDs',
                    'status' => 404
                ]
            );
        }
        foreach (@$list as $key => $l) {
            @unlink('upload/Album/' . $l->image);
            $l->delete();
        }

        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }

    public function AlbumEdit($edit_id)
    {

        $list = Album::where('id', $edit_id)->first();
        return AlbumResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function AlbumDelete($id)
    {

        // Find the Album by ID
        $Album = Album::find($id);

        // If Album is not found, return a "not found" response
        if (!$Album) {
            return response()->json(
                [
                    'message' => 'Album not found',
                    'status' => 404
                ]
            );
        }

        // Delete the Album if found
        $Album->delete();

        // Return success message
        return response()->json(
            [
                'message' => 'Album deleted successfully',
                'status' => 200
            ]
        );
    }

    public function AlbumStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = Album::where('id', $id)->first();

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
