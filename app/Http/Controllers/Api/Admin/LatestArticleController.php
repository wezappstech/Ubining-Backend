<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\{
    LatestArticle, Nabapran, Narigrantha, Nayakrishi, NetworkManage, Sramabikash, ArticleManage
};
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;

class LatestArticleController  extends Controller
{
    
 // ১️⃣ Admin panel - সব module-এর article দেখানো (select করার জন্য)
    // public function LatestIndex()
    // {
    //     $allArticles = collect();

    // $modules = [
    //     'nabapran' => Nabapran::select('id', 'title_eng', 'title_ban')->active()->get(),
    //     'narigrantha' => Narigrantha::select('id', 'title_eng', 'title_ban')->active()->get(),
    //     'nayakrishi' => Nayakrishi::select('id', 'title_eng', 'title_ban')->active()->get(),
    //     'network' => NetworkManage::select('id', 'title_eng', 'title_ban')->active()->get(),
    //     'sramabikash' => Sramabikash::select('id', 'title_eng', 'title_ban')->active()->get(),
    //     'category' => ArticleManage::select('id', 'title_eng', 'title_ban')->active()->get(),
    // ];

    //     foreach ($modules as $type => $articles) {
    //         $articles->each(fn($item) => $item->module = $type);
    //         $allArticles = $allArticles->merge($articles);
    //     }

    //     // Check which articles are already selected
    //     $latestArticleIds = LatestArticle::pluck('article_id', 'module_name')->toArray();

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'All module articles retrieved successfully.',
    //         'data' => $allArticles->map(fn($article) => [
    //             'id' => $article->id,
    //             'article_title_eng' => $article->title_eng,
    //             'article_title_ban' => $article->title_ban,
    //             'module' => $article->module,
    //             'selected' => isset($latestArticleIds[$article->module]) && $latestArticleIds[$article->module] == $article->id,
    //         ])
    //     ]);
    // }
    
    
    public function LatestIndex()
{
    $allArticles = collect();

    $modules = [
        'nabapran' => Nabapran::select('id', 'title_eng', 'title_ban')->active()->get(),
        'narigrantha' => Narigrantha::select('id', 'title_eng', 'title_ban')->active()->get(),
        'nayakrishi' => Nayakrishi::select('id', 'title_eng', 'title_ban')->active()->get(),
        'network' => NetworkManage::select('id', 'title_eng', 'title_ban')->active()->get(),
        'sramabikash' => Sramabikash::select('id', 'title_eng', 'title_ban')->active()->get(),
        'category' => ArticleManage::select('id', 'title_eng', 'title_ban')->active()->get(),
    ];

    foreach ($modules as $type => $articles) {
        $articles->each(fn($item) => $item->module = $type);
        $allArticles = $allArticles->merge($articles);
    }

    // ✅ সব latest article এর তথ্য নিয়ে এলাম (id, module_name, article_id, is_home)
    $latestArticles = LatestArticle::select('id', 'module_name', 'article_id', 'is_home')->get();

    // Map করে দ্রুত lookup এর জন্য সাজিয়ে নিচ্ছি
    $latestArticleMap = [];
    foreach ($latestArticles as $item) {
        $latestArticleMap[$item->module_name] = [
            'article_id' => $item->article_id,
            'is_home' => (bool)$item->is_home,
            'latest_id' => $item->id, // দরকার হলে frontend এ কাজে লাগবে
        ];
    }

    return response()->json([
        'status' => true,
        'message' => 'All module articles retrieved successfully.',
        'data' => $allArticles->map(function ($article) use ($latestArticleMap) {
            $isSelected = isset($latestArticleMap[$article->module]) &&
                          $latestArticleMap[$article->module]['article_id'] == $article->id;

            $isHome = $isSelected
                ? $latestArticleMap[$article->module]['is_home']
                : false;

            return [
                'id' => $article->id,
                'article_title_eng' => $article->title_eng,
                'article_title_ban' => $article->title_ban,
                'module' => $article->module,
                'selected' => $isSelected,
                'is_home' => $isHome,
            ];
        }),
    ]);
}


    // ২️⃣ Save/Update latest articles + home page selection
    public function Lateststore(Request $request)
    {
       $request->validate([
        'selected_articles' => 'array|required',
        'selected_articles.*' => 'string', // format: module_id
        'home_articles' => 'array', // optional
        'home_articles.*' => 'integer', // exists:latest_articles,id এইটা বাদ
    ]);

    // Clear previous
    LatestArticle::truncate();

    $createdIds = [];
    foreach ($request->selected_articles as $item) {
        [$module, $id] = explode('_', $item);
        $latest = LatestArticle::create([
            'module_name' => $module,
            'article_id' => $id,
        ]);
        $createdIds[] = $latest->id; // Table-এ নতুন ID store করলাম
    }

    // Update home page selection if provided
    if ($request->has('home_articles')) {
        LatestArticle::query()->update(['is_home' => false]);

        // শুধু table-এ থাকা id গুলো check করে update করো
        $homeIds = array_intersect($createdIds, $request->home_articles);
        LatestArticle::whereIn('id', $homeIds)->update(['is_home' => true]);
    }

    return response()->json([
        'status' => true,
        'message' => 'Latest articles updated successfully.',
    ]);
    }

    
    
}