<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NarigranthaCategoryStoreRequest;
use App\Http\Resources\Admin\NarigranthaCategoryResource;
use App\Models\NarigranthaCategory;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class NarigranthaCategoryManageController extends Controller
{
    public function NarigranthaCategoryIndex(Request $request)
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

        $list = NarigranthaCategory::query()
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

        return NarigranthaCategoryResource::collection($list);
    }

    public function NarigranthaCategoryStore(NarigranthaCategoryStoreRequest $request)
    {

        $store = new NarigranthaCategory();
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
        return NarigranthaCategoryResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }



    public function ImageUpload(NarigranthaCategory $store, Request $request)
    {

        $imageFile = $request->file('image');
        $filename = Str::random(40) . '.' . $imageFile->getClientOriginalExtension();
        $destinationPath = public_path('upload/NarigranthaCategory/');
        @unlink('upload/NarigranthaCategory/' . $store->image);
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
        $main_path = 'upload/NarigranthaCategory/' . $filename;
        $store->image = $main_path;
        $store->save();
    }


    public function NarigranthaCategoryUpdate(Request $request)
    {

        $store = NarigranthaCategory::find($request->edit_id);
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


    public function NarigranthaCategoryMultipleDelete(Request $request)
    {
        $get_id = $request->getIds;
        $list = NarigranthaCategory::whereIn('id', $get_id)->get();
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
            @unlink('upload/NarigranthaCategory/' . $l->image);
            $l->delete();
        }

        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }

    public function NarigranthaCategoryEdit($edit_id)
    {

        $list = NarigranthaCategory::where('id', $edit_id)->first();
        return NarigranthaCategoryResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function NarigranthaCategoryDelete($id)
    {

        // Find the Article by ID
        $Article = NarigranthaCategory::find($id);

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

    public function NarigranthaCategoryStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = NarigranthaCategory::where('id', $id)->first();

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
    
    
        
    public function NarigranthaCategoryImport(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'categorys_csv' => 'required|file|mimes:csv,txt',
        ]);
    
        $file = $request->file('categorys_csv');
    
        try {
            $filePath = $file->getRealPath();
            $csvData = array_map('str_getcsv', file($filePath));
    
            // Get headers
            $header = array_shift($csvData);
            $inserted = [];
            $updated = [];
    
            DB::beginTransaction();
    
            foreach ($csvData as $row) {
                $data = array_combine($header, $row);
    
                // Ensure only expected fields are used
                $allowedFields = ['category_name_ban', 'category_name_eng', 'sequence', 'status'];
    
                $categoryData = [];
                foreach ($allowedFields as $field) {
                    $categoryData[$field] = $data[$field] ?? null;
                }
    
                // Generate slug from English name
                $categoryData['category_slug'] = isset($categoryData['category_name_eng']) ? Str::slug($categoryData['category_name_eng']) : null;
    
                // Check if category exists by English name
                $category = NarigranthaCategory::where('category_name_eng', $categoryData['category_name_eng'])->first();
    
                if ($category) {
                    // Update existing category
                    $category->update($categoryData);
                    $updated[] = $categoryData;
                } else {
                    // Create new category
                    NarigranthaCategory::create($categoryData);
                    $inserted[] = $categoryData;
                }
            }
    
            DB::commit();
    
            return response()->json([
                'message' => 'CSV processed successfully',
                'inserted' => $inserted,
                'updated' => $updated,
                'status' => 200
            ]);
    
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'message' => 'Failed to process CSV file: ' . $e->getMessage(),
                'status' => 500
            ]);
        }
    }
       
    
    
    
}
