<?php

use App\Models\HomeContent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\CartController;

use App\Http\Controllers\CardPreviewController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\APassController;

// admin
use App\Http\Controllers\GPassController;
// user
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\User\CardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ShowContactController;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\SupportController;
use App\Http\Controllers\GoogleContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\User\BackgroundController;
use App\Http\Controllers\User\OnboardingController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\User\TransactionController;


use App\Http\Controllers\User\UserProductController;
use App\Http\Controllers\User\SubscriptionController;
use App\Http\Controllers\User\CustomerOrderController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\EmailSignaturesController;
use App\Http\Controllers\WhatsappStoreController;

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

Route::get('/cc', [HomeController::class, 'cacheClear'])->name('cacheClear');

Route::get('test-email', [HomeController::class, 'testEmail'])->name('test.email');
Route::get('auth/validate-code', [LoginController::class, 'authValidate'])->name('auth.validate-code');
Route::post('/change-language', [HomeController::class, 'changeLanguage'])->name('change.language');
Route::post('/change-card-language', [HomeController::class, 'changeCardLanguage'])->name('change.card.language');

Route::get('check-user-planValidity', function () {
    Artisan::call('users:validity-check');
    return 'User Status changed';
});


Route::middleware('setLanguage')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/home2', [HomeController::class, 'home2'])->name('home2');

    Route::get('about', [HomeController::class, 'about'])->name('frontend.about');
    Route::get('/templates', [HomeController::class, 'templates'])->name('frontend.templates');

    Route::get('contact-sales', [HomeController::class, 'contactSales'])->name('frontend.contact-sales');
    Route::get('contact', [HomeController::class, 'contact'])->name('frontend.contact');
    Route::post('contact-form-submit', [HomeController::class, 'contactFormSub'])->name('frontend.contact-form.submit');
    Route::post('contact-submit', [HomeController::class, 'contactSub'])->name('frontend.contact.submit');
    Route::get('digital-business-card-pricing', [HomeController::class, 'pricing'])->name('frontend.pricing');
    Route::get('faq', [HomeController::class, 'faq'])->name('frontend.faq');


    // Route::get('shop/details/{slug?}', [ShopController::class, 'shopDetails'])->name('frontend.shop.details');
    Route::get('shop/{category?}/{slug?}', [ShopController::class, 'shop'])->name('frontend.shop');

    Route::post('add-to-cart', [CartController::class, 'addToCart'])->name('frontend.addToCart');
    Route::get('cart-view', [CartController::class, 'showCart'])->name('frontend.showCart');
    Route::post('/cart/update', [CartController::class, 'updateQuantity'])->name('cart.update');
    Route::post('/cart/delete', [CartController::class, 'delete'])->name('cart.delete');

    Route::get('checkout', [CheckoutController::class, 'checkout'])->name('frontend.checkout')->middleware('auth');
    Route::get('/get-city-by-country', [CheckoutController::class, 'getCityByCountry'])->name('get-city-by-country');

    Route::post('order-store', [CheckoutController::class, 'processOrderMethods'])->name('frontend.storeOrder')->middleware('auth');

    Route::get('success', [CheckoutController::class, 'stripeSuccess'])->name('success')->middleware('auth');
    Route::get('/shop-paypal-success', [CheckoutController::class, 'paypalSuccess'])->name('paypalSuccess')->middleware('auth');
    Route::get('cancel', [CheckoutController::class, 'cancel'])->name('cancel')->middleware('auth');





    Route::get('help-center', [HomeController::class, 'helpCenter'])->name('frontend.help.center');
    Route::get('help-center/category', [HomeController::class, 'helpCenterCategory'])->name('frontend.help.center.category');
    Route::get('help-center/details/{slug?}', [HomeController::class, 'helpCenterDetails'])->name('frontend.help.center.details');
    Route::get('trust-report', [HomeController::class, 'trustReport'])->name('frontend.trust-report');

    Route::get('feature/{slug}', [HomeController::class, 'feature'])->name('frontend.feature');

    Route::get('business-card-scanner', [HomeController::class, 'businesscardscanner'])->name('frontend.business-card-scanner');
    Route::get('business-contact-manager', [HomeController::class, 'businessContactManager'])->name('frontend.business-contact-manager');
    Route::get('email-signature', [HomeController::class, 'emailsignature'])->name('frontend.email-signature');
    Route::get('nfc-business-cards', [HomeController::class, 'nfcbusinesscards'])->name('frontend.NFC-business-cards');
    Route::get('sharing-business-card', [HomeController::class, 'sharingBusinessCard'])->name('frontend.sharing-business-card');
    Route::get('digital-business-cards', [HomeController::class, 'digitalBusinessCards'])->name('frontend.digital-business-cards');
    Route::get('virtual-backgrounds', [HomeController::class, 'virtualBackgrounds'])->name('frontend.virtual-backgrounds');

    Route::post('sales-contactForm', [HomeController::class, 'salesContactSub'])->name('frontend.sales-contact');

    Route::get('blogs', [HomeController::class, 'blogs'])->name('frontend.blogs');
    Route::get('blogs/{cat_slug}/{slug}', [HomeController::class, 'blogsDetails'])->name('frontend.blogs.details');
    Route::get('disclaimer', [HomeController::class, 'disclaimer'])->name('frontend.disclaimer');


    Route::get('privacy-policy', [HomeController::class, 'privacyPolicy'])->name('frontend.privacy-policy');
    Route::get('privacy-notice', [HomeController::class, 'privacyNotice'])->name('frontend.privacy-notice');
    Route::get('terms-of-service', [HomeController::class, 'termsCondition'])->name('frontend.terms-condition');
    Route::get('data-privacy-addendum', [HomeController::class, 'dataPrivacy'])->name('frontend.data-privacy-addendum');
    Route::get('refund-policy', [HomeController::class, 'refundPolicy'])->name('frontend.refund-policy');
    Route::get('shipping-policy', [HomeController::class, 'shippingPolicy'])->name('frontend.shipping-policy');
    Route::get('security', [HomeController::class, 'security'])->name('frontend.security');
    // Route::get('privacy', [HomeController::class, 'privacy'])->name('frontend.privacy');
    Route::get('careers', [HomeController::class, 'careers'])->name('frontend.careers');
    Route::get('press', [HomeController::class, 'press'])->name('frontend.press');
    Route::get('legal', [HomeController::class, 'legal'])->name('frontend.legal');

    Route::post('user-register', [HomeController::class, 'userRegister'])->name('user-register');
    Route::post('resend-verify-code', [HomeController::class, 'resendVerifyCode'])->name('resend.mailverify-code');
    Route::post('verify-code', [HomeController::class, 'verifyCode'])->name('verify.code');



    // Auth::routes();
    Auth::routes(['verify' => true]);
    Route::group(['as' => 'user.', 'prefix' => 'user', 'middleware' => ['auth', 'verified']], function () {

        Route::group(['as' => 'onboarding.', 'prefix' => 'onboarding'], function () {
            Route::get('/0', [OnboardingController::class, 'Boarding'])->name('boarding');
            Route::post('/store-0', [OnboardingController::class, 'storeFormZeroData'])->name('boarding.store-0');
            Route::get('/1', [OnboardingController::class, 'Boarding1'])->name('boarding1');
            Route::post('/store-1', [OnboardingController::class, 'storeFormOneData'])->name('boarding.store-1');
            Route::get('/2', [OnboardingController::class, 'Boarding2'])->name('boarding2');
            Route::post('store-2', [OnboardingController::class, 'storeFormTwoData'])->name('boarding.store-2');
            Route::get('/3', [OnboardingController::class, 'Boarding3'])->name('boarding3');
            Route::get('/4', [OnboardingController::class, 'Boarding4'])->name('boarding4');
            Route::post('/store-all', [OnboardingController::class, 'storeAll'])->name('boarding.storeAll');
        });

        Route::middleware(['forget.card.session', 'card_check'])->group(function () {
            Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');
            Route::get('/profile', [UserDashboardController::class, 'profile'])->name('profile');
            Route::get('/setting', [UserDashboardController::class, 'setting'])->name('setting');
            Route::get('/user-delete/', [UserDashboardController::class, 'destroy'])->name('destroy');
            Route::get('/setting/integrations', [UserDashboardController::class, 'integrations'])->name('integrations');
            Route::get('/setting/exportContacts', [UserDashboardController::class, 'exportContacts'])->name('exportContacts');
            Route::post('/export-contacts/mail', [UserDashboardController::class, 'export'])->name('export.contacts');
            Route::get('/setting/subscription', [UserDashboardController::class, 'subscription'])->name('subscription');
            Route::get('/setting/plans', [UserDashboardController::class, 'allPlan'])->name('allPlan');
            Route::get('/setting/checkout/{plan_id}', [UserDashboardController::class, 'checkout'])->name('checkout');
            Route::get('/setting/branding', [UserDashboardController::class, 'brand'])->name('brand');
            Route::post('/setting/brandupdate', [UserDashboardController::class, 'brandupdate'])->name('brandupdate');
            Route::get('/setting/products', [UserDashboardController::class, 'product'])->name('product');
            Route::post('/profile/update', [UserDashboardController::class, 'profileUpdate'])->name('profile.update');
            Route::post('/password/update', [UserDashboardController::class, 'passwordUpdate'])->name('password.update');
            Route::get('/upgrade-plan', [UserDashboardController::class, 'upgradePlan'])->name('upgrade.plan');

            // Route::get('create-transaction', [PayPalController::class, 'createTransaction'])->name('createTransaction');
            Route::get('process-transaction', [PayPalController::class, 'processTransaction'])->name('processTransaction');
            Route::get('success-transaction', [PayPalController::class, 'successTransaction'])->name('successTransaction');
            Route::get('cancel-transaction', [PayPalController::class, 'cancelTransaction'])->name('cancelTransaction');

            Route::group(['as' => 'card.', 'prefix' => 'card'], function () {
                Route::get('/', [CardController::class, 'index'])->name('index');
                Route::get('theme', [CardController::class, 'theme'])->name('theme');
                Route::get('create', [CardController::class, 'create'])->name('create');
                Route::post('card-info-update', [CardController::class, 'updateCardinfo'])->name('card.info-update');
                Route::post('/upload-endpoint', [CardController::class, 'uploadFile'])->name('card.uploadFile');
                Route::post('/remove-socialfield', [CardController::class, 'removeFieldFromSession'])->name('card.removeFieldFromSession');
                Route::post('store', [CardController::class, 'store'])->name('store');
                // Route::get('{id}/view', [CardController::class, 'view'])->name('view');
                Route::get('/edit/{id}', [CardController::class, 'edit'])->name('edit');
                Route::post('/addField', [CardController::class, 'addField'])->name('addField');
                Route::post('/image/delete', [CardController::class, 'deleteImage'])->name('image.delete');
                Route::post('/remove-field', [CardController::class, 'removeField'])->name('removeField');
                Route::post('/updateOrder', [CardController::class, 'updateOrder'])->name('updateOrder');
                Route::post('{id}/update', [CardController::class, 'update'])->name('update');
                Route::post('{id}/qr-update', [CardController::class, 'qr_update'])->name('qr_update');
                Route::post('{id}/seo-update', [CardController::class, 'cardSeoUpdate'])->name('seo.update');
                Route::post('{id}/business-hour-update', [CardController::class, 'businessHourUpdate'])->name('business-hour.update');
                Route::get('{id}/delete', [CardController::class, 'getDelete'])->name('delete');
                Route::post('upload/profie', [CardController::class, 'uploadImage'])->name('upload.image');
                Route::post('upload/cover', [CardController::class, 'uploadCover'])->name('upload.cover');
                Route::get('preview/template', [CardController::class, 'previewTemplate'])->name('preview.template');
                Route::get('/nfc', [CardController::class, 'nfc'])->name('nfc');
                Route::get('/{slug}', [CardController::class, 'cardSettings'])->name('cardSettings');
                Route::post('/settings/update/{slug}', [CardController::class, 'cardSettingsUpdate'])->name('cardSettings.update');
                Route::get('/cards/{id}/delete', [CardController::class, 'destroy'])->name('destroy');
                Route::post('/cards/{id}/duplicate', [CardController::class, 'duplicate'])->name('card.duplicate');
                Route::post('/cards/{id}/transfer', [CardController::class, 'transfer'])->name('transfer');

                Route::get('/vcard/claim/{vcard}', [CardController::class, 'getPreview'])->withoutMiddleware('card_check')->name('preview');

                Route::get('inquiries/{id}', [CardController::class, 'inquiries'])->name('inquiries');
                Route::get('destroy-inquery/{id}', [CardController::class, 'destroyInquery'])->name('destroyInquery');
            });

            Route::group(['as' => 'support.', 'prefix' => 'support'], function () {
                Route::get('/', [SupportController::class, 'index'])->name('index');
                Route::post('/support-store', [SupportController::class, 'store'])->name('store');
                Route::get('{id}/view', [SupportController::class, 'view'])->name('view');
                Route::post('/support-message-store', [SupportController::class, 'messageStore'])->name('messageStore');
            });
            Route::group(['as' => 'email_signatures.', 'prefix' => 'email-signatures'], function () {
                Route::get('/', [EmailSignaturesController::class, 'index'])->name('index');
                Route::get('{id}/view', [EmailSignaturesController::class, 'view'])->name('view');
            });

            Route::group(['as' => 'contact.', 'prefix' => 'contact'], function () {
                Route::get('/', [ContactController::class, 'index'])->name('index');
                Route::get('/create-contact', [ContactController::class, 'create'])->name('create');
                Route::post('/contact-store', [ContactController::class, 'store'])->name('store');
                Route::get('{id}/view', [ContactController::class, 'view'])->name('view');
                Route::post('{id}/update-contact', [ContactController::class, 'update'])->name('update');
                Route::get('{id}/delete', [ContactController::class, 'destroy'])->name('destroy');
                Route::get('{id}/download-vcf', [ContactController::class, 'downloadVcf'])->name('downloadVcf');
                Route::get('contacts/export', [ContactController::class, 'export'])->name('export');
                Route::post('scan-business-card', [ContactController::class, 'scanBusinessCard'])->name('business-card.scan');
                Route::get('/contact-suggestions', [ContactController::class, 'getSuggestions'])->name('suggestions');
                // Route::get('{id}/delete', [ContactController::class, 'getDelete'])->name('delete');
            });

            Route::group(['as' => 'background.', 'prefix' => 'background'], function () {
                Route::get('/', [BackgroundController::class, 'index'])->name('index');
            });

            Route::group(['as' => 'subscription.', 'prefix' => 'subscription'], function () {
                Route::get('/', [SubscriptionController::class, 'index'])->name('index');
                Route::get('{id}/view', [SubscriptionController::class, 'view'])->name('view');
                Route::get('{id}/delete', [SubscriptionController::class, 'getDelete'])->name('delete');
            });

            Route::group(['as' => 'transaction.', 'prefix' => 'transaction'], function () {
                Route::get('/', [TransactionController::class, 'index'])->name('index');
                Route::get('/invoice/{id}', [TransactionController::class, 'showInvoice'])->name('invoice.show');
                Route::get('{id}/invoice-download', [TransactionController::class, 'invoiceDownload'])->name('invoice.download');
            });

            Route::group(['as' => 'analytics.', 'prefix' => 'analytics'], function () {
                Route::get('/', [CardController::class, 'analytics'])->name('index');
            });

            // store


            Route::group(['as' => 'userproduct.', 'prefix' => 'userproduct'], function () {
                Route::get('/{id?}', [UserProductController::class, 'index'])->name('index');
                Route::post('/store', [UserProductController::class, 'store'])->name('store');
                Route::post('/update', [UserProductController::class, 'update'])->name('update');
                Route::get('/delete/{id}', [UserProductController::class, 'delete'])->name('delete');
                Route::get('/status/{id}', [UserProductController::class, 'status'])->name('status');
                Route::get('/whatsappstore', [UserProductController::class, 'whatsappstore'])->name('whatsappstore');
            });

            Route::group(['as' => 'whatsappstore.', 'prefix' => 'whatsappstore'], function () {
                Route::get('/', [WhatsappStoreController::class, 'index'])->name('index');
                Route::get('/settings', [WhatsappStoreController::class, 'settings'])->name('settings');
                Route::get('/{id}/edit', [WhatsappStoreController::class, 'edit'])->name('edit');
                Route::post('/store', [WhatsappStoreController::class, 'store'])->name('store');
                Route::get('/category', [WhatsappStoreController::class, 'category'])->name('category');
                Route::post('/category-store', [WhatsappStoreController::class, 'category_store'])->name('category-store');
                Route::get('/category/edit/{id}', [WhatsappStoreController::class, 'edit_category'])->name('category.edit');
                Route::post('/category/update/{id}', [WhatsappStoreController::class, 'update_category'])->name('category.update');
                // Delete category
                Route::delete('/category/delete/{id}', [WhatsappStoreController::class, 'delete_category'])->name('category.delete');
                // web.php
                Route::get('/category/show/{id}', [WhatsappStoreController::class, 'category_show'])->name('category.show');
                Route::get('/product', [WhatsappStoreController::class, 'product'])->name('product');
                Route::post('/product/store', [WhatsappStoreController::class, 'productstore'])->name('product.store');
                Route::get('/product/{id}/edit', [WhatsappStoreController::class, 'productedit'])->name('product.edit');
                // Update product
                Route::post('/product/{id}/update', [WhatsappStoreController::class, 'productupdate'])->name('product.update');
                Route::delete('/product/delete/{id}', [WhatsappStoreController::class, 'destroy'])->name('product.delete');
                Route::get('/product/order', [WhatsappStoreController::class, 'productorder'])->name('product.order');
                Route::post('/order/{id}/update-status', [WhatsappStoreController::class, 'updateStatus'])->name('order.update.status');
                Route::delete('/whatsappstore/order/{id}', [WhatsappStoreController::class, 'orderdestroy'])->name('order.destroy');
                Route::get('/seo', [WhatsappStoreController::class, 'storeseo'])->name('store.seo');
                Route::post('/whatsapp-store/seo', [WhatsappStoreController::class, 'seostore'])->name('whatsapp-seo.store');
            });


            Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('process.payment');
            Route::get('/payment-paypalsuccess', [PaymentController::class, 'paypalSuccess'])->name('payment.paypalSuccess');
            Route::get('/payment-stripesuccess', [PaymentController::class, 'stripeSuccess'])->name('payment.stripeSuccess');
            Route::get('/payment-cancel', [PaymentController::class, 'paymentCancel'])->name('payment.cancel');
        });

        Route::get('/product-order', [CustomerOrderController::class, 'index'])->name('order.index');
        Route::get('/product-order/{id}', [CustomerOrderController::class, 'viewDetails'])->name('order.view');
        Route::get('/product-invoice/{id}', [CustomerOrderController::class, 'invoice'])->name('order.invoice');

        Route::group(['as' => 'wallet.', 'prefix' => 'wallet'], function () {
            Route::get('/', [WalletController::class, 'index'])->name('index');
            Route::post('/update', [WalletController::class, 'update'])->name('update');
            Route::post('mail', [WalletController::class, 'postCardToEmail'])->name('postEmail');
        });
    });
});

