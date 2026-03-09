<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController;
// use App\Http\Controllers\Api\QcoController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\EventCategoryController;
// use App\Http\Controllers\Api\QcoCategoryController;
use App\Http\Controllers\Api\NewsCategoryController;
use App\Http\Controllers\Api\VclassController;
use App\Http\Controllers\Api\LodgingRentalController;
use App\Http\Controllers\Api\EquipmentRentalController;
use App\Http\Controllers\Api\EcommerceApiController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\UserMembershipController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\AltContactInfoController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BusinessCategoryController;
use App\Http\Controllers\Api\CemeteryApiController;
use App\Models\User;
use App\Models\UserMembership;
use Illuminate\Support\Facades\Notification;
use App\Notifications\GracePeriodNotification;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\Api\LocateCenterController;
use App\Http\Controllers\Api\ResearchController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Api\LeadershipController;



Route::get('/states', [LocationController::class, 'getStates']);
Route::get('/cities/{state_id}', [LocationController::class,'getCities']);
Route::get('researchs', [ResearchController::class,'apiData']);
Route::post('guest/user/donations', [DonationController::class, 'guestUserDonationStore']);
Route::get('locate-centers', [LocateCenterController::class, 'getApiData']);
Route::get('locate-centers/filter', [LocateCenterController::class, 'filterCenters']);


Route::get('/leaders', [LeadershipController::class, 'index']);


// Route::get('/test-grace-notification', function () {
//     $notifiedUsers = [];

//     User::chunk(100, function ($users) use (&$notifiedUsers) {
//         foreach ($users as $user) {
//             $membership = UserMembership::where('user_id', $user->id)
//                 ->whereNotNull('end_date')
//                 ->orderByDesc('end_date')
//                 ->first();

//             if (!$membership) {
//                 continue;
//             }

//             $endDate = Carbon::parse($membership->end_date);

//             if ($endDate->isPast() && $endDate->greaterThanOrEqualTo(now()->subDays(30))) {
//                 $daysSinceEnd = now()->diffInDays($endDate);
//                 $daysLeft = max(30 - $daysSinceEnd, 0);

//                 if (!empty($user->email)) {
//                     Notification::route('mail', $user->email)
//                         ->notify(new GracePeriodNotification($daysLeft));

//                     Log::info("Notification sent to: {$user->email}, Days left in grace: {$daysLeft}");
//                     $notifiedUsers[] = $user->email;
//                 }
//             }
//         }
//     });

//     return response()->json([
//         'message' => 'Test notification executed.',
//         'notified_users' => $notifiedUsers
//     ]);
// });

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('/order', [OrderController::class, 'orderCreate']);
Route::middleware(['auth:api'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout']);
    Route::post('/profile-update', [LoginController::class, 'profileUpdate']);
    Route::get('/user-profile', [LoginController::class, 'userProfile']);
    Route::get('get-event-app',[EventController::class,'getEventApp']);
    Route::get('/qr-code', [OrderController::class, 'qrCode']);
	Route::post('/order/create', [EcommerceApiController::class, 'createOrder']);

	Route::post('/createaddress', [EcommerceApiController::class, 'createaddress']);       // Create an address
    Route::put('/updateaddress/{id}', [EcommerceApiController::class, 'updateaddress']);   // Update an address
    Route::delete('/deleteaddress/{id}', [EcommerceApiController::class, 'deleteaddress']); // Delete an address
    Route::get('/listalladdress', [EcommerceApiController::class, 'listalladdress']); 

	Route::get('/orders', [EcommerceApiController::class, 'listOrders']); // List all orders
		Route::get('/orders/{id}', [EcommerceApiController::class, 'getOrderDetails']); // Get order details by ID
		Route::post('/ecommerce/transactions', [EcommerceApiController::class, 'storeTransaction']);
		Route::post('/event/orders', [EcommerceApiController::class, 'event_order']);
	    Route::post('/events/{event}/orders/free',           [EcommerceApiController::class,'purchaseFreeEvent']); // free
	    Route::post('/events/{event}/orders',           [EcommerceApiController::class,'reserve']); // pending
		Route::post('/orders/{order}/confirm',          [EcommerceApiController::class,'confirm']); // paid
		Route::post('/orders/{order}/fail',             [EcommerceApiController::class,'fail']);  
     	Route::get('/orders/event/history',             [EcommerceApiController::class,'event_history']);  
	    Route::get('/donaction/payment/history',             [DonationController::class,'donation_history']);  
		Route::post('/donations', [DonationController::class, 'store']);
		Route::post('/paypal/donations/webhook', [DonationController::class, 'handleWebhook']);
	
		//Alt Contect Info
		Route::post('/alt-contact-info', [AltContactInfoController::class, 'storeOrUpdate']);
		//Contect Info
		Route::post('/contact-info', [UserMembershipController::class, 'updateContactInfo']);
		// Sername
		
		Route::post('/surnames', [UserMembershipController::class, 'storeSurnameInfo']);
		Route::put('/surnames/{id}', [UserMembershipController::class, 'updateSurnameInfo']);
		Route::delete('/surnames/{id}', [UserMembershipController::class, 'destroySurnameInfo']);
		//Member Setting
		Route::post('/member-settings-store', [UserMembershipController::class, 'member_settings_store']);
		//Login Name
		Route::post('/login-name-update', [UserMembershipController::class, 'updateLoginName']);
		//Password Update
		Route::post('/login-password-update', [UserMembershipController::class, 'updatePassword']);
		//create member user
		Route::post('/members/create', [UserMembershipController::class, 'registerOtherMember']);
		// Renew Member Ship
		Route::post('/membership/renew', [UserMembershipController::class, 'renew']);


		Route::get('/secondray/membership/user/{id}', [UserMembershipController::class, 'secondrayUser']);

		

});	

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::get('reset-password/{token}', [LoginController::class, 'showResetForm']);
// Route::get('reset-password/{token}', [LoginController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [LoginController::class, 'resetPassword']);
Route::post('/forgot-password', [LoginController::class, 'sendResetLinkEmail']);
Route::post('/login', [LoginController::class, 'login']);
Route::post('/registration', [RegisterController::class, 'register']);


