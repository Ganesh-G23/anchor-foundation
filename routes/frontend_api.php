<?php

use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\CauseApplicationController;
use App\Http\Controllers\Frontend\CommonController;
use App\Http\Controllers\Frontend\EntityRegistrationController;
use App\Http\Controllers\Frontend\ProgramController;
use App\Http\Controllers\Frontend\CauseController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\ContactEnquiryController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\WebBannerController;
use App\Http\Controllers\Frontend\WebOurInitiativeController;
use App\Http\Controllers\Frontend\DonationController;
use App\Http\Controllers\Frontend\WebVolunteerController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\WebProjectController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\BookController;
use App\Http\Controllers\Frontend\CauseUtilizationController;
use App\Http\Controllers\Frontend\WebPartnerController;
use App\Http\Controllers\Frontend\WebTestimonialController;
use App\Http\Controllers\Frontend\WebAboutUsController;
use App\Http\Controllers\Frontend\WebGalleryController;
use App\Http\Controllers\Frontend\ImpactController;
use App\Http\Controllers\Frontend\AdditionalDonationController;
use App\Http\Controllers\Frontend\WebDonationUtilizationController;
use App\Http\Controllers\Frontend\ProfileController;
use Illuminate\Http\Request;
use App\Http\Controllers\Frontend\ZakatCalculatorController;
use App\Http\Controllers\Frontend\WebDownloadController;
use Illuminate\Support\Facades\Route;

Route::prefix('common')->group(function () {
    Route::post('/upload-files', [CommonController::class, 'uploadFiles']);
    Route::get('/entity-types', [CommonController::class, 'entityTypes']);
    Route::get('/document-types', [CommonController::class, 'documentTypes']);
    Route::get('/organization-types', [CommonController::class, 'organizationTypes']);
    Route::get('/cause-categories', [CommonController::class, 'causeCategories']);
    Route::get('/blog-categories', [CommonController::class, 'blogCategoriesList']);
    Route::get('/emergency-categories', [CommonController::class, 'emergencyCategories']);
    Route::get('/news-categories', [CommonController::class, 'newsCategoriesList']);
    Route::get('/news-tags', [CommonController::class, 'newsTagsList']);
    Route::get('/blog-tags', [CommonController::class, 'blogTagsList']);
    Route::get('/donation-type-list', [CommonController::class, 'donationTypeList']);
    Route::get('/payment-type-list', [CommonController::class, 'paymentTypeList']);
    Route::get('/my-cause-categories', [CommonController::class, 'myCauseCategories'])->middleware('auth:entity');
    Route::get('/website-settings', [CommonController::class, 'websiteSettings']);
    Route::get('/download-category-list', [CommonController::class, 'downloadCategoryList']);
});

// Entity Registration Wizard Routes
Route::prefix('entity-registration')->group(function () {
    Route::post('/send-email-otp', [EntityRegistrationController::class, 'sendEmailOtp']);
    Route::post('/verify-email-otp', [EntityRegistrationController::class, 'verifyEmailOtp']);
    Route::post('/send-mobile-otp', [EntityRegistrationController::class, 'sendMobileOtp']);
    Route::post('/verify-mobile-otp', [EntityRegistrationController::class, 'verifyMobileOtp']);

    // Step 1: Entity Type Selection
    Route::post('/step1', [EntityRegistrationController::class, 'step1']);

    // Step 2
    Route::post('/step2-individual', [EntityRegistrationController::class, 'step2Individual']);
    Route::post('/step2-non-individual', [EntityRegistrationController::class, 'step2NonIndividual']);

    // Step 3
    Route::post('/step3-individual', [EntityRegistrationController::class, 'step3Individual']);
    Route::post('/step3-non-individual', [EntityRegistrationController::class, 'step3NonIndividual']);

    // Step 4: Bank Account Details
    Route::post('/step4', [EntityRegistrationController::class, 'step4']);

    // Step 5: Category Selection (for individuals only)
    Route::post('/step5', [EntityRegistrationController::class, 'step5']);

    // Status and Resume
    Route::get('/status/{session_token}', [EntityRegistrationController::class, 'getStatus']);
    Route::get('get', [EntityRegistrationController::class, 'registrationEntityDetails']);

    Route::post('/update-details', [EntityRegistrationController::class, 'updateDetails'])->middleware('auth:entity');
});

Route::prefix('profile')->group(function () {
    Route::post('/update-step2', [ProfileController::class, 'updateStep2'])->middleware('auth:entity');
    Route::post('/update-step3', [ProfileController::class, 'updateStep3'])->middleware('auth:entity');
    Route::post('/update-step4', [ProfileController::class, 'updateStep4'])->middleware('auth:entity');
});

