<?php

use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EventController;
// use App\Http\Controllers\Admin\QcoController; 
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\VclassController;
use App\Http\Controllers\Admin\LodgingRentalController;
use App\Http\Controllers\Admin\EquipmentRentalController;
use App\Http\Controllers\Admin\EventNewController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\HeaderController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\EventCategoryController;
// use App\Http\Controllers\Admin\QcoCategoryController;
use App\Http\Controllers\Admin\NewsCategoryController;
use App\Http\Controllers\Admin\VclassCategoryController;
use App\Http\Controllers\Admin\LodgingRentalCategoryController;
use App\Http\Controllers\Admin\LodgingRentalAminitiesController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\EquipmentRentalCategoryController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\UserMembershipController;
use App\Http\Controllers\Admin\E_BlastController;
use App\Http\Controllers\Admin\Ecommerce\{
    ProductController,
    CategoryController,
    OrderController,
    CustomerController,
    BrandController,
    ReportController
    
};

use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\BusinessCategoryController;
use App\Http\Controllers\ConstantContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserMembership;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\LocateCenterController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\LeadershipController;

/* 
|--------------------------------------------------------------------------
| Admin Routes  Route::get('leadership', [LeadershipController::class, 'index'])->name('leadership');
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group. Now create something great!
|
*/


/**
 * Login
 */



Route::get('admin/campaign/create', [ConstantContactController::class, 'showCampaignForm'])->name('campaign.form');
Route::post('admin/campaign/store', [ConstantContactController::class, 'createCampaign'])->name('campaign.store');
Route::post('admin/campaign/schedule', [ConstantContactController::class, 'scheduleCampaign'])->name('campaign.schedule');

Route::post('admin/contact/add', [ConstantContactController::class, 'addContact'])->name('contact.add');




Route::get('users/export', [UserMembershipController::class, 'exportCSV'])->name('export');
Route::get('mambership/users/export', [UserMembershipController::class, 'exportCSVMambership'])->name('exportCSVMambership');
Route::post('mambership/users/export-selected', [UserMembershipController::class, 'exportCSVMambershipSelected'])->name('exportCSVMambershipSelected');
Route::post('users/export-selected', [UserMembershipController::class, 'exportCSVUsersSelected'])->name('exportCSVUsersSelected');
Route::post('/admin/users/import', [UserMembershipController::class, 'importCsv'])->name('admin.user.import');
Route::post('/admin/users/import/update', [UserMembershipController::class, 'importCsvUpdate'])->name('admin.user.import.update');


Route::get('/admin/user-membership/renew-view/{id}', [UserMembershipController::class, 'renewView'])->name('admin.user-membership.renew-view');


