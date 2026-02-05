<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Client\HomeResource;
use App\Models\ArticleManage;
use App\Models\CategoryManage;
use App\Models\Nabapran;
use App\Models\NabapranCategory;
use App\Models\Narigrantha;
use App\Models\NarigranthaCategory;
use App\Models\Nayakrishi;
use App\Models\NayakrishiCategory;
use App\Models\NetworkCategory;
use App\Models\NetworkManage;
use App\Models\Sramabikash;
use App\Models\BlogManage;
use App\Models\AlbumCategory;
use App\Models\About;
use App\Models\Activity;
use App\Models\Plant;
use App\Models\ActivityCategory;
use App\Models\AdvertiseContact;
use App\Models\AdvertiseTitle;
use App\Models\AdvertisingPackage;
use App\Models\Contact;
use App\Models\SramabikashCategory;
use App\Models\Album;
use App\Models\CareerApplicationProcess;
use App\Models\CareerManage;
use App\Models\CareerTitle;
use App\Models\CareerWhyWorkUbinig;
use App\Models\ContactInfo;
use App\Models\OurStatistics;
use App\Models\Privacy;
use App\Models\EventManage;
use App\Models\TermsCondition;
use App\Models\ModuleManage;
use App\Models\VideoArticle;
use App\Models\PopularArticle;
use App\Models\WhyAdvertiseWith;
use App\Models\LatestArticle;
use App\Models\FeatureArticle;
use Illuminate\Pagination\Paginator;
use App\Models\ReaderTestimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;

class FrontendController extends Controller
{
    //


//  public function NewReceived($encodedContactId){
//   try {
     
//         $contactId = base64_decode(urldecode($encodedContactId));

       
//         if (!is_numeric($contactId)) {
//             \Log::error('Invalid contact ID received: ' . $encodedContactId);
//             return response()->json(['error' => 'Invalid ID'], 400);
//         }

//         \Log::info('Pixel Opened For Contact ID: ' . $contactId);

        

      
//     } catch (\Exception $e) {
//         \Log::error('Error decoding contact ID: ' . $e->getMessage());
//         return response()->json(['error' => 'Decoding failed'], 500);
//     }
//  }    
    
    
    
  public function HomePage(Request $request, $module = null)
{
    $data = [];

    $modules = [
        'nayakrishi_category' => [NayakrishiCategory::class, 'nayakrishi'],
        'category' => [CategoryManage::class, 'article-manage'],
        'network_category' => [NetworkCategory::class, 'network'],
        'narigrantha_category' => [NarigranthaCategory::class, 'narigrantha'],
        'sramabikash_category' => [SramabikashCategory::class, 'sramabikash'],
        'nabapran_category' => [NabapranCategory::class, 'nabapran'],
    ];

    foreach ($modules as $key => [$model, $type]) {
        
        
        // $data[$key] = $model::with(['articles' => function ($q) {
        //     $q->orderBy('id', 'desc')->take(3);
        // }])->active()->get();
        
        $data[$key] = $model::active()->get();
        
        // return $data[$key];
        
        $data[$key]->each(function ($category) use ($type) {

            $category->articles = $category->articles()
                ->orderBy('id', 'desc')
                ->take(3)
                ->get();
                
                 // Inject type into each article
            $category->articles->each(function ($article) use ($type) {
                $article->type = $type;
            });
        });
  
    }
    
    // return $data;

    return response()->json([
        'data' => HomeResource::collection($data)
    ]);
}

  public function Blogs(Request $request){
      
     
       $per_page = $request->per_page ?: 10;
        $page = $request->current_page ?? 1;
        
      if ($page) {
            // This tells Laravel to use the custom "current_page" param
            Paginator::currentPageResolver(fn() => $page);
        }
      
      $query = BlogManage::OrderBy('sequence','asc')->where('status',2);
         if ($per_page == 'all') {
            $list = $query->get();
        } else {
            $list = $query->paginate($per_page);
        }
      
       return HomeResource::collection($list);
  }
  
    public function BlogDetail($slug){
      
      $data['detail'] = BlogManage::where('slug',$slug)->first();
      return HomeResource::make($data);
  }
  
