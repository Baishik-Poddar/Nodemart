<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Crudc;
use App\Http\Controllers\Myauth;
use App\Http\Controllers\StaffForgotPasswordController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RoleAuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StaffPasswordResetRequestController;
use App\Http\Controllers\Admin\VendorApprovalController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Vendor\DashboardController as VendorDashboardController;
use App\Http\Controllers\Vendor\ProductController as VendorProductController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;

// Storefront (public)
Route::get('/', [StorefrontController::class, 'index'])->name('store.home');
Route::get('/search', [StorefrontController::class, 'search'])->name('store.search');
Route::get('/products/{product}', [StorefrontController::class, 'product'])->name('store.product');
Route::get('/become-a-seller', [StorefrontController::class, 'showBecomeSeller'])->name('store.vendor.apply');
Route::post('/become-a-seller', [StorefrontController::class, 'submitSellerApplication'])->name('store.vendor.apply.submit');

// Wishlist — accessible to guests (session) and auth users (DB)
Route::get('/wishlist', [WishlistController::class, 'index'])->name('store.wishlist');
Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])->name('store.wishlist.toggle');
Route::delete('/wishlist/{product}', [WishlistController::class, 'remove'])->name('store.wishlist.remove');

// Customer registration & login
Route::middleware('guest')->group(function () 
{
    Route::get('/reg', [Myauth::class, 'reg']);
    Route::post('/regins', [Myauth::class, 'regins'])->name('signup');
    Route::get('/login', [Myauth::class, 'login'])->name('mylogin');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});
Route::post('/login_check', [Myauth::class, 'login_check'])->name('login_check');
Route::get('/logout', [Myauth::class, 'logout'])->name('customer.logout');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CheckoutController::class, 'cart'])->name('store.cart');
    Route::post('/cart/add/{product}', [CheckoutController::class, 'addToCart'])->name('store.cart.add');
    Route::patch('/cart/{cart}', [CheckoutController::class, 'updateCart'])->name('store.cart.update');
    Route::delete('/cart/{cart}', [CheckoutController::class, 'removeFromCart'])->name('store.cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('store.checkout');
    Route::post('/add_address', [CheckoutController::class, 'addAddress'])->name('store.add_address');
    Route::get('/prepayment', [CheckoutController::class, 'prepayment'])->name('store.prepayment');
    Route::post('/payment', [CheckoutController::class, 'createPaymentOrder'])->name('store.payment.create');
    Route::post('/payment/verify', [CheckoutController::class, 'verifyPayment'])->name('store.payment.verify');

    Route::get('/orders', [CheckoutController::class, 'orders'])->name('store.orders');
    Route::get('/orders/{order}', [CheckoutController::class, 'orderDetails'])->name('store.orders.show');
    Route::post('/orders/{order}/retry-payment', [CheckoutController::class, 'retryPayment'])->name('store.orders.retry');
});

Route::post('/payment/webhook', [CheckoutController::class, 'paymentWebhook'])->name('store.payment.webhook');

