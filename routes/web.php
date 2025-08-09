<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AdminController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LoginWidthGoogleController;

//_________Backend Controller________//

use App\Http\Controllers\ReviewReplyController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\ChildCategoryController;
use App\Http\Controllers\Backend\ManagerController;
use App\Http\Controllers\Backend\SuperAdminController;


// use App\Http\Controllers\SslCommerzPaymentController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//________Supper Admin Group Route Start_________//
Route::middleware(['auth', 'role:supper_admin'])->group(function () {
    Route::get('/supper-admin/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard.supperadmin');
    Route::get('/supper/admin/profile/', [SuperAdminController::class, 'SupperAdminProfile'])->name('supper.admin.profile');
    Route::post('/supper/admin/profile/update/{id}',[SuperAdminController::class, 'SupperAdminProfileUpdate'])->name('supperadmin.profile.update');
    Route::post('/supper/admin/password/update',[SuperAdminController::class, 'SupperAdminPasswordUpdate'])->name('supperadmin.password.update');


    //________Product Order List Route_________//

    Route::get('/pending/orders/list', [CheckoutController::class, 'ProductOrderList'])->name('pending_orders.list');
    Route::post('/product/orders/approve/{id}', [CheckoutController::class, 'ProductOrderApprove'])->name('product_orders.approve');
    Route::get('/product/orders/list', [CheckoutController::class, 'ProductApprovedOrderList'])->name('approved_orders.list');
    Route::get('/cancel/orders/list', [CheckoutController::class, 'ProductCancelOrderList'])->name('cancel_orders.list');



    //________Customer Order List Route_________//

    Route::get('/approve/orders/list', [CheckoutController::class, 'ApproveOrderList'])->name('approve_orders.list');
    Route::get('/customer/orders/list', [CheckoutController::class, 'CustomerOrderList'])->name('customer_orders.list');
    Route::post('/cart/order/update', [CheckoutController::class, 'CartOrderUpdate'])->name('cart_orders_update');
    Route::post('/approve/customer/orders/{id}', [CheckoutController::class, 'ApproveCustomerOrderList'])->name('approve_customer_orders');
    Route::get('/cancel/customer/orders/list', [CheckoutController::class, 'CancelCustomerOrderList'])->name('cancel_customer_orders_list');
    Route::post('/cancel/customer/orders/{id}', [CheckoutController::class, 'CancelCustomerOrderListUpdate'])->name('cancel_customer_orders');



});

Route::get('/supper/admin/login', [SuperAdminController::class, 'SupperAdminLogin'])->name('supperadmin.login');
Route::post('/supper/admin/login', [SuperAdminController::class, 'Login'])->name('supperadmin.login.submit');

//________Supper Admin Group Route end_________//


//________Review Replay Route_________//

Route::post('/review/replay/store', [ReviewReplyController::class, 'store'])->name('review.replay.store');



//________Admin Group Route Start_________//

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])->name('dashboard.admin');
    Route::get('/admin/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('/admin/profile/update/{id}',[AdminController::class, 'AdminProfileUpdate'])->name('adminprofile.update');
    Route::post('/admin/password/update',[AdminController::class, 'AdminPasswordUpdate'])->name('admin.password.update');
});


//________Admin Group Route end_________//

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard.manager');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'User'])->name('dashboard.user');
    Route::get('/user/info', [UserController::class, 'UserInfo'])->name('user.info');
    Route::post('/user/profile/update/{id}', [UserController::class, 'UserProfileUpdate'])->name('user.profile.update');
    Route::get('/user/profile/', [UserController::class, 'UserProfile'])->name('user.profile');
    Route::get('/user/password/change', [UserController::class, 'UserPasswordChange'])->name('user.password.change');
    Route::post('/user/password/update', [UserController::class, 'UserPasswordUpdate'])->name('user.password.update');


    //________User Review Route_________//

    Route::post('/review/store', [ReviewController::class, 'ReviewStore'])->name('review.store');
    Route::get('/review/inxex', [ReviewController::class, 'index'])->name('review.inxex');


});



