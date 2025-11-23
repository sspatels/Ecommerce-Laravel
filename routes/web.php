<?php

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\HomeController;
use App\Http\Controllers\admin\BrandsController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\TempImageController;
use App\Http\Controllers\admin\AdminLoginController;
use App\Http\Controllers\admin\DiscountCodeController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\pageController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\ProductImageController;
use App\Http\Controllers\admin\ProductSubCategoryController;
use App\Http\Controllers\admin\SettingController;
use App\Http\Controllers\admin\ShippingController;
use App\Http\Controllers\admin\SubCategoryController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Auth;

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

//   Route::get('/test', function() {
//     orderEmail(13);
//   });

  // home page 
  Route::get('/', [FrontController::class, 'index'])->name('front.home');
  // shop page    
  Route::get('/shop/{categorySlug?}/{subCategorySlug?}', [ShopController::class, 'index'])->name('front.shop');
  // product page   
  Route::get('/product/{slug}', [ShopController::class, 'product'])->name('front.product');
  // cart page
  Route::get('/cart', [CartController::class, 'cart'])->name('front.cart');
  Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('front.addToCart');
  Route::post('/update-cart', [CartController::class, 'updateCart'])->name('front.updateCart');
  Route::post('/delete-item', [CartController::class, 'deleteItem'])->name('front.deleteItem.cart');
  Route::get('/checkout', [CartController::class, 'checkout'])->name('front.checkout');
  Route::post('/process-checkout', [CartController::class, 'processCheckout'])->name('front.processCheckout');
  Route::get('/thanks/{orderId}', [CartController::class, 'thankyou'])->name('front.thankyou');
  Route::post('/get-order-summary', [CartController::class,'getOrderSummary'])->name('front.getOrderSummary');
  Route::post('/apply-discount', [CartController::class, 'applyDiscount'])->name('front.applyDiscount');
  Route::post('/remove-discount', [CartController::class, 'removeCoupon'])->name('front.removeCoupon');


  // add to wishlist   
  Route::post('/add-to-wishlist', [FrontController::class, 'addToWishList'])->name('front.addToWishList');

  // Pages
  Route::get('/page/{slug}', [FrontController::class, 'page'])->name('front.page');
  Route::post('/send-contact-email', [FrontController::class, 'sendContactEmail'])->name('front.sendContactEmail');

  //  Forgot Password   
  Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('front.forgotPassword');
  Route::post('/process-forgot-password', [AuthController::class, 'processForgotPassword'])->name('front.processForgotPassword');
  Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])->name('front.resetPassword');
  Route::post('/process-reset-password', [AuthController::class, 'processResetPassword'])->name('front.processResetPassword');

  // Rating 
  Route::post('/save-rating/{product}',[ShopController::class,'saveRating'])->name('front.saveRating');

  


Route::group(['prefix' => 'account'], function() {
    Route::group(['middleware' => 'guest'], function() {

        Route::get('/register', [AuthController::class, 'register'])->name('account.register');
        Route::post('/process-register',[AuthController::class, 'processRegister'])->name('account.processRegister');
        Route::get('/login', [AuthController::class, 'login'])->name('account.login');
        Route::post('/login', [AuthController::class, 'authenticate'])->name('account.authenticate');
       
    });

    Route::group(['middleware' => 'auth'], function() {
        Route::get('/profile', [AuthController::class, 'profile'])->name('account.profile');
        Route::post('/update-profile', [AuthController::class, 'updateProfile'])->name('account.updateProfile');
        Route::post('/update-address', [AuthController::class, 'updateAddress'])->name('account.updateAddress');
        Route::get('/my-orders', [AuthController::class, 'orders'])->name('account.orders');
        Route::get('/my-wishlist', [AuthController::class, 'wishlist'])->name('account.wishlist');
        Route::post('/remove-product-from-wishlist', [AuthController::class, 'removeProductFromWishList'])->name('account.removeProductFromWishList');
        Route::get('/order-details/{OrderId}', [AuthController::class, 'orderDetail'])->name('account.orderDetail');
        Route::get('/logout', [AuthController::class, 'logout'])->name('account.logout');
        Route::get('/show-changepassword', [AuthController::class, 'showChangePassword'])->name('account.showChangePassword');
        Route::post('/change-password', [AuthController::class, 'changePassword'])->name('account.changePassword');
    });

});


Route::group(['prefix' => 'admin'], function () {

    Route::group(['middleware' => 'admin.guest'], function (){

        Route::get('/login', [AdminLoginController::class, 'index'])->name('admin.login');
        Route::post('/authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');

    });

    Route::group(['middleware' => 'admin.auth'], function (){
     
        Route::get('/dashboard', [HomeController::class, 'index'])->name('admin.dashboard');
        Route::get('/logout', [HomeController::class, 'logout'])->name('admin.logout');

        // category Routes
        
        Route::get('/categories/category', [CategoryController::class, 'index'])->name('categories.category');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
        Route::post('/upload-temp-image', [TempImageController::class, 'create'])->name('temp-images.create');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.delete');

        // sub-category Routes

        Route::get('/subcategories/category', [SubCategoryController::class, 'index'])->name('subcategories.category');
        Route::get('/subcategories/create', [SubCategoryController::class, 'create'])->name('subcategories.create');
        Route::post('/subcategories/store', [SubCategoryController::class, 'store'])->name('subcategories.store');
        Route::get('/subcategories/{subcategory}/edit', [SubCategoryController::class, 'edit'])->name('subcategories.edit');
        Route::put('/subcategories/{subcategory}', [SubCategoryController::class, 'update'])->name('subcategories.update');
        Route::delete('/subcategories/{subcategory}', [SubCategoryController::class, 'destroy'])->name('subcategories.delete');

        // brands 

        Route::get('/brand/brands', [BrandsController::class, 'index'])->name('brand.brands');
        Route::get('/brand/create', [BrandsController::class, 'create'])->name('brand.create');
        Route::post('/brand/store', [BrandsController::class, 'store'])->name('brand.store');
        Route::get('/brand/{brand}/edit', [BrandsController::class, 'edit'])->name('brand.edit');
        Route::put('/brand/{brand}', [BrandsController::class, 'update'])->name('brand.update');
        Route::delete('/brand/{brand}', [BrandsController::class, 'destroy'])->name('brand.delete');

        // products

        Route::get('/product/products', [ProductController::class, 'index'])->name('product.products');
        Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
        Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
        Route::put('/product/{product}', [ProductController::class, 'update'])->name('product.update');
        Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('product.delete');
        Route::get('/get-products', [ProductController::class, 'getProducts'])->name('product.get-products');
        Route::get('/ratings', [ProductController::class, 'productRatings'])->name('product.productRatings');
        Route::post('/ratings', [ProductController::class, 'changeRatingStatus'])->name('product.changeRatingStatus');

        Route::post('/product-image/update', [ProductImageController::class, 'update'])->name('product.image.update');
        Route::post('/product-image', [ProductImageController::class, 'destroy'])->name('product.image.delete');

        Route::post('/product/subcategories', [ProductSubCategoryController::class, 'index'])->name('product-subcategories');

        // shipping Routes

        Route::get('/shipping/create', [ShippingController::class, 'create'])->name('shipping.create');
        Route::post('/shipping/store', [ShippingController::class, 'store'])->name('shipping.store');
        Route::get('/shipping/{shipping}/edit', [ShippingController::class, 'edit'])->name('shipping.edit');
        Route::post('/shipping/{shipping}', [ShippingController::class, 'update'])->name('shipping.update');
        Route::delete('/shipping/{shipping}', [ShippingController::class, 'destroy'])->name('shipping.delete');

        // Coupon Routes

        Route::get('/coupon/coupons', [DiscountCodeController::class, 'index'])->name('coupon.index');
        Route::get('/coupon/create', [DiscountCodeController::class, 'create'])->name('coupon.create');
        Route::post('/coupon/store', [DiscountCodeController::class, 'store'])->name('coupon.store');
        Route::get('/coupon/{coupon}/edit', [DiscountCodeController::class, 'edit'])->name('coupon.edit');
        Route::post('/coupon/{coupon}', [DiscountCodeController::class, 'update'])->name('coupon.update');
        Route::delete('/coupon/{coupon}', [DiscountCodeController::class, 'destroy'])->name('coupon.delete');

        // Order Routes

        Route::get('/orders', [OrderController::class, 'index'])->name('order.index');
        Route::get('/orders/{id}', [OrderController::class, 'detail'])->name('order.detail');
        Route::post('/order/change-status/{id}', [OrderController::class, 'changeOrderStatus'])->name('order.changeOrderStatus');
        Route::post('/order/send-email/{id}', [OrderController::class, 'sendInvoiceEmail'])->name('order.sendInvoiceEmail');

        // User Routes

        Route::get('/users', [UserController::class, 'index'])->name('user.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
        Route::post('/users/store', [UserController::class, 'store'])->name('user.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::post('/users/{user}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('user.delete');

        // Page Routes

        Route::get('/pages',[pageController::class, 'index'])->name('page.index');
        Route::get('/pages/create',[pageController::class, 'create'])->name('page.create');
        Route::post('/pages/store',[pageController::class, 'store'])->name('page.store');
        Route::get('/pages/{pages}/edit',[pageController::class, 'edit'])->name('page.edit');
        Route::post('/pages/{pages}',[pageController::class, 'update'])->name('page.update');
        Route::delete('/pages/{pages}',[pageController::class, 'destroy'])->name('page.delete');

        // Setting Routes

        Route::get('/showChange-password',[SettingController::class,'showChangePasswordForm'])->name('admin.showChangePasswordForm');
        Route::post('/change-password',[SettingController::class,'changePassword'])->name('admin.changePassword');





        Route::get('/getSlug', function(Request $request){
            $slug='';
           if(!empty($request->title)){
              $slug = str::slug($request->title);
           }

           return response()->json([
            'status' => true,
            'slug' => $slug
           ]);
        })->name('getSlug');
    });


});
