<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\VclassController;
use Webkul\Shop\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\LodgingRentalController;
use App\Http\Controllers\Api\EcommerceApiController;
use App\Http\Controllers\BusinessController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\ConstantContactController;
use App\Http\Controllers\ConstantContactAuthController;
use App\Http\Controllers\Api\LoginController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/clear-all-cache', function () {
    Artisan::call('optimize:clear');
    return 'All caches cleared!';
});




// Route::get('/api/countries', [LocationController::class, 'countries']);
// Route::get('/api/states/{geonameId}', [LocationController::class, 'states']);
// Route::get('/api/cities/{geonameId}', [LocationController::class, 'cities']);

Route::get('/countries', [LocationController::class, 'countries']);
Route::get('/states/{countryGeonameId}', [LocationController::class, 'states']);
Route::get('/cities/{stateGeonameId}', [LocationController::class, 'cities']);

Route::get('/refresh-cc-token', [ConstantContactAuthController::class, 'refresh']);
Route::get('/constant-contact/redirect', [ConstantContactController::class, 'redirectToConstantContact'])->name('constant-contact.redirect');
Route::get('/constant-contact/callback', [ConstantContactController::class, 'callback'])->name('constant-contact.callback');
Route::get('/constant-contact/test', [ConstantContactController::class, 'testApi'])->name('constant-contact.test');

Route::get('/admin/constantcontact/{id}', [ConstantContactController::class, 'show'])
    ->name('constantcontact.show');

Route::get('/refresh-token', [ConstantContactController::class, 'refreshAccessToken']);


Route::get('/constantcontact/sync-users', [ConstantContactController::class, 'syncUsersToConstantContact'])->name('constantcontact.syncUsers');  
Route::get('/constant-contact/send/{campaignId}', [ConstantContactController::class, 'sendCampaign'])
    ->name('constantcontact.send');  
Route::get('/mark-ready/{campaignId}', [ConstantContactController::class, 'markCampaignReady'])->name('constantcontact.ready');    
Route::get('/campaigns/create', [ConstantContactController::class, 'createCampaignForm'])->name('campaigns.create');
Route::post('/campaigns/store', [ConstantContactController::class, 'storeCampaign'])->name('campaigns.store');


use App\Helpers\ConstantContactHelper;

Route::get('/test-cc-token', function() {
    if(ConstantContactHelper::isAccessTokenValid()){
        return "Access Token is VALID ✅";
    }
    return "Access Token is INVALID ❌";
});



Route::get('/', function () {
    return redirect()->route('admin.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Swapin
Route::middleware(['cors'])->group(function () {
Route::post('/admin/vclass/toggle-active/{id}', [VclassController::class, 'toggleActive'])->name('admin.vclass.toggleActive');
Route::get('/duplicate-vclass/{id}', [VclassController::class, 'duplicateVclass'])->name('duplicateVclass');
Route::get('/admin/vclass/makeDel/{id}', [VclassController::class, 'makeDel'])->name('admin.vclass.makeDel');

Route::post('/admin/event/toggle-active/{id}', [EventController::class, 'toggleActive'])->name('admin.event.toggleActive');
Route::post('/admin/lodging/toggle-active/{id}', [LodgingRentalController::class, 'toggleActive'])->name('admin.lodging.toggleActive');
//Route::get('/duplicate-event/{id}', [EventController::class, 'duplicateEvent'])->name('duplicateEvent');
Route::get('/admin/event/makeDel/{id}', [EventController::class, 'makeDel'])->name('admin.event.makeDel');
Route::get('/search', [EcommerceApiController::class, 'searchProducts']);

Route::resource('/admin/customers', CustomerController::class);
	

/* Route::controller(ProductController::class)->group(function(){
    Route::get('/admin/products','index')->name('products.index');
    Route::get('/products/create','create')->name('products.create');
    Route::post('/products','store')->name('products.store');
    Route::get('/products/{product}/edit','edit')->name('products.edit');
    Route::put('/products/{product}','update')->name('products.update');
    Route::delete('admin/products/{product}','destroy')->name('products.destroy');    
}); */
});
/* Route::resource('/admin/categories', CategoryController::class); */
// End Swapin
// Route::resource('/admin/customers', CustomerController::class);

// Route::controller(ProductController::class)->group(function(){
//     Route::get('/admin/products','index')->name('products.index');
//     Route::get('/products/create','create')->name('products.create');
//     Route::post('/products','store')->name('products.store');
//     Route::get('/products/{product}/edit','edit')->name('products.edit');
//     Route::put('/products/{product}','update')->name('products.update');
//     Route::delete('admin/products/{product}','destroy')->name('products.destroy');    
// });

Route::get('reviews', [CustomerController::class, 'reviews'])->defaults('_config', [
    'view' => 'shop::customers.account.reviews.index',
])->name('customer.reviews.index');

Route::delete('reviews/delete/{id}', [ReviewController::class, 'destroy'])->defaults('_config', [
    'redirect' => 'customer.reviews.index',
])->name('customer.review.delete');

Route::delete('reviews/all-delete', [ReviewController::class, 'deleteAll'])->defaults('_config', [
    'redirect' => 'customer.reviews.index',
])->name('customer.review.deleteall');

