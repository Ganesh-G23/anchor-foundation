<?php

use App\Http\Controllers\AuthenticationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\BlogController;
use App\Http\Controllers\admin\BlogImageController;
use App\Http\Controllers\admin\NewsController;
use App\Http\Controllers\admin\NewsImageController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\ManageOtherCategoryController;
use App\Http\Controllers\admin\EventImageController;
use App\Http\Controllers\admin\EventController;
use App\Http\Controllers\admin\CauseController;
use App\Http\Controllers\admin\CauseImageController;
use App\Http\Controllers\admin\VideoController;
use App\Http\Controllers\admin\GalleryController;
use App\Http\Controllers\admin\TeamImageController;
use App\Http\Controllers\admin\TeamController;
use App\Http\Controllers\admin\RaiseFundController;
use App\Http\Controllers\admin\BooksController;
use App\Http\Controllers\admin\HowItWorkController;
use App\Http\Controllers\admin\FaqController;
use App\Http\Controllers\admin\TestimonialController;
use App\Http\Controllers\admin\PrivacyPolicyController;
use App\Http\Controllers\admin\TermsConditionController;
use App\Http\Controllers\admin\ContactDetailsController;
use App\Http\Controllers\admin\ManageFooterController;
use App\Http\Controllers\admin\AboutUsController;
use App\Http\Controllers\admin\NewsletterController;
use App\Http\Controllers\admin\PartnerController;
use App\Http\Controllers\admin\GreetingCardController;
use App\Http\Controllers\admin\MakeAHafizController;
use App\Http\Controllers\admin\MakeATajweedController;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\admin\SeoSettingController;
use App\Http\Controllers\admin\BannerSettingController;
use App\Http\Controllers\admin\UserController;
use App\Http\Middleware\CheckPermission;

// Authentication