Route::middleware(['cors'])->group(function () {
    Route::get('get-event-category',[EventCategoryController::class,'getEventCategory']);
	Route::get('get-event',[EventController::class,'getEvent']);
	Route::get('/events/upcoming', [EventController::class, 'getEventupcoming']);
	Route::get('get-event-by-category/{slug}',[EventController::class,'getEventByCategory'])->name('event-category');
	Route::get('get-event-details/{id}/{slug}',[EventController::class,'getEventBySlug'])->name('event-details');

	// Route::get('get-qco-category',[qcoCategoryController::class,'getQcoCategory']);
	// Route::get('get-qco',[QcoController::class,'getQco']);
	// Route::get('get-qco-by-category/{slug}',[QcoController::class,'getQcoByCategory'])->name('qco-category');
	// Route::get('get-event-details/{slug}',[QcoController::class,'getQcoBySlug'])->name('qco-details');

	Route::get('get-news-category',[NewsCategoryController::class,'getNewsCategory']);
	Route::get('get-news',[NewsController::class,'getNews']);
	Route::get('get-news-by-category/{slug}',[NewsController::class,'getNewsByCategory'])->name('news-category');
	Route::get('get-news-details/{slug}',[NewsController::class,'getNewsBySlug'])->name('news-details');
	
	Route::get('get-vclasses-category',[VclassController::class,'getVclassCategory']);
	
	Route::get('get-vclasses',[VclassController::class,'getVclass']);
	Route::get('get-vclasses/{slug}',[VclassController::class,'getVclass'])->name('vclass-category');
	Route::get('get-vclasses-by-category/{slug}',[VclassController::class,'getVclassByCategory'])->name('vclass-by-category');
	Route::get('get-vclasses-details/{slug}',[VclassController::class,'getVclassBySlug'])->name('vclass-details');
	
	Route::get('get-banners/{slug}',[VclassController::class,'getBanners'])->name('get-banners');
	
	Route::get('get-lodging-home',[LodgingRentalController::class,'getLodgingHome']);
	Route::get('search-lodging-home',[LodgingRentalController::class,'searchLodgingHome'])->name('search-lodging-home');
	Route::get('search-lodging-destination',[LodgingRentalController::class,'searchLodgingDestination'])->name('search-lodging-destination');
	Route::get('get-lodging-category',[LodgingRentalController::class,'getLodgingCategory']);
	Route::get('get-lodging-aminity',[LodgingRentalController::class,'getLodgingAminity']);
	Route::get('get-lodging',[LodgingRentalController::class,'getLodging']);
	Route::get('get-lodging/{slug}',[LodgingRentalController::class,'getLodging'])->name('lodging-category');
	Route::get('get-lodging-by-category/{slug}',[LodgingRentalController::class,'getLodgingByCategory'])->name('lodging-by-category');
	Route::get('get-lodging-details/{slug}',[LodgingRentalController::class,'getLodgingBySlug'])->name('lodging-details');
	Route::post('calculate-lodging',[LodgingRentalController::class,'calculateLodging']);
	Route::post('create-lodging-booking',[LodgingRentalController::class,'createLodgingBooking']);
	
	
	Route::get('get-equipment-home',[EquipmentRentalController::class,'getEquipmentHome']);
	Route::get('search-equipment',[EquipmentRentalController::class,'searchEquipment'])->name('search-equipment');
	Route::get('get-equipment-category',[EquipmentRentalController::class,'getEquipmentCategory']);
	Route::get('get-equipment',[EquipmentRentalController::class,'getEquipment']);
	Route::get('get-equipment/{slug}',[EquipmentRentalController::class,'getEquipment'])->name('equipment-category');
	Route::get('get-equipment-by-category/{slug}',[EquipmentRentalController::class,'getEquipment'])->name('equipment-by-category');
	Route::get('get-equipment-details/{slug}',[EquipmentRentalController::class,'getEquipmentBySlug'])->name('equipment-details');
	Route::get('check-equipment-availability',[EquipmentRentalController::class,'checkEquipmentAvailibility']);
	Route::post('update-equipment-booking',[EquipmentRentalController::class,'updateEquipmentBooking']);
	Route::post('calculate-equipment',[LodgingRentalController::class,'calculateLodging']);
	Route::post('create-equipment-booking',[LodgingRentalController::class,'createLodgingBooking']);

	Route::get('products', [EcommerceApiController::class, 'getAllProducts']);
	Route::get('products/search', [EcommerceApiController::class, 'searchProduct']);
	Route::get('products/category/{slug}', [EcommerceApiController::class, 'getAllProductsByCategorySlug']);
	Route::get('categories', [EcommerceApiController::class, 'getAllCategories']);
	Route::get('products/{slug}', [EcommerceApiController::class, 'getProductBySlug']);
	Route::post('ratings', [EcommerceApiController::class, 'createNewRating']);
	Route::put('ratings/{id}', [EcommerceApiController::class, 'updateRating']);
	Route::delete('ratings/{id}', [EcommerceApiController::class, 'deleteRating']);
	Route::get('/products/{id}/related', [EcommerceApiController::class, 'getRelatedProducts']);

	Route::post('/cart/add', [EcommerceApiController::class, 'productAddToCart']);
	Route::post('/cart/update-qty', [EcommerceApiController::class, 'updateQty']);
	Route::post('/cart/remove', [EcommerceApiController::class, 'productRemoveFromCart']);
	Route::get('/cart', [EcommerceApiController::class, 'getUserCart']);
	Route::post('/cart/clear', [EcommerceApiController::class, 'clearCart']);
	
	
});

