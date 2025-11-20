<?php

use App\Models\Page;

use App\Models\About;
use App\Models\Country;
use App\Models\Setting;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IpController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DonatorController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ScholarController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\FrontPageController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\NotificationController;

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes(['register' => false]);

Route::get('/homes', [App\Http\Controllers\FrontendController::class, 'index'])->name('fronthome');
Route::get('/blogs', [App\Http\Controllers\FrontendController::class, 'blog'])->name('frontblog');
Route::get('/events', [App\Http\Controllers\FrontendController::class, 'event'])->name('frontevent');
Route::get('/contact', [App\Http\Controllers\FrontendController::class, 'contact'])->name('frontcontact');
Route::get('/aboutus', [App\Http\Controllers\FrontendController::class, 'aboutus'])->name('frontabout');
Route::get('/monthlylist', [App\Http\Controllers\FrontendController::class, 'monthlylist'])->name('monthlylist');
Route::get('/donorlist', [App\Http\Controllers\FrontendController::class, 'donationlist'])->name('donorlist');

Route::get('/announcementlist', [App\Http\Controllers\FrontendController::class, 'announcementlist'])->name('announcementlist');
Route::get('/announcement-details/{id}', [App\Http\Controllers\FrontendController::class, 'announcementDetails'])->name('announcementdetails');

Route::get('/notificationlist', [App\Http\Controllers\FrontendController::class, 'notificationlist'])->name('notificationlist');
Route::get('/bankdetails', [App\Http\Controllers\FrontendController::class, 'bankdetails'])->name('bankdetails');
Route::get('/notification-details/{id}', [App\Http\Controllers\FrontendController::class, 'notificationDetails'])->name('notificationdetails');
Route::get('/courselist', [App\Http\Controllers\FrontendController::class, 'courselist'])->name('courselist');
Route::get('/view-gallery', [App\Http\Controllers\FrontendController::class, 'galleryView'])->name('galleryview');

Route::get('/quran', [App\Http\Controllers\FrontendController::class, 'quran'])->name('quran');
Route::get('/quran-details/{id}', [App\Http\Controllers\FrontendController::class, 'quranDetails'])->name('qurandetails');

Route::get('/asmaul-husna', [App\Http\Controllers\FrontendController::class, 'allahName'])->name('asmaulhusna');
Route::get('/hadith', [App\Http\Controllers\FrontendController::class, 'hadith'])->name('hadith');
Route::get('/dua', [App\Http\Controllers\FrontendController::class, 'dua'])->name('dua');
Route::get('/dhikr', [App\Http\Controllers\FrontendController::class, 'dhikr'])->name('dhikr');

Route::get('/prayertime', [App\Http\Controllers\FrontendController::class, 'prayerTime'])->name('prayertime');
Route::get('/live', [App\Http\Controllers\FrontendController::class, 'live'])->name('live');


Route::get('/coming-soon', function () {
    return view('coming_soon');
})->name('comingsoon');


Route::get('/donation', function () {
    $pages = Page::with('images')->get();
    $countries = Country::all();
    $setting = Setting::first();
    $about = About::first();
    return view('donationForm', compact('countries', 'pages', 'setting', 'about'));
})->name('donation');
Route::post('/payment', [PaymentController::class, 'handlePost'])->name('payment.post');

Route::get('/regulardonation', function () {

    $stripe = new StripeClient(env('STRIPE_SECRET'));
    $setupIntent = $stripe->setupIntents->create();
    $clientSecret = $setupIntent->client_secret;
    $pages = Page::with('images')->get();
    $countries = Country::all();
    $setting = Setting::first();
    $about = About::first();

    return view('regulardonationForm', compact('countries', 'pages', 'clientSecret', 'setting', 'about'));
})->name('regulardonation');

Route::get('/donate', [App\Http\Controllers\DonationController::class, 'create'])->name('donate.form');
Route::post('/donate', [App\Http\Controllers\DonationController::class, 'store'])->name('donate.store');
Route::get('/cancel-subscription', [App\Http\Controllers\DonationController::class, 'cancel'])->name('donate.cancel');
Route::post('/webhook', [App\Http\Controllers\DonationController::class, 'handleWebhook'])->name('webhook');