  public function Events(Request $request){
      
     
       $per_page = $request->per_page ?: 10;
        $page = $request->current_page ?? 1;
        
      if ($page) {
            // This tells Laravel to use the custom "current_page" param
            Paginator::currentPageResolver(fn() => $page);
        }
      
      $query = EventManage::OrderBy('sequence','asc')->where('status',2);
         if ($per_page == 'all') {
            $list = $query->get();
        } else {
            $list = $query->paginate($per_page);
        }
      
       return HomeResource::collection($list);
  }
  
  public function EventDetail($slug){
      
      $data['detail'] = EventManage::where('slug',$slug)->first();
      return HomeResource::make($data);
  }
  
  
  public function getPlant(Request $request){
      
     
       $per_page = $request->per_page ?: 10;
        $page = $request->current_page ?? 1;
        
      if ($page) {
            // This tells Laravel to use the custom "current_page" param
            Paginator::currentPageResolver(fn() => $page);
        }
      
      $query = Plant::OrderBy('serial','asc');
         if ($per_page == 'all') {
            $list = $query->get();
        } else {
            $list = $query->paginate($per_page);
        }
      
       return HomeResource::collection($list);
  }

     public function getPlantDetail($id){
         
         $data['plant-detail'] = Plant::where('id',$id)->first();
         
             return response()->json([
        'data' => HomeResource::collection($data)
       ]);
     }
     
     
     public function getPlantFamily($id){
         
         $plant = Plant::where('id',$id)->first();
         $data['plant_family'] = Plant::where('family',$plant->family)->OrderBy('serial','asc')->get();
         
             return response()->json([
        'data' => HomeResource::collection($data)
       ]);
     }
     
     
     public function ModuleList(Request $request){
         
         $data['module-list'] = ModuleManage::active()->OrderBy('sequence','asc')->get();
         
             return response()->json([
        'data' => HomeResource::collection($data)
       ]);
     }

public function getPopularArticles(Request $request){
    
    //     $populars = PopularArticle::all();
    // $articles = collect();

    // foreach ($populars as $popular) {
    //     $model = match($popular->module_name) {
    //         'nabapran' => Nabapran::class,
    //         'narigrantha' => Narigrantha::class,
    //         'nayakrishi' => Nayakrishi::class,
    //         'network' => NetworkManage::class,
    //         'sramabikash' => Sramabikash::class,
    //         'category' => ArticleManage::class,
    //         default => null
    //     };

    //     if ($model) {
    //         $item = $model::where('id', $popular->article_id)->active()->first();
    //         if ($item) {
    //             $item->type = $popular->module_name;
    //             $articles->push($item);
    //         }
    //     }
    // }

    // return response()->json([
    //     'status' => true,
    //     'message' => 'Popular articles retrieved successfully.',
    //     'data' => HomeResource::collection($articles)
    // ]);
    
        $data = collect();

    $modules = [
        'nabapran' => Nabapran::class,
        'narigrantha' => Narigrantha::class,
        'nayakrishi' => Nayakrishi::class,
        'network' => NetworkManage::class,
        'sramabikash' => Sramabikash::class,
        'category' => ArticleManage::class,
    ];

    foreach ($modules as $type => $model) {
        $items = $model::active()->inRandomOrder()->take(20)->get();  
        // প্রতিটি মডিউল থেকে ২০টা করে আনলাম (ইচ্ছা হলে কম/বেশি করতে পারেন)

        // type যোগ করে push করা
        foreach ($items as $item) {
            $item->type = $type;
            $data->push($item);
        }
    }

    // সব মডিউল মিক্স হয়ে গেছে — এখন ১০টা এলোমেলো পোস্ট নেব
    $finalData = $data->shuffle()->take(10);

    return response()->json([
        'status' => true,
        'message' => 'Random mixed articles retrieved successfully.',
        'data' => HomeResource::collection($finalData)
    ]);
    
}