Route::prefix('public')->group(function () {
    Route::post('authenticate', [AuthenticationController::class, 'authenticate']);
    Route::post('/send-otp', [OTPController::class, 'sendOTP']);
    Route::post('/sendotp', [OTPController::class, 'newSignUpOTP']);
    Route::post('/verify-otp', [OTPController::class, 'verifyOTP']);
    Route::post('/verifyotp', [OTPController::class, 'verifySignupOTP']);

    // Banner Setting
    Route::get('/banner-cause', [BannerSettingController::class, 'getBannerCause']);

    //SEO
    Route::get('/seo-settings', [SeoSettingController::class, 'index']);
    Route::get('/seo-settings/{slug}', [SeoSettingController::class, 'show']);

    // Public Fundraisers
    Route::get('raised-requests', [RaiseFundController::class, 'index']);
    Route::post('raised-request', [RaiseFundController::class, 'store']);
    Route::delete('raised-request/{id}', [RaiseFundController::class, 'destroy']);

    // Public routes
    Route::post('/register', [UserProfileController::class, 'userRegisteration']);
    Route::post('/signup', [UserProfileController::class, 'userSignUp']);
    Route::post('/signin', [UserProfileController::class, 'customerLogin']);
    Route::post('/send-otp', [UserProfileController::class, 'sendSignUpOtp']);
    Route::post('/sendotp', [UserProfileController::class, 'sendOtp']);
    Route::post('/verify-otp', [UserProfileController::class, 'verifyOtp']);
    Route::post('/reset', [UserProfileController::class, 'resetPassword']);

    //create cause
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('causeimage', [CauseImageController::class, 'store']);
        Route::post('causes', [CauseController::class, 'storeByCustomer']);
        Route::get('mycauses', [CauseController::class, 'myCauses']);
        Route::get('campaign/{id}', [CauseController::class, 'showCampaign']);
        // Route::get('cause/{slug}', [CauseController::class, 'showBySlug']);
        Route::put('/user/{id}', [UserProfileController::class, 'update']);
        Route::get('/user/{id}', [UserProfileController::class, 'show']);
    });
    // Route::post('causeimage', [CauseImageController::class, 'store']);
    // Route::post('causes', [CauseController::class, 'storeByCustomer']);

    // Protected routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [UserProfileController::class, 'userLogout']);
    });


    // Public Newsletter
    Route::post('/newsletter', [NewsletterController::class, 'store']);

    Route::get('/search', [SearchController::class, 'search']);

    // Public Greeting Cards
    Route::get('cards', [GreetingCardController::class, 'index']);
    Route::post('card/download/{id}', [GreetingCardController::class, 'incrementDownload']);
    Route::post('card/share/{id}', [GreetingCardController::class, 'incrementShare']);

    // Public APIs for Frontend Users
    Route::get('news', [NewsController::class, 'index']);
    Route::get('news/{slug}', [NewsController::class, 'showBySlug']);
    Route::get('news/latest', [NewsController::class, 'latestNews']);

    Route::get('blogs', [BlogController::class, 'index']);
    Route::get('blog/{slug}', [BlogController::class, 'showBySlug']);
    Route::get('blogs/search', [BlogController::class, 'searchBlogs']);
    Route::get('limitedBlogs', [BlogController::class, 'limitedBlogs']);

    Route::get('events', [EventController::class, 'index']);
    Route::get('event/{slug}', [EventController::class, 'showBySlug']);
    Route::get('limitedEvents', [EventController::class, 'limitedEvents']);

    Route::get('causes', [CauseController::class, 'index']);
    Route::get('cause/{slug}', [CauseController::class, 'showBySlug']);
    Route::get('limitedCauses', [CauseController::class, 'limitedCauses']);

    Route::get('fbooks', [BooksController::class, 'index']);
    Route::get('fbooks/{id}', [BooksController::class, 'show']);

    Route::get('videos', [VideoController::class, 'index']);
    Route::get('video/{id}', [VideoController::class, 'show']);

    Route::get('faqs', [FaqController::class, 'index']);
    Route::get('fetch-gallery-images', [GalleryController::class, 'fetchGalleryImages']);

    Route::get('testimonials', [TestimonialController::class, 'index']);

    Route::get('privacy-policy', [PrivacyPolicyController::class, 'index']);

    Route::get('terms-condition', [TermsConditionController::class, 'index']);

    Route::get('contact-details', [ContactDetailsController::class, 'index']);
    Route::get('footer-details', [ManageFooterController::class, 'index']);

    Route::get('about-us', [AboutUsController::class, 'index']);

    Route::get('partners', [PartnerController::class, 'index']);

    Route::get('greeting-cards', [GreetingCardController::class, 'index']);
    Route::get('greeting-cards/{id}', [GreetingCardController::class, 'show']);

    Route::post('/donation/qr-payment', [DonationController::class, 'generateQrCodePayment']);

    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('ocategories', [ManageOtherCategoryController::class, 'index']);
    Route::get('how-it-works', [HowItWorkController::class, 'index']);

    Route::get('teams', [TeamController::class, 'index']);
    Route::get('team/{id}', [TeamController::class, 'show']);

    // Make a hafiz
    Route::get('make-hafiz', [MakeAHafizController::class, 'index']);
    Route::get('make-tajweed', [MakeATajweedController::class, 'index']);
});

//Backedn routes

