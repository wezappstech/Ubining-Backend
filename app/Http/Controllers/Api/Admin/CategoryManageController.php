<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\Admin\CategoryStoreResource;
use App\Models\CategoryManage;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryManageController extends Controller
{
    public function CategoryIndex(Request $request)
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

        $query = CategoryManage::when($search != "", function ($q) use ($search) {
            return $q->where(function($query) use($search){
                $query->where('category_name_eng', 'LIKE', '%' . $search . '%')
                ->Orwhere('category_name_ban', 'LIKE', '%' . $search . '%')
                ->Orwhere('category_slug', 'LIKE', '%' . $search . '%');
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

        return CategoryStoreResource::collection($list);
    }

    public function CategoryStore(CategoryStoreRequest $request)
    {


        $store = new CategoryManage();
        $store->category_name_ban = $request->category_name_ban;
        $store->category_name_eng = $request->category_name_eng;
        $store->category_slug = Str::slug($request->category_name_eng);
        $store->sequence = $request->sequence;
        $store->save();

        // $list = Brand::paginate(10);
        return CategoryStoreResource::make([
            'data' => [
                'status' => 200,
                'data' => $store
            ]
        ]);
    }




    public function CategoryUpdate(CategoryUpdateRequest $request)
    {


        $store = CategoryManage::find($request->edit_id);
        $store->category_name_ban = $request->category_name_ban;
        $store->category_name_eng = $request->category_name_eng;
        $store->category_slug = Str::slug($request->category_name_eng);
        $store->sequence = $request->sequence;
        $store->save();

        // Return a response
        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function CategoryMultipleDelete(Request $request)
    {

        // return $request->all();


        $get_id = $request->getIds;

        $list = CategoryManage::whereIn('id', $get_id)->get();

        // Check if no categories were found
        if ($list->isEmpty()) {
            return response()->json([
                'message' => 'No categories found for the given IDs',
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


    public function CategoryEdit($edit_id)
    {

        $list = CategoryManage::where('id', $edit_id)->first();
        return CategoryStoreResource::make([
            'data' => $list,
            'status' => 200
        ]);
    }


    public function CategoryDelete($id)
    {

        CategoryManage::where('id', $id)->delete();
        return response()->json(
            [
                'message' => 'success',
                'status' => 200
            ]
        );
    }

    public function CategoryStatusChange(Request $request)
    {

        // return $request->all();

        $id = $request->FormData['id'];
        $status = $request->FormData['status'];
        $find = CategoryManage::where('id', $id)->first();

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
    
    
    
        
    public function CategoryImport(Request $request)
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
                $category = CategoryManage::where('category_name_eng', $categoryData['category_name_eng'])->first();
    
                if ($category) {
                    // Update existing category
                    $category->update($categoryData);
                    $updated[] = $categoryData;
                } else {
                    // Create new category
                    CategoryManage::create($categoryData);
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