Route::get('/blog-details/{id}', [App\Http\Controllers\FrontendController::class, 'blogDetails'])->name('blogdetails');
Route::post('/contact-submit', [App\Http\Controllers\FrontendController::class, 'contactSubmit'])->name('contactsubmit');



Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/qard-hasana/new', [App\Http\Controllers\HomeController::class, 'newQardHasana'])->name('newqardhasana');
Route::get('/qard-hasana/send-new-form', [App\Http\Controllers\HomeController::class, 'sendNewQardHasanaForm'])->name('sendnewqardhasanaform');
Route::get('/qard-hasana/resend-new-form/{id}', [App\Http\Controllers\HomeController::class, 'resendUserFormLink'])->name('resendnewqardhasanaform');
Route::get('/qard-hasana/sent-forms', [App\Http\Controllers\HomeController::class, 'sentForms'])->name('sentforms');
Route::post('/qard-hasana/sent-new-form', [App\Http\Controllers\HomeController::class, 'newFormUserSendInfoStore'])->name('sentnewqardhasanaform');
Route::get('/qard-hasana-form/fill/{token}', [App\Http\Controllers\QardHasanaFormController::class, 'fillForm'])->name('qardHasana.form.fill');
Route::post('/qard-hasana-form/submit/{token}', [App\Http\Controllers\QardHasanaFormController::class, 'submitForm'])->name('qardHasana.form.submit');
Route::get('/thank-you', [App\Http\Controllers\QardHasanaFormController::class, 'thankYou'])->name('thankyou');
Route::get('/qard-hasana/existing', [App\Http\Controllers\HomeController::class, 'existingQardHasana'])->name('existingqardhasana');
Route::get('/qard-hasana/submitted-qard-forms-list', [App\Http\Controllers\HomeController::class, 'submittedQardFormsList'])->name('submittedqardformslist');
Route::get('/qard-hasana/submitted-qard-forms-list/{id}', [App\Http\Controllers\HomeController::class, 'submittedQardForm'])->name('submittedqardform');
Route::post('/qard-hasana/approve-submitted-qard-form/{id}', [App\Http\Controllers\HomeController::class, 'approveSubmittedQardForm'])->name('submittedqardform.approve');
Route::get('/qard-hasana/reject-submitted-qard-form/{id}', [App\Http\Controllers\HomeController::class, 'rejectSubmittedQardForm'])->name('submittedqardform.reject');
Route::get('/qard-hasana/overview', [App\Http\Controllers\HomeController::class, 'overviewQardHasana'])->name('overviewqardhasana');
Route::post('/qard-hasana/store', [HomeController::class, 'store'])->name('qardHasana.store'); // ajax
Route::post('/qard-hasana/receipt-store', [HomeController::class, 'storeReceipt'])->name('qardHasana.storeReceipt'); // ajax
// Qard Hasana receipt starts
Route::get('/qard-hasana-receipt/new', [App\Http\Controllers\HomeController::class, 'newQardHasanaReceipt'])->name('newqardhasanareceipt');
Route::get('/qard-hasana-receipt/existing', [App\Http\Controllers\HomeController::class, 'existingQardHasanaReceipt'])->name('existingqardhasanareceipt');
Route::get('/qard-hasana-receipt/overview', [App\Http\Controllers\HomeController::class, 'overviewQardHasanaReceipt'])->name('overviewqardhasanareceipt');
// Qard Hasana receipt ends

// Qard Hasana receipt no play starts
Route::get('/generate-receipt/{id}', [HomeController::class, 'generateReceipt'])->name('generate.receipt');
Route::get('/generate-reference/{id}', [HomeController::class, 'generateReferenceNo'])->name('generate.ref');
Route::get('/get-reference-cols/{id}', [HomeController::class, 'getReferenceCols'])->name('generate.refcol');
Route::get('/get-reference-cols-guest/{id}', [App\Http\Controllers\QardHasanaFormController::class, 'getReferenceCols'])->name('generate.refcolguest');

// Qard Hasana receipt no play ends

Route::get('/oldusers', [App\Http\Controllers\HomeController::class, 'oldUsers'])->name('oldusers');
Route::post('/adduser', [App\Http\Controllers\HomeController::class, 'addUser'])->name('adduser');

Route::post('/user/destroy/{id}', [App\Http\Controllers\HomeController::class, 'userDestroy'])->name('user.destroy');

Route::get('/banner', [App\Http\Controllers\HomeController::class, 'banner'])->name('banner');

Route::get('/test', [App\Http\Controllers\HomeController::class, 'test']);

Route::get('/generate-pdf', [PdfController::class, 'generatePDF']);


Route::group(['middleware' => ['auth']], function () {
    // Permission routes
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('/permissions/{id}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::post('/permissions/{id}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('/permissions', [PermissionController::class, 'destroy'])->name('permissions.destroy');
});

Route::group(['middleware' => ['auth']], function () {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);
    Route::get('/ips', [IpController::class, 'index'])->name('ips.index');
});