Route::post('/admin/member_user/import', [UserMembershipController::class, 'memberShipDataimportCsv'])->name('admin.memberShipData.import');
Route::get('login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('login', [LoginController::class, 'login'])->name('admin.login.submit');

Route::group(['middleware'=>['auth:admin', 'admin.activity'],'as'=>'admin.'],function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('activity-logs', [ActivityLogController::class, 'index'])
    ->name('activity.logs');

Route::get('activity-logs/{id}', [ActivityLogController::class, 'show'])
    ->name('activity.logs.show');


    Route::post('/membership-user/store', [UserMembershipController::class, 'addMembershipUser'])->name('membership-user.store');
    //User
    // Route::get('users-index',[UserController::class,'index'])->name('users.index');
    // Route::get('users-create',[UserController::class,'create'])->name('users.create');
    // Route::post('users-store',[UserController::class,'store'])->name('users.store');
    // // Route::get('user-show/{id}',[UserController::class,'show'])->name('users.show');
    // Route::get('users-edit/{id}',[UserController::class,'edit'])->name('users.edit');
    // Route::post('users-update',[UserController::class,'update'])->name('users.update');
    // Route::delete('user-delete/{id}',[UserController::class,'destroy'])->name('users.destroy');
    // Route::get('users-status/{id}/{stauts}',[UserController::class,'status'])->name('users.status');
    // Route::post('change-user-password/{id}',[UserController::class,'changePassword'])->name('change.user.password');
    Route::resource('users', UserController::class);
    Route::get('customer', [UserController::class, 'getUser'])->name('customer');
    Route::get('customer/{id}/note', [UserController::class, 'getNote']);
    Route::post('customer/save-note', [UserController::class, 'saveNote']);
    Route::post('/admin/memberships/renew', [UserMembershipController::class, 'adminRenew'])->name('memberships.renew');
    Route::post('customer/update-renewal-date', [UserController::class, 'updateRenewalDate']);
    Route::post('customer/update-deceased', [UserController::class, 'updateDeceased']);
    Route::delete('destroy/member-user/{id}', [UserController::class, 'memberUserDestroy'])->name('memberUserDestroy');
	Route::get('user-membership/view/{id}', [UserMembershipController::class, 'viewUserDetails'])->name('admin.membership.view');
	Route::get('user-membership/edit/{id}', [UserMembershipController::class, 'editUserDetails'])->name('membership.edit');
    Route::post('user-membership/update',[UserMembershipController::class, 'updateUserMembership'])->name('membership.update');
    Route::get('user/payment/history', [UserMembershipController::class, 'getPayment'])->name('getPayment');
    Route::put('user/payment/history/update/', [UserMembershipController::class, 'getPaymentUpdate'])->name('getPayment.update');
    Route::get('user/payment/history/export', [UserMembershipController::class, 'exportPaymentHistory'])
    ->name('exportPaymentHistory');
    
    Route::resource('subscription',SubscriptionController::class);
    Route::get('user-status/{id}/{stauts}',[UserController::class,'status'])->name('users.status');


    //Manage Event

        //Category
        Route::post('validate-event',[EventController::class,'checkProductName'])->name('event.check');
        Route::resource('event-categories',EventCategoryController::class);
	
		// Business Category
		Route::resource('business-categories', App\Http\Controllers\BusinessCategoryController::class);
	
		// Business
		Route::resource('businesses', App\Http\Controllers\BusinessController::class);
        
		Route::get('researchs', [ResearchController::class,'index'])->name('researchs.index');
		Route::get('research/create', [ResearchController::class,'create'])->name('researchs.create');
		Route::post('research/store', [ResearchController::class,'store'])->name('researchs.store');
		Route::get('research/edit/{id}', [ResearchController::class,'edit'])->name('researchs.edit');
		Route::put('research/update/{id}', [ResearchController::class,'update'])->name('researchs.update');
		Route::delete('research/destroy/{id}', [ResearchController::class,'destroy'])->name('researchs.destroy');
	    // County
		Route::resource('county', App\Http\Controllers\CountyController::class);
	
		// cemeteries
		Route::resource('cemeteries', App\Http\Controllers\CemeteryController::class);

        // Route::post('validate-qco',[QcoController::class,'checkProductName'])->name('qco.check');
        // Route::resource('qco-categories',QcoCategoryController::class);

        Route::resource('news-categories',NewsCategoryController::class);

        Route::get('/ajax/users/search', [EventController::class, 'search'])->name('users.search');
        Route::get('/ajax/products', [ProductController::class, 'ajaxProducts'])->name('ajax.products');
        Route::get('/products/{id}/details', [ProductController::class, 'getProductDetails']);
        Route::get('/plan/{id}/details', [UserMembership::class, 'getPlanDetails']);
        //Event
        Route::resource('events',EventController::class);
        Route::get('events/{id}/get/ticket-availability', [EventController::class, 'availabilityTicket'])->name('events.availability');
        Route::post('/admin/events/manual-sale', [EventController::class, 'storeEventTicketSaleFromAdmin'])->name('events.manual_sale');
        Route::post('/prodcu/manual-sale', [OrderController::class, 'storeProductSaleFromAdmin'])->name('product.manual_sale');

        Route::get('events/{id}/duplicate', [EventController::class, 'duplicate'])->name('events.duplicate');
		Route::get('/event/orders/history',[EventController::class,'event_history'])->name('event_history');
		Route::put('/event/orders/history/update',[EventController::class,'event_history_update'])->name('event_history.update');
        Route::get('/event/orders/history/export', [EventController::class, 'exportEventOrdersCSV'])
    ->name('event_orders_export');
        Route::get('events/export/csv', [EventController::class, 'exportCSV'])->name('events.export.csv');
        // Route::resource('qcos',QcoController::class);
        Route::resource('news',NewsController::class);
       // Route::resource('eventnew',EventNewController::class);
	
		 //Classes
        Route::resource('vclasses',VclassController::class);
		Route::resource('vclasses-categories',VclassCategoryController::class);
	
		 //Lodging
        Route::resource('lodging',LodgingRentalController::class);
		Route::resource('lodging-categories',LodgingRentalCategoryController::class);
		Route::resource('amenities',LodgingRentalAminitiesController::class);
		Route::resource('states',StateController::class);
		Route::resource('features',FeatureController::class);
	
		//Equipment
        Route::resource('equipment',EquipmentRentalController::class);
		Route::resource('equipment-categories',EquipmentRentalCategoryController::class);

        //Role
        Route::resource('roles', RoleController::class);
        Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
        Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store');
	

        //Staff
        Route::resource('staff', StaffController::class);
        Route::get('staff-status/{id}/{stauts}',[StaffController::class,'status'])->name('staff.status');
        //Content Management

        //Headers
        Route::resource('headers',HeaderController::class);
        Route::get('header-preview/{id}',[HeaderController::class,'preview'])->name('header.preview');

        //Footer
        Route::resource('footers',FooterController::class);
        Route::resource('sliders',SliderController::class);
        Route::get('footer-preview/{id}',[FooterController::class,'preview'])->name('footer.preview');

        //Navigation
        Route::resource('navigations',NavigationController::class);
        //Route::get('footer-preview/{id}',[FooterController::class,'preview'])->name('footer.preview');

         //Pages

         Route::view('page-1','admin.content_management.page.page_one')->name('page.one');
         Route::view('page-2','admin.content_management.page.page_two')->name('page.two');
         Route::view('page-3','admin.content_management.page.page_three')->name('page.three');
         Route::view('page-4','admin.content_management.page.page_four')->name('page.four');
         Route::view('page-5','admin.content_management.page.page_five')->name('page.five');
         Route::view('page-6','admin.content_management.page.page_six')->name('page.six');	
         Route::view('setting','admin.content_management.page.setting')->name('page.setting');
         Route::view('cmscontent','admin.content_management.page.cms_content')->name('page.content');
         Route::view('cmsimage','admin.content_management.page.cms_image')->name('page.image');
         // Route::view('cmsimageUpload','admin.content_management.page.cms_imageupload')->name('page.imageupload');


          //Pages
        Route::resource('pages',PageController::class);
        Route::post('upload.php', [UploadController::class, 'uplodd'])->name('upload');
        Route::post('save.php/{id?}', [UploadController::class, 'savee'])->name('save');

        Route::get('pages-edit/{id}',[PageController::class,'edit'])->name('page.edit');
        Route::get('pagerender/{id}', [PageController::class, 'pageBuild'])->name('pages.page-build');
        Route::get('pagebuilder',[PageController::class, 'pageBuilder'])->name('pages.pagebuilder');
        Route::post('pagebuilder',[PageController::class, 'pageBuilderSubmit'])->name('pages.pagebuilder.submit');
        Route::get('page-status/{id}/{stauts}',[PageController::class,'status'])->name('page.status');
        Route::get('page-home/{id}/{stauts}',[PageController::class,'statusHome'])->name('pages.status.home');
        Route::post('page-duplicate',[PageController::class, 'pageDuplicate'])->name('pages.page.duplicate');

        Route::post('logout/', [LoginController::class, 'logout'])->name('logout');

         // Products
        Route::resource('products', ProductController::class); // Using resource for standard REST routes
        Route::get('/export/products/', [ProductController::class, 'export'])->name('products.export');
        // Categories
        Route::resource('categories', CategoryController::class); // Using resource for standard REST routes

        // Brands
        Route::resource('brands', BrandController::class); // Using resource for standard REST routes

        // Orders
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::get('user/orders/payment/history', [OrderController::class, 'getOrderPayment'])->name('getOrderPayment');
        Route::put('user/orders/payment/history/update', [OrderController::class, 'getOrderPaymentUpdate'])->name('getOrderPaymentUpdate');
        Route::get('user/orders/payment/history/export', [OrderController::class, 'exportOrderPayments'])
    ->name('exportOrdersPaymentHistory');
        Route::get('normal/users', [UserMembershipController::class, 'getNormalUsers'])->name('getNormalUsers');
		Route::get('normal/users/view/{id}', [UserMembershipController::class, 'showUserDetails'])->name('normal.users.view');
		Route::delete('normal/users/delete/{id}', [UserMembershipController::class, 'userDelete'])->name('normal.users.delete');
	
		Route::get('normal/users/{id}/edit', [UserController::class, 'usersEdit'])->name('admin.users.edit');
		Route::post('normal/users/{id}/update/', [UserController::class, 'usersUpdate'])->name('admin.users.update');
		Route::post('normal/users/{id}/update/password', [UserController::class, 'updatePassword'])->name('admin.users.update.password');
		
        // Reports
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
	
	    // Donation Data
        Route::get('donation', [DonationController::class, 'index'])->name('donation.index');
        Route::get('leadership', [LeadershipController::class, 'index'])->name('leadership');
        
        Route::post('leadership/store', [LeadershipController::class, 'store'])->name('leadership.store');
        Route::get('leadership/{id}/edit', [LeadershipController::class, 'edit'])->name('leadership.edit');
        Route::post('leadership/{id}/update', [LeadershipController::class, 'update'])->name('leadership.update');
        Route::delete('leadership/{id}', [LeadershipController::class, 'destroy'])->name('leadership.destroy');
        Route::post('leader/status-update', [LeadershipController::class, 'updateStatus'])
    ->name('leader.status.update');
        Route::post('donation/store', [DonationController::class, 'storeFromAdmin'])->name('donations.store');

        Route::get('locate/center', [LocateCenterController::class, 'index'])->name('locate.center');
        Route::post('locate/center/store', [LocateCenterController::class, 'store'])->name('locate.center.store');
        Route::get('locate/center/{id}/edit', [LocateCenterController::class, 'edit'])->name('locate.center.edit');
        Route::post('locate/center/update', [LocateCenterController::class, 'update'])->name('locate.center.update');
        Route::post('locate/center/update/status', [LocateCenterController::class, 'updateStatus'])->name('locate.center.update.status');
        Route::delete('locate-center/{id}', [LocateCenterController::class, 'destroy'])->name('locate.center.destroy');

        Route::prefix('facility')->group(function () {
        Route::get('/', [FacilityController::class, 'index'])->name('facility.index');
        Route::post('/store', [FacilityController::class, 'store'])->name('facility.store');
        Route::get('/edit/{id}', [FacilityController::class, 'edit'])->name('facility.edit');
        Route::post('/update/{id}', [FacilityController::class, 'update'])->name('facility.update');
        Route::delete('/delete/{id}', [FacilityController::class, 'destroy'])->name('facility.delete');

    });
        

        Route::get('/users/{id}/details', [DonationController::class, 'getUserDetails'])->name('users.details');
        Route::put('donation/payment/history/update/', [DonationController::class, 'donationUpdate'])->name('donation.update');
        Route::post('/donation/update-amount/{id}', [DonationController::class, 'updateAmount'])->name('donation.updateAmount');
        Route::get('/donations/export', [DonationController::class, 'export'])->name('donations.export');
        Route::post('/donations/import', [DonationController::class, 'import'])->name('donations.import');

        // E-Blast
        Route::get('e-blast', [E_BlastController::class, 'index'])->name('e_blast.index');
        Route::post('/e-blast/send', [E_BlastController::class, 'send'])->name('e_blast.send');

        Route::post('/add-contact', [E_BlastController::class, 'addContact']);
        Route::post('/send-blast', [E_BlastController::class, 'sendBlast']);
        // Fetch Constant Contact templates
        Route::get('/admin/e-blast/templates', [ConstantContactController::class, 'fetchTemplates'])->name('e_blast.templates');

        // Add or update a contact
        Route::post('/admin/e-blast/contact/add', [ConstantContactController::class, 'addContact'])->name('contact.add');

        // Create and send a campaign
        Route::post('/admin/e-blast/campaign/create', [ConstantContactController::class, 'createCampaign'])->name('campaign.create');

        // Optional: schedule campaign
        Route::post('/admin/e-blast/campaign/schedule', [ConstantContactController::class, 'scheduleCampaign'])->name('campaign.schedule');

});

// Added facades route by swapin
use Illuminate\Support\Facades\Route;
// End edit by swapin