Route::get('get/subscription/plan',[SubscriptionController::class,'getSubscriptionPlan']);
Route::post('/membership/purchase', [UserMembershipController::class, 'storeMembership']);
Route::get('/user-memberships/{id}', [UserMembershipController::class, 'getUserMemberships']);
Route::get('pages',[EventController::class,'getPageBySlug']);
Route::get('homepage',[EventController::class,'getPageHome']);
Route::get('/footer', [FooterController::class, 'getFooter']);
Route::get('/business-categories', [BusinessCategoryController::class, 'getCategoryData']);
Route::get('/businesses', [BusinessController::class, 'getBusinessData']);
Route::post('/contact', [CustomerController::class, 'sendContactMessage']);

Route::get('/search', [EcommerceApiController::class, 'globalSearch']);

Route::get('/counties', [CemeteryApiController::class, 'counties']);
Route::get('/cemeteries', [CemeteryApiController::class, 'index']);
Route::get('/cemeteries/{id}', [CemeteryApiController::class, 'show']);
Route::get('/cemeteries/{id}/people', [CemeteryApiController::class, 'people']);
Route::get('/cemeteries/{cemetery_id}/people/{index}', [CemeteryApiController::class, 'personDetail']);
Route::get('/people/search', [CemeteryApiController::class, 'searchPeopleBySurname']);
Route::get('/cemetert/surname/search', [CemeteryApiController::class, 'searchSurnameByCemetery']);
Route::get('/surname/data', [CemeteryApiController::class, 'surnameData']);
Route::get('/all/customers', [UserMembershipController::class, 'getAllUser'])->name('getAllUser');

Route::get('/sliders', [SliderController::class, 'sliderApi']);

