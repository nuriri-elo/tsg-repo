<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\StateController;



Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home.index');
    Route::get('/p/{slug}', 'page')->name('home.page');
    Route::get('/about', 'about')->name('home.about');
    Route::get('/contact', 'contact')->name('home.contact');
    Route::post('/contact', 'submitContactForm')->name('contact.submit');
    Route::get('/search', 'search')->name('home.search');
    Route::get('/events', 'events')->name('home.events');
    Route::get('/under-maintenance', 'maintenance')->name('home.maintenance');
});

Route::post('/subscription', [SubscriptionController::class, 'store'])->name('subscription.store');

Route::controller(PostController::class)->group(function () {
    Route::get('/blog', 'blog')->name('home.blog');
    Route::get('/b/{slug}', 'viewPost')->name('home.post');
    Route::get('/category/{category_link}', 'viewCategory')->name('home.category');
    Route::get('/pbat', 'pbat')->name('home.pbat');
});

Route::group(['middleware' => 'guest'], function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::get('/register', 'register')->name('individual.register');
        Route::get('/forgot-password', 'forgotPassword')->name('forgotPassword');
        Route::get('/verify-account/{email}/{password}', 'verifyAccount');
        Route::post('/register', 'handleRegistration')->name('handleRegistration');
        Route::post('/login', 'handleLogin');
        Route::post('/forgot-password', 'handleForgotPassword')->name('password.email');
        Route::get('/secure-otp', 'validateOtp');
        Route::post('/secure-otp', 'handleValidateOtp')->name('otp.verify');
        Route::post('/verify-account/{email}/{password}', 'handleVerification');
        Route::get('/new-password', 'newPassword')->name('password.confirm');
        Route::post('/new-password', 'handleNewPassword')->name('newPassword');
    });
});

Route::group(['middleware' => 'auth'], function () {

    Route::controller(DashboardController::class)->group(function () {
        Route::get('/dashboard', 'admin')->name('admin.home');
    });
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard/users', 'users')->name('admin.users');
        Route::get('/dashboard/members', 'members')->name('admin.members');
        Route::get('/dashboard/leaders', 'leaders')->name('admin.leaders');
        Route::get('/dashboard/view-profile/{id}', 'profile');
        Route::get('/dashboard/member-profile/{id}', 'memberProfile');
        Route::get('/dashboard/make-admin/{id}', 'makeAdmin');
        Route::get('/dashboard/approve-member/{id}', 'approveMember');
        Route::get('/dashboard/disapprove-member/{id}', 'disapproveMember');
        Route::get('/dashboard/transactions', 'transactions')->name('admin.transactions');
    });
    Route::controller(AuthController::class)->group(function () {
        Route::post('/dashboard/users', 'addAdmin')->name('admin.addAdmin');
    });
    Route::controller(CategoryController::class)->group(function () {
        Route::post('/dashboard/addCategory', 'addCategory')->name('admin.addCategory');
        Route::get('/dashboard/categories', 'categories')->name('admin.categories');
        Route::get('/dashboard/delete-category/{id}', 'destroy')->name('admin.deleteCategory');
        Route::get('/dashboard/get-category/{id}', 'getCategory');
        Route::post('/dashboard/update-category', 'update')->name('admin.updateCategory');
    });
    Route::controller(EventController::class)->group(function () {
        Route::post('/dashboard/addEvent', 'store')->name('admin.addEvent');
        Route::get('/dashboard/events', 'index')->name('admin.events');
        Route::get('/dashboard/delete-event/{id}', 'destroy')->name('admin.deleteEvent');
        Route::get('/dashboard/get-event/{id}', 'getEvent');
        Route::post('/dashboard/update-event', 'update')->name('admin.updateEvent');
    });
    Route::controller(PostController::class)->group(function () {
        Route::get('/dashboard/posts', 'index')->name('admin.posts');
        Route::get('/dashboard/editPost/{post_id}', 'edit')->name('admin.editPost');
        Route::post('/dashboard/editPost/{post_id}', 'update');
        Route::post('/dashboard/savePost', 'store')->name('admin.savePost');
        Route::delete('/dashboard/dlete-post/{id}', 'destroy')->name('post.destroy');
    });
    Route::controller(SettingController::class)->group(function () {
        Route::get('/dashboard/settings', 'index')->name('admin.settings');
        Route::post('/dashboard/save-settings', 'store')->name('admin.saveSettings');
    });
    Route::controller(PageController::class)->group(function () {
        Route::get('/dashboard/pages', 'index')->name('admin.pages');
        Route::post('/dashboard/save-page', 'store')->name('admin.savePage');
        Route::get('/dashboard/editPage/{page_id}', 'edit')->name('admin.editPage');
        Route::post('/dashboard/update-page', 'update')->name('admin.updatePage');
    });
    Route::controller(TeamController::class)->group(function () {
        Route::get('/dashboard/teams', 'index')->name('admin.teams');
        Route::post('/dashboard/add-team', 'store')->name('admin.addTeam');
        Route::get('/dashboard/get-team/{team_id}', 'show')->name('admin.editTeam');
        Route::post('/dashboard/update-team', 'update')->name('admin.updateTeam');
    });
    Route::controller(ImageController::class)->group(function () {
        Route::get('/dashboard/images', 'index')->name('admin.images');
        Route::get('/dashboard/delete-image/{file}', 'destroy');
        Route::post('/dashboard/uploadImage', 'store')->name('admin.uploadImage');
    });

    Route::controller(SliderController::class)->group(function () {
        Route::get('/dashboard/sliders', 'index')->name('admin.sliders');
        Route::post('/dashboard/save-slider', 'store')->name('admin.saveSlider');
        Route::get('/dashboard/delete-slider/{id}', 'destroy')->name('admin.deleteSlider');
    });

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/dashboard/my-profile', 'index')->name('admin.profile');
        Route::post('/dashboard/update-profile', 'update')->name('admin.updateProfile');
    });

    Route::controller(FaqController::class)->group(function () {
        Route::post('/dashboard/addFaq', 'store')->name('admin.addFaq');
        Route::get('/dashboard/faqs', 'index')->name('admin.faqs');
        Route::get('/dashboard/delete-faq/{faq_id}', 'destroy')->name('admin.deleteFaq');
        Route::get('/dashboard/get-faq/{id}', 'getFaq');
        Route::post('/dashboard/update-faq', 'update')->name('admin.updateFaq');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});

Route::get('/nationals', [StateController::class, 'index'])->name('nationals');

Route::get('/sub-nationals', [StateController::class, 'showSubNational'])->name('sub-nationals');

Route::get('/region', [StateController::class, 'showRegions'])->name('region');


Route::get('/state-register/{state}', [StateController::class, 'showRegistrationForm'])->name('state.register');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/fg-ministries', function () {
    return view('fg-ministries');
})->name('fg-ministries');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');


Route::get('/group-reg', function () {
    return view('group-reg');
})->name('group-reg');