Route::prefix('auth')->group(function () {
    Route::post('/send-otp', [AuthController::class, 'sendOtp']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:entity');
    Route::post('/google-login', [AuthController::class, 'googleLogin']);
});

Route::middleware(['auth:entity'])->group(function () {
    Route::prefix('cause-application')->group(function () {
        Route::get('/', [CauseApplicationController::class, 'index']);
        Route::post('/', [CauseApplicationController::class, 'store']);
        Route::get('/{id}', [CauseApplicationController::class, 'show']);
    });
});

Route::prefix('program')->group(function () {
    Route::get('/', [ProgramController::class, 'programList']);
    Route::get('/{id}', [ProgramController::class, 'programShow']);
});

Route::prefix('newsletter')->group(function () {
    Route::post('/', [NewsletterController::class, 'saveNewsletter']);
});

Route::prefix('causes')->group(function () {
    Route::get('/', [CauseController::class, 'index']);
    Route::get('donorlist', [CauseController::class, 'donorList']);
    Route::get('/{slug}', [CauseController::class, 'show']);
    // Route::post('/{id}/donate', [CauseController::class, 'initiateDonation']);
    // Route::post('/verify-razorpay-order', [CauseController::class, 'verifyRazorpayOrder']);
});

Route::prefix('contactus')->group(function () {
    Route::get('get', [ContactEnquiryController::class, 'contactDetails']);
    Route::post('save', [ContactEnquiryController::class, 'saveContactEnquiry']);
    Route::get('/', [ContactEnquiryController::class, 'contactDetailList']);
});

Route::prefix('pages')->group(function () {
    Route::get('get', [PageController::class, 'getPages']);
});

Route::prefix('cause-utilization')->group(function () {
    Route::post('/', [WebDonationUtilizationController::class, 'store']);
    Route::get('/', [WebDonationUtilizationController::class, 'list']);
    Route::get('/{id}', [WebDonationUtilizationController::class, 'get']);
});

// Test route for PDF generation


Route::prefix('ourinitiatives')->group(function () {
    Route::get('/{slug}', [WebOurInitiativeController::class, 'getOurInitiative']);
    Route::get('/', [WebOurInitiativeController::class, 'ourInitiativesList']);
    // Route::post('/{id}/donate', [WebOurInitiativeController::class, 'initiativeDonation']);
    // Route::post('/verify-razorpay-order', [WebOurInitiativeController::class, 'verifyRazorpayOrder']);
});

Route::prefix('donations')->group(function () {
    Route::post('/initiate', [DonationController::class, 'initiateDonation']);
    Route::post('/verify-razorpay-order', [DonationController::class, 'verifyRazorpayOrder']);
    Route::post('/verify-cashfree-order', [DonationController::class, 'verifyCashfreeOrder']);
    Route::get('/{id}', [DonationController::class, 'getDonation']);
});

Route::prefix('news')->group(function () {
    Route::get('/', [NewsController::class, 'index']);
    Route::get('/list', [NewsController::class, 'list']);
    Route::get('/{slug}', [NewsController::class, 'get']);
});

Route::prefix('blog')->group(function () {
    Route::get('/', [BlogController::class, 'index']);
    Route::get('/list', [BlogController::class, 'list']);
    Route::get('/{slug}', [BlogController::class, 'get']);
});

Route::prefix('event')->group(function () {
    Route::get('/list', [EventController::class, 'list']);
    Route::get('/{slug}', [EventController::class, 'get']);
});

Route::prefix('partner')->group(function () {
    Route::get('/list', [WebPartnerController::class, 'list']);
});

Route::prefix('testimonial')->group(function () {
    Route::get('/list', [WebTestimonialController::class, 'list']);
});

Route::prefix('download')->group(function () {
    Route::get('/list', [WebDownloadController::class, 'list']);
});

Route::prefix('about-us')->group(function () {
    Route::get('/', [WebAboutUsController::class, 'index']);
});

Route::prefix('founder')->group(function () {
    Route::get('/', [WebAboutUsController::class, 'founder']);
});

Route::prefix('members')->group(function () {
    Route::get('/', [WebAboutUsController::class, 'members']);
    Route::get('/{id}', [WebAboutUsController::class, 'getMembers']);
});

Route::prefix('event')->group(function () {
    Route::get('/list', [EventController::class, 'list']);
    Route::get('/{slug}', [EventController::class, 'get']);
});

Route::prefix('volunteer')->group(function () {
    Route::get('/', [WebVolunteerController::class, 'list']);
    Route::post('/enquiry', [WebVolunteerController::class, 'enquiry']);
    Route::get('/{slug}', [WebVolunteerController::class, 'get']);
    Route::post('/enquiry', [WebVolunteerController::class, 'enquiry']);
});

Route::prefix('impact')->group(function () {
    Route::post('/completion-detail', [ImpactController::class, 'completionDetails']);
    Route::get('/completion-detail/{id}', [ImpactController::class, 'completionDetail']);
    Route::get('/overview', [ImpactController::class, 'impactCount']);
    Route::get('/list', [ImpactController::class, 'impactList']);
    Route::get('/project-list', [ImpactController::class, 'impactProjectsList']);
    Route::get('/detail/{id}', [ImpactController::class, 'publicDetail']);
    Route::get('/', [ImpactController::class, 'impactShow']);
    Route::get('/{id}', [ImpactController::class, 'show']);
});

Route::prefix('projects')->group(function () {
    Route::get('/', [WebProjectController::class, 'list']);
    Route::get('/{slug}', [WebProjectController::class, 'get']);
});

Route::prefix('galleries')->group(function () {
    Route::get('/', [WebGalleryController::class, 'list']);
    Route::get('/{id}', [WebGalleryController::class, 'show']);
});

Route::prefix('book')->group(function () {
    Route::get('/', [BookController::class, 'index']);
    Route::get('/list', [BookController::class, 'list']);
    Route::get('/{slug}', [BookController::class, 'get']);
});

Route::prefix('zakat')->group(function () {
    Route::get('/rates', [ZakatCalculatorController::class, 'zakatRates']);
    Route::post('/calculator', [ZakatCalculatorController::class, 'calculateZakat']);
});

Route::prefix('about-us')->group(function () {
    Route::get('/', [WebAboutUsController::class, 'index']);
});

Route::prefix('additional-donation')->group(function () {
    Route::get('/', [AdditionalDonationController::class, 'getAdditionalDonation']);
});
Route::get('home', [HomeController::class, 'index']);
Route::get('banner', [WebBannerController::class, 'bannerList']);
