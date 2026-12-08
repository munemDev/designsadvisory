<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\Designer\DashboardController as DesignerDashboard;
use App\Http\Controllers\Frontend\BriefController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\DesignerApplicationController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\LeadController;
use App\Http\Controllers\Frontend\LogoMakerController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\PortfolioController;
use App\Http\Controllers\Frontend\PricingController;
use App\Http\Controllers\Frontend\QuickBriefController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------- Marketing pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/logo-types', [PageController::class, 'logoTypes'])->name('logo-types');
Route::get('/reviews', [PageController::class, 'reviews'])->name('reviews');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/select-package', [PageController::class, 'selectPackage'])->name('select-package');
foreach (['privacy-policy', 'terms-and-conditions', 'cancellation-policy', 'refund-policy'] as $legal) {
    Route::get('/'.$legal, [PageController::class, 'legal'])->defaults('slug', $legal)->name('legal.'.$legal);
}

Route::get('/logo-design', [ServiceController::class, 'logoDesign'])->name('services.logo-design');
Route::get('/services/website-design', [ServiceController::class, 'website'])->name('services.website');
Route::get('/services/branding', [ServiceController::class, 'branding'])->name('services.branding');
Route::get('/services/logo-animation', [ServiceController::class, 'logoAnimation'])->name('services.logo-animation');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/feed', [PortfolioController::class, 'feed'])->name('portfolio.feed');
Route::get('/portfolio/{item:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');

Route::get('/designers', [DesignerApplicationController::class, 'index'])->name('designers.index');
Route::post('/designers/apply', [DesignerApplicationController::class, 'store'])->middleware('throttle:forms')->name('designers.apply');

Route::post('/contact', [LeadController::class, 'store'])->middleware('throttle:forms')->name('leads.store');

// ---------------------------------------------------------------- Online logo maker
Route::prefix('logo-maker')->name('logo-maker.')->middleware('throttle:maker')->group(function () {
    Route::get('/', [LogoMakerController::class, 'start'])->name('start');
    Route::post('/', [LogoMakerController::class, 'storeStart'])->name('start.store');
    Route::get('/preferences', [LogoMakerController::class, 'preferences'])->name('preferences');
    Route::post('/preferences', [LogoMakerController::class, 'storePreferences'])->name('preferences.store');
    Route::get('/concepts', [LogoMakerController::class, 'concepts'])->name('concepts');
    Route::get('/concepts/feed', [LogoMakerController::class, 'feed'])->name('feed');
    Route::post('/favorites', [LogoMakerController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::post('/designs', [LogoMakerController::class, 'save'])->name('designs.store');
    Route::get('/editor/{design:uuid}', [LogoMakerController::class, 'editor'])->name('editor');
    Route::put('/designs/{design:uuid}', [LogoMakerController::class, 'update'])->name('designs.update');
    Route::get('/mockups/{design:uuid}', [LogoMakerController::class, 'mockups'])->name('mockups');
    Route::get('/packages/{design:uuid}', [LogoMakerController::class, 'packages'])->name('packages');
    Route::get('/designs/{design:uuid}/preview.svg', [LogoMakerController::class, 'preview'])->name('designs.preview');
    Route::get('/designs/{design:uuid}/download/{format}', [LogoMakerController::class, 'download'])->whereIn('format', ['svg', 'png'])->name('designs.download');
    Route::get('/fonts.css', [LogoMakerController::class, 'fontsCss'])->name('fonts');
});

// ---------------------------------------------------------------- Custom design brief
Route::get('/brief', [QuickBriefController::class, 'show'])->name('quick-brief');
Route::post('/brief/send', [QuickBriefController::class, 'store'])->middleware('throttle:forms')->name('quick-brief.store');
Route::get('/brief/thank-you/{brief:uuid}', [QuickBriefController::class, 'thanks'])->name('quick-brief.thanks');
Route::permanentRedirect('/start-your-logo', '/brief');
Route::get('/custom-logo-design', [BriefController::class, 'landing'])->name('brief.landing');
Route::prefix('brief')->name('brief.')->group(function () {
    Route::post('/', [BriefController::class, 'create'])->middleware('throttle:forms')->name('create');
    Route::get('/{brief:uuid}/step/{step}', [BriefController::class, 'step'])->whereNumber('step')->name('step');
    Route::post('/{brief:uuid}/step/{step}', [BriefController::class, 'saveStep'])->whereNumber('step')->middleware('throttle:maker')->name('step.save');
    Route::get('/{brief:uuid}/skip', [BriefController::class, 'skip'])->name('skip');
    Route::post('/{brief:uuid}/skip', [BriefController::class, 'storeSkip'])->middleware('throttle:forms')->name('skip.store');
    Route::get('/{brief:uuid}/review', [BriefController::class, 'review'])->name('review');
    Route::post('/{brief:uuid}/submit', [BriefController::class, 'submit'])->middleware('throttle:forms')->name('submit');
    Route::get('/{brief:uuid}/thank-you', [BriefController::class, 'thanks'])->name('thanks');
});

// ---------------------------------------------------------------- Checkout & payments
Route::get('/checkout/{package:slug}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{package:slug}', [CheckoutController::class, 'store'])->middleware('throttle:checkout')->name('checkout.store');
Route::get('/orders/{order:reference}/confirmation', [CheckoutController::class, 'confirmation'])->middleware('signed')->name('checkout.confirmation');
Route::get('/payment/{order:reference}/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/{order:reference}/failed', [PaymentController::class, 'failed'])->name('payment.failed');
Route::post('/webhooks/payments/{driver}', [PaymentController::class, 'webhook'])->name('payment.webhook');

// ---------------------------------------------------------------- Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:forms');
    Route::get('/forgot-password', [PasswordController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'email'])->middleware('throttle:forms')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'update'])->middleware('throttle:forms')->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'send'])->middleware('throttle:6,1')->name('verification.send');
});

// ---------------------------------------------------------------- Customer portal
Route::prefix('account')->name('account.')->middleware(['auth'])->group(function () {
    Route::get('/', [Customer\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/designs', [Customer\DesignController::class, 'index'])->name('designs');
    Route::delete('/designs/{design:uuid}', [Customer\DesignController::class, 'destroy'])->name('designs.destroy');
    Route::get('/briefs', [Customer\BriefController::class, 'index'])->name('briefs');
    Route::get('/orders', [Customer\OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order:reference}', [Customer\OrderController::class, 'show'])->name('orders.show');
    Route::get('/downloads/{asset}', [Customer\DownloadController::class, 'show'])->middleware('signed')->name('downloads.show');
    Route::get('/profile', [Customer\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [Customer\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [Customer\ProfileController::class, 'password'])->name('profile.password');
    Route::get('/support', [Customer\SupportController::class, 'index'])->name('support');
    Route::post('/support', [Customer\SupportController::class, 'store'])->middleware('throttle:forms')->name('support.store');
});

Route::prefix('designer')->name('designer.')->middleware(['auth', 'role:designer'])->group(function () {
    Route::get('/', [DesignerDashboard::class, 'index'])->name('dashboard');
    Route::get('/orders/{order:reference}', [DesignerDashboard::class, 'show'])->name('orders.show');
});

// ---------------------------------------------------------------- SEO utilities
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

require __DIR__.'/legacy.php';
