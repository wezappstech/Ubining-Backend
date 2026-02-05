<?php

use App\Http\Controllers\Api\Admin\ActivityCategoryManageController;
use App\Http\Controllers\Api\Admin\ActivityManageController;
use App\Http\Controllers\Api\Admin\AdminAuthController;
use App\Http\Controllers\Api\Admin\AdvertisementManageController;
use App\Http\Controllers\Api\Admin\AlbumCategoryManageController;
use App\Http\Controllers\Api\Admin\AlbumManageController;
use App\Http\Controllers\Api\Admin\ArticleManageController;
use App\Http\Controllers\Api\Admin\CategoryManageController;
use App\Http\Controllers\Api\Admin\NabapranCategoryManageController;
use App\Http\Controllers\Api\Admin\NabapranManageController;
use App\Http\Controllers\Api\Admin\NarigranthaCategoryManageController;
use App\Http\Controllers\Api\Admin\NarigranthaManageController;
use App\Http\Controllers\Api\Admin\NayakrishiCategoryManageController;
use App\Http\Controllers\Api\Admin\NayakrishiManageController;
use App\Http\Controllers\Api\Admin\NetworkCategoryManageController;
use App\Http\Controllers\Api\Admin\NetworkManageController;
use App\Http\Controllers\Api\Admin\SramabikashCategoryManageController;
use App\Http\Controllers\Api\Admin\SramabikashManageController;
use App\Http\Controllers\Api\Admin\AboutManageController;
use App\Http\Controllers\Api\Admin\AdvertiseContactManageController;
use App\Http\Controllers\Api\Admin\AdvertiseOurStatisticsManageController;
use App\Http\Controllers\Api\Admin\AdvertiseTitleManageController;
use App\Http\Controllers\Api\Admin\AdvertisingPackageManageController;
use App\Http\Controllers\Api\Admin\CareerApplicationProcessManageController;
use App\Http\Controllers\Api\Admin\CareerManageController;
use App\Http\Controllers\Api\Admin\CareerTitleManageController;
use App\Http\Controllers\Api\Admin\CareerWhyWorkManageController;
use App\Http\Controllers\Api\Admin\ContactInfoManageController;
use App\Http\Controllers\Api\Admin\ContactManageController;
use App\Http\Controllers\Api\Admin\PrivacyManageController;
use App\Http\Controllers\Api\Admin\TermsConditionManageController;
use App\Http\Controllers\Api\Admin\VideoArticleManageController;
use App\Http\Controllers\Api\Admin\WhyAdvertiseWithManageController;
use App\Http\Controllers\Api\Admin\ReaderTestimonialManageController;
use App\Http\Controllers\Api\Admin\PopularArticleController;
use App\Http\Controllers\Api\Admin\LatestArticleController;
use App\Http\Controllers\Api\Admin\FeatureArticleController;
use App\Http\Controllers\Api\Admin\ModuleManageController;
use App\Http\Controllers\Api\Admin\EventManageController;
use App\Http\Controllers\Api\Admin\BlogManageController;
use App\Http\Resources\Admin\PrivacyResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('login', [AdminAuthController::class, 'Login']);

Route::middleware(['auth:admin-api'])->group(function () {
    // Route::middleware(['auth:admin-api', 'verify.agent.ip'])->group(function () {

    Route::get('/popular-article-index', [PopularArticleController::class, 'PopularIndex']);
    Route::post('/popular-article-store', [PopularArticleController::class, 'Popularstore']);
    
    
    Route::get('/feature-article-index', [FeatureArticleController::class, 'FeatureIndex']);
    Route::post('/feature-article-store', [FeatureArticleController::class, 'Featurestore']);
    
    
    Route::get('/latest-article-index', [LatestArticleController::class, 'LatestIndex']);
    Route::post('/latest-article-store', [LatestArticleController::class, 'Lateststore']);
    
    
    // category 
    Route::get('/category/index', [CategoryManageController::class, 'CategoryIndex']);
    Route::post('/category/import', [CategoryManageController::class, 'CategoryImport']);
    Route::get('/category/edit/{id}', [CategoryManageController::class, 'CategoryEdit']);
    Route::get('/category/delete/{id}', [CategoryManageController::class, 'CategoryDelete']);
    Route::get('/category/multiple-delete', [CategoryManageController::class, 'CategoryMultipleDelete']);
    Route::get('/category/status-change', [CategoryManageController::class, 'CategoryStatusChange']);
    Route::post('/category/update', [CategoryManageController::class, 'CategoryUpdate']);
    Route::post('/category/store', [CategoryManageController::class, 'CategoryStore']);
    
    
    // module list 
    Route::get('/module/index', [ModuleManageController::class, 'ModuleIndex']);
    Route::post('/module/import', [ModuleManageController::class, 'ModuleImport']);
    Route::get('/module/edit/{id}', [ModuleManageController::class, 'ModuleEdit']);
    Route::get('/module/delete/{id}', [ModuleManageController::class, 'ModuleDelete']);
    Route::get('/module/multiple-delete', [ModuleManageController::class, 'ModuleMultipleDelete']);
    Route::get('/module/status-change', [ModuleManageController::class, 'ModuleStatusChange']);
    Route::post('/module/update', [ModuleManageController::class, 'ModuleUpdate']);
    Route::post('/module/store', [ModuleManageController::class, 'ModuleStore']);
   


    // Article
    Route::post('/article/import', [ArticleManageController::class, 'ArticleImport']);
    Route::get('/article/index', [ArticleManageController::class, 'ArticleIndex']);
    Route::get('/article/edit/{id}', [ArticleManageController::class, 'ArticleEdit']);
    Route::get('/article/delete/{id}', [ArticleManageController::class, 'ArticleDelete']);
    Route::get('/article/multiple-delete', [ArticleManageController::class, 'ArticleMultipleDelete']);
    Route::get('/article/status-change', [ArticleManageController::class, 'ArticleStatusChange']);
    Route::post('/article/update', [ArticleManageController::class, 'ArticleUpdate']);
    Route::post('/article/store', [ArticleManageController::class, 'ArticleStore']);
    
    
    // event
    Route::post('/event/import', [EventManageController::class, 'EventImport']);
    Route::get('/event/index', [EventManageController::class, 'EventIndex']);
    Route::get('/event/edit/{id}', [EventManageController::class, 'EventEdit']);
    Route::get('/event/delete/{id}', [EventManageController::class, 'EventDelete']);
    Route::get('/event/multiple-delete', [EventManageController::class, 'EventMultipleDelete']);
    Route::get('/event/status-change', [EventManageController::class, 'EventStatusChange']);
    Route::post('/event/update', [EventManageController::class, 'EventUpdate']);
    Route::post('/event/store', [EventManageController::class, 'EventStore']);
    
    
        // event
    Route::post('/blog/import', [BlogManageController::class, 'BlogImport']);
    Route::get('/blog/index', [BlogManageController::class, 'BlogIndex']);
    Route::get('/blog/edit/{id}', [BlogManageController::class, 'BlogEdit']);
    Route::get('/blog/delete/{id}', [BlogManageController::class, 'BlogDelete']);
    Route::get('/blog/multiple-delete', [BlogManageController::class, 'BlogMultipleDelete']);
    Route::get('/blog/status-change', [BlogManageController::class, 'BlogStatusChange']);
    Route::post('/blog/update', [BlogManageController::class, 'BlogUpdate']);
    Route::post('/blog/store', [BlogManageController::class, 'BlogStore']);


    // network category 
    Route::post('/network-category/import', [NetworkCategoryManageController::class, 'NetworkCategoryImport']);
    Route::get('/network-category/index', [NetworkCategoryManageController::class, 'NetworkCategoryIndex']);
    Route::get('/network-category/edit/{id}', [NetworkCategoryManageController::class, 'NetworkCategoryEdit']);
    Route::get('/network-category/delete/{id}', [NetworkCategoryManageController::class, 'NetworkCategoryDelete']);
    Route::get('/network-category/multiple-delete', [NetworkCategoryManageController::class, 'NetworkCategoryMultipleDelete']);
    Route::get('/network-category/status-change', [NetworkCategoryManageController::class, 'NetworkCategoryStatusChange']);
    Route::post('/network-category/update', [NetworkCategoryManageController::class, 'NetworkCategoryUpdate']);
    Route::post('/network-category/store', [NetworkCategoryManageController::class, 'NetworkCategoryStore']);

    // Network Manage
    Route::post('/network/import', [NetworkManageController::class, 'NetworkImport']);
    Route::get('/network/index', [NetworkManageController::class, 'NetworkIndex']);
    Route::get('/network/edit/{id}', [NetworkManageController::class, 'NetworkEdit']);
    Route::get('/network/delete/{id}', [NetworkManageController::class, 'NetworkDelete']);
    Route::get('/network/multiple-delete', [NetworkManageController::class, 'NetworkMultipleDelete']);
    Route::get('/network/status-change', [NetworkManageController::class, 'NetworkStatusChange']);
    Route::post('/network/update', [NetworkManageController::class, 'NetworkUpdate']);
    Route::post('/network/store', [NetworkManageController::class, 'NetworkStore']);


    // Narigrantha category 
     Route::post('/narigrantha-category/import', [NarigranthaCategoryManageController::class, 'NarigranthaCategoryImport']);
    Route::get('/narigrantha-category/index', [NarigranthaCategoryManageController::class, 'NarigranthaCategoryIndex']);
    Route::get('/narigrantha-category/edit/{id}', [NarigranthaCategoryManageController::class, 'NarigranthaCategoryEdit']);
    Route::get('/narigrantha-category/delete/{id}', [NarigranthaCategoryManageController::class, 'NarigranthaCategoryDelete']);
    Route::get('/narigrantha-category/multiple-delete', [NarigranthaCategoryManageController::class, 'NarigranthaCategoryMultipleDelete']);
    Route::get('/narigrantha-category/status-change', [NarigranthaCategoryManageController::class, 'NarigranthaCategoryStatusChange']);
    Route::post('/narigrantha-category/update', [NarigranthaCategoryManageController::class, 'NarigranthaCategoryUpdate']);
    Route::post('/narigrantha-category/store', [NarigranthaCategoryManageController::class, 'NarigranthaCategoryStore']);

    // Narigrantha 
    Route::post('/narigrantha/import', [NarigranthaManageController::class, 'NarigranthaImport']);
    Route::get('/narigrantha/index', [NarigranthaManageController::class, 'NarigranthaIndex']);
    Route::get('/narigrantha/edit/{id}', [NarigranthaManageController::class, 'NarigranthaEdit']);
    Route::get('/narigrantha/delete/{id}', [NarigranthaManageController::class, 'NarigranthaDelete']);
    Route::get('/narigrantha/multiple-delete', [NarigranthaManageController::class, 'NarigranthaMultipleDelete']);
    Route::get('/narigrantha/status-change', [NarigranthaManageController::class, 'NarigranthaStatusChange']);
    Route::get('/narigrantha/move-to-archive', [NarigranthaManageController::class, 'NarigranthaMoveToArchive']);
    Route::post('/narigrantha/update', [NarigranthaManageController::class, 'NarigranthaUpdate']);
    Route::post('/narigrantha/store', [NarigranthaManageController::class, 'NarigranthaStore']);


    // Nayakrishi category 
     Route::post('/nayakrishi-category/import', [NayakrishiCategoryManageController::class, 'NayakrishiCategoryImport']);
    Route::get('/nayakrishi-category/index', [NayakrishiCategoryManageController::class, 'NayakrishiCategoryIndex']);
    Route::get('/nayakrishi-category/edit/{id}', [NayakrishiCategoryManageController::class, 'NayakrishiCategoryEdit']);
    Route::get('/nayakrishi-category/delete/{id}', [NayakrishiCategoryManageController::class, 'NayakrishiCategoryDelete']);
    Route::get('/nayakrishi-category/multiple-delete', [NayakrishiCategoryManageController::class, 'NayakrishiCategoryMultipleDelete']);
    Route::get('/nayakrishi-category/status-change', [NayakrishiCategoryManageController::class, 'NayakrishiCategoryStatusChange']);
    Route::post('/nayakrishi-category/update', [NayakrishiCategoryManageController::class, 'NayakrishiCategoryUpdate']);
    Route::post('/nayakrishi-category/store', [NayakrishiCategoryManageController::class, 'NayakrishiCategoryStore']);

    // Nayakrishi 
    Route::post('/nayakrishi/import', [NayakrishiManageController::class, 'NayakrishiImport']);
    Route::get('/nayakrishi/index', [NayakrishiManageController::class, 'NayakrishiIndex']);
    Route::get('/nayakrishi/edit/{id}', [NayakrishiManageController::class, 'NayakrishiEdit']);
    Route::get('/nayakrishi/delete/{id}', [NayakrishiManageController::class, 'NayakrishiDelete']);
    Route::get('/nayakrishi/multiple-delete', [NayakrishiManageController::class, 'NayakrishiMultipleDelete']);
    Route::get('/nayakrishi/status-change', [NayakrishiManageController::class, 'NayakrishiStatusChange']);
    Route::get('/nayakrishi/move-to-archive', [NayakrishiManageController::class, 'NayakrishiMoveToArchive']);
    Route::post('/nayakrishi/update', [NayakrishiManageController::class, 'NayakrishiUpdate']);
    Route::post('/nayakrishi/store', [NayakrishiManageController::class, 'NayakrishiStore']);

    // Sramabikash category 
        Route::post('/sramabikash-category/import', [SramabikashCategoryManageController::class, 'SramabikashCategoryImport']);
    Route::get('/sramabikash-category/index', [SramabikashCategoryManageController::class, 'SramabikashCategoryIndex']);
    Route::get('/sramabikash-category/edit/{id}', [SramabikashCategoryManageController::class, 'SramabikashCategoryEdit']);
    Route::get('/sramabikash-category/delete/{id}', [SramabikashCategoryManageController::class, 'SramabikashCategoryDelete']);
    Route::get('/sramabikash-category/multiple-delete', [SramabikashCategoryManageController::class, 'SramabikashCategoryMultipleDelete']);
    Route::get('/sramabikash-category/status-change', [SramabikashCategoryManageController::class, 'SramabikashCategoryStatusChange']);
    Route::post('/sramabikash-category/update', [SramabikashCategoryManageController::class, 'SramabikashCategoryUpdate']);
    Route::post('/sramabikash-category/store', [SramabikashCategoryManageController::class, 'SramabikashCategoryStore']);

    // Sramabikash 
    Route::post('/sramabikash/import', [SramabikashManageController::class, 'SramabikashImport']);
    Route::get('/sramabikash/index', [SramabikashManageController::class, 'SramabikashIndex']);
    Route::get('/sramabikash/edit/{id}', [SramabikashManageController::class, 'SramabikashEdit']);
    Route::get('/sramabikash/delete/{id}', [SramabikashManageController::class, 'SramabikashDelete']);
    Route::get('/sramabikash/multiple-delete', [SramabikashManageController::class, 'SramabikashMultipleDelete']);
    Route::get('/sramabikash/status-change', [SramabikashManageController::class, 'SramabikashStatusChange']);
    Route::get('/sramabikash/move-to-archive', [SramabikashManageController::class, 'SramabikashMoveToArchive']);
    Route::post('/sramabikash/update', [SramabikashManageController::class, 'SramabikashUpdate']);
    Route::post('/sramabikash/store', [SramabikashManageController::class, 'SramabikashStore']);

    // Nabapran category 
    Route::post('/nabapran-category/import', [NabapranCategoryManageController::class, 'NabapranCategoryImport']);
    Route::get('/nabapran-category/index', [NabapranCategoryManageController::class, 'NabapranCategoryIndex']);
    Route::get('/nabapran-category/edit/{id}', [NabapranCategoryManageController::class, 'NabapranCategoryEdit']);
    Route::get('/nabapran-category/delete/{id}', [NabapranCategoryManageController::class, 'NabapranCategoryDelete']);
    Route::get('/nabapran-category/multiple-delete', [NabapranCategoryManageController::class, 'NabapranCategoryMultipleDelete']);
    Route::get('/nabapran-category/status-change', [NabapranCategoryManageController::class, 'NabapranCategoryStatusChange']);
    Route::post('/nabapran-category/update', [NabapranCategoryManageController::class, 'NabapranCategoryUpdate']);
    Route::post('/nabapran-category/store', [NabapranCategoryManageController::class, 'NabapranCategoryStore']);


    // Nabapran 
    Route::post('/nabapran/import', [NabapranManageController::class, 'NabapranImport']);
    Route::get('/nabapran/index', [NabapranManageController::class, 'NabapranIndex']);
    Route::get('/nabapran/edit/{id}', [NabapranManageController::class, 'NabapranEdit']);
    Route::get('/nabapran/delete/{id}', [NabapranManageController::class, 'NabapranDelete']);
    Route::get('/nabapran/multiple-delete', [NabapranManageController::class, 'NabapranMultipleDelete']);
    Route::get('/nabapran/status-change', [NabapranManageController::class, 'NabapranStatusChange']);
    Route::get('/nabapran/move-to-archive', [NabapranManageController::class, 'NabapranMoveToArchive']);
    Route::post('/nabapran/update', [NabapranManageController::class, 'NabapranUpdate']);
    Route::post('/nabapran/store', [NabapranManageController::class, 'NabapranStore']);


    // advertisement Manage 
    Route::get('/advertisement/index', [AdvertisementManageController::class, 'AdvertisementIndex']);
    Route::get('/advertisement/edit/{id}', [AdvertisementManageController::class, 'AdvertisementEdit']);
    Route::get('/advertisement/delete/{id}', [AdvertisementManageController::class, 'AdvertisementDelete']);
    Route::get('/advertisement/multiple-delete', [AdvertisementManageController::class, 'AdvertisementMultipleDelete']);
    Route::get('/advertisement/status-change', [AdvertisementManageController::class, 'AdvertisementStatusChange']);
    Route::post('/advertisement/update', [AdvertisementManageController::class, 'AdvertisementUpdate']);
    Route::post('/advertisement/store', [AdvertisementManageController::class, 'AdvertisementStore']);

    // Activity category 
     Route::post('/activity-category/import', [ActivityCategoryManageController::class, 'ActivityCategoryImport']);
    Route::get('/activity-category/index', [ActivityCategoryManageController::class, 'ActivityCategoryIndex']);
    Route::get('/activity-category/edit/{id}', [ActivityCategoryManageController::class, 'ActivityCategoryEdit']);
    Route::get('/activity-category/delete/{id}', [ActivityCategoryManageController::class, 'ActivityCategoryDelete']);
    Route::get('/activity-category/multiple-delete', [ActivityCategoryManageController::class, 'ActivityCategoryMultipleDelete']);
    Route::get('/activity-category/status-change', [ActivityCategoryManageController::class, 'ActivityCategoryStatusChange']);
    Route::post('/activity-category/update', [ActivityCategoryManageController::class, 'ActivityCategoryUpdate']);
    Route::post('/activity-category/store', [ActivityCategoryManageController::class, 'ActivityCategoryStore']);


    // Activity 
    Route::post('/activity/import', [ActivityManageController::class, 'ActivityImport']);
    Route::get('/activity/index', [ActivityManageController::class, 'ActivityIndex']);
    Route::get('/activity/edit/{id}', [ActivityManageController::class, 'ActivityEdit']);
    Route::get('/activity/delete/{id}', [ActivityManageController::class, 'ActivityDelete']);
    Route::get('/activity/multiple-delete', [ActivityManageController::class, 'ActivityMultipleDelete']);
    Route::get('/activity/status-change', [ActivityManageController::class, 'ActivityStatusChange']);
    Route::get('/activity/move-to-archive', [ActivityManageController::class, 'ActivityMoveToArchive']);
    Route::post('/activity/update', [ActivityManageController::class, 'ActivityUpdate']);
    Route::post('/activity/store', [ActivityManageController::class, 'ActivityStore']);


    // Album category 
    Route::get('/album-category/index', [AlbumCategoryManageController::class, 'AlbumCategoryIndex']);
    Route::get('/album-category/edit/{id}', [AlbumCategoryManageController::class, 'AlbumCategoryEdit']);
    Route::get('/album-category/delete/{id}', [AlbumCategoryManageController::class, 'AlbumCategoryDelete']);
    Route::get('/album-category/multiple-delete', [AlbumCategoryManageController::class, 'AlbumCategoryMultipleDelete']);
    Route::get('/album-category/status-change', [AlbumCategoryManageController::class, 'AlbumCategoryStatusChange']);
    Route::post('/album-category/update', [AlbumCategoryManageController::class, 'AlbumCategoryUpdate']);
    Route::post('/album-category/store', [AlbumCategoryManageController::class, 'AlbumCategoryStore']);


    // Album 
    Route::get('/album/index', [AlbumManageController::class, 'AlbumIndex']);
    Route::get('/album/edit/{id}', [AlbumManageController::class, 'AlbumEdit']);
    Route::get('/album/delete/{id}', [AlbumManageController::class, 'AlbumDelete']);
    Route::get('/album/multiple-delete', [AlbumManageController::class, 'AlbumMultipleDelete']);
    Route::get('/album/status-change', [AlbumManageController::class, 'AlbumStatusChange']);
    Route::post('/album/update', [AlbumManageController::class, 'AlbumUpdate']);
    Route::post('/album/store', [AlbumManageController::class, 'AlbumStore']);
    
    
    
    // About Us 
    Route::get('/about/index', [AboutManageController::class, 'AboutIndex']);
    Route::get('/about/edit/{id}', [AboutManageController::class, 'AboutEdit']);
    Route::post('/about/update', [AboutManageController::class, 'AboutUpdate']);
    
    // Contact Us 
    Route::get('/contact/index', [ContactManageController::class, 'ContactIndex']);
    Route::get('/contact/delete/{id}', [ContactManageController::class, 'ContactDelete']);
    Route::get('/contact/multiple-delete', [ContactManageController::class, 'ContactMultipleDelete']);
    
        // privary 
    Route::get('/privacy/index', [PrivacyManageController::class, 'PrivacyIndex']);
    Route::get('/privacy/edit/{id}', [PrivacyManageController::class, 'PrivacyEdit']);
    Route::post('/privacy/update', [PrivacyManageController::class, 'PrivacyUpdate']);


    // Terms Condition 
    Route::get('/terms/index', [TermsConditionManageController::class, 'TermsIndex']);
    Route::get('/terms/edit/{id}', [TermsConditionManageController::class, 'TermsEdit']);
    Route::post('/terms/update', [TermsConditionManageController::class, 'TermsUpdate']);


    // Contact Info 
    Route::get('/contact-info/index', [ContactInfoManageController::class, 'ContactInfoIndex']);
    Route::get('/contact-info/edit/{id}', [ContactInfoManageController::class, 'ContactInfoEdit']);
    Route::post('/contact-info/update', [ContactInfoManageController::class, 'ContactInfoUpdate']);
    

    // Career Title 
    Route::get('/career-title/index', [CareerTitleManageController::class, 'CareerTitleIndex']);
    Route::get('/career-title/edit/{id}', [CareerTitleManageController::class, 'CareerTitleEdit']);
    Route::post('/career-title/update', [CareerTitleManageController::class, 'CareerTitleUpdate']);
    
    // Career Why Work 
    Route::get('/career-why-work/index', [CareerWhyWorkManageController::class, 'CareerWhyWorkIndex']);
    Route::get('/career-why-work/edit/{id}', [CareerWhyWorkManageController::class, 'CareerWhyWorkEdit']);
    Route::post('/career-why-work/update', [CareerWhyWorkManageController::class, 'CareerWhyWorkUpdate']);
    
    // Career Manage 
    Route::get('/career/index', [CareerManageController::class, 'CareerIndex']);
    Route::get('/career/edit/{id}', [CareerManageController::class, 'CareerEdit']);
    Route::get('/career/delete/{id}', [CareerManageController::class, 'CareerDelete']);
    Route::get('/career/multiple-delete', [CareerManageController::class, 'CareerMultipleDelete']);
    Route::get('/career/status-change', [CareerManageController::class, 'CareerStatusChange']);
    Route::post('/career/update', [CareerManageController::class, 'CareerUpdate']);
    Route::post('/career/store', [CareerManageController::class, 'CareerStore']);

    // Career Application Process 
    Route::get('/career-application-process/index', [CareerApplicationProcessManageController::class, 'ApplicationProcessIndex']);
    Route::get('/career-application-process/edit/{id}', [CareerApplicationProcessManageController::class, 'ApplicationProcessEdit']);
    Route::post('/career-application-process/update', [CareerApplicationProcessManageController::class, 'ApplicationProcessUpdate']);
    

    // Advertise Title 
    Route::get('/advertise-title/index', [AdvertiseTitleManageController::class, 'AdvertiseTitleIndex']);
    Route::get('/advertise-title/edit/{id}', [AdvertiseTitleManageController::class, 'AdvertiseTitleEdit']);
    Route::post('/advertise-title/update', [AdvertiseTitleManageController::class, 'AdvertiseTitleUpdate']);
    
    // Advertise Our statistics 
    Route::get('/advertise-our-statistics/index', [AdvertiseOurStatisticsManageController::class, 'OurStatisticsIndex']);
    Route::get('/advertise-our-statistics/edit/{id}', [AdvertiseOurStatisticsManageController::class, 'OurStatisticsEdit']);
    Route::post('/advertise-our-statistics/update', [AdvertiseOurStatisticsManageController::class, 'OurStatisticsUpdate']);
    

    // Why Advertise with us
    Route::get('/why-advertise-with-us/index', [WhyAdvertiseWithManageController::class, 'WhyAdvertiseWithIndex']);
    Route::get('/why-advertise-with-us/edit/{id}', [WhyAdvertiseWithManageController::class, 'WhyAdvertiseWithEdit']);
    Route::get('/why-advertise-with-us/delete/{id}', [WhyAdvertiseWithManageController::class, 'WhyAdvertiseWithDelete']);
    Route::get('/why-advertise-with-us/multiple-delete', [WhyAdvertiseWithManageController::class, 'WhyAdvertiseWithMultipleDelete']);
    Route::post('/why-advertise-with-us/update', [WhyAdvertiseWithManageController::class, 'WhyAdvertiseWithUpdate']);
    Route::post('/why-advertise-with-us/store', [WhyAdvertiseWithManageController::class, 'WhyAdvertiseStore']);

    // Advertise Contact 
    Route::get('/advertise-contact/index', [AdvertiseContactManageController::class, 'AdvertiseContactIndex']);
    Route::get('/advertise-contact/edit/{id}', [AdvertiseContactManageController::class, 'AdvertiseContactEdit']);
    Route::post('/advertise-contact/update', [AdvertiseContactManageController::class, 'AdvertiseContactUpdate']);
    


    // AdvertisingPackage
    Route::get('/advertising-package/index', [AdvertisingPackageManageController::class, 'AdvertisingPackageIndex']);
    Route::get('/advertising-package/edit/{id}', [AdvertisingPackageManageController::class, 'AdvertisingPackageEdit']);
    Route::get('/advertising-package/delete/{id}', [AdvertisingPackageManageController::class, 'AdvertisingPackageDelete']);
    Route::get('/advertising-package/multiple-delete', [AdvertisingPackageManageController::class, 'AdvertisingPackageMultipleDelete']);
    Route::post('/advertising-package/update', [AdvertisingPackageManageController::class, 'AdvertisingPackageUpdate']);
    Route::post('/advertising-package/store', [AdvertisingPackageManageController::class, 'AdvertisingPackageStore']);
    Route::get('/advertising-package/status-change', [AdvertisingPackageManageController::class, 'AdvertisingPackageStatusChange']);
    
    
    // Video Article
    Route::get('/video-article/index', [VideoArticleManageController::class, 'VideoArticleIndex']);
    Route::get('/video-article/edit/{id}', [VideoArticleManageController::class, 'VideoArticleEdit']);
    Route::get('/video-article/delete/{id}', [VideoArticleManageController::class, 'VideoArticleDelete']);
    Route::get('/video-article/multiple-delete', [VideoArticleManageController::class, 'VideoArticleMultipleDelete']);
    Route::post('/video-article/update', [VideoArticleManageController::class, 'VideoArticleUpdate']);
    Route::post('/video-article/store', [VideoArticleManageController::class, 'VideoArticleStore']);
    Route::get('/video-article/status-change', [VideoArticleManageController::class, 'VideoArticleStatusChange']);
    
    
        // Reader Testimonials
    Route::get('/reader-testimonials/index', [ReaderTestimonialManageController::class, 'ReaderTestimonialIndex']);
    
    Route::get('/reader-testimonials/edit/{id}', [ReaderTestimonialManageController::class, 'ReaderTestimonialIndexEdit']);
    
    Route::get('/reader-testimonials/delete/{id}', [ReaderTestimonialManageController::class, 'ReaderTestimonialIndexDelete']);
    
    Route::get('/reader-testimonials/multiple-delete', [ReaderTestimonialManageController::class, 'ReaderTestimonialIndexMultipleDelete']);
    
    Route::post('/reader-testimonials/update', [ReaderTestimonialManageController::class, 'ReaderTestimonialIndexUpdate']);
    
    Route::post('/reader-testimonials/store', [ReaderTestimonialManageController::class, 'ReaderTestimonialIndexStore']);
    
    Route::get('/reader-testimonials/status-change', [ReaderTestimonialManageController::class, 'ReaderTestimonialIndexStatusChange']);
    

    Route::get('me', [AdminAuthController::class, 'me']);
    Route::post('logout', [AdminAuthController::class, 'logout']);
});
