<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ActivityStoreRequest;
use App\Http\Resources\Admin\ActivityResource;
use App\Models\Activity;
use App\Models\ActivityCategory;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ActivityManageController extends Controller
{

    public function ActivityIndex(Request $request)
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

        $list = Activity::query()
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

        return ActivityResource::collection($list);
    }

    public function ActivityStore(ActivityStoreRequest $request)
    {

        $store = new Activity();
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
        $store->slug = Str::slug($request->title_eng);
        $store->cat_id = $request->cat_id;
        $store->short_eng = $request->short_eng;
        $store->short_ban = $request->short_ban;
        $store->body_eng = $request->body_eng;
        $store->sequence = $request->sequence;
        $store->date_eng  = $request->date_eng;
        $store->date_bng  = $request->date_bng;
        $store->body_ban = $request->body_ban;
        $store->img_position = $request->img_position;
        $store->tag_eng = json_encode($request->tag_eng);
        $store->tag_ban = json_encode($request->tag_ban,JSON_UNESCAPED_UNICODE);
        $store->author_eng = $request->author_eng;
        $store->author_ban = $request->author_ban;
        if ($request->hasFile('image')) {
            $this->ImageUpload($store, $request);
        }
        if ($request->pdf) {
            $this->PdfUpload($store, $request);
        }
        $store->save();

        // $list = Brand::paginate(10);
        return ActivityResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }

    public function PdfUpload(Activity $store, Request $request)
    {

        @unlink('upload/ActivityPdf/' . $store->pdf);
        $imageName = time() . '.' . request()->pdf->getClientOriginalExtension();
        request()->pdf->move(public_path('upload/ActivityPdf/'), $imageName);
        $store->pdf = 'upload/ActivityPdf/' . $imageName;
        $store->save();
    }

    public function ImageUpload(Activity $store, Request $request)
    {

        $imageFile = $request->file('image');
        $filename = Str::random(40) . '.' . $imageFile->getClientOriginalExtension();
        $destinationPath = public_path('upload/Activity/');
        @unlink('upload/Activity/' . $store->image);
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
        $main_path = 'upload/Activity/' . $filename;
        $store->image = $main_path;
        $store->save();
    }


    public function ActivityUpdate(Request $request)
    {

        $store = Activity::find($request->edit_id);
        $store->title_eng = $request->title_eng;
        $store->title_ban = $request->title_ban;
        $store->slug = Str::slug($request->title_eng);
        $store->cat_id = $request->cat_id;
        $store->short_eng = $request->short_eng;
        $store->sequence = $request->sequence;
        $store->date_eng  = $request->date_eng;
        $store->date_bng  = $request->date_bng;
        $store->short_ban = $request->short_ban;
        $store->body_eng = $request->body_eng;
        $store->body_ban = $request->body_ban;
        $store->img_position = $request->img_position;
        $store->tag_eng = json_encode($request->tag_eng);
        $store->tag_ban = json_encode($request->tag_ban,JSON_UNESCAPED_UNICODE);
        $store->author_eng = $request->author_eng;
        $store->author_ban = $request->author_ban;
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


    public function ActivityMultipleDelete(Request $request)
    {
        $get_id = $request->getIds;
        $list = Activity::whereIn('id', $get_id)->get();
        // Check if no Activitys were found
        if ($list->isEmpty()) {
            return response()->json(
                [
                    'message' => 'No Activitys found with the provided IDs',
                    'status' => 404
                ]
            );
        }
        foreach (@$list as $key => $l) {
            @unlink('upload/Activity/' . $l->image);
            $l->delete();
        }

        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }

    public function ActivityEdit($edit_id)
    {

        $list = Activity::where('id', $edit_id)->first();
        return ActivityResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function ActivityDelete($id)
    {

        // Find the Activity by ID
        $Activity = Activity::find($id);

        // If Activity is not found, return a "not found" response
        if (!$Activity) {
            return response()->json(
                [
                    'message' => 'Activity not found',
                    'status' => 404
                ]
            );
        }

        // Delete the Activity if found
        $Activity->delete();

        // Return success message
        return response()->json(
            [
                'message' => 'Activity deleted successfully',
                'status' => 200
            ]
        );
    }

    public function ActivityStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = Activity::where('id', $id)->first();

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

    public function ActivityMoveToArchive(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['archive'];
        $find = Activity::where('id', $id)->first();

        $find->archive = $status;
        $find->save();
        return response()->json(
            [
                'message' => 'success',
                'status' => 200,
                'data' => $find
            ]
        );
    }
    
    public function ActivityImport(Request $request)
{
   $request->validate([
        'articles_csv' => 'required|file|mimes:csv,txt',
    ]);

    $file = $request->file('articles_csv');

    try {
        $filePath = $file->getRealPath();
        $csvData = array_map('str_getcsv', file($filePath));

        // CSV Header
        $header = array_shift($csvData);

        $inserted = [];
        $updated = [];

        DB::beginTransaction();

        foreach ($csvData as $row) {

            $data = array_combine($header, $row);

            // Allowed CSV fields (cat_id removed, added cat_name)
            $allowedFields = [
                'title_eng',
                'title_ban',
                'cat_name',      // <-- CSV te category name
                'short_eng',
                'short_ban',
                'body_eng',
                'body_ban',
                'tag_eng',
                'tag_ban',
                'author_eng',
                'author_ban',
                'status',
            ];

            $articleData = [];

            foreach ($allowedFields as $field) {
                $articleData[$field] = $data[$field] ?? null;
            }

            // 🔍 Category name → ID convert
            $category = ActivityCategory::where('category_name_eng', $articleData['cat_name'])->first();

            // if (!$category) {
            //     throw new \Exception("Category not found: " . $articleData['cat_name']);
            // }

            $articleData['cat_id'] = $category->id??null; // insert ID

            unset($articleData['cat_name']); // remove name before DB insert

            // Generate slug
            $articleData['slug'] = isset($articleData['title_eng'])
                ? Str::slug($articleData['title_eng'])
                : null;

            // Check existing article
            $existingArticle = Activity::where('title_eng', $articleData['title_eng'])->first();

            if ($existingArticle) {
                $existingArticle->update($articleData);
                $updated[] = $articleData;
            } else {
                Activity::create($articleData);
                $inserted[] = $articleData;
            }
        }

        DB::commit();

        return response()->json([
            'message' => 'Article CSV processed successfully',
            'inserted' => $inserted,
            'updated' => $updated,
            'status' => 200
        ]);

    } catch (\Exception $e) {

        DB::rollback();

        return response()->json([
            'message' => 'Failed to process CSV: ' . $e->getMessage(),
            'status' => 500
        ]);
    }
}

    
    
}
