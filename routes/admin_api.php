<?php

use App\Http\Controllers\AdminNew\AuthController;
use App\Http\Controllers\AdminNew\BannerController;
use App\Http\Controllers\AdminNew\BlogCategoryController;
use App\Http\Controllers\AdminNew\BookCategoryController;
use App\Http\Controllers\AdminNew\BookAuthorController;
use App\Http\Controllers\AdminNew\BookTagController;
use App\Http\Controllers\AdminNew\BookController;
use App\Http\Controllers\AdminNew\EventCategoryController;
use App\Http\Controllers\AdminNew\EventTagController;
use App\Http\Controllers\AdminNew\EventController;
use App\Http\Controllers\AdminNew\BlogController;
use App\Http\Controllers\AdminNew\BlogTagController;
use App\Http\Controllers\AdminNew\CauseApplicationController;
use App\Http\Controllers\AdminNew\CauseSettlementController;
use App\Http\Controllers\AdminNew\CommonController;
use App\Http\Controllers\AdminNew\RoleController;
use App\Http\Controllers\AdminNew\UserController;
use App\Http\Controllers\AdminNew\OurInitiativeController;
use App\Http\Controllers\AdminNew\EntityRegistrationController;
use App\Http\Controllers\AdminNew\MasterController;
use App\Http\Controllers\AdminNew\ProgramController;
use App\Http\Controllers\AdminNew\NewsController;
use App\Http\Controllers\AdminNew\NewsCategoryController;
use App\Http\Controllers\AdminNew\NewsTagController;
use App\Http\Controllers\AdminNew\InitiativesExpenseController;
use App\Http\Controllers\AdminNew\PagesController;
use App\Http\Controllers\AdminNew\ContactUsController;
use App\Http\Controllers\AdminNew\DonationController;
use App\Http\Controllers\AdminNew\NewsAuthorController;
use App\Http\Controllers\AdminNew\OrderController;
use App\Http\Controllers\AdminNew\SpecialCategoryController;
use App\Http\Controllers\AdminNew\VolunteerController;
use App\Http\Controllers\AdminNew\ProjectController;
use App\Http\Controllers\AdminNew\ProjectCategoryController;
use App\Http\Controllers\AdminNew\MarketingExpenseController;
use App\Http\Controllers\AdminNew\DonorController;
use App\Http\Controllers\AdminNew\DashboardController;
use App\Http\Controllers\AdminNew\SeoSettingController;
use App\Http\Controllers\AdminNew\DonationUtilizationController;
use App\Http\Controllers\AdminNew\PartnerController;
use App\Http\Controllers\AdminNew\TestimonialController;
use App\Http\Controllers\AdminNew\AdditionalDonationController;
use App\Http\Controllers\Frontend\HomeSettingController;
use App\Http\Controllers\AdminNew\AboutUsController;
use App\Http\Controllers\AdminNew\ZakatRatesController;
use App\Http\Controllers\AdminNew\CauseExpenseController;
use App\Http\Controllers\AdminNew\Impactcontroller;
use App\Http\Controllers\AdminNew\NewsletterController;
use App\Http\Controllers\AdminNew\GalleryController;
use App\Http\Controllers\AdminNew\DownloadCategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::get('me', [AuthController::class, 'me'])->middleware('auth:admin');
});

Route::middleware(['auth:admin'])->group(function () {
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::post('/', [UserController::class, 'save']);
        Route::delete('/{id}', [UserController::class, 'delete']);
    });

    Route::prefix('roles')->group(function () {
        Route::get('/', [RoleController::class, 'index']);
        Route::get('/{id}', [RoleController::class, 'show']);
        Route::post('/', [RoleController::class, 'save']);
        Route::delete('/{id}', [RoleController::class, 'delete']);
    });

    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'list']);
    });

    Route::prefix('common')->group(function () {
        Route::post('/upload-files', [CommonController::class, 'uploadFiles']);
        Route::get('/modules', [CommonController::class, 'modules']);
        Route::get('/permissions', [CommonController::class, 'permissions']);
        Route::get('/roles', [CommonController::class, 'roles']);
        Route::get('/entity-types', [CommonController::class, 'entityTypes']);
        Route::get('/entity-registration-statuses', [CommonController::class, 'entityRegistrationStatuses']);
        Route::get('/cause-application-statuses', [CommonController::class, 'causeApplicationStatuses']);
        Route::get('/emergency-categories', [CommonController::class, 'emergencyCategories']);
        Route::get('/organization-types', [CommonController::class, 'organizationTypes']);
        Route::get('/cause-application-list', [CommonController::class, 'causeApplicationList']);
        Route::get('/cause-category-list', [CommonController::class, 'causeCategoryList']);
        Route::get('/project-category-list', [CommonController::class, 'projectCategoryList']);
        Route::get('/news-categorylist', [CommonController::class, 'newsCategoryList']);
        Route::get('/news-taglist', [CommonController::class, 'newsTagList']);
        Route::get('/news-authorlist', [CommonController::class, 'newsAuthorList']);
        Route::get('/blog-categorylist', [CommonController::class, 'blogCategoryList']);
        Route::get('/blog-taglist', [CommonController::class, 'blogTagList']);
        Route::get('/blog-taglist', [CommonController::class, 'blogTagList']);
        Route::get('/initiative-list', [CommonController::class, 'initiativeList']);
        Route::get('/special-categories', [CommonController::class, 'specialCategories']);
        Route::get('/banner-types', [CommonController::class, 'bannerTypes']);
        Route::get('/book-category-list', [CommonController::class, 'bookCategoryList']);
        Route::get('/book-tag-list', [CommonController::class, 'bookTagList']);
        Route::get('/book-author-list', [CommonController::class, 'bookAuthorList']);
        Route::get('/event-category-list', [CommonController::class, 'eventCategoryList']);
        Route::get('/event-tag-list', [CommonController::class, 'eventTagList']);
        Route::get('/project-list', [CommonController::class, 'projectList']);
        Route::get('/donation-type-list', [CommonController::class, 'donationTypeList']);
        Route::get('/payment-type-list', [CommonController::class, 'paymentTypeList']);
        Route::get('/donation-campaign-list', [CommonController::class, 'donationCampaignList']);
    });

    Route::prefix('entity-registration')->group(function () {
        Route::get('/', [EntityRegistrationController::class, 'index']);
        Route::get('/{id}', [EntityRegistrationController::class, 'show']);
        Route::post('/update-status', [EntityRegistrationController::class, 'updateStatus']);
        Route::post('/update-bank-status', [EntityRegistrationController::class, 'updateBankStatus']);
        Route::post('/update-document-status', [EntityRegistrationController::class, 'updateDocumentStatus']);
        Route::get('/overview/{id}', [EntityRegistrationController::class, 'overview']);
        Route::post('/update-details', [EntityRegistrationController::class, 'updateDetail']);
    });

    Route::prefix('cause-application')->group(function () {
        Route::get('/', [CauseApplicationController::class, 'index']);
        Route::post('/save', [CauseApplicationController::class, 'causeApplicationSave']);
        Route::get('/{id}', [CauseApplicationController::class, 'show']);
        Route::post('/update-status', [CauseApplicationController::class, 'updateStatus']);
        Route::post('/update-publish-status', [CauseApplicationController::class, 'updatePublishStatus']);
        Route::post('/updatecause-status', [CauseApplicationController::class, 'updateCauseStatus']);
        Route::post('/update-detail', [CauseApplicationController::class, 'updateDetail']);
        Route::post('/offline-donation', [CauseApplicationController::class, 'offlineDonation']);
        Route::get('/overview/{id}', [CauseApplicationController::class, 'causeApplicationOverview']);
        Route::post('/update-quotation-status', [CauseApplicationController::class, 'updateQuotationStatus']);
        Route::post('/update-amount', [CauseApplicationController::class, 'updateCauseAmount']);
        Route::delete('/{id}', [CauseApplicationController::class, 'delete']);  
    });

    Route::prefix('program')->group(function () {
        Route::get('/', [ProgramController::class, 'index']);
        Route::get('/{id}', [ProgramController::class, 'show']);
        Route::post('/', [ProgramController::class, 'store']);
        Route::delete('/{id}', [ProgramController::class, 'delete']);

        Route::get('/{program_playlist_id}/videos', [ProgramController::class, 'videos']);
        Route::get('/{program_playlist_id}/videos/{id}', [ProgramController::class, 'showVideo']);
        Route::delete('/{program_playlist_id}/videos/{id}', [ProgramController::class, 'deleteVideo']);
    });

    Route::prefix('news')->group(function () {
        Route::get('/', [NewsController::class, 'index']);
        Route::get('/{id}', [NewsController::class, 'show']);
        Route::post('/', [NewsController::class, 'store']);
        Route::delete('/{id}', [NewsController::class, 'delete']);
    });

    Route::prefix('newsletter')->group(function () {
        Route::get('/', [NewsletterController::class, 'index']);
        Route::delete('/{id}', [NewsletterController::class, 'delete']);
    });

    Route::prefix('galleries')->group(function () {
        Route::get('/', [GalleryController::class, 'index']);
        Route::get('/{id}', [GalleryController::class, 'show']);
        Route::post('/', [GalleryController::class, 'store']);
        Route::delete('/{id}', [GalleryController::class, 'destroy']);
    });

    Route::prefix('blog')->group(function () {
        Route::get('/', [BlogController::class, 'index']);
        Route::get('/{id}', [BlogController::class, 'show']);
        Route::post('/', [BlogController::class, 'store']);
        Route::delete('/{id}', [BlogController::class, 'delete']);
    });

    Route::prefix('books')->group(function () {
        Route::get('/', [BookController::class, 'index']);
        Route::get('/{id}', [BookController::class, 'show']);
        Route::post('/', [BookController::class, 'store']);
        Route::delete('/{id}', [BookController::class, 'delete']);
    });

    Route::prefix('news-categories')->group(function () {
        Route::get('/', [NewsCategoryController::class, 'index']);
        Route::get('/{id}', [NewsCategoryController::class, 'show']);
        Route::post('/', [NewsCategoryController::class, 'store']);
        Route::delete('/{id}', [NewsCategoryController::class, 'delete']);
    });
    Route::prefix('blog-categories')->group(function () {
        Route::get('/', [BlogCategoryController::class, 'index']);
        Route::get('/{id}', [BlogCategoryController::class, 'show']);
        Route::post('/', [BlogCategoryController::class, 'store']);
        Route::delete('/{id}', [BlogCategoryController::class, 'delete']);
    });

    Route::prefix('book-categories')->group(function () {
        Route::get('/', [BookCategoryController::class, 'index']);
        Route::get('/{id}', [BookCategoryController::class, 'show']);
        Route::post('/', [BookCategoryController::class, 'store']);
        Route::delete('/{id}', [BookCategoryController::class, 'delete']);
    });

    Route::prefix('book-authors')->group(function () {
        Route::get('/', [BookAuthorController::class, 'index']);
        Route::get('/{id}', [BookAuthorController::class, 'show']);
        Route::post('/', [BookAuthorController::class, 'store']);
        Route::delete('/{id}', [BookAuthorController::class, 'delete']);
    });

    Route::prefix('book-tags')->group(function () {
        Route::get('/', [BookTagController::class, 'index']);
        Route::get('/{id}', [BookTagController::class, 'show']);
        Route::post('/', [BookTagController::class, 'store']);
        Route::delete('/{id}', [BookTagController::class, 'delete']);
    });

    Route::prefix('event-categories')->group(function () {
        Route::get('/', [EventCategoryController::class, 'index']);
        Route::get('/{id}', [EventCategoryController::class, 'show']);
        Route::post('/', [EventCategoryController::class, 'store']);
        Route::delete('/{id}', [EventCategoryController::class, 'delete']);
    });

    Route::prefix('event-tags')->group(function () {
        Route::get('/', [EventTagController::class, 'index']);
        Route::get('/{id}', [EventTagController::class, 'show']);
        Route::post('/', [EventTagController::class, 'store']);
        Route::delete('/{id}', [EventTagController::class, 'delete']);
    });

    Route::prefix('events')->group(function () {
        Route::get('/', [EventController::class, 'index']);
        Route::get('/{id}', [EventController::class, 'show']);
        Route::post('/', [EventController::class, 'store']);
        Route::delete('/{id}', [EventController::class, 'delete']);
        Route::get('/overview/{id}', [EventController::class, 'overview']);
    });

    Route::prefix('projects')->group(function () {
        Route::get('/', [ProjectController::class, 'index']);
        Route::post('/completion-details', [ProjectController::class, 'completionDetails']);
        Route::post('/', [ProjectController::class, 'store']);
        Route::get('/{id}', [ProjectController::class, 'show']);
        Route::delete('/{id}', [ProjectController::class, 'delete']);
        Route::get('/overview/{id}', [ProjectController::class, 'projectOverview']);
        Route::get('/completion-detail/{id}', [ProjectController::class, 'completionDetail']);
        Route::post('/update-publish-status', [ProjectController::class, 'updatePublishStatus']);
    });


    Route::prefix('project-categories')->group(function () {
        Route::get('/', [ProjectCategoryController::class, 'index']);
        Route::get('/{id}', [ProjectCategoryController::class, 'show']);
        Route::post('/', [ProjectCategoryController::class, 'store']);
        Route::delete('/{id}', [ProjectCategoryController::class, 'delete']);
    });

    Route::prefix('blog-tags')->group(function () {
        Route::get('/', [BlogTagController::class, 'index']);
        Route::get('/{id}', [BlogTagController::class, 'show']);
        Route::post('/', [BlogTagController::class, 'store']);
        Route::delete('/{id}', [BlogTagController::class, 'delete']);
    });

    Route::prefix('news-tags')->group(function () {
        Route::get('/', [NewsTagController::class, 'index']);
        Route::get('/{id}', [NewsTagController::class, 'show']);
        Route::post('/', [NewsTagController::class, 'store']);
        Route::delete('/{id}', [NewsTagController::class, 'delete']);
    });

    Route::prefix('pages')->group(function () {
        Route::get('list', [PagesController::class, 'pageList']);
        Route::post('save', [PagesController::class, 'pageSave']);
        Route::get('get', [PagesController::class, 'getPage']);
    });

    Route::prefix('banner')->group(function () {
        Route::get('list', [BannerController::class, 'bannerList']);
        Route::post('save', [BannerController::class, 'bannerSave']);
        Route::get('get', [BannerController::class, 'getBanner']);
        Route::delete('/{id}', [BannerController::class, 'delete']);
        Route::post('sequence', [BannerController::class, 'organizeBanner']);
    });

    Route::prefix('volunteer')->group(function () {
        Route::get('list', [VolunteerController::class, 'volunteerList']);
        Route::get('enquiry-list', [VolunteerController::class, 'volunteerEnquiryList']);
        Route::post('save', [VolunteerController::class, 'volunteerSave']);
        Route::get('get', [VolunteerController::class, 'getVolunteer']);
        Route::get('enquiry-get', [VolunteerController::class, 'getVolunteerEnquiry']);
        Route::delete('/enquiry/{id}', [VolunteerController::class, 'deleteVolunteerEnquiry']);
        Route::delete('/{id}', [VolunteerController::class, 'delete']);
    });

    Route::prefix('volunteer-page')->group(function () {
        Route::get('/', [VolunteerController::class, 'getVolunteerPage']);
        Route::post('save', [VolunteerController::class, 'saveVolunteerPage']);
    });

    Route::prefix('specialcategory')->group(function () {
        Route::get('list', [SpecialCategoryController::class, 'specialCategoryList']);
        Route::post('save', [SpecialCategoryController::class, 'specialCategorySave']);
        Route::get('get', [SpecialCategoryController::class, 'getspecialCategory']);
        Route::delete('/{id}', [SpecialCategoryController::class, 'specialCategorydelete']);
    });

    Route::prefix('download-categories')->group(function () {
        Route::get('list', [DownloadCategoryController::class, 'downloadCategoryList']);
        Route::post('save', [DownloadCategoryController::class, 'downloadCategorySave']);
        Route::get('get', [DownloadCategoryController::class, 'getdownloadCategory']);
        Route::delete('/{id}', [DownloadCategoryController::class, 'downloadCategorydelete']);
    });

    Route::prefix('download')->group(function () {
        Route::get('list', [DownloadCategoryController::class, 'downloadList']);
        Route::post('save', [DownloadCategoryController::class, 'downloadSave']);
        Route::get('get', [DownloadCategoryController::class, 'getdownload']);
        Route::delete('/{id}', [DownloadCategoryController::class, 'downloaddelete']);
    });

    Route::prefix('donation')->group(function () {
        Route::get('list', [DonationController::class, 'donationList']);
        Route::get('get/{id}', [DonationController::class, 'getDonation']);
        Route::post('add', [DonationController::class, 'addDonation']);
    });

    Route::prefix('transaction')->group(function () {
        Route::get('list', [OrderController::class, 'Transaction']);
        Route::get('get/{id}', [OrderController::class, 'getTransaction']);
    });

    Route::prefix('ourinitiatives')->group(function () {
        Route::get('list', [OurInitiativeController::class, 'ourinitiativesList']);
        Route::post('save', [OurInitiativeController::class, 'ourinitiativesSave']);
        Route::get('get', [OurInitiativeController::class, 'getourinitiatives']);
        Route::delete('/{id}', [OurInitiativeController::class, 'delete']);
        Route::get('/overview/{id}', [OurInitiativeController::class, 'initiativeOverview']);
    });

    Route::prefix('partner')->group(function () {
        Route::get('/', [PartnerController::class, 'partnerList']);
        Route::post('/', [PartnerController::class, 'partnerSave']);
        Route::delete('/{id}', [PartnerController::class, 'deletePartner']);
        Route::get('/{id}', [PartnerController::class, 'getpartner']);
        Route::post('sequence', [PartnerController::class, 'organizePartner']);
    });

    Route::prefix('testimonial')->group(function () {
        Route::get('/', [TestimonialController::class, 'testimonialList']);
        Route::post('/', [TestimonialController::class, 'testimonialSave']);
        Route::delete('/{id}', [TestimonialController::class, 'deletetestimonial']);
        Route::get('/{id}', [TestimonialController::class, 'gettestimonial']);
        Route::post('/sequence', [TestimonialController::class, 'organizeTestimonial']);
    });

    Route::prefix('partner')->group(function () {
        Route::get('/', [PartnerController::class, 'partnerList']);
        Route::post('/', [PartnerController::class, 'partnerSave']);
        Route::delete('/{id}', [PartnerController::class, 'deletePartner']);
        Route::get('/{id}', [PartnerController::class, 'getpartner']);
    });

    Route::prefix('additional-donation')->group(function () {
        Route::get('/', [AdditionalDonationController::class, 'index']);
        Route::post('/', [AdditionalDonationController::class, 'store']);
        Route::get('/{id}', [AdditionalDonationController::class, 'show']);
        Route::delete('/{id}', [AdditionalDonationController::class, 'delete']);
    });

    Route::prefix('contact')->group(function () {
        Route::post('save', [ContactUsController::class, 'contactSave']);
        Route::get('list', [ContactUsController::class, 'contactDetailsList']);
        Route::get('/{id}', [ContactUsController::class, 'getContactDetails']);
        Route::delete('/{id}', [ContactUsController::class, 'deleteContact']);
    });

    Route::prefix('contact-enquiry')->group(function () {
        Route::get('list', [ContactUsController::class, 'contactList']);
        Route::get('get', [ContactUsController::class, 'getcontactenquiry']);
    });

    Route::prefix('news-authors')->group(function () {
        Route::get('/', [NewsAuthorController::class, 'index']);
        Route::get('/{id}', [NewsAuthorController::class, 'show']);
        Route::post('/', [NewsAuthorController::class, 'store']);
        Route::delete('/{id}', [NewsAuthorController::class, 'delete']);
    });

    Route::prefix('initiatives-expenses')->group(function () {
        Route::get('/', [InitiativesExpenseController::class, 'index']);
        Route::get('/{id}', [InitiativesExpenseController::class, 'show']);
        Route::post('/save', [InitiativesExpenseController::class, 'store']);
        Route::delete('/{id}', [InitiativesExpenseController::class, 'delete']);
    });

    Route::prefix('seo-settings')->group(function () {
        Route::post('/save', [SeoSettingController::class, 'saveSeoSetting']);
        Route::post('/save-project-seo-setting', [SeoSettingController::class, 'saveProjectSeoSetting']);
    });
    

    Route::prefix('donation-utilization')->group(function () {
        Route::get('/', [DonationUtilizationController::class, 'index']);
        Route::get('/{id}', [DonationUtilizationController::class, 'show']);
        Route::post('/save', [DonationUtilizationController::class, 'store']);
        Route::delete('/{id}', [DonationUtilizationController::class, 'delete']);
    });

    Route::prefix('cause-settlements')->group(function () {
        Route::get('/', [CauseSettlementController::class, 'index']);
        Route::get('/{id}', [CauseSettlementController::class, 'show']);
        Route::post('/save', [CauseSettlementController::class, 'store']);
        Route::delete('/{id}', [CauseSettlementController::class, 'delete']);
    });

    Route::prefix('marketing-expenses')->group(function () {
        Route::get('/', [MarketingExpenseController::class, 'index']);
        Route::get('/{id}', [MarketingExpenseController::class, 'show']);
        Route::post('/save', [MarketingExpenseController::class, 'store']);
        Route::delete('/{id}', [MarketingExpenseController::class, 'delete']);
    });

    Route::prefix('aboutus')->group(function () {
        Route::get('/get', [AboutUsController::class, 'getAboutUs']);
        Route::post('/', [AboutUsController::class, 'aboutUsSave']);
    });

    Route::prefix('founder')->group(function () {
        Route::get('/get', [AboutUsController::class, 'getFounder']);
        Route::post('/', [AboutUsController::class, 'founderSave']);
    });

    Route::prefix('members')->group(function () {
        Route::get('/', [AboutUsController::class, 'membersList']);
        Route::post('/', [AboutUsController::class, 'membersSave']);
        Route::delete('/{id}', [AboutUsController::class, 'deleteMembers']);
        Route::get('/{id}', [AboutUsController::class, 'getMembers']);
    });

    Route::prefix('zakat-rates')->group(function () {
        Route::get('/list', [ZakatRatesController::class, 'list']);
        Route::post('/save', [ZakatRatesController::class, 'save']);
        Route::get('/{id}', [ZakatRatesController::class, 'get']);
    });

    Route::prefix('master')->group(function () {
        Route::prefix('cause-categories')->group(function () {
            Route::get('/', [MasterController::class, 'causeCategoriesList']);
            Route::post('/', [MasterController::class, 'causeCategoriesSave']);
            Route::delete('/{id}', [MasterController::class, 'causeCategoriesDelete']);
            Route::get('/{id}', [MasterController::class, 'causeCategoriesShow']);
        });
    });

    Route::prefix('donor')->group(function () {
        Route::get('/', [DonorController::class, 'list']);
        Route::get('/{id}', [DonorController::class, 'show']);
        Route::get('/{id}/overview', [DonorController::class, 'donorOverview']);
    });

    Route::prefix('home-settings')->group(function () {
        Route::get('/', [HomeSettingController::class, 'getSettings']);
        Route::post('/', [HomeSettingController::class, 'updateSettings']);
    });

    Route::prefix('impact')->group(function () {
        Route::post('/save', [Impactcontroller::class, 'save']);
        Route::get('/list', [Impactcontroller::class, 'list']);
        Route::get('/get', [Impactcontroller::class, 'get']);
        Route::delete('/delete', [Impactcontroller::class, 'delete']);
        Route::get('/generate-completion-pdf', [Impactcontroller::class, 'generateCompletionPdf']);
    });
});

Route::get('/pdf-test', [Impactcontroller::class, 'generateCompletionPdfTest']);