Route::post('/admin/login', [AuthenticationController::class, 'authenticate'])->withoutMiddleware(['verify_csrf_token']);
Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::post('/admin/logout', [AuthenticationController::class, 'logout']);

    // Admin has access to everything
    Route::middleware(['permission:dashboard'])
        ->group(function () {
            //Protected routes
            Route::get('dashboard', [DashboardController::class, 'getDashboardData']);
            Route::post('logout', [AuthenticationController::class, 'logout']);
        });

    // User Routes
    Route::middleware(['permission:user'])
        ->group(function () {
            Route::get('users', [UserController::class, 'index']);
            Route::post('user', [UserController::class, 'store']);
            Route::delete('user/{id}', [UserController::class, 'destroy']);
        });
    // banner setting
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/banner-cause', [BannerSettingController::class, 'getBannerCause']);
            Route::post('/banner-cause', [BannerSettingController::class, 'updateBannerCause']);
        });
    // SEO Settings
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/seo-settings', [SeoSettingController::class, 'index']);
            Route::get('/seo-settings/{slug}', [SeoSettingController::class, 'show']);
            Route::post('/seo-settings', [SeoSettingController::class, 'store']);
            Route::delete('/seo-settings/{slug}', [SeoSettingController::class, 'destroy']);
        });
    // Blog Routes
    Route::middleware(['permission:blogs'])
        ->group(function () {
            Route::post('blog', [BlogController::class, 'store']);
            Route::get('blogs', [BlogController::class, 'index']);
            Route::get('blog/{id}', [BlogController::class, 'show']);
            Route::put('blog/{id}', [BlogController::class, 'update']);
            Route::delete('blog/{id}', [BlogController::class, 'destroy']);

            Route::post('blogimage', [BlogImageController::class, 'store']);
        });
    // News Routes
    Route::middleware(['permission:news'])
        ->group(function () {
            Route::post('news', [NewsController::class, 'store']);
            Route::get('news', [NewsController::class, 'index']);
            Route::put('news/{id}', [NewsController::class, 'update']);
            Route::get('news/{id}', [NewsController::class, 'show']);
            Route::delete('news/{id}', [NewsController::class, 'destroy']);
            Route::post('newsimage', [NewsImageController::class, 'store']);
        });
    // Category
    Route::middleware(['permission:category'])
        ->group(function () {
            Route::get('categories', [CategoryController::class, 'index']);
            Route::post('categories', [CategoryController::class, 'store']);
            Route::put('categories/{id}', [CategoryController::class, 'update']);
            Route::delete('categories/{id}', [CategoryController::class, 'destroy']);
        });
    // Other Category
    Route::middleware(['permission:othercategory'])
        ->group(function () {
            Route::get('ocategories', [ManageOtherCategoryController::class, 'index']);
            Route::post('ocategories', [ManageOtherCategoryController::class, 'store']);
            Route::put('ocategories/{id}', [ManageOtherCategoryController::class, 'update']);
            Route::delete('ocategories/{id}', [ManageOtherCategoryController::class, 'destroy']);
        });
    // Event
    Route::middleware(['permission:events'])
        ->group(function () {
            Route::post('eventimage', [EventImageController::class, 'store']);
            Route::get('events', [EventController::class, 'index']);
            Route::get('event/{id}', [EventController::class, 'show']);
            Route::post('event', [EventController::class, 'store']);
            Route::put('event/{id}', [EventController::class, 'update']);
            Route::delete('event/{id}', [EventController::class, 'destroy']);
        });
    // Cause
    Route::middleware(['permission:causes'])
        ->group(function () {
            Route::post('causeimage', [CauseImageController::class, 'store']);
            Route::get('causes', [CauseController::class, 'getAllforAdmin']);
            Route::get('cause/{id}', [CauseController::class, 'show']);
            Route::post('cause', [CauseController::class, 'storeByAdmin']);
            Route::put('cause/{id}', [CauseController::class, 'update']);
            Route::delete('cause/{id}', [CauseController::class, 'destroy']);
        });
    // Video
    Route::middleware(['permission:videos'])
        ->group(function () {
            Route::get('videos', [VideoController::class, 'index']);
            Route::get('video/{id}', [VideoController::class, 'show']);
            Route::post('video', [VideoController::class, 'store']);
            Route::put('video/{id}', [VideoController::class, 'update']);
            Route::delete('video/{id}', [VideoController::class, 'destroy']);
        });
    // Gallery
    Route::middleware(['permission:gallery'])
        ->group(function () {
            Route::put('galleries/{id}', [GalleryController::class, 'update']);
            Route::post('gallery', [GalleryController::class, 'store']);
            Route::get('fetch-gallery-images', [GalleryController::class, 'fetchGalleryImages']);
            Route::delete('delete-gallery-image/{id}', [GalleryController::class, 'deleteImage']);
            Route::get('gallery/{id}', [GalleryController::class, 'show']); // Add this route to fetch a single gallery
        });

    // Team Members
    Route::middleware(['permission:team'])
        ->group(function () {
            Route::post('teamimage', [TeamImageController::class, 'store']);
            Route::get('teams', [TeamController::class, 'index']);
            Route::get('team/{id}', [TeamController::class, 'show']);
            Route::post('team', [TeamController::class, 'store']);
            Route::put('team/{id}', [TeamController::class, 'update']);
            Route::delete('team/{id}', [TeamController::class, 'destroy']);
        });
    //Books BooksController
    Route::middleware(['permission:books'])
        ->group(function () {
            Route::get('books', [BooksController::class, 'index']);
            Route::get('book/{id}', [BooksController::class, 'show']);
            Route::post('book', [BooksController::class, 'store']);
            Route::put('book/{id}', [BooksController::class, 'update']);
            Route::delete('book/{id}', [BooksController::class, 'destroy']);
        });
    // How It Works
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('how-it-works', [HowItWorkController::class, 'index']);
            Route::put('how-it-works/{id}', [HowItWorkController::class, 'update']);
        });
    // FaQ
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/faqs', [FaqController::class, 'index']);
            Route::get('/faqs/{id}', [FaqController::class, 'show']);
            Route::post('/faqs', [FaqController::class, 'store']);
            Route::put('/faqs/{id}', [FaqController::class, 'update']);
            Route::delete('/faqs/{id}', [FaqController::class, 'destroy']);
        });
    // Testimonials
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/testimonials', [TestimonialController::class, 'index']);
            Route::get('/testimonial/{id}', [TestimonialController::class, 'show']);
            Route::post('/testimonial', [TestimonialController::class, 'store']);
            Route::put('/testimonial/{id}', [TestimonialController::class, 'update']);
            Route::delete('/testimonial/{id}', [TestimonialController::class, 'destroy']);
        });
    // Privacy Policy
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/privacy-policy', [PrivacyPolicyController::class, 'index']);
            Route::put('/privacy-policy', [PrivacyPolicyController::class, 'update']);
        });
    // Terms & Conditions
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/terms-condition', [TermsConditionController::class, 'index']);
            Route::put('/terms-condition', [TermsConditionController::class, 'update']);
        });
    // Contact Details
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/contact-details', [ContactDetailsController::class, 'index']);
            Route::put('/contact-details', [ContactDetailsController::class, 'update']);
        });
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/update-footer', [ManageFooterController::class, 'index']);
            Route::put('/update-footer', [ManageFooterController::class, 'update']);
        });
    // About Us
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/about-us', [AboutUsController::class, 'index']);
            Route::put('/about-us', [AboutUsController::class, 'update']);
        });
    // Make a hafiz
    Route::middleware(['permission:causes'])
        ->group(function () {
            Route::get('/make-hafiz', [MakeAHafizController::class, 'index']);
            Route::put('/make-hafiz', [MakeAHafizController::class, 'update']);
        });
    // Make a tajweed
    Route::middleware(['permission:causes'])
        ->group(function () {
            Route::get('/make-tajweed', [MakeATajweedController::class, 'index']);
            Route::put('/make-tajweed', [MakeATajweedController::class, 'update']);
        });
    // Newsletter
    Route::middleware(['permission:newsletter'])
        ->group(function () {
            Route::get('/subscriptions-list', [NewsletterController::class, 'index']);
        });
    // Partners
    Route::middleware(['permission:site_settings'])
        ->group(function () {
            Route::get('/partners', [PartnerController::class, 'index']);
            Route::post('/partners', [PartnerController::class, 'store']);
            Route::put('/partners/{id}', [PartnerController::class, 'update']);
            Route::delete('/partners/{id}', [PartnerController::class, 'destroy']);
        });
    // Greeting Cards
    Route::middleware(['permission:greetings'])
        ->group(function () {

            Route::post('greeting-cards/store', [GreetingCardController::class, 'store']); // Add new card
            Route::get('greeting-cards', [GreetingCardController::class, 'index']); // Fetch all cards
            Route::get('greeting-card/{cardId}', [GreetingCardController::class, 'show']); // Fetch single card
            Route::put('greeting-card/update/{cardId}', [GreetingCardController::class, 'update']); // Update card
            Route::delete('greeting-card/delete/{id}', [GreetingCardController::class, 'destroy']); // Delete card
            Route::delete('greeting-cards/{id}/delete-image', [GreetingCardController::class, 'deleteImage']);
        });
    // Donation Routes
    Route::middleware(['permission:donations'])
        ->group(function () {
            Route::get('/donations', [DonationController::class, 'index']);
            Route::get('/donation/{id}', [DonationController::class, 'show']);
            Route::post('/donation', [DonationController::class, 'store']);
            Route::put('/donation/{id}', [DonationController::class, 'update']);
            Route::delete('/donation/{id}', [DonationController::class, 'destroy']);
        });
});
