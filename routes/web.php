<?php

use App\Http\Controllers\Cron\CauseCronController;
use App\Http\Controllers\Cron\ProgramCronController;
use App\Http\Controllers\Test\TestController;
use App\Http\Controllers\TestingController;
use App\Http\Controllers\Website\AboutController;
use App\Http\Controllers\Website\CauseController;
use App\Http\Controllers\Website\ContactController;
use App\Http\Controllers\Website\DonationController;
use App\Http\Controllers\Website\EventController;
use App\Http\Controllers\Website\GalleryController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\ImpactController;
use App\Http\Controllers\Website\InitiativeController;
use App\Http\Controllers\Website\PageController;
use App\Http\Controllers\Website\PartnerController;
use App\Http\Controllers\Website\ProjectController;
use App\Http\Controllers\Website\ResourceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('website.home');

Route::get('/about-us', [AboutController::class, 'index'])->name('website.about');
Route::get('/founder_message', [AboutController::class, 'founder'])->name('website.founder');
Route::get('/executive_board_members', [AboutController::class, 'members'])->name('website.members');
Route::get('/testimonials', [AboutController::class, 'testimonials'])->name('website.testimonials');

Route::get('/current-projects', [ProjectController::class, 'index'])->defaults('type', 'current')->name('website.current-projects');
Route::get('/past-projects', [ProjectController::class, 'index'])->defaults('type', 'past')->name('website.past-projects');
Route::get('/project_details/{slug}', [ProjectController::class, 'show'])->name('website.project-details');
Route::redirect('/project_details', '/past-projects');
Route::redirect('/project', '/current-projects');

Route::get('/current-initiatives', [InitiativeController::class, 'index'])->defaults('type', 'current')->name('website.current-initiatives');
Route::get('/past-initiatives', [InitiativeController::class, 'index'])->defaults('type', 'past')->name('website.past-initiatives');
Route::get('/Initiative_details/{slug}', [InitiativeController::class, 'show'])->name('website.initiative-details');
Route::redirect('/Initiative_details', '/current-initiatives');
Route::redirect('/Initiatives', '/current-initiatives');

Route::get('/events', [EventController::class, 'index'])->name('website.events');
Route::get('/event-details/{slug}', [EventController::class, 'show'])->name('website.event-details');
Route::redirect('/event-details', '/events');

Route::get('/gallery', [GalleryController::class, 'index'])->name('website.gallery');
Route::get('/our-impact', [ImpactController::class, 'index'])->name('website.impact');
Route::get('/impact-details/{id}', [ImpactController::class, 'show'])->name('website.impact-details')->whereNumber('id');
Route::get('/causes', [CauseController::class, 'index'])->name('website.causes');
Route::get('/cause-details/{slug}', [CauseController::class, 'show'])->name('website.cause-details');
Route::get('/our-partner', [PartnerController::class, 'index'])->name('website.partners');
Route::get('/downloads', [ResourceController::class, 'index'])->name('website.downloads');
Route::get('/resources', [ResourceController::class, 'index'])->name('website.resources');

Route::get('/contact-us', [ContactController::class, 'index'])->name('website.contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('website.contact.store');

Route::get('/donation', [DonationController::class, 'index'])->name('website.donation');
Route::post('/donations/initiate', [DonationController::class, 'initiate'])->name('website.donations.initiate');
Route::post('/donations/verify-razorpay-order', [DonationController::class, 'verifyRazorpay'])->name('website.donations.verify-razorpay');
Route::post('/donations/verify-cashfree-order', [DonationController::class, 'verifyCashfree'])->name('website.donations.verify-cashfree');

Route::get('/privacy-policy', fn () => app(PageController::class)->show('PRIVACY_POLICY', 'Privacy Policy'))->name('website.privacy');
Route::get('/terms-condition', fn () => app(PageController::class)->show('TERMS_AND_CONDITIONS', 'Terms & Conditions'))->name('website.terms');
Route::get('/refund-policy', fn () => app(PageController::class)->show('REFUND_POLICY', 'Refund Policy'))->name('website.refund');
Route::get('/cookies-policy', fn () => app(PageController::class)->show('COOKIES_POLICY', 'Cookies Policy'))->name('website.cookies');

Route::get('/completed-cause-pdf', [TestingController::class, 'completedCausePdf']);
Route::get('/cron/fetch-program-videos', [ProgramCronController::class, 'fetchProgramVideos']);
Route::get('/cron/check-deadline', [CauseCronController::class, 'checkDeadline']);
Route::get('/test/send-email', [TestController::class, 'sendEmail']);
Route::get('/test/manual-process-order', [TestController::class, 'manualProcessOrder']);