// user-product

Route::get('/userproduct/{id?}', [UserProductController::class, 'index'])->name('userproduct.index');
Route::post('/userproduct/store', [UserProductController::class, 'store'])->name('userproduct.store');
Route::post('/userproduct/{id}/edit/', [UserProductController::class, 'edit'])->name('userproduct.edit');
Route::put('/userproduct//update/', [UserProductController::class, 'update'])->name('userproduct.update');
Route::post('/userproduct/view/{id}', [UserProductController::class, 'view'])->name('userproduct.view');
Route::get('/userproduct/delete/{id}', [UserProductController::class, 'delete'])->name('userproduct.delete');






Route::get('/admin', function () {
    return redirect('/admin/login');
});

Route::post('exchange-contact', [CardController::class, 'contact_submit'])->name('user.card.query.submit');

Route::get('auth/{provider}', [SocialLoginController::class, 'redirectToProvider'])->name('provider.login');
Route::get('auth/{provider}/callback', [SocialLoginController::class, 'handleGoogleCallback']);

Route::get('google/contact/connect', [GoogleContactController::class, 'redirectToGoogle'])->name('google.contact.connect');
Route::get('auth/google/callback/contact', [GoogleContactController::class, 'handleGoogleCallback'])->name('google.contact.callback');
Route::get('google/contact/sync', [GoogleContactController::class, 'contactSync'])->name('google.contact.sync');

Route::get('/auth/google', [ShowContactController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [ShowContactController::class, 'handleGoogleCallback']);
Route::get('/contacts', [ShowContactController::class, 'fetchContacts'])->name('contacts');
Route::post('/card/increment-contact-saves/{id}', [CardController::class, 'incrementContactSaves']);


Route::middleware('setCardLanguage')->group(function () {
    Route::get('/cards/{card_url}', [CardPreviewController::class, 'card1'])->name('card1');

    Route::get('/{card_url}', [HomeController::class, 'getPreview'])->name('card.preview');
    Route::get('/product-preview/{id}/{slug?}', [HomeController::class, 'getProductPreview'])->name('card.product.preview');
});

// Route::get('/cs/{card_url}', [HomeController::class, 'cardScan'])->name('card.cs.preview')->middleware(['setCsCardLanguage']);
Route::get('/cs/{card_url}', [HomeController::class, 'cardScan'])->name('card.cs.preview');

Route::get('/apple-passwallet/{card_id?}', [APassController::class, 'applePassWallet'])->name('wallet.applepasswallet');
Route::get('/google-passwallet/{card_id?}', [GPassController::class, 'googlePassWallet'])->name('wallet.gpasswallet');