//___________Login Width Google Route____________//

Route::get('/login/google', [LoginWidthGoogleController::class, 'redirectToGoogle'])->name('login.google');
Route::get('auth/google/callback', [LoginWidthGoogleController::class, 'handleGoogleCallback']);



Route::get('/admin', [App\Http\Controllers\AdminController::class, 'admin'])->name('admin');

Route::get('/', [WebsiteController::class, 'website']);
Route::get('/singleproduct/{id}', [WebsiteController::class, 'singleproduct'])->name('singleproduct');
Route::get('/singleblogpost/{blog_id}', [WebsiteController::class, 'singleBlogpost'])->name('singleblogpost');
Route::get('add-to-cart/{id}', [CheckoutController::class, 'addToCart'])->name('add.to.cart');
Route::get('shopping.cart', [CheckoutController::class, 'ShoppingCart'])->name('shopping_cart');
Route::get('checkoutform', [CheckoutController::class, 'CheckoutForm'])->name('checkoutform');
Route::get('customerproductcart', [CheckoutController::class, 'CustomerProductCart'])->name('customerproductcart');
Route::post('productorder', [CheckoutController::class, 'ProductOrder'])->name('productorder');
Route::get('customerorderinvoice', [CheckoutController::class, 'CustomerOrderInvoice'])->name('customerorderinvoice');

Route::get('/posts/{id}', [WebsiteController::class, 'postViewCount'])->name('posts_view_count');

// Cart Update Query
Route::post('/cart/update-quantity', [CheckoutController::class, 'updateQuantity'])->name('cart.update.quantity');

// Cart Item Convert to PDF
Route::get('/invoice/download', [CheckoutController::class, 'PdfDownload'])->name('invoice.download');
// Route::get('/invoice/download', [CheckoutController::class, 'PdfDownload'])->name('invoice.download');




//________Blog Post________//

// Route::get('/', [WebsiteController::class, 'blogPost']);


//__________Product Route Start_________//

Route::resource('product', ProductController::class);
Route::get('/get-subcategories/{category_id}', [ProductController::class, 'getSubcategories']);
Route::get('/get-childcategories/{subcategory_id}', [ProductController::class, 'getChildcategories']);



//__________Category Route Start_________//

Route::resource('category', CategoryController::class);

//__________SubCategory Route Start_________//
Route::resource('subcategory', SubCategoryController::class);
Route::post('/subcategory/checkName', [SubCategoryController::class, 'checkName'])
                                                        ->name('subcategory.checkName');
Route::delete('/subcategories/{id}', [SubcategoryController::class, 'destroy'])->name('subcategories.destroy');


//__________Child Category Route Start_________//

Route::resource('childcategories', ChildCategoryController::class);

Route::get('/childcategories', [ChildCategoryController::class, 'index'])->name('childcategories.index');
// Route::post('/childcategories/store', [ChildCategoryController::class, 'store'])->name('childcategories.store');
// Route::post('/childcategories/store', [ChildCategoryController::class, 'store'])->name('childcategories.store');


//_________Brand Route Start_________//

Route::resource('brand', BrandController::class);
Route::post('/checkName', [BrandController::class, 'checkName'])->name('brand.checkName');


//_________Post Route Start_________//

Route::resource('post', PostController::class);
Route::resource('tags', TagController::class);




Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



//___________ Language Route Start___________//

Route::get('lang/home', [LanguageController::class, 'index']);
Route::get('lang/change', [LanguageController::class, 'ChangeLanguage'])->name('changelang');






Route::post('/success', [CheckoutController::class, 'success'])->name('ssl.success');
Route::post('/ssl-fail', [CheckoutController::class, 'fail'])->name('ssl.fail');
Route::post('/ssl-cancel', [CheckoutController::class, 'cancel'])->name('ssl.cancel');
