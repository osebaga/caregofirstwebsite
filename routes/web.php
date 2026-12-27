<?php

use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\WebsiteManagementController;
use App\Http\Controllers\QuoteController as WebsiteQuoteController;
use App\Http\Controllers\Admin\QuoteController as AdminQuoteController;
use App\Http\Controllers\Admin\AuthController as WebsiteAdminAuthController;
use App\Http\Controllers\Admin\DashboardController as WebsiteAdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as WebsiteAdminCategoryController;
use App\Http\Controllers\Admin\NewsController as WebsiteAdminNewsController;
use App\Http\Controllers\Admin\SliderController as WebsiteAdminSliderController;
use App\Http\Controllers\Admin\MessageController as WebsiteAdminMessageController;
use App\Http\Controllers\Admin\SettingController as WebsiteAdminSettingController;
use App\Http\Controllers\Admin\UserController as WebsiteAdminUserController;
use App\Http\Controllers\Admin\AboutUsController as WebsiteAdminAboutUsController;
use App\Http\Controllers\Admin\ContactUsController as WebsiteAdminContactUsController;



use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryNoteController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WakalaController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;
use App\Livewire\CustomerCrud;

// Public CAREGOFIRST website is the application's default landing page.
Route::get('/', [WebsiteController::class, 'home'])->name('home');

