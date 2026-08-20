<?php

use App\Http\Controllers\AdminFrontend\AboutUsController;
use App\Http\Controllers\AdminFrontend\AuthController;
use App\Http\Controllers\AdminFrontend\BannerController;
use App\Http\Controllers\AdminFrontend\BlogCategoryController;
use App\Http\Controllers\AdminFrontend\BlogController;
use App\Http\Controllers\AdminFrontend\BlogTagController;
use App\Http\Controllers\AdminFrontend\CauseApplicationController;
use App\Http\Controllers\AdminFrontend\CauseCategoryController;
use App\Http\Controllers\AdminFrontend\CommonController;
use App\Http\Controllers\AdminFrontend\ContactController;
use App\Http\Controllers\AdminFrontend\ContactEnquiryController;
use App\Http\Controllers\AdminFrontend\DashboardController;
use App\Http\Controllers\AdminFrontend\DonationController;
use App\Http\Controllers\AdminFrontend\DownloadCategoryController;
use App\Http\Controllers\AdminFrontend\DownloadController;
use App\Http\Controllers\AdminFrontend\EventCategoryController;
use App\Http\Controllers\AdminFrontend\EventController;
use App\Http\Controllers\AdminFrontend\EventTagController;
use App\Http\Controllers\AdminFrontend\FounderController;
use App\Http\Controllers\AdminFrontend\GalleryController;
use App\Http\Controllers\AdminFrontend\HomeSettingsController;
use App\Http\Controllers\AdminFrontend\ImpactController;
use App\Http\Controllers\AdminFrontend\InitiativeController;
use App\Http\Controllers\AdminFrontend\MembersController;
use App\Http\Controllers\AdminFrontend\NewsletterController;
use App\Http\Controllers\AdminFrontend\PagesController;
use App\Http\Controllers\AdminFrontend\PartnerController;
use App\Http\Controllers\AdminFrontend\ProfileController;
use App\Http\Controllers\AdminFrontend\ProgramController;
use App\Http\Controllers\AdminFrontend\ProjectController;
use App\Http\Controllers\AdminFrontend\RoleController;
use App\Http\Controllers\AdminFrontend\TestimonialController;
use App\Http\Controllers\AdminFrontend\TransactionController;
use App\Http\Controllers\AdminFrontend\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['prevent-back'])->group(function () {
    Route::middleware(['admin-auth'])->group(function () {
        Route::get('login', [AuthController::class, 'login'])->name('admin.login');
        Route::post('verify_login', [AuthController::class, 'verifyLogin'])->middleware('throttle:5,1');
    });

    Route::middleware(['admin-all'])->group(function () {
        Route::get('/', [DashboardController::class, 'index']);
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('logout', [AuthController::class, 'logout']);

        Route::get('profile', [ProfileController::class, 'index']);
        Route::post('profile/save', [ProfileController::class, 'save']);
        Route::get('security', [ProfileController::class, 'security']);
        Route::post('security/save', [ProfileController::class, 'changePassword']);

        Route::post('common/upload_files', [CommonController::class, 'uploadFiles']);
        Route::get('common/blog-taglist', [CommonController::class, 'blogTagList']);
        Route::get('common/event-category-list', [CommonController::class, 'eventCategoryList']);
        Route::get('common/event-tag-list', [CommonController::class, 'eventTagList']);
        Route::get('common/modules', [CommonController::class, 'moduleList']);
        Route::get('common/roles', [CommonController::class, 'roleList']);
        Route::get('common/initiative-list', [CommonController::class, 'initiativeList']);
        Route::get('common/banner-types', [CommonController::class, 'bannerTypes']);

        Route::prefix('donation')->group(function () {
            Route::get('list', [DonationController::class, 'list']);
            Route::get('create', [DonationController::class, 'create']);
            Route::post('save', [DonationController::class, 'save']);
            Route::get('view/{id}', [DonationController::class, 'view']);
            Route::get('form-options/donation-types', [DonationController::class, 'formDonationTypes']);
            Route::get('form-options/causes', [DonationController::class, 'formCauses']);
            Route::get('form-options/initiatives', [DonationController::class, 'formInitiatives']);
            Route::get('form-options/campaigns', [DonationController::class, 'formCampaigns']);
        });

        Route::prefix('transaction')->group(function () {
            Route::get('list', [TransactionController::class, 'list']);
        });

        Route::prefix('cause-application')->group(function () {
            Route::get('list', [CauseApplicationController::class, 'list']);
            Route::get('add', [CauseApplicationController::class, 'add']);
            Route::get('edit/{id}', [CauseApplicationController::class, 'edit']);
            Route::post('save', [CauseApplicationController::class, 'save']);
            Route::post('delete/{id}', [CauseApplicationController::class, 'delete']);
        });

        Route::prefix('master/cause-category')->group(function () {
            Route::get('list', [CauseCategoryController::class, 'list']);
            Route::get('view/{id}', [CauseCategoryController::class, 'view']);
            Route::get('add', [CauseCategoryController::class, 'add']);
            Route::get('edit/{id}', [CauseCategoryController::class, 'edit']);
            Route::post('save', [CauseCategoryController::class, 'save']);
            Route::post('delete/{id}', [CauseCategoryController::class, 'delete']);
        });

        Route::prefix('initiatives')->group(function () {
            Route::get('list', [InitiativeController::class, 'list']);
            Route::get('add', [InitiativeController::class, 'add']);
            Route::get('edit/{id}', [InitiativeController::class, 'edit']);
            Route::post('save', [InitiativeController::class, 'save']);
            Route::post('delete/{id}', [InitiativeController::class, 'delete']);
        });

        Route::prefix('projects')->group(function () {
            Route::get('list', [ProjectController::class, 'list']);
            Route::get('add', [ProjectController::class, 'add']);
            Route::get('edit/{id}', [ProjectController::class, 'edit']);
            Route::post('save', [ProjectController::class, 'save']);
            Route::post('delete/{id}', [ProjectController::class, 'delete']);
        });

        Route::prefix('impact')->group(function () {
            Route::get('list', [ImpactController::class, 'list']);
            Route::get('add', [ImpactController::class, 'add']);
            Route::get('edit', [ImpactController::class, 'edit']);
            Route::get('detail', [ImpactController::class, 'detail']);
            Route::post('save', [ImpactController::class, 'save']);
            Route::post('delete/{id}', [ImpactController::class, 'delete']);
        });

        Route::prefix('program')->group(function () {
            Route::get('list', [ProgramController::class, 'list']);
            Route::get('add', [ProgramController::class, 'add']);
            Route::get('edit/{id}', [ProgramController::class, 'edit']);
            Route::get('detail/{id}', [ProgramController::class, 'detail']);
            Route::get('detail/{id}/videos', [ProgramController::class, 'videos']);
            Route::post('save', [ProgramController::class, 'save']);
            Route::post('delete/{id}', [ProgramController::class, 'delete']);
        });

        Route::prefix('downloads')->group(function () {
            Route::get('list', [DownloadController::class, 'list']);
            Route::get('add', [DownloadController::class, 'add']);
            Route::get('edit', [DownloadController::class, 'edit']);
            Route::post('save', [DownloadController::class, 'save']);
            Route::post('delete/{id}', [DownloadController::class, 'delete']);
        });

        Route::prefix('master/download-category')->group(function () {
            Route::get('list', [DownloadCategoryController::class, 'list']);
            Route::get('add', [DownloadCategoryController::class, 'add']);
            Route::get('edit', [DownloadCategoryController::class, 'edit']);
            Route::post('save', [DownloadCategoryController::class, 'save']);
            Route::post('delete/{id}', [DownloadCategoryController::class, 'delete']);
        });

        Route::prefix('gallery')->group(function () {
            Route::get('list', [GalleryController::class, 'list']);
            Route::get('add', [GalleryController::class, 'add']);
            Route::get('edit/{id}', [GalleryController::class, 'edit']);
            Route::post('save', [GalleryController::class, 'save']);
            Route::post('delete/{id}', [GalleryController::class, 'delete']);
        });

        Route::prefix('blog')->group(function () {
            Route::get('list', [BlogController::class, 'list']);
            Route::get('add', [BlogController::class, 'add']);
            Route::get('edit/{id}', [BlogController::class, 'edit']);
            Route::post('save', [BlogController::class, 'save']);
            Route::post('delete/{id}', [BlogController::class, 'delete']);
        });

        Route::prefix('blog-category')->group(function () {
            Route::get('list', [BlogCategoryController::class, 'list']);
            Route::get('add', [BlogCategoryController::class, 'add']);
            Route::get('edit/{id}', [BlogCategoryController::class, 'edit']);
            Route::post('save', [BlogCategoryController::class, 'save']);
            Route::post('delete/{id}', [BlogCategoryController::class, 'delete']);
        });

        Route::prefix('blog-tag')->group(function () {
            Route::get('list', [BlogTagController::class, 'list']);
            Route::get('add', [BlogTagController::class, 'add']);
            Route::get('get/{id}', [BlogTagController::class, 'get']);
            Route::get('edit/{id}', [BlogTagController::class, 'edit']);
            Route::post('save', [BlogTagController::class, 'save']);
            Route::post('delete/{id}', [BlogTagController::class, 'delete']);
        });

        Route::prefix('events')->group(function () {
            Route::get('list', [EventController::class, 'list']);
            Route::get('add', [EventController::class, 'add']);
            Route::get('edit/{id}', [EventController::class, 'edit']);
            Route::post('save', [EventController::class, 'save']);
            Route::post('delete/{id}', [EventController::class, 'delete']);
        });

        Route::prefix('event-category')->group(function () {
            Route::get('list', [EventCategoryController::class, 'list']);
            Route::get('add', [EventCategoryController::class, 'add']);
            Route::get('get/{id}', [EventCategoryController::class, 'get']);
            Route::get('edit/{id}', [EventCategoryController::class, 'edit']);
            Route::post('save', [EventCategoryController::class, 'save']);
            Route::post('delete/{id}', [EventCategoryController::class, 'delete']);
        });

        Route::prefix('event-tag')->group(function () {
            Route::get('list', [EventTagController::class, 'list']);
            Route::get('add', [EventTagController::class, 'add']);
            Route::get('get/{id}', [EventTagController::class, 'get']);
            Route::get('edit/{id}', [EventTagController::class, 'edit']);
            Route::post('save', [EventTagController::class, 'save']);
            Route::post('delete/{id}', [EventTagController::class, 'delete']);
        });

        Route::prefix('cms')->group(function () {
            Route::get('home-page-settings', [HomeSettingsController::class, 'index']);
            Route::post('home-page-settings/save', [HomeSettingsController::class, 'save']);

            Route::get('pages/list', [PagesController::class, 'list']);
            Route::get('pages/edit', [PagesController::class, 'edit']);
            Route::post('pages/save', [PagesController::class, 'save']);

            Route::get('aboutus', [AboutUsController::class, 'index']);
            Route::post('aboutus/save', [AboutUsController::class, 'save']);

            Route::get('founder', [FounderController::class, 'index']);
            Route::post('founder/save', [FounderController::class, 'save']);

            Route::prefix('members')->group(function () {
                Route::get('list', [MembersController::class, 'list']);
                Route::get('add', [MembersController::class, 'add']);
                Route::get('edit/{id}', [MembersController::class, 'edit']);
                Route::post('save', [MembersController::class, 'save']);
                Route::post('delete/{id}', [MembersController::class, 'delete']);
            });

            Route::prefix('banner')->group(function () {
                Route::get('list', [BannerController::class, 'list']);
                Route::get('add', [BannerController::class, 'add']);
                Route::get('edit', [BannerController::class, 'edit']);
                Route::post('save', [BannerController::class, 'save']);
                Route::post('sequence', [BannerController::class, 'sequence']);
                Route::post('delete/{id}', [BannerController::class, 'delete']);
            });

            Route::prefix('partner')->group(function () {
                Route::get('list', [PartnerController::class, 'list']);
                Route::get('add', [PartnerController::class, 'add']);
                Route::get('edit/{id}', [PartnerController::class, 'edit']);
                Route::post('save', [PartnerController::class, 'save']);
                Route::post('sequence', [PartnerController::class, 'sequence']);
                Route::post('delete/{id}', [PartnerController::class, 'delete']);
            });

            Route::prefix('testimonial')->group(function () {
                Route::get('list', [TestimonialController::class, 'list']);
                Route::get('add', [TestimonialController::class, 'add']);
                Route::get('edit/{id}', [TestimonialController::class, 'edit']);
                Route::post('save', [TestimonialController::class, 'save']);
                Route::post('sequence', [TestimonialController::class, 'sequence']);
                Route::post('delete/{id}', [TestimonialController::class, 'delete']);
            });

            Route::prefix('contact-detail')->group(function () {
                Route::get('list', [ContactController::class, 'list']);
                Route::get('add', [ContactController::class, 'add']);
                Route::get('edit/{id}', [ContactController::class, 'edit']);
                Route::post('save', [ContactController::class, 'save']);
                Route::post('delete/{id}', [ContactController::class, 'delete']);
            });

            Route::prefix('contact-enquiry')->group(function () {
                Route::get('list', [ContactEnquiryController::class, 'list']);
                Route::get('view', [ContactEnquiryController::class, 'view']);
            });
        });

        Route::prefix('newsletter')->group(function () {
            Route::get('list', [NewsletterController::class, 'list']);
            Route::post('delete/{id}', [NewsletterController::class, 'delete']);
        });

        Route::prefix('user')->group(function () {
            Route::get('list', [UserController::class, 'list']);
            Route::get('add', [UserController::class, 'add']);
            Route::get('detail/{id}', [UserController::class, 'detail']);
            Route::get('edit/{id}', [UserController::class, 'edit']);
            Route::post('save', [UserController::class, 'save']);
            Route::post('delete/{id}', [UserController::class, 'delete']);
        });

        Route::prefix('role')->group(function () {
            Route::get('list', [RoleController::class, 'list']);
            Route::get('add', [RoleController::class, 'add']);
            Route::get('get/{id}', [RoleController::class, 'get']);
            Route::get('edit/{id}', [RoleController::class, 'edit']);
            Route::post('save', [RoleController::class, 'save']);
            Route::post('delete/{id}', [RoleController::class, 'delete']);
        });
    });
});
