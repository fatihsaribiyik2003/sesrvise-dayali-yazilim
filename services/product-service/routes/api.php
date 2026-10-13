<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController as Catalog;
Route::get('/health',fn()=>response()->json(['status'=>'ok','service'=>'product']));
Route::get('/documentation',fn()=>response()->file(base_path('openapi.json')));
Route::post('/internal/v1/prices',\App\Http\Controllers\InternalPricesController::class)
    ->middleware(\App\Http\Middleware\InternalService::class)->withoutMiddleware('throttle:api');
Route::prefix('{version}')->where(['version'=>'v1|v2'])->group(function () {
    Route::get('/products/admin/list',[Catalog::class,'adminIndex'])->middleware('identity:admin');
    Route::get('/categories/admin/list',[Catalog::class,'adminCategories'])->middleware('identity:admin');
    Route::get('/products/by-slug/{slug}',[Catalog::class,'bySlug']);
    Route::get('/products',[Catalog::class,'index']);
    Route::get('/products/{product}',[Catalog::class,'show']);
    Route::get('/categories',[Catalog::class,'categories']);
    Route::middleware('identity:admin')->group(function () {
        Route::post('/products',[Catalog::class,'store']);
        Route::patch('/products/{product}',[Catalog::class,'update']);
        Route::delete('/products/{product}',[Catalog::class,'destroy']);
        Route::post('/categories',[Catalog::class,'storeCategory']);
        Route::patch('/categories/{category}',[Catalog::class,'updateCategory']);
        Route::delete('/categories/{category}',[Catalog::class,'destroyCategory']);
    });
});

Route::get('/ready', \App\Http\Controllers\ReadinessController::class)->withoutMiddleware('throttle:api');