// Badilisha muundo wa sasa hivi na uweke huu unaoita Controller:
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware(['auth', 'role:admin'])->prefix('website')->name('website.')->group(function () {
    Route::get('/', [WebsiteManagementController::class, 'index'])->name('index');
    Route::get('/about-us', [WebsiteManagementController::class, 'about'])->name('about');
    Route::put('/about-us', [WebsiteManagementController::class, 'updateAbout'])->name('about.update');
    Route::get('/contact-us', [WebsiteManagementController::class, 'contact'])->name('contact');
    Route::put('/contact-us', [WebsiteManagementController::class, 'updateContact'])->name('contact.update');
    Route::get('/settings', [WebsiteManagementController::class, 'settings'])->name('settings');
    Route::put('/settings', [WebsiteManagementController::class, 'updateSettings'])->name('settings.update');
    Route::get('/news', [WebsiteManagementController::class, 'newsIndex'])->name('news.index');
    Route::get('/news/create', [WebsiteManagementController::class, 'newsCreate'])->name('news.create');
    Route::post('/news', [WebsiteManagementController::class, 'newsStore'])->name('news.store');
    Route::get('/news/{article}/edit', [WebsiteManagementController::class, 'newsEdit'])->name('news.edit');
    Route::put('/news/{article}', [WebsiteManagementController::class, 'newsUpdate'])->name('news.update');
    Route::delete('/news/{article}', [WebsiteManagementController::class, 'newsDestroy'])->name('news.destroy');
    Route::get('/sliders', [WebsiteManagementController::class, 'slidersIndex'])->name('sliders.index');
    Route::get('/sliders/create', [WebsiteManagementController::class, 'sliderCreate'])->name('sliders.create');
    Route::post('/sliders', [WebsiteManagementController::class, 'sliderStore'])->name('sliders.store');
    Route::get('/sliders/{slider}/edit', [WebsiteManagementController::class, 'sliderEdit'])->name('sliders.edit');
    Route::put('/sliders/{slider}', [WebsiteManagementController::class, 'sliderUpdate'])->name('sliders.update');
    Route::delete('/sliders/{slider}', [WebsiteManagementController::class, 'sliderDestroy'])->name('sliders.destroy');

    Route::get('/quotations', [AdminQuoteController::class, 'index'])->name('quotes.index');
    Route::get('/quotations/{quote}', [AdminQuoteController::class, 'show'])->name('quotes.show');
    Route::put('/quotations/{quote}', [AdminQuoteController::class, 'update'])->name('quotes.update');


    Route::get('/messages', [WebsiteAdminMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [WebsiteAdminMessageController::class, 'show'])->name('messages.show');
    Route::delete('/messages/{message}', [WebsiteAdminMessageController::class, 'destroy'])->name('messages.destroy');
});

Route::middleware(['auth'])->group(function () {

    Route::resource('inventory/brands', BrandController::class)->except(['show']);
    Route::resource('units', UnitController::class)->except(['show']);


    Route::get('/inventory/brands', [BrandController::class, 'index'])->name('brands.index');
    Route::post('/inventory/brands/store', [BrandController::class, 'store'])->name('brands.store');
    Route::put('/inventory/brands/update/{id}', [BrandController::class, 'update'])->name('brands.update');
    Route::delete('/inventory/brands/delete/{id}', [BrandController::class, 'destroy'])->name('brands.destroy'); // NJIA MPYA

    // API Routes maalum kwa ajili ya AJAX
    Route::post('/api/brands/quick-store', [BrandController::class, 'quickStore'])->name('api.brands.quick-store');
    Route::post('/api/units/quick-store', [UnitController::class, 'quickStore'])->name('api.units.quick-store');

    Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);

    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::resource('products', ProductController::class);
    });
    Route::resource('suppliers', SupplierController::class)->except(['create', 'edit', 'show']);
    Route::resource('customers', CustomerController::class)->except(['create', 'edit', 'show']);
    Route::resource('expenses', ExpenseController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::resource('warehouses', WarehouseController::class)->except(['create', 'edit', 'show']);
    // Route::get('/customers', CustomerCrud::class)->name('customers.index');

    // Njia za usimamizi wa stoki (Bila tegemezi la Livewire au Vite)
    Route::get('/stock', [StockMovementController::class, 'index'])->name('stock.index');
    Route::post('/stock/update', [StockMovementController::class, 'updateStock'])->name('stock.update');

    // Njia za manunuzi
    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('/purchases/store', [PurchaseController::class, 'store'])->name('purchases.store');

    // Njia za kubadilisha hali (Status) ya manunuzi
    Route::post('/purchases/{id}/receive', [PurchaseController::class, 'receive'])->name('purchases.receive');
    Route::post('/purchases/{id}/cancel', [PurchaseController::class, 'cancel'])->name('purchases.cancel');

    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales/store', [SaleController::class, 'store'])->name('sales.store');

    // Njia mpya ya kubadilisha status:
    Route::patch('/sales/{id}/update-status', [SaleController::class, 'updateStatus'])->name('sales.updateStatus');

    // Njia mpya ya kupreview ankara
    Route::get('/invoices', [SaleController::class, 'invoiceIndex'])->name('invoices.index');
    Route::get('/invoices/{id}', [SaleController::class, 'invoiceShow'])->name('invoices.show');
    // Njia mpya ya kupakua ankara kama PDF
    Route::get('/invoices/{id}/download', [SaleController::class, 'downloadInvoice'])->name('invoices.downloadInvoice');

    // POS Routes
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/store', [PosController::class, 'store'])->name('pos.store');
    Route::get('/pos/overview', [PosController::class, 'overview'])->name('pos.overview');


    Route::get('/delivery-notes/{id}', [DeliveryNoteController::class, 'show'])->name('delivery_notes.show');
    // Njia za Ripoti
    Route::get('/reports/stock', [ReportController::class, 'stockIndex'])->name('reports.stock');
    // Sales Report Dashboard Ledger URL Route Link
    Route::get('/reports/sales', [ReportController::class, 'salesIndex'])->name('reports.sales');
    // Supplier Purchases Spend Summary URL Route Link
    Route::get('/reports/purchases', [ReportController::class, 'purchasesIndex'])->name('reports.purchases');


    // Njia za Uwakala (Wakala Providers)
    Route::get('wakala', [WakalaController::class, 'index'])->name('wakala.index');
    Route::post('wakala/store', [WakalaController::class, 'storeTransaction'])->name('wakala.store');
});


Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);

    // Route::get('/roles-configuration', [RoleController::class, 'index'])->name('roles.index');
    // Route::post('/roles-configuration', [RoleController::class, 'store'])->name('roles.store');
    // Route::put('/roles-configuration/{id}', [RoleController::class, 'update'])->name('roles.update');


    // Roles
    Route::get('/roles', [RolePermissionController::class, 'index'])->name('roles.index');
    Route::post('/roles/store', [RolePermissionController::class, 'storeRole'])->name('roles.store');
    Route::put('/roles/update/{id}', [RolePermissionController::class, 'updateRole'])->name('roles.update');
    Route::delete('/roles/delete/{id}', [RolePermissionController::class, 'destroyRole'])->name('roles.destroy'); // NJIA MPYA

    // Permissions
    Route::get('/permissions', [RolePermissionController::class, 'permissionsIndex'])->name('permissions.index');
    Route::post('/permissions/store', [RolePermissionController::class, 'storePermission'])->name('permissions.store');
    Route::put('/permissions/update/{id}', [RolePermissionController::class, 'updatePermission'])->name('permissions.update');
    Route::delete('/permissions/delete/{id}', [RolePermissionController::class, 'destroyPermission'])->name('permissions.destroy'); // NJIA MPYA

    Route::get('/system-settings-configuration', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/system-settings-configuration', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::get('/about-us', [WebsiteController::class, 'about'])->name('about');
Route::get('/products', [WebsiteController::class, 'products'])->name('products');
Route::get('/products/{slug}', [WebsiteController::class, 'product'])->name('products.show');
Route::get('/brands', [WebsiteController::class, 'brands'])->name('brands');
Route::get('/industries', [WebsiteController::class, 'industries'])->name('industries');
Route::get('/procurement', [WebsiteController::class, 'procurement'])->name('procurement');
Route::get('/news', [WebsiteController::class, 'news'])->name('news');
Route::get('/news/{slug}', [WebsiteController::class, 'article'])->name('news.show');
Route::get('/contact-us', [WebsiteController::class, 'contact'])->name('contact');
Route::post('/contact-us', [WebsiteController::class, 'sendMessage'])->middleware('throttle:8,1')->name('contact.send');

Route::get('/request-quote', [WebsiteQuoteController::class, 'index'])->name('quote.cart');
Route::post('/request-quote/add/{product}', [WebsiteQuoteController::class, 'add'])->name('quote.add');
Route::put('/request-quote/update', [WebsiteQuoteController::class, 'update'])->name('quote.update');
Route::delete('/request-quote/remove/{product}', [WebsiteQuoteController::class, 'remove'])->name('quote.remove');
Route::get('/request-quote/checkout', [WebsiteQuoteController::class, 'checkout'])->name('quote.checkout');
Route::post('/request-quote/submit', [WebsiteQuoteController::class, 'submit'])->middleware('throttle:5,1')->name('quote.submit');
Route::get('/request-quote/thank-you/{reference}', [WebsiteQuoteController::class, 'thanks'])->name('quote.thanks');
Route::get('/track-quotation', [WebsiteQuoteController::class, 'trackForm'])->name('quote.track.form');
Route::post('/track-quotation', [WebsiteQuoteController::class, 'track'])->middleware('throttle:8,1')->name('quote.track');



Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [WebsiteAdminAuthController::class, 'show'])->name('login');
    Route::post('/login', [WebsiteAdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::middleware('admin')->group(function () {
        Route::get('/websitedashboard', [WebsiteAdminDashboardController::class, 'index'])->name('websitedashboard');
        Route::post('/logout', [WebsiteAdminAuthController::class, 'logout'])->name('logout');
        Route::resource('categories', WebsiteAdminCategoryController::class)->except('show');
        Route::resource('news', WebsiteAdminNewsController::class)->except('show');
        Route::resource('sliders', WebsiteAdminSliderController::class)->except('show');
        Route::get('/quotations', [AdminQuoteController::class, 'index'])->name('quotes.index');
        Route::get('/quotations/{quote}', [AdminQuoteController::class, 'show'])->name('quotes.show');
        Route::put('/quotations/{quote}', [AdminQuoteController::class, 'update'])->name('quotes.update');
        Route::get('/messages', [WebsiteAdminMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [WebsiteAdminMessageController::class, 'show'])->name('messages.show');
        Route::delete('/messages/{message}', [WebsiteAdminMessageController::class, 'destroy'])->name('messages.destroy');
        Route::get('/about-us', [WebsiteAdminAboutUsController::class, 'edit'])->name('about.edit');
        Route::put('/about-us', [WebsiteAdminAboutUsController::class, 'update'])->name('about.update');
        Route::get('/contact-us', [WebsiteAdminContactUsController::class, 'edit'])->name('contact.edit');
        Route::put('/contact-us', [WebsiteAdminContactUsController::class, 'update'])->name('contact.update');
        Route::get('/settings', [WebsiteAdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [WebsiteAdminSettingController::class, 'update'])->name('settings.update');
        Route::middleware('admin.role')->resource('users', WebsiteAdminUserController::class)->except('show');
    });
});
