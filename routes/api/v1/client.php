<?php

use App\Http\Controllers\Api\Client\FrontendController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/new-received/data/{encryptedContactId}', [FrontendController::class, 'NewReceived']);


Route::get('/home/index', [FrontendController::class, 'HomePage']);
Route::get('/article/{module}/{slug}', [FrontendController::class, 'CategoryWiseArticle']);

Route::get('/plant', [FrontendController::class, 'getPlant']);
Route::get('/plant-detail/{id}', [FrontendController::class, 'getPlantDetail']);
Route::get('/plant-family/{id}', [FrontendController::class, 'getPlantFamily']);


Route::get('/events', [FrontendController::class, 'Events']);
Route::get('/event-detail/{slug}', [FrontendController::class, 'EventDetail']);
Route::get('/blogs', [FrontendController::class, 'Blogs']);
Route::get('/blog-detail/{slug}', [FrontendController::class, 'BlogDetail']);

Route::get('/article/{module}', [FrontendController::class, 'ModuleArticle']);

Route::get('/module-list', [FrontendController::class, 'ModuleList']);

Route::get('/module-category/{module}/{slug}', [FrontendController::class, 'ModuleCategoryDetails']);

Route::get('/popular-articles', [FrontendController::class, 'getPopularArticles']);

Route::get('/feature-articles', [FrontendController::class, 'getFeatureArticles']);

Route::get('/latest-articles', [FrontendController::class, 'getHomeLatestArticles']);


Route::get('/about', [FrontendController::class, 'About']);
Route::get('/album', [FrontendController::class, 'Album']);
Route::get('/album-wise-photo/{album_id}', [FrontendController::class, 'AlbumWisePhoto']);
Route::get('/privacy', [FrontendController::class, 'Privacy']);
Route::get('/terms', [FrontendController::class, 'TermsCondition']);
Route::get('/contact-info', [FrontendController::class, 'ContactInfos']);
Route::get('/career', [FrontendController::class, 'Career']);
Route::get('/advertise', [FrontendController::class, 'Advertise']);
Route::get('/video-article', [FrontendController::class, 'VideoArticle']);
Route::get('/single-video-article/{slug}', [FrontendController::class, 'SingleVideoArticle']);
Route::get('/global-search', [FrontendController::class, 'GlobalSearch']);
Route::get('/global-search-result-detail/{type}/{id}', [FrontendController::class, 'GlobalSearchResultDetails']);

Route::get('/reader-list', [FrontendController::class, 'ReaderList']);

Route::post('/contact/submit', [FrontendController::class, 'ContactSubmit']);