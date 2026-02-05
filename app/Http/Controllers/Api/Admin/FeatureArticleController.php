<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\{
    FeatureArticle, Nabapran, Narigrantha, Nayakrishi, NetworkManage, Sramabikash, ArticleManage
};
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;

class FeatureArticleController  extends Controller
{
    
     // সব module-এর article একসাথে দেখানো
   public function FeatureIndex()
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
        $articles->each(function ($item) use ($type) {
            $item->module = $type;
        });
        $allArticles = $allArticles->merge($articles);
    }

    // ✅ PopularArticle থেকে আগের selected article IDs বের করলাম
    $popularArticleIds = FeatureArticle::pluck('article_id', 'module_name')->toArray();

    return response()->json([
        'status' => true,
        'message' => 'All module articles retrieved successfully.',
        'data' => $allArticles->map(function ($article) use ($popularArticleIds) {
            return [
                'id' => $article->id,
                'article_title_eng' => $article->title_eng,
                'article_title_ban' => $article->title_ban,
                'module' => $article->module,
                'selected' => isset($popularArticleIds[$article->module]) 
                              && $popularArticleIds[$article->module] == $article->id,
            ];
        }),
    ]);
}


    // নির্বাচিত জনপ্রিয় আর্টিকেল save করা
    public function Featurestore(Request $request)
    {
        $request->validate([
            'selected_articles' => 'array|required',
            'selected_articles.*' => 'string'
        ]);

        FeatureArticle::truncate();

        foreach ($request->selected_articles as $item) {
            [$module, $id] = explode('_', $item);
            FeatureArticle::create([
                'module_name' => $module,
                'article_id' => $id,
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Popular articles updated successfully.',
        ]);
    }
    
    
}