// Role-specific staff login
Route::get('/admin/login', [RoleAuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [RoleAuthController::class, 'loginAdmin'])->name('admin.login.post');
Route::get('/subadmin/login', [RoleAuthController::class, 'showSubadminLogin'])->name('subadmin.login');
Route::post('/subadmin/login', [RoleAuthController::class, 'loginSubadmin'])->name('subadmin.login.post');
Route::get('/vendor/login', [RoleAuthController::class, 'showVendorLogin'])->name('vendor.login');
Route::post('/vendor/login', [RoleAuthController::class, 'loginVendor'])->name('vendor.login.post');

Route::get('/subadmin/forgot-password', [StaffForgotPasswordController::class, 'showSubadmin'])->name('subadmin.forgot_password');
Route::post('/subadmin/forgot-password', [StaffForgotPasswordController::class, 'submitSubadmin'])->name('subadmin.forgot_password.submit');
Route::get('/vendor/forgot-password', [StaffForgotPasswordController::class, 'showVendor'])->name('vendor.forgot_password');
Route::post('/vendor/forgot-password', [StaffForgotPasswordController::class, 'submitVendor'])->name('vendor.forgot_password.submit');

Route::pattern('subadminId', '[0-9]+');
Route::pattern('product', '[0-9]+');
Route::pattern('vendorId', '[0-9]+');

// Admin area
Route::prefix('admin')->group(function ()
{
    Route::group( ['middleware'=>['admin']], function()
    {
        // Authentication to use dashboard 
        Route::resource('/dashboard', AdminController::class)->only(['index']);
        Route::redirect('/subadmin/dashboard', '/subadmin/dashboard')->name('admin.subadmin.dashboard');
        // Specialized admin website homepage 
        Route::get('/home', [Crudc::class, 'display_home'])->name('display_home');
        // Admin Handling Categories
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::get('/add-cat', [CategoryController::class, 'create'])->middleware('admin.permission:categories,edit')->name('addcat');
        Route::get('/list-cat', [CategoryController::class, 'index'])->middleware('admin.permission:categories,view')->name('list-cat');
        Route::post('/inscat', [CategoryController::class, 'store'])->middleware('admin.permission:categories,edit')->name('insertcat');
        Route::post('/category/toggle-status', [CategoryController::class, 'toggleStatus'])->middleware('admin.permission:categories,edit')->name('category.toggle.status');
        Route::delete('/category/{id}/image', [CategoryController::class, 'deleteImage'])->name('category.delete.image');
        Route::delete('/category/{id}/reference-doc', [CategoryController::class, 'deleteReferenceDocument'])->name('category.delete.reference_doc');
        Route::get('/delcat/{did}', [CategoryController::class, 'destroy'])->middleware('admin.permission:categories,full')->name('delcat');
        Route::get('/editcat/{eid}', [CategoryController::class, 'edit'])->middleware('admin.permission:categories,edit')->name('editcat');
        Route::post('/updcat', [CategoryController::class, 'update'])->middleware('admin.permission:categories,edit')->name('updcat');
        // Admin handling Products
        Route::resource('products', ProductController::class);
        Route::post('products/{product}/approve', [ProductController::class, 'approve'])->name('admin.products.approve');
        Route::post('products/{product}/reject', [ProductController::class, 'reject'])->name('admin.products.reject');
        Route::post('products/{product}/toggle-approval', [ProductController::class, 'toggleApproval'])->name('admin.products.toggle_approval');

        // Admin handling Brands
        Route::resource('brands', BrandController::class);
        Route::get('/add-brand', [BrandController::class, 'create'])->name('addbrand');
        Route::get('/list-brands', [BrandController::class, 'index'])->name('list-brands');

        // Admin handling Banners
        Route::resource('banners', BannerController::class);
        Route::get('/add-banner', [BannerController::class, 'create'])->name('addbanner');
        Route::get('/list-banners', [BannerController::class, 'index'])->name('list-banners');

        // Admin handling CMS Pages
        Route::resource('cms-pages', CmsPageController::class);
        Route::get('/add-cms-page', [CmsPageController::class, 'create'])->name('add-cms-page');
        Route::get('/list-cms-pages', [CmsPageController::class, 'index'])->name('list-cms-pages');

        // Admin handling Coupons
        Route::resource('coupons', CouponController::class);
        Route::get('/add-coupon', [CouponController::class, 'create'])->name('add-coupon');
        Route::get('/list-coupons', [CouponController::class, 'index'])->name('list-coupons');

        // Vendor approvals
        Route::get('vendors', [VendorApprovalController::class, 'index'])->middleware(['vendor.access'])->name('admin.vendors.index');
        Route::get('vendors/create', [VendorApprovalController::class, 'create'])->middleware(['vendor.access'])->name('admin.vendors.create');
        Route::post('vendors', [VendorApprovalController::class, 'store'])->middleware(['vendor.access'])->name('admin.vendors.store');
        Route::post('vendors/{vendorId}/approve', [VendorApprovalController::class, 'approve'])->middleware(['vendor.access'])->name('admin.vendors.approve');
        Route::post('vendors/{vendorId}/suspend', [VendorApprovalController::class, 'suspend'])->middleware(['vendor.access'])->name('admin.vendors.suspend');
        Route::post('vendors/{vendorId}/toggle-status', [VendorApprovalController::class, 'toggleStatus'])->middleware(['vendor.access'])->name('admin.vendors.toggle_status');
        Route::post('vendor-applications/{applicationId}/status', [VendorApprovalController::class, 'updateApplicationStatus'])->middleware('admin.permission:vendors,full')->name('admin.vendor_applications.status');

        // Orders (order items)
        Route::get('orders', [OrderController::class, 'index'])->middleware('admin.permission:orders,view')->name('admin.orders.index');
        Route::post('orders/items/{itemId}/status', [OrderController::class, 'updateStatus'])->middleware('admin.permission:orders,edit')->name('admin.orders.items.status');
        // Verifying & Updating Password
        // Display Update form 
        Route::get('/updatepassword', [AdminController::class, 'edit'])->name('admin.updatepassword');
        // Verify password in form display
        Route::post('/verify-password', [AdminController::class, 'verifyPassword'])->name('admin.verify.password');
        // Submit update form
        Route::post('/updatepassword', [AdminController::class, 'updatePassword'])->name('admin.updatepassword.request');
        // Display Update admin details
        Route::get('/updatedetails',[AdminController::class, 'editDetails'])->name('admin.updatedetails');
        // Post Route for Update admin details
        Route::post('/updatedetails',[AdminController::class, 'saveupdateDetails'])->name('admin.updatedetails.request');
        // Delete Profile picture in admin details
        Route::post('/delete-profile-image',[AdminController::class,'deleteProfileImage']);
        // Sub-Admins
        Route::get('subadmins', [AdminController::class, 'subadmins'])->middleware('superadmin');
        // update subadmin status via a post route
        Route::post('update-subadmin-status', [AdminController::class, 'updateSubadminStatus'])->middleware('superadmin');
        // Edit Subadmin form
        Route::get('add-edit-subadmin/{id?}', [AdminController::class, 'addEditSubadmin'])->middleware('superadmin');
        //Post edit update subadmin form data
        Route::post('add-edit-subadmin/request', [AdminController::class, 'addEditSubadminRequest'])->middleware('superadmin');
        // Delete Subadmin
        Route::get('delete-subadmin/{id}', [AdminController::class, 'deleteSubadmin'])->middleware('superadmin');
        //Update roles of subadmins
        // Form display for Updating roles of subadmins
        Route::get('/update-role/{id}', [AdminController::class, 'updateRole'])->middleware('superadmin');
        // Get route for Updating roles of subadmins
        Route::post('/update-role/request', [AdminController::class, 'updateRoleRequest'])->middleware('superadmin');
        Route::post('staff-password-reset-requests/{staffPasswordResetRequest}/complete', [StaffPasswordResetRequestController::class, 'complete'])->name('admin.staff_password_reset_requests.complete');
        Route::post('staff-password-reset-requests/{staffPasswordResetRequest}/dismiss', [StaffPasswordResetRequestController::class, 'dismiss'])->name('admin.staff_password_reset_requests.dismiss');

        //Log out
        Route::get('logout', [AdminController::class, 'destroy'])->name('admin.logout');
    });
});

// Subadmin dashboard and module routes
Route::middleware(['admin', 'subadmin.identity:subadminId'])->prefix('subadmins/{subadminId}')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index'])->middleware('admin.permission:categories,view')->name('subadmins.categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->middleware('admin.permission:categories,edit')->name('subadmins.categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->middleware('admin.permission:categories,edit')->name('subadmins.categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->middleware('admin.permission:categories,edit')->name('subadmins.categories.edit');
    Route::post('/categories/{id}', [CategoryController::class, 'update'])->middleware('admin.permission:categories,edit')->name('subadmins.categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->middleware('admin.permission:categories,full')->name('subadmins.categories.destroy');

    Route::get('/products', [ProductController::class, 'index'])->name('subadmins.products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->middleware('admin.permission:products,edit')->name('subadmins.products.create');
    Route::post('/products', [ProductController::class, 'store'])->middleware('admin.permission:products,edit')->name('subadmins.products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('subadmins.products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->middleware('admin.permission:products,edit')->name('subadmins.products.edit');
    Route::match(['put', 'patch'], '/products/{product}', [ProductController::class, 'update'])->middleware('admin.permission:products,edit')->name('subadmins.products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('admin.permission:products,full')->name('subadmins.products.destroy');
    Route::post('/products/{product}/approve', [ProductController::class, 'approve'])->name('subadmins.products.approve');
    Route::post('/products/{product}/reject', [ProductController::class, 'reject'])->name('subadmins.products.reject');
    Route::post('/products/{product}/toggle-approval', [ProductController::class, 'toggleApproval'])->name('subadmins.products.toggle_approval');

    Route::get('/brands', [BrandController::class, 'index'])->middleware('admin.permission:brands,view')->name('subadmins.brands.index');
    Route::get('/brands/create', [BrandController::class, 'create'])->middleware('admin.permission:brands,edit')->name('subadmins.brands.create');
    Route::post('/brands', [BrandController::class, 'store'])->middleware('admin.permission:brands,edit')->name('subadmins.brands.store');
    Route::get('/brands/{brand}', [BrandController::class, 'show'])->middleware('admin.permission:brands,view')->name('subadmins.brands.show');
    Route::get('/brands/{brand}/edit', [BrandController::class, 'edit'])->middleware('admin.permission:brands,edit')->name('subadmins.brands.edit');
    Route::match(['put', 'patch'], '/brands/{brand}', [BrandController::class, 'update'])->middleware('admin.permission:brands,edit')->name('subadmins.brands.update');
    Route::delete('/brands/{brand}', [BrandController::class, 'destroy'])->middleware('admin.permission:brands,full')->name('subadmins.brands.destroy');

    Route::get('/orders', [OrderController::class, 'index'])->middleware('admin.permission:orders,view')->name('subadmins.orders.index');
    Route::post('/orders/items/{itemId}/status', [OrderController::class, 'updateStatus'])->middleware('admin.permission:orders,edit')->name('subadmins.orders.items.status');

    Route::get('/vendors', [VendorApprovalController::class, 'index'])->middleware('admin.permission:vendors,full')->name('subadmins.vendors.index');
    Route::get('/vendors/create', [VendorApprovalController::class, 'create'])->middleware('admin.permission:vendors,full')->name('subadmins.vendors.create');
    Route::post('/vendors', [VendorApprovalController::class, 'store'])->middleware('admin.permission:vendors,full')->name('subadmins.vendors.store');
    Route::post('/vendors/{vendorId}/approve', [VendorApprovalController::class, 'approve'])->middleware('admin.permission:vendors,full')->name('subadmins.vendors.approve');
    Route::post('/vendors/{vendorId}/suspend', [VendorApprovalController::class, 'suspend'])->middleware('admin.permission:vendors,full')->name('subadmins.vendors.suspend');
    Route::post('/vendors/{vendorId}/toggle-status', [VendorApprovalController::class, 'toggleStatus'])->middleware('admin.permission:vendors,full')->name('subadmins.vendors.toggle_status');
    Route::post('/vendor-applications/{applicationId}/status', [VendorApprovalController::class, 'updateApplicationStatus'])->middleware('admin.permission:vendors,full')->name('subadmins.vendor_applications.status');
});

Route::middleware(['admin'])->group(function () {
    Route::get('/subadmin/dashboard', [AdminController::class, 'subadminDashboard'])->name('subadmin.dashboard');
});

// Vendor area (uses admin guard under the hood)
Route::prefix('vendor')->middleware(['admin', 'vendor'])->group(function () {
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('vendor.dashboard');
    Route::get('/my-products', [VendorDashboardController::class, 'myProducts'])->name('vendor.my_products');
    Route::get('/my-orders', [VendorDashboardController::class, 'myOrders'])->name('vendor.my_orders');
    Route::get('/my-revenue', [VendorDashboardController::class, 'myRevenue'])->name('vendor.my_revenue');

    Route::resource('products', VendorProductController::class)->names('vendor.products');

    Route::get('orders', [VendorOrderController::class, 'index'])->name('vendor.orders.index');
    Route::post('orders/items/{itemId}/status', [VendorOrderController::class, 'updateStatus'])->name('vendor.orders.items.status');
});