  // ৩️⃣ Client site - Home page latest articles
    public function getHomeLatestArticles()
    {
        // $articles = LatestArticle::where('is_home', true)->get();
        // $finalArticles = collect();

        // foreach ($articles as $item) {
        //     $model = match ($item->module_name) {
        //         'nabapran' => Nabapran::class,
        //         'narigrantha' => Narigrantha::class,
        //         'nayakrishi' => Nayakrishi::class,
        //         'network' => NetworkManage::class,
        //         'sramabikash' => Sramabikash::class,
        //         'category' => ArticleManage::class,
        //         default => null
        //     };

        //     if ($model) {
        //         $article = $model::where('id', $item->article_id)->where('status', 2)->first();
        //         if ($article) {
        //             $article->type = $item->module_name;
        //             $finalArticles->push($article);
        //         }
        //     }
        // }

        // return response()->json([
        //     'status' => true,
        //     'message' => 'Home page latest articles retrieved successfully.',
        //     'data' => $finalArticles
        // ]);
        
        
         $modules = [
        'nabapran' => Nabapran::class,
        'narigrantha' => Narigrantha::class,
        'nayakrishi' => Nayakrishi::class,
        'network' => NetworkManage::class,
        'sramabikash' => Sramabikash::class,
        'category' => ArticleManage::class
    ];

    $finalArticles = collect();

    foreach ($modules as $type => $model) {
        // প্রতিটি মডিউল থেকে শেষ আপলোড করা ৩ টি পোস্ট
        $items = $model::with(['category'])->where('status', 2)
            ->orderBy('id', 'DESC')   // latest posts
            ->take(3)
            ->get();

        // type যুক্ত করে add করা
              foreach ($items as $item) {

            // category থেকে শুধু প্রয়োজনীয় ফিল্ড
            $item->category_name_eng = $item->category->category_name_eng ?? null;
            $item->category_name_ban = $item->category->category_name_ban ?? null;

            // category relation remove
            unset($item->category);

            // model type সেট করা
            $item->type = $type;

            $finalArticles->push($item);
        }
    }

    return response()->json([
        'status' => true,
        'message' => 'Home page latest articles retrieved successfully.',
        'data' => $finalArticles
    ]);
        
        
        
    }
    
    
    
    
    public function getFeatureArticles(Request $request){
        
            $populars = FeatureArticle::all();
        $articles = collect();
    
        foreach ($populars as $popular) {
            $model = match($popular->module_name) {
                'nabapran' => Nabapran::class,
                'narigrantha' => Narigrantha::class,
                'nayakrishi' => Nayakrishi::class,
                'network' => NetworkManage::class,
                'sramabikash' => Sramabikash::class,
                'category' => ArticleManage::class,
                default => null
            };
    
            if ($model) {
                $item = $model::where('id', $popular->article_id)->active()->first();
                if ($item) {
                    $item->type = $popular->module_name;
                    $articles->push($item);
                }
            }
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Feature articles retrieved successfully.',
            'data' => HomeResource::collection($articles)
        ]);
        
    
        
    }

    
    public function CategoryWiseArticle(Request $request, $module, $slug)
    {
        // $data = [];
        // $category = null;
        // $article = collect();
    
        // switch ($module) {
        //     case "nabapran":
        //         $category = NabapranCategory::where('category_slug', $slug)->first();
        //         if ($category) {
        //             $article = Nabapran::where('cat_id', $category->id)->active()->get();
        //         }
        //         break;
    
        //     case "narigrantha":
        //         $category = NarigranthaCategory::where('category_slug', $slug)->first();
        //         if ($category) {
        //             $article = Narigrantha::where('cat_id', $category->id)->active()->get();
        //         }
        //         break;
    
        //     case "nayakrishi":
        //         $category = NayakrishiCategory::where('category_slug', $slug)->first();
        //         if ($category) {
        //             $article = Nayakrishi::where('cat_id', $category->id)->active()->get();
        //         }
        //         break;
    
        //     case "network":
        //         $category = NetworkCategory::where('category_slug', $slug)->first();
        //         if ($category) {
        //             $article = NetworkManage::where('cat_id', $category->id)->active()->get();
        //         }
        //         break;
    
        //     case "sramabikash":
        //         $category = SramabikashCategory::where('category_slug', $slug)->first();
        //         if ($category) {
        //             $article = Sramabikash::where('cat_id', $category->id)->active()->get();
        //         }
        //         break;
    
        //     case "category":
        //         $category = CategoryManage::where('category_slug', $slug)->first();
        //         if ($category) {
        //             $article = ArticleManage::where('cat_id', $category->id)->active()->get();
        //         }
        //         break;
        // }
    
        // // যদি category না মিলে
        // if (!$category) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Category not found for the provided slug.',
        //         'data' => []
        //     ], 404);
        // }
    
        // // সব ঠিক থাকলে
        // return response()->json([
        //     'status' => true,
        //     'message' => 'Articles retrieved successfully.',
        //     'category_data' => HomeResource::make($category),
        //     'data' => HomeResource::collection($article)
        // ]);
        
            $data = [];
    $category = null;
    $article = collect();

    switch ($module) {
        case "nabapran":
            $category = NabapranCategory::where('category_slug', $slug)->first();
            if ($category) {
                $article = Nabapran::where('cat_id', $category->id)->active()->get();
            }
            break;

        case "narigrantha":
            $category = NarigranthaCategory::where('category_slug', $slug)->first();
            if ($category) {
                $article = Narigrantha::where('cat_id', $category->id)->active()->get();
            }
            break;

        case "nayakrishi":
            $category = NayakrishiCategory::where('category_slug', $slug)->first();
            if ($category) {
                $article = Nayakrishi::where('cat_id', $category->id)->active()->get();
            }
            break;

        case "network":
            $category = NetworkCategory::where('category_slug', $slug)->first();
            if ($category) {
                $article = NetworkManage::where('cat_id', $category->id)->active()->get();
            }
            break;

        case "sramabikash":
            $category = SramabikashCategory::where('category_slug', $slug)->first();
            if ($category) {
                $article = Sramabikash::where('cat_id', $category->id)->active()->get();
            }
            break;

        case "category":
            $category = CategoryManage::where('category_slug', $slug)->first();
            if ($category) {
                $article = ArticleManage::where('cat_id', $category->id)->active()->get();
            }
            break;
    }

    // Inject module type into each article (if found)
    if ($article->isNotEmpty()) {
        $article->each(function ($item) use ($module) {
            $item->type = $module;
        });
    }

    // Category not found
    if (!$category) {
        return response()->json([
            'status' => false,
            'message' => 'Category not found for the provided slug.',
            'data' => []
        ], 404);
    }

    // All good
    return response()->json([
        'status' => true,
        'message' => 'Articles retrieved successfully.',
        'category_data' => HomeResource::make($category),
        'data' => HomeResource::collection($article)
    ]);
    }


    // public function ModuleArticle(Request $request, $module)
    // {

    //     if ($module == "nabapran") {


    //         $data['article'] = Nabapran::with(['category'])->active()->get();
    //     } elseif ($module == "narigrantha") {


    //         $data['article'] = Narigrantha::with(['category'])->active()->get();
    //     } elseif ($module == "nayakrishi") {


    //         $data['article'] = Nayakrishi::with(['category'])->active()->get();
    //     } elseif ($module == "network") {


    //         $data['article'] = NetworkManage::with(['category'])->active()->get();
    //     } elseif ($module == "sramabikash") {

        

    //         $data['article'] = Sramabikash::with(['category'])->active()->get();
    //     } elseif ($module == "article-manage") {


    //         $data['article'] = ArticleManage::with(['category'])->active()->get();
    //     }

    //     return response()->json([
    //         'data' => (HomeResource::collection($data))
    //     ]);
    // }
    
    public function ModuleArticle(Request $request, $module)
{
    

    // switch ($module) {
    //     case 'nabapran':
    //         $categories = NabapranCategory::with(['articles' => function ($q) {
    //             $q->active(); // scopeActive() use korcho
    //         }])->get();
    //         break;

    //     case 'narigrantha':
    //         $categories = NarigranthaCategory::with(['articles' => function ($q) {
    //             $q->active();
    //         }])->get();
    //         break;

    //     case 'nayakrishi':
    //         $categories = NayakrishiCategory::with(['articles' => function ($q) {
    //             $q->active();
    //         }])->get();
    //         break;

    //     case 'network':
    //         $categories = NetworkCategory::with(['articles' => function ($q) {
    //             $q->active();
    //         }])->get();
    //         break;

    //     case 'sramabikash':
    //         $categories = SramabikashCategory::with(['articles' => function ($q) {
    //             $q->active();
    //         }])->get();
    //         break;

    //     case 'article-manage':
    //         $categories = CategoryManage::with(['articles' => function ($q) {
    //             $q->active();
    //         }])->get();
    //         break;

    //     default:
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Invalid module name',
    //             'data' => []
    //         ], 400);
    // }

    // return response()->json([
    //     'status' => true,
    //     'data' => $categories
    // ]);
    
    $modules = [
        'nabapran' => [NabapranCategory::class, 'articles'],
        'narigrantha' => [NarigranthaCategory::class, 'articles'],
        'nayakrishi' => [NayakrishiCategory::class, 'articles'],
        'network' => [NetworkCategory::class, 'articles'],
        'sramabikash' => [SramabikashCategory::class, 'articles'],
        'article-manage' => [CategoryManage::class, 'articles'],
        'activity' => [ActivityCategory::class, 'articles'],
    ];

    if (!array_key_exists($module, $modules)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid module name',
            'data' => []
        ], 400);
    }

    [$categoryModel, $relation] = $modules[$module];

    $categories = $categoryModel::with([
        $relation => function ($q) {
            $q->active();
        }
    ])->get();

    // Inject `type` into each article
    $categories->each(function ($category) use ($relation, $module) {
        $category->{$relation}->each(function ($article) use ($module) {
            $article->type = $module;
        });
    });

    return response()->json([
        'status' => true,
        'data' => $categories
    ]);
}