Route::resource('banners', BannerController::class);
Route::post('banners/destroy/{id}', [App\Http\Controllers\BannerController::class, 'destroy']);


Route::resource('pages', PageController::class);
Route::post('pages/destroy/{id}', [App\Http\Controllers\PageController::class, 'destroy']);

Route::resource('about', AboutController::class);
Route::post('about/destroy/{id}', [App\Http\Controllers\AboutController::class, 'destroy']);

Route::resource('service', ServiceController::class);
Route::post('service/destroy/{id}', [App\Http\Controllers\ServiceController::class, 'destroy']);

Route::resource('supportus', ServiceController::class);
Route::post('service/destroy/{id}', [App\Http\Controllers\ServiceController::class, 'destroy']);

Route::resource('donator', DonatorController::class);
Route::post('donator/destroy/{id}', [App\Http\Controllers\DonatorController::class, 'destroy']);

Route::resource('scholar', ScholarController::class);
Route::post('scholar/destroy/{id}', [App\Http\Controllers\ScholarController::class, 'destroy']);

Route::resource('member', MemberController::class);
Route::post('member/destroy/{id}', [App\Http\Controllers\MemberController::class, 'destroy']);

Route::resource('blog', BlogController::class);
Route::post('blog/destroy/{id}', [App\Http\Controllers\BlogController::class, 'destroy']);

Route::resource('event', EventController::class);
Route::post('event/destroy/{id}', [App\Http\Controllers\EventController::class, 'destroy']);

Route::resource('notification', NotificationController::class);
Route::post('notification/destroy/{id}', [App\Http\Controllers\NotificationController::class, 'destroy']);

Route::resource('announcement', AnnouncementController::class);
Route::post('announcement/destroy/{id}', [App\Http\Controllers\AnnouncementController::class, 'destroy']);

Route::resource('course', CourseController::class);
Route::post('course/destroy/{id}', [App\Http\Controllers\CourseController::class, 'destroy']);

Route::resource('gallery', GalleryController::class);
Route::post('gallery/destroy/{id}', [App\Http\Controllers\GalleryController::class, 'destroy']);

Route::resource('setting', SettingController::class);
Route::post('setting/destroy/{id}', [App\Http\Controllers\SettingController::class, 'destroy']);

Route::get('pdf-qard-download/{refNo}', [App\Http\Controllers\HomeController::class, 'pdfQardDownload'])->name('pdf.qard.download');
Route::get('pdf-qard-refund-download/{refNo}', [App\Http\Controllers\RefundController::class, 'pdfQardDownload'])->name('pdf.qard.refund.download');
Route::get('pdf-receipt-download/{receiptNo}', [App\Http\Controllers\HomeController::class, 'pdfReceiptDownload'])->name('pdf.receipt.download');
Route::get('pdf-qard-view/{refNo}', [App\Http\Controllers\HomeController::class, 'pdfQardView'])->name('pdf.qard.view');
Route::get('pdf-qard-refund-view/{refNo}', [App\Http\Controllers\RefundController::class, 'pdfQardView'])->name('pdf.qard.refund.view');
Route::get('pdf-receipt-view/{receiptNo}', [App\Http\Controllers\HomeController::class, 'pdfReceiptView'])->name('pdf.receipt.view');

// Refund Section Starts here
Route::post('refund', [App\Http\Controllers\RefundController::class, 'refund'])->name('refund');
Route::post('refund_document', [App\Http\Controllers\RefundController::class, 'refund_document'])->name('refund_document');
Route::get('/qard-hasana/refund-list', [App\Http\Controllers\RefundController::class, 'refund_list'])->name('refund_list');

// Refund section Ends here

// Qard User Info Update Starts Here
Route::get('/qard-hasanas/user-list', [App\Http\Controllers\HomeController::class, 'user_list'])->name('user_list');
Route::get('/qard-hasanas/user-list/{id}', [App\Http\Controllers\HomeController::class, 'user_edit'])->name('user_edit');
Route::post('/qard-hasanas/user-list/{id}', [App\Http\Controllers\HomeController::class, 'user_update'])->name('user_update');
Route::get('/qard-hasanas/approval-requests', [App\Http\Controllers\HomeController::class, 'approval_requests'])->name('approval_requests');
Route::get('/qard-hasanas/approval-requests/{id}', [App\Http\Controllers\HomeController::class, 'approve_request'])->name('approve_request');
// Qard User Info Update Ends Here

  Route::any('{slug}', function(){
     toastr()->error('URL Not Found!!!!!');
      return redirect('/');
  });

