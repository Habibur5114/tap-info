<?php


use App\Http\Controllers\Admin\AdminSupportController;
use App\Http\Controllers\Admin\HelpCenterController;
use App\Http\Controllers\Admin\ProductOrderController;
use App\Models\BlogCategory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CardController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\NewsLetterController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomPageController;
use App\Http\Controllers\Admin\PermissionsController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\BackgroundCategoryController;
use App\Http\Controllers\Admin\BackgroundImageController;
use App\Http\Controllers\Admin\CustomerReviewController;
use App\Http\Controllers\Admin\FaqCategoryController;
use App\Http\Controllers\Admin\HomeContentController;
use App\Http\Controllers\Admin\LanguageController as AdminLanguageController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\SliderController;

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




//====================Admin Authentication=========================

Route::middleware('setLanguage')->group(function () {
    Route::get('admin/login', [AdminLoginController::class, 'showLoginForm'])->name('login.admin');
    Route::post('admin/login', [AdminLoginController::class, 'login'])->name('admin.login');
    Route::get('admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

    Route::group(['as' => 'admin.', 'prefix' => 'admin', 'namespace' => 'Admin', 'middleware' => ['auth:admin'], 'where' => ['locale' => '[a-zA-Z]{2}']], function () {
        // {{--('BRAND')--}}
        Route::get('/', ['as' => 'dashboard', 'uses' => 'DashboardController@dashboard']);
        Route::get('/dashboard2', ['as' => 'dashboard2', 'uses' => 'DashboardController@dashboard2']);

        Route::get('/view', [NewsLetterController::class, 'index'])->name('newsletter.list');


        //Slider
        Route::group(['prefix' => 'partner', 'as' => 'partner.'], function () {
            Route::get('/', [PartnerController::class, 'index'])->name('index');
            Route::get('/add', [PartnerController::class, 'create'])->name('create');
            Route::post('/add', [PartnerController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [PartnerController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [PartnerController::class, 'update'])->name('update');
            Route::get('/destroy/{id}', [PartnerController::class, 'destroy'])->name('destroy');
        });

        // Route::get('/partner', [BrandController::class, 'view'])->name('brand.index');
        // Route::get('/partner/create', [BrandController::class, 'create'])->name('brand.create');
        // Route::post('/partner/store', [BrandController::class, 'store'])->name('brand.store');
        // Route::get('/edit/{id}', [BrandController::class, 'edit'])->name('brand.edit');
        // Route::post('/update/{id}', [BrandController::class, 'update'])->name('brand.update');
        // // Route::get('/{brand:slug}/ads', [BrandController::class, 'show'])->name('admin.partner.show');
        // Route::get('/destroy/{id}', [BrandController::class, 'destroy'])->name('brand.destroy');


        

        Route::get('/sc', [SettingsController::class, 'setview'])->name('settings.MobileApp.index');
        Route::post('/sc/update', [SettingsController::class, 'MobileAppUpdate'])->name('settings.MobileApp.update');

        Route::get('/currency', [CurrencyController::class, 'currenview'])->name('settings.Currency.index');

        // Route::get('/general',[GeneralController::class,'genview'])->name('settings.General.general');
        Route::get('/smtp', [MailController::class, 'mailview'])->name('settings.Smtp.mail');
        Route::post('/smtp/update', [SettingsController::class, 'SmtpUpdate'])->name('settings.smtp.update');
        Route::post('/test-mail', [MailController::class, 'testMail'])->name('settings.test.mail');



        Route::get('settings', ['as' => 'settings', 'uses' => 'SettingsController@settings']);

        //Slider
        Route::group(['prefix' => 'slider', 'as' => 'slider.'], function () {
            Route::get('/', [SliderController::class, 'index'])->name('index');
            Route::get('/add', [SliderController::class, 'create'])->name('create');
            Route::post('/add', [SliderController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [SliderController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [SliderController::class, 'update'])->name('update');
            Route::get('/delete/{id}', [SliderController::class, 'delete'])->name('delete');
        });


        //Admin Setting
        Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
            Route::get('general', [AdminSettingsController::class, 'general'])->name('general');
            Route::post('general/store', [AdminSettingsController::class, 'generalStore'])->name('general_store');
            Route::get('languages', [AdminLanguageController::class, 'index'])->name('language');
            Route::post('language/store', [AdminLanguageController::class, 'store'])->name('language.store');
            Route::get('language/{id}/edit', [AdminLanguageController::class, 'edit'])->name('language.edit');
            Route::post('language/{id}/update', [AdminLanguageController::class, 'update'])->name('language.update');
            Route::get('language/{id}/delete', [AdminLanguageController::class, 'delete'])->name('language.delete');
            Route::get('language/download/{file}', [AdminLanguageController::class, 'downloadMainFile'])->name('language.download');
            Route::post('language/upload', [AdminLanguageController::class, 'upload'])->name('language.upload');

            Route::get('home-content', [HomeContentController::class, 'index'])->name('home.content');
            Route::post('home-content/update', [HomeContentController::class, 'update'])->name('homeContent.update');
        });




        Route::get('ajax/text-editor/image', ['as' => 'text-editor.image', 'uses' => 'CustomPageController@postEditorImageUpload']);
        //Custom Page
        Route::group(['prefix' => 'cpage', 'as' => 'cpage.'], function () {
            Route::get('/', [CustomPageController::class, 'index'])->name('index');
            // Route::get('create', [CustomPageController::class, 'create'])->name('create');
            // Route::post('store', [CustomPageController::class, 'store'])->name('store');
            Route::get('{id}/view', [CustomPageController::class, 'view'])->name('view');
            Route::get('{id}/edit', [CustomPageController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [CustomPageController::class, 'update'])->name('update');
            // Route::get('{id}/delete', [CustomPageController::class, 'getDelete'])->name('delete');
        });


        //Faq
        Route::group(['prefix' => 'faq-category', 'as' => 'faq-category.'], function () {
            Route::get('/', [FaqCategoryController::class, 'index'])->name('index');
            Route::get('create', [FaqCategoryController::class, 'create'])->name('create');
            Route::post('store', [FaqCategoryController::class, 'store'])->name('store');
            Route::get('{id}/view', [FaqCategoryController::class, 'view'])->name('view');
            Route::get('{id}/edit', [FaqCategoryController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [FaqCategoryController::class, 'update'])->name('update');
            Route::get('{id}/delete', [FaqCategoryController::class, 'delete'])->name('delete');
        });
        Route::group(['prefix' => 'faq', 'as' => 'faq.'], function () {
            Route::get('/', [FaqController::class, 'index'])->name('index');
            Route::get('create', [FaqController::class, 'create'])->name('create');
            Route::post('store', [FaqController::class, 'store'])->name('store');
            Route::get('{id}/view', [FaqController::class, 'view'])->name('view');
            Route::get('{id}/edit', [FaqController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [FaqController::class, 'update'])->name('update');
            Route::get('{id}/delete', [FaqController::class, 'delete'])->name('delete');
        });

        // Account Setting
        // Route::get('account', ['as'=>'account','uses'=>'AccountController@account']);
        // Route::get('edit-account', ['as'=>'edit.account','uses'=>'AccountController@editAccount']);
        // Route::post('update-account', ['as'=>'update.account','uses'=>'AccountController@updateAccount']);
        // Route::get('change-password', ['as'=>'change.password','uses'=>'AccountController@changePassword']);
        // Route::post('update-password', ['as'=>'update.password','uses'=>'AccountController@updatePassword']);



        // Setting
        Route::get('pages', [AdminSettingsController::class, 'pages'])->name('pages');
        Route::get('page/{home}', [AdminSettingsController::class, 'editHomePage'])->name('edit.home');
        Route::post('page/{home}/update', [AdminSettingsController::class, 'updateHomePage'])->name('update.home');

        Route::get('settings', [AdminSettingsController::class, 'settings'])->name('settings');
        Route::post('change-settings', [AdminSettingsController::class, 'changeSettings'])->name('change.settings');
        Route::get('tax-setting', [AdminSettingsController::class, 'taxSetting'])->name('tax.setting');
        Route::post('update-tex-setting', [AdminSettingsController::class, 'updateTaxSetting'])->name('update.tax.setting');
        Route::post('update-email-setting', [AdminSettingsController::class, 'updateEmailSetting'])->name('update.email.setting');

        //cards
        //  Route::get('cards', 'CardController@index')->name('cards');
        // Route::get('card/trash', 'CardController@getTrashList')->name('card.trash');
        // Route::get('card/edit/{card_id}', 'CardController@edit')->name('card.edit');
        // Route::get('card/delete/{card_id}', 'CardController@delete')->name('card.delete');
        // Route::get('card/change-status/{card_id}', 'CardController@changeStatus')->name('card.change-status');
        // Route::get('card/active/{card_id}', 'CardController@activeCard')->name('card.active');

        // Plans
        // Route::get('plans', 'PlanController@plans')->name('plans');
        // Route::get('add-plan', 'PlanController@addPlan')->name('add.plan');
        // Route::post('save-plan', 'PlanController@savePlan')->name('save.plan');
        // Route::get('edit-plan/{id}', 'PlanController@editPlan')->name('edit.plan');
        // Route::get('shareable-update/{id}', 'PlanController@shareableUpdate')->name('shareable-update');
        // Route::post('update-plan', 'PlanController@updatePlan')->name('update.plan');
        // Route::get('plan/{id}/{period}/getstripe', 'PlanController@getstripe')->name('plan.getstripe');
        // Route::get('plan/{id}/{period}/getpaypal', 'PlanController@createPaypalPlan')->name('plan.getpaypal');
        // Route::get('delete-plan', 'PlanController@deletePlan')->name('delete.plan');

        // Users
        Route::get('roles', [RolesController::class, 'index'])->name('roles.index');
        Route::get('roles/create', [RolesController::class, 'create'])->name('roles.create');
        Route::post('roles/store', [RolesController::class, 'store'])->name('roles.store');
        Route::get('roles/{id}/show', [RolesController::class, 'show'])->name('roles.show');
        Route::get('roles/{id}/edit', [RolesController::class, 'edit'])->name('roles.edit');
        Route::post('roles/{id}/update', [RolesController::class, 'update'])->name('roles.update');
        // Route::delete('roles/{id}/destroy', [RolesController::class, 'destroy'])->name('roles.destroy');


        Route::get('permissions', [PermissionsController::class, 'index'])->name('permissions.index');
        Route::get('permissions/create', [PermissionsController::class, 'create'])->name('permissions.create');
        Route::post('permissions/store', [PermissionsController::class, 'store'])->name('permissions.store');
        Route::get('permissions/{id}/show', [PermissionsController::class, 'show'])->name('permissions.show');
        Route::get('permissions/{id}/edit', [PermissionsController::class, 'edit'])->name('permissions.edit');
        Route::post('permissions/{id}/update', [PermissionsController::class, 'update'])->name('permissions.update');
        Route::post('permissions/{id}/destroy', [PermissionsController::class, 'destroy'])->name('permissions.destroy');

        Route::group(['prefix' => 'admins', 'as' => 'admins.'], function () {
            Route::get('/', [AdminController::class, 'index'])->name('index');
            Route::get('/create', [AdminController::class, 'create'])->name('create');
            Route::post('/store', [AdminController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AdminController::class, 'edit'])->name('edit');
            Route::get('/{id}/password-edit', [AdminController::class, 'passwordEdit'])->name('password.edit');
            Route::post('/{id}/password-update', [AdminController::class, 'passwordUpdate'])->name('password.update');
            Route::post('/{id}/update', [AdminController::class, 'update'])->name('update');

        });


        // Route::get('/{id}/destroy', [UserController::class, 'destroy'])->name('user.destroy');

        // Route::resource('roles', RolesController::class);
        // Route::resource('permissions', PermissionsController::class);

        Route::get('edit-user/{id}', [UserController::class, 'editUser'])->name('edit.user');
        Route::post('update-user', [UserController::class, 'updateUser'])->name('update.user');
        Route::get('view-user/{id}', [UserController::class, 'viewUser'])->name('view.user');
        Route::get('change-user-plan/{id}', [UserController::class, 'ChangeUserPlan'])->name('change.user.plan');
        Route::post('update-user-plan', [UserController::class, 'UpdateUserPlan'])->name('update.user.plan');
        Route::get('update-status', [UserController::class, 'updateStatus'])->name('update.status');
        Route::get('active-user/{id}', [UserController::class, 'activeStatus'])->name('update.active-user');
        Route::get('delete-user', [UserController::class, 'deleteUser'])->name('delete.user');
        Route::get('login-as/{id}', [UserController::class, 'authAs'])->name('login-as.user');
        Route::get('user/trash-list', [UserController::class, 'getTrashList'])->name('user.trash-list');


        // Customers
        Route::group(['prefix' => 'customer', 'as' => 'customer.'], function () {
            Route::get('/', [CustomerController::class, 'index'])->name('index');
            Route::get('create', [CustomerController::class, 'create'])->name('create');
            Route::post('store', [CustomerController::class, 'store'])->name('store');
            Route::get('{id}/edit', [CustomerController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [CustomerController::class, 'update'])->name('update');
            Route::get('{id}/view', [CustomerController::class, 'view'])->name('view');
            Route::get('{id}/delete', [CustomerController::class, 'delete'])->name('delete');
            Route::get('{id}/user-contact', [CustomerController::class, 'userContact'])->name('userContact');
            Route::get('{id}/user-contact-delete', [CustomerController::class, 'userContactDelete'])->name('userContactDelete');
            Route::post('update-password', [CustomerController::class, 'updatePassword'])->name('password.change');
            Route::get('/subscription/{id}', [CustomerController::class, 'fetchSubscriptionModal'])->name('subscriptionModal');
            Route::post('/assign-plan', [CustomerController::class, 'assignPricing'])->name('assign.plan');
            Route::get('{id}/login', [CustomerController::class,'authAs'])->name('login');

        });

        // location
        // Route::group(['prefix' => 'locations', 'as' => 'location.'], function () {
        //     Route::get('/', 'LocationController@index')->name('index');
        //     Route::get('create', 'LocationController@create')->name('create');
        //     Route::post('store', 'LocationController@store')->name('store');
        //     Route::get('edit/{slug}', 'LocationController@edit')->name('edit');
        //     Route::post('update/{slug}', 'LocationController@update')->name('update');
        //     Route::get('delete', 'LocationController@delete')->name('delete');
        // });

        // investment
        // Route::group(['prefix' => 'investments', 'as' => 'investment.'], function () {
        //     Route::get('/', 'InvestmentController@index')->name('index');
        //     Route::get('create', 'InvestmentController@create')->name('create');
        //     Route::post('store', 'InvestmentController@store')->name('store');
        //     Route::get('edit/{slug}', 'InvestmentController@edit')->name('edit');
        //     Route::post('update/{slug}', 'InvestmentController@update')->name('update');
        //     Route::get('delete', 'InvestmentController@delete')->name('delete');
        // });

        // admin profile
        Route::get('profile', [DashboardController::class, 'adminProfile'])->name('profile');
        Route::get('profile-edit', [DashboardController::class, 'profileEdit'])->name('profile.edit');
        Route::post('profile-update', [DashboardController::class, 'profileUpdate'])->name('profile.update');
        Route::post('password-update', [DashboardController::class, 'passwordUpdate'])->name('password.update');


        // franchises list
        // Route::get('franchises', 'FranchisesController@index')->name('franchises.index');
        // Route::get('franchise/create', 'FranchisesController@create')->name('franchises.create');
        // Route::post('franchise/store', 'FranchisesController@store')->name('franchises.store');
        // Route::get('franchise/{slug}/edit', 'FranchisesController@edit')->name('franchises.edit');
        // Route::post('franchise/{slug}/update', 'FranchisesController@update')->name('franchises.update');
        // Route::get('franchise/view/{slug}', 'FranchisesController@view')->name('franchises.view');
        // Route::get('franchise/delete/{id}', 'FranchisesController@delete')->name('franchises.delete');


        //Category
        //  Route::group(['prefix' => 'category', 'as' => 'category.'], function () {
        //     Route::get('/', 'CategoryController@index')->name('index');
        //     Route::post('/store', 'CategoryController@store')->name('store');
        //     Route::get('/{id}/edit', 'CategoryController@edit')->name('edit');
        //     Route::post('/{id}/update', 'CategoryController@update')->name('update');
        //     Route::get('/{id}/delete', 'CategoryController@delete')->name('delete');
        // });

        //SubCategory
        // Route::group(['prefix' => 'subcategory', 'as' => 'subcategory.'], function () {
        //     Route::get('/', 'SubCategoryController@index')->name('index');
        //     Route::post('/store', 'SubCategoryController@store')->name('store');
        //     Route::get('/{id}/edit', 'SubCategoryController@edit')->name('edit');
        //     Route::post('/{id}/update', 'SubCategoryController@update')->name('update');
        //     Route::get('/{id}/delete', 'SubCategoryController@delete')->name('delete');
        // });


        //Blog Category
        Route::group(['prefix' => 'blog-category', 'as' => 'blog-category.'], function () {
            Route::get('/', [BlogCategoryController::class, 'index'])->name('index');
            Route::post('/store', [BlogCategoryController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [BlogCategoryController::class, 'edit'])->name('edit');
            Route::post('/{id}/update', [BlogCategoryController::class, 'update'])->name('update');
            Route::get('/{id}/delete', [BlogCategoryController::class, 'delete'])->name('delete');
        });

        //Blog Post
        Route::group(['prefix' => 'blog-post', 'as' => 'blog-post.'], function () {
            Route::get('/', [BlogPostController::class, 'index'])->name('index');
            Route::get('create', [BlogPostController::class, 'create'])->name('create');
            Route::post('store', [BlogPostController::class, 'store'])->name('store');
            Route::get('{id}/edit', [BlogPostController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [BlogPostController::class, 'update'])->name('update');
            Route::get('{id}/view', [BlogPostController::class, 'view'])->name('view');
            Route::get('{id}/delete', [BlogPostController::class, 'delete'])->name('delete');
        });

        //Help Center
        Route::group(['prefix' => 'help-center', 'as' => 'help-center.'], function () {
            Route::get('/', [HelpCenterController::class, 'index'])->name('index');
            Route::get('create', [HelpCenterController::class, 'create'])->name('create');
            Route::post('store', [HelpCenterController::class, 'store'])->name('store');
            Route::get('{id}/edit', [HelpCenterController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [HelpCenterController::class, 'update'])->name('update');
            Route::get('{id}/delete', [HelpCenterController::class, 'delete'])->name('delete');
        });

        //Contact
        Route::group(['prefix' => 'contact', 'as' => 'contact.'], function () {
            Route::get('/', [ContactController::class, 'index'])->name('index');
            Route::get('create', [ContactController::class, 'create'])->name('create');
            Route::post('store', [ContactController::class, 'store'])->name('store');
            Route::get('{id}/edit', [ContactController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [ContactController::class, 'update'])->name('update');
            Route::get('{id}/view', [ContactController::class, 'view'])->name('view');
            Route::get('{id}/delete', [ContactController::class, 'delete'])->name('delete');
        });
        // background Category
        Route::group(['prefix' => 'background-category', 'as' => 'background-category.'], function () {
            Route::get('/', [BackgroundCategoryController::class, 'index'])->name('index');
            Route::post('/store', [BackgroundCategoryController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [BackgroundCategoryController::class, 'edit'])->name('edit');
            Route::post('/{id}/update', [BackgroundCategoryController::class, 'update'])->name('update');
            Route::get('/{id}/delete', [BackgroundCategoryController::class, 'delete'])->name('delete');
        });
        //background image
        Route::group(['prefix' => 'background-image', 'as' => 'background-image.'], function () {
            Route::get('/', [BackgroundImageController::class, 'index'])->name('index');
            Route::get('/create', [BackgroundImageController::class, 'create'])->name('create');
            Route::post('/store', [BackgroundImageController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [BackgroundImageController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [BackgroundImageController::class, 'update'])->name('update');
            Route::get('/delete/{id}', [BackgroundImageController::class, 'delete'])->name('delete');
        });

        //customer review
        Route::group(['prefix' => 'customer-review', 'as' => 'customer-review.'], function () {
            Route::get('/', [CustomerReviewController::class, 'index'])->name('index');
            Route::get('/create', [CustomerReviewController::class, 'create'])->name('create');
            Route::post('/store', [CustomerReviewController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [CustomerReviewController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [CustomerReviewController::class, 'update'])->name('update');
            Route::get('/delete/{id}', [CustomerReviewController::class, 'delete'])->name('delete');
            Route::get('/view/{id}', [CustomerReviewController::class, 'view'])->name('view');
        });

        //Seo
        Route::group(['prefix' => 'seo', 'as' => 'seo.'], function () {
            Route::get('/', [SeoController::class, 'index'])->name('index');
            // Route::get('create', [SeoController::class, 'create'])->name('create');
            // Route::post('store', [SeoController::class, 'store'])->name('store');
            Route::get('{id}/edit', [SeoController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [SeoController::class, 'update'])->name('update');
            Route::get('{id}/view', [SeoController::class, 'view'])->name('view');
            // Route::get('{id}/delete', [SeoController::class, 'delete'])->name('delete');
        });

        //Country
        Route::group(['prefix' => 'country', 'as' => 'country.'], function () {
            Route::get('/', [CountryController::class, 'index'])->name('index');
            Route::get('create', [CountryController::class, 'create'])->name('create');
            Route::post('store', [CountryController::class, 'store'])->name('store');
            Route::get('{id}/edit', [CountryController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [CountryController::class, 'update'])->name('update');
            // Route::get('{id}/view', 'CountryController@view')->name('view');
            Route::get('{id}/delete', [CountryController::class, 'delete'])->name('delete');
        });

        //Region
        Route::group(['prefix' => 'region', 'as' => 'region.'], function () {
            Route::get('/', [RegionController::class, 'index'])->name('index');
            Route::get('create', [RegionController::class, 'create'])->name('create');
            Route::post('store', [RegionController::class, 'store'])->name('store');
            Route::get('{id}/edit', [RegionController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [RegionController::class, 'update'])->name('update');
            // Route::get('{id}/view', 'RegionController@view')->name('view');
            Route::get('{id}/delete', [RegionController::class, 'delete'])->name('delete');
        });

        //City
        Route::group(['prefix' => 'city', 'as' => 'city.'], function () {
            Route::get('/', [CityController::class, 'index'])->name('index');
            Route::get('create', [CityController::class, 'create'])->name('create');
            Route::post('store', [CityController::class, 'store'])->name('store');
            Route::get('{id}/edit', [CityController::class, 'edit'])->name('edit');
            Route::post('{id}/update', [CityController::class, 'update'])->name('update');
            Route::get('{id}/view', [CityController::class, 'view'])->name('view');
            Route::get('{id}/delete', [CityController::class, 'delete'])->name('delete');
            Route::get('country/region/{countryId?}', [CityController::class, 'CountryWiseRegion'])->name('countrywise.region');
        });

        // Card
        Route::group(['prefix' => 'card', 'as' => 'card.'], function () {
            Route::get('/', [CardController::class, 'index'])->name('index');
            Route::get('/status/{id}', [CardController::class, 'status'])->name('status');
            Route::get('/edit/{id}', [CardController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [CardController::class, 'update'])->name('update');
            Route::get('/delete/{id}', [CardController::class, 'delete'])->name('delete');
            Route::post('upload/profie', [CardController::class, 'uploadImage'])->name('upload.image');
            Route::post('upload/cover', [CardController::class, 'uploadCover'])->name('upload.cover');
            Route::get('preview/template', [CardController::class, 'previewTemplate'])->name('preview.template');

        });

        // Plan
        Route::group(['prefix' => 'plan', 'as' => 'plan.'], function () {
            Route::get('/', [PlanController::class, 'index'])->name('index');
            Route::get('/create', [PlanController::class, 'create'])->name('create');
            Route::post('/store', [PlanController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [PlanController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [PlanController::class, 'update'])->name('update');
            Route::get('/view/{id}', [PlanController::class, 'view'])->name('view');
            Route::get('/delete/{id}', [PlanController::class, 'delete'])->name('delete');
        });

        // Support
        Route::group(['prefix' => 'support', 'as' => 'support.'], function () {
            Route::get('/', [AdminSupportController::class, 'index'])->name('index');
            Route::get('/view/{id}', [AdminSupportController::class, 'view'])->name('view');
            Route::post('/support-message-store', [AdminSupportController::class, 'messageStore'])->name('messageStore');
            Route::post('/support/update-status', [AdminSupportController::class, 'updateStatus'])->name('updateStatus');
            Route::get('/delete/{id}', [AdminSupportController::class, 'delete'])->name('delete');
        });

        // Products
        Route::group(['prefix' => 'product', 'as' => 'product.'], function () {
            Route::get('/', [ProductController::class, 'index'])->name('index');
            Route::get('/create', [ProductController::class, 'create'])->name('create');
            Route::post('/store', [ProductController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
            Route::post('/{id}/update', [ProductController::class, 'update'])->name('update');
            Route::get('/{id}/delete', [ProductController::class, 'delete'])->name('delete');
        });

        Route::group(['prefix' => 'product-category', 'as' => 'product-category.'], function () {
            Route::get('/', [ProductCategoryController::class, 'index'])->name('index');
            Route::get('/create', [ProductCategoryController::class, 'create'])->name('create');
            Route::post('/store', [ProductCategoryController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ProductCategoryController::class, 'edit'])->name('edit');
            Route::post('/{id}/update', [ProductCategoryController::class, 'update'])->name('update');
            Route::get('/{id}/delete', [ProductCategoryController::class, 'delete'])->name('delete');

        });
        //product variant
        Route::group(['prefix' => 'product-variant', 'as' => 'product-variant.'], function () {
            Route::get('/{id?}', [ProductVariantController::class, 'index'])->name('index');
            Route::get('/create/{id?}', [ProductVariantController::class, 'create'])->name('create');
            Route::post('/store', [ProductVariantController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [ProductVariantController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [ProductVariantController::class, 'update'])->name('update');
            Route::get('/delete/{id}', [ProductVariantController::class, 'delete'])->name('delete');
        });
        //product Order
        Route::group(['prefix' => 'product-order', 'as' => 'product-order.'], function () {
            Route::get('/', [ProductOrderController::class, 'index'])->name('index');
            Route::get('/view/{id}', [ProductOrderController::class, 'viewDetails'])->name('view');
            // Route::post('/store', [ProductOrderController::class, 'store'])->name('store');
            // Route::get('/edit/{id}', [ProductOrderController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [ProductOrderController::class, 'update'])->name('update');
            // Route::get('/delete/{id}', [ProductOrderController::class, 'delete'])->name('delete');
        });

        Route::get('/product-invoice/{id}', [ProductOrderController::class, 'invoice'])->name('order.invoice');

        // transaction
        Route::group(['prefix' => 'transaction', 'as' => 'transaction.'], function () {
            Route::get('/', [TransactionController::class, 'index'])->name('index');
            Route::get('/invoice/{id}', [TransactionController::class, 'showInvoice'])->name('invoice.show');
            Route::get('{id}/invoic-download', [TransactionController::class, 'invoiceDownload'])->name('invoice');
        });
    });
});