public function ModuleCategoryDetails($module, $slug)
{
    // Map of modules with corresponding category model
    // Map of module => content model
    
    $modules = [
        'article-manage' => ArticleManage::class,
        'nabapran' => Nabapran::class,
        'narigrantha' => Narigrantha::class,
        'nayakrishi' => Nayakrishi::class,
        'network' => NetworkManage::class,
        'sramabikash' => Sramabikash::class,
    ];

    // Invalid module
    if (!array_key_exists($module, $modules)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid module name',
            'data' => []
        ], 400);
    }

    $model = $modules[$module];

    // Fetch item with slug and active status
    $item = $model::where('slug', $slug)
        ->where('status', 2)
        ->first();

    // Not found
    if (!$item) {
        return response()->json([
            'status' => false,
            'message' => 'Item not found',
            'data' => []
        ], 404);
    }

    // Add type/module info
    $item->type = $module;

    return response()->json([
        'status' => true,
        'data' => $item
    ]);
}



    public function ReaderList()
    {


        $data = ReaderTestimonial::where('status',2)->get();

        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }
    
    
    public function About()
    {


        $data = About::where('id', 1)->first();

        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }

    public function ContactSubmit(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'subject' => 'required',
            'message' => 'required'
        ]);

        $store = new Contact();
        $store->name = $request->name;
        $store->email = $request->email;
        $store->subject = $request->subject;
        $store->message = $request->message;
        $store->save();

        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $store
        ]);
    }

    public function Album(Request $request)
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
                        ->Orwhere('body_ban', 'LIKE', '%' . $search . '%')
                        ->Orwhere('slug', 'LIKE', '%' . $search . '%');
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

        return HomeResource::collection($list);
    }

    public function AlbumWisePhoto($id)
    {

        $data['album'] = AlbumCategory::where('id', $id)->first();
        $data['photo'] = Album::where('cat_id', $id)->get();

        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }

    public function Privacy()
    {

        $data['privacy'] = Privacy::where('id', 1)->first();

        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }

    public function TermsCondition()
    {

        $data['terms'] = TermsCondition::where('id', 1)->first();

        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }
    public function ContactInfos()
    {

        $data['terms'] = ContactInfo::where('id', 1)->first();

        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }

    public function Career(Request $request)
    {

        $data['career'] = CareerManage::where('status', 2)->get();
        $data['career_title'] = CareerTitle::where('id', 1)->first();
        $data['career_application_process'] = CareerApplicationProcess::get();
        $data['career_why_work_ubinig'] = CareerWhyWorkUbinig::get();


        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }
    public function Advertise(Request $request)
    {

        $data['advertising_packages'] = AdvertisingPackage::where('status', 2)->get();
        $data['advertising_title'] = AdvertiseTitle::where('id', 1)->first();
        $data['advertising_contact'] = AdvertiseContact::where('id', 1)->first();
        $data['our_statistics'] = OurStatistics::get();
        $data['why_advertise_with'] = WhyAdvertiseWith::OrderBy('sequence', 'asc')->get();


        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }

    public function VideoArticle(Request $request)
    {

        $data['video_article'] = VideoArticle::where('status', 2)->get();

        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }
    
    
    public function SingleVideoArticle($slug)
    {

        $data['video_article'] = VideoArticle::where('status', 2)->where('slug',$slug)->first();

        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $data
        ]);
    }

    public function GlobalSearch(Request $request)
    {

        // $search = $request->search;

        // $activity_category = ActivityCategory::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('category_name_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('category_name_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();

        // $category_manage = CategoryManage::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('category_name_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('category_name_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();

        // $activity = Activity::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();


        // $advertising_package = AdvertisingPackage::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();

        // $article_manage = ArticleManage::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();

        // $career_manage = CareerManage::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('category_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('category_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('location_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('location_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();



        // $nabapran_category = NabapranCategory::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('category_name_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('category_name_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();


        // $nabapran = Nabapran::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();


        // $narigrantha_category = NarigranthaCategory::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('category_name_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('category_name_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();

        // $narigrantha = Narigrantha::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();

        // $nayakrishi_category = NayakrishiCategory::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('category_name_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('category_name_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();



        // $nayakorishi = Nayakrishi::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();


        // $network_category = NetworkCategory::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('category_name_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('category_name_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();


        // $network = NetworkManage::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();



        // $sramabikash_category = SramabikashCategory::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('category_name_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('category_name_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();


        // $sramabikash = Sramabikash::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('short_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();


        // $video_article = VideoArticle::when($search != "", function ($q) use ($search) {
        //     return $q->where(function ($query) use ($search) {
        //         $query->where('title_eng', 'LIKE', '%' . $search . '%')
        //             ->Orwhere('title_ban', 'LIKE', '%' . $search . '%');
        //     });
        // })
        //     ->where('status', 2)->get();


        // $results = collect();

        // $results = $results->merge($activity_category);
        // $results = $results->merge($activity);
        // $results = $results->merge($advertising_package);
        // $results = $results->merge($category_manage);
        // $results = $results->merge($article_manage);
        // $results = $results->merge($career_manage);
        // $results = $results->merge($nabapran_category);
        // $results = $results->merge($nabapran);
        // $results = $results->merge($narigrantha_category);
        // $results = $results->merge($narigrantha);
        // $results = $results->merge($nayakrishi_category);
        // $results = $results->merge($nayakorishi);
        // $results = $results->merge($network_category);
        // $results = $results->merge($network);
        // $results = $results->merge($sramabikash_category);
        // $results = $results->merge($sramabikash);
        // $results = $results->merge($video_article);
        
            $search = $request->search;

    $results = collect();

    $models = [

        // model class => type name
        [\App\Models\ActivityCategory::class, 'activity_category', ['category_name_eng', 'category_name_ban']],
        [\App\Models\CategoryManage::class, 'category_manage', ['category_name_eng', 'category_name_ban']],
        [\App\Models\Activity::class, 'activity', ['title_eng', 'title_ban', 'short_eng', 'short_ban']],
        // [\App\Models\AdvertisingPackage::class, 'advertising_package', ['title_eng', 'title_ban', 'short_eng', 'short_ban']],
        [\App\Models\ArticleManage::class, 'article_manage', ['title_eng', 'title_ban', 'short_eng', 'short_ban']],
        // [\App\Models\CareerManage::class, 'career_manage', ['title_eng', 'title_ban', 'category_eng', 'category_ban', 'location_eng', 'location_ban', 'short_eng', 'short_ban']],
        [\App\Models\NabapranCategory::class, 'nabapran_category', ['category_name_eng', 'category_name_ban']],
        [\App\Models\Nabapran::class, 'nabapran', ['title_eng', 'title_ban', 'short_eng', 'short_ban']],
        [\App\Models\NarigranthaCategory::class, 'narigrantha_category', ['category_name_eng', 'category_name_ban']],
        [\App\Models\Narigrantha::class, 'narigrantha', ['title_eng', 'title_ban', 'short_eng', 'short_ban']],
        [\App\Models\NayakrishiCategory::class, 'nayakrishi_category', ['category_name_eng', 'category_name_ban']],
        [\App\Models\Nayakrishi::class, 'nayakrishi', ['title_eng', 'title_ban', 'short_eng', 'short_ban']],
        [\App\Models\NetworkCategory::class, 'network_category', ['category_name_eng', 'category_name_ban']],
        [\App\Models\NetworkManage::class, 'network', ['title_eng', 'title_ban', 'short_eng', 'short_ban']],
        [\App\Models\SramabikashCategory::class, 'sramabikash_category', ['category_name_eng', 'category_name_ban']],
        [\App\Models\Sramabikash::class, 'sramabikash', ['title_eng', 'title_ban', 'short_eng', 'short_ban']],
        [\App\Models\VideoArticle::class, 'video_article', ['title_eng', 'title_ban']],

    ];

    foreach ($models as [$modelClass, $type, $columns]) {
        $data = $modelClass::when($search != "", function ($q) use ($search, $columns) {
            $q->where(function ($query) use ($search, $columns) {
                foreach ($columns as $column) {
                    $query->orWhere($column, 'LIKE', '%' . $search . '%');
                }
            });
        })
        ->where('status', 2)
        ->get()
        ->map(function ($item) use ($type) {
            $item->type = $type;
            return $item;
        });

        $results = $results->merge($data);
    }



        return response()->json([
            'status' => '200',
            'message' => 'success',
            'data' => $results
        ]);
    }
    
    public function GlobalSearchResultDetails($type, $id)
    {
        // return "ok";
        $modelClassMap = [
            'activity' => \App\Models\Activity::class,
            'article_manage' => \App\Models\ArticleManage::class,
            'advertising_package' => \App\Models\AdvertisingPackage::class,
            'career_manage' => \App\Models\CareerManage::class,
            'nabapran' => \App\Models\Nabapran::class,
            'nabapran_category' => \App\Models\NabapranCategory::class,
            'narigrantha' => \App\Models\Narigrantha::class,
            'narigrantha_category' => \App\Models\NarigranthaCategory::class,
            'nayakrishi' => \App\Models\Nayakrishi::class,
            'nayakrishi_category' => \App\Models\NayakrishiCategory::class,
            'network' => \App\Models\NetworkManage::class,
            'network_category' => \App\Models\NetworkCategory::class,
            'sramabikash' => \App\Models\Sramabikash::class,
            'sramabikash_category' => \App\Models\SramabikashCategory::class,
            'video_article' => \App\Models\VideoArticle::class,
            'activity_category' => \App\Models\ActivityCategory::class,
            'category_manage' => \App\Models\CategoryManage::class,
            'blog_manage' => \App\Models\BlogManage::class,
            'event' => \App\Models\Event::class
            // আরও লাগলে এখানে যোগ করো
        ];
    
        if (!array_key_exists($type, $modelClassMap)) {
            return response()->json([
                'status' => 404,
                'message' => 'Invalid type provided.',
            ]);
        }
    
        $model = $modelClassMap[$type]::find($id);
    
        if (!$model) {
            return response()->json([
                'status' => 404,
                'message' => 'Data not found.',
            ]);
        }
    
        return response()->json([
            'status' => 200,
            'message' => 'success',
            'data' => $model
        ]);
    }


}
