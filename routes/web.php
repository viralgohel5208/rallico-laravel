<?php

//use Illuminate\Support\Facades\Route;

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

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::group(['middleware' => 'auth'], function () {

    Route::get('/dashboard', [App\Http\Controllers\Auth\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pages', [App\Http\Controllers\Auth\PagesController::class, 'page'])->name('pages');

    Route::get('/page/{id}',[App\Http\Controllers\Auth\PagesController::class, 'pageEdit'])->name('editpage');
    Route::post('/page/{id}',[App\Http\Controllers\Auth\PagesController::class, 'pageUpdate'])->name('updatepage');

    Route::get('/settings',  [App\Http\Controllers\Auth\SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [App\Http\Controllers\Auth\SettingsController::class, 'store'])->name('settings.store');

    Route::get('/contacts', [App\Http\Controllers\Auth\DashboardController::class, 'contacts'])->name('contacts');
    Route::get('/getContacts', [App\Http\Controllers\Auth\DashboardController::class, 'getContacts'])->name('getContacts');
    Route::delete('/contact/delete/{id}', [App\Http\Controllers\Auth\DashboardController::class, 'deleteContacts'])->name('deleteContacts');

    Route::get('/subscribers', [App\Http\Controllers\Auth\DashboardController::class, 'subscribers'])->name('subscribers');
    Route::get('/getSubscribers', [App\Http\Controllers\Auth\DashboardController::class, 'getSubscribers'])->name('getSubscribers');

    Route::get('/promembers', [App\Http\Controllers\Auth\DashboardController::class, 'promember'])->name('promembers');
    Route::get('/getProMember', [App\Http\Controllers\Auth\DashboardController::class, 'getProMember'])->name('getProMember');

    Route::get('/edit-account-info', [App\Http\Controllers\Auth\SettingsController::class, 'accountInfo'])->name('admin.account.info');
    Route::post('/edit-account-info', [App\Http\Controllers\Auth\SettingsController::class, 'accountInfoStore'])->name('admin.account.info.store');
    Route::post('/change-password', [App\Http\Controllers\Auth\SettingsController::class, 'changePasswordStore'])->name('admin.account.password.store');

    Route::get('/slider', [App\Http\Controllers\Auth\SliderController::class, 'index']);
    Route::post('/slider', [App\Http\Controllers\Auth\SliderController::class, 'slider'])->name('slider');
    Route::post('/sliderDestroy/{id}', [App\Http\Controllers\Auth\SliderController::class, 'destroy'])->name('slider.destroy');

    Route::get('/gallery', [App\Http\Controllers\Auth\GalleryController::class, 'index']);
    Route::post('/gallery', [App\Http\Controllers\Auth\GalleryController::class, 'gallery'])->name('gallery');
    Route::post('/galleryDestroy/{id}', [App\Http\Controllers\Auth\GalleryController::class, 'destroy'])->name('gallery.destroy');

    Route::get('/experience', [App\Http\Controllers\Auth\ExperienceController::class, 'index']);
    Route::post('/experience', [App\Http\Controllers\Auth\ExperienceController::class, 'experience'])->name('experience');
    Route::post('/experienceDestroy/{id}', [App\Http\Controllers\Auth\ExperienceController::class, 'destroy'])->name('experience.destroy');

    Route::get('/price/list', [App\Http\Controllers\Auth\PriceController::class, 'index']);
    Route::post('/price/list', [App\Http\Controllers\Auth\PriceController::class, 'priceList'])->name('priceList');
    Route::post('/priceDestroy/{id}', [App\Http\Controllers\Auth\PriceController::class, 'destroy'])->name('price.destroy');

    Route::get('/price/promember', [App\Http\Controllers\Auth\PriceController::class, 'proPrice']);
    Route::post('/price/promember', [App\Http\Controllers\Auth\PriceController::class, 'pricePromember'])->name('pricePromember');
    //Route::post('/priceDestroy/{id}', [App\Http\Controllers\Auth\PriceController::class, 'destroy'])->name('price.destroy');

    Route::get('/price/promember', [App\Http\Controllers\Auth\PriceController::class, 'proPrice']);
    Route::post('/price/promember', [App\Http\Controllers\Auth\PriceController::class, 'pricePromember'])->name('pricePromember');

    //Route::resource('Infodesk', [App\Http\Controllers\Auth\InfodeskController::class, 'index']);
    Route::get('/Infodesk', [App\Http\Controllers\Auth\InfodeskController::class, 'index']);
    Route::post('/Infodesk', [App\Http\Controllers\Auth\InfodeskController::class, 'Infodesk'])->name('Infodesk');
    Route::get('/InfodeskEdit/{id}', [App\Http\Controllers\Auth\InfodeskController::class, 'edit'])->name('Infodesk.edit');
    Route::post('/InfodeskDestroy/{id}', [App\Http\Controllers\Auth\InfodeskController::class, 'destroy'])->name('Infodesk.destroy');

    Route::get('/filesdata', [App\Http\Controllers\Auth\DashboardController::class, 'filesData'])->name('filesdata');
    Route::get('/getfilesData', [App\Http\Controllers\Auth\DashboardController::class, 'getfilesData'])->name('getfilesData');

    Route::get('/memorywall',[App\Http\Controllers\Auth\PagesController::class, 'memoryWallEdit'])->name('memoryWalledit');
    Route::post('/memorywallUpdate/{id}',[App\Http\Controllers\Auth\PagesController::class, 'memoryWallUpdate'])->name('memoryWallupdate');
});

Auth::routes();


Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/metal-print', [App\Http\Controllers\HomeController::class, 'metalPrint'])->name('metal-print');
Route::get('/pro-member', [App\Http\Controllers\HomeController::class, 'proMember'])->name('pro-member');

Route::get('/cubicals', [App\Http\Controllers\HomeController::class, 'cubicals'])->name('cubicals');
Route::get('/information-desk', [App\Http\Controllers\HomeController::class, 'informationDesk'])->name('information-desk');
Route::get('/split-pannels', [App\Http\Controllers\HomeController::class, 'splitPannels'])->name('split-pannels');

//Route::get('/contact', [App\Http\Controllers\ContactUsFormController::class, 'contact'])->name('contact');
Route::get('/contact', [App\Http\Controllers\ContactUsFormController::class, 'createForm'])->name('contact');
Route::post('/contact', [App\Http\Controllers\ContactUsFormController::class, 'ContactUsForm'])->name('contact.store');

//Route::get('/pro-member-form', [App\Http\Controllers\HomeController::class, 'proMemberForm'])->name('pro-member-form');
Route::get('/pro-member-form', [App\Http\Controllers\ProMemberRegController::class, 'createForm'])->name('pro-member-form');
Route::post('/pro-member-form', [App\Http\Controllers\ProMemberRegController::class, 'ProMemberForm'])->name('pro-member-form.store');

Route::get('/memory-wall', [App\Http\Controllers\HomeController::class, 'memoryWall'])->name('memory-wall');
Route::get('/send-file', [App\Http\Controllers\HomeController::class, 'sendFile'])->name('send-file');

Route::post('/subscribersdata', [App\Http\Controllers\HomeController::class, 'SubscribersDataStore'])->name('subscribers.store.data');
Route::post('/sendfiles-data', [App\Http\Controllers\ContactUsFormController::class, 'filesDataStore'])->name('filesdata.store');