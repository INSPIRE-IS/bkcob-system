<?php

use Illuminate\Support\Facades\Route;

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

//Route::get('/', function () {return view('welcome');})->name('welcome');
Route::get('/', 'HomeController@index')->name('welcome');
Route::get('/privacy-policy', function () {return view('privacy-policy');})->name('privacy-policy');
Route::get('/legal-details', function () {return view('legal-details');})->name('legal-details');
Route::get('/terms-conditions', function () {return view('terms-conditions');})->name('terms-conditions');
Auth::routes();

//Route::get('/home', function() {return view('home'); })->name('home')->middleware('auth');

Route::get('/home', 'HomeController@index')->name('home');

Route::namespace('Admin')->prefix('admin')->name('admin.')->group(function(){
    //Route::resource('/admin/users', 'Admin\UsersController',['except'=>['show','create','store']]);->middleware('can:manage-users')
    Route::get('templates/articles/new', function() {return view('admin/templates/articles/new'); })->name('articles-new');
    Route::get('templates/articles/manage', function() {return view('admin/templates/articles/manage'); })->name('articles-manage');
    Route::get('templates/articles/comments', function() {return view('admin/templates/articles/comments'); })->name('articles-comments');
    Route::get('templates/articles/categories', function() {return view('admin/templates/articles/categories'); })->name('articles-categories');
    Route::get('templates/images/upload', function() {return view('admin/templates/images/upload'); })->name('images-upload');
    Route::get('templates/images/gallery', function() {return view('admin/templates/images/gallery'); })->name('images-gallery');
    Route::get('templates/images/albums', function() {return view('admin/templates/images/albums'); })->name('images-albums');
    Route::get('templates/images/settings', function() {return view('admin/templates/images/settings'); })->name('images-settings');
    Route::get('templates/widgets/tabs', function() {return view('admin/templates/widgets/tabs'); })->name('widgets-tabs');
    Route::get('templates/widgets/carousel', function() {return view('admin/templates/widgets/carousel'); })->name('widgets-carousel');
    Route::get('templates/widgets/modals', function() {return view('admin/templates/widgets/modals'); })->name('widgets-modals');
    Route::get('templates/widgets/popups', function() {return view('admin/templates/widgets/popups'); })->name('widgets-popups');
    Route::get('templates/widgets/charts', function() {return view('admin/templates/widgets/charts'); })->name('widgets-charts');
    Route::get('templates/events/calendar', function() {return view('admin/templates/events/calendar'); })->name('events-calendar');
    Route::get('templates/events/event', function() {return view('admin/templates/events/event'); })->name('events-event');
    Route::get('templates/events/appointments', function() {return view('admin/templates/events/appointments'); })->name('events-appointments');
    Route::get('templates/elements/buttons', function() {return view('admin/templates/elements/buttons'); })->name('elements-buttons');
    Route::get('templates/elements/badges', function() {return view('admin/templates/elements/badges'); })->name('elements-badges');
    Route::get('templates/elements/cards', function() {return view('admin/templates/elements/cards'); })->name('elements-cards');
    Route::get('templates/elements/icons', function() {return view('admin/templates/elements/icons'); })->name('elements-icons');
    Route::get('templates/elements/navs', function() {return view('admin/templates/elements/navs'); })->name('elements-navs');
    Route::get('templates/elements/alerts', function() {return view('admin/templates/elements/alerts'); })->name('elements-alerts');

    Route::resource('/home', 'HomeController',['except'=>['show','create','store']]);
    Route::resource('/users', 'UsersController',['except'=>['show','create','store']]);
});

Route::namespace('Author')->prefix('author')->name('author.')->group(function(){
    //Route::resource('/admin/users', 'Admin\UsersController',['except'=>['show','create','store']]);->middleware('can:manage-users')
    Route::get('/business/getBC', 'BusinessesController@getBC','getBC');
    Route::get('/businessData', 'BusinessesController@businessData');
    Route::get('/membersData', 'MembersController@membersData');
    Route::get('/notificationData', 'NotificationsController@notificationData');
    Route::resource('/home', 'HomeController',['except'=>['show','create','store']]);
    Route::resource('/business', 'BusinessesController',['except'=>['edit','create']]);
    Route::resource('/member', 'MembersController',['except'=>['edit','create']]);
    //Route::post('/notification-store', 'NotificationsController@notificationStore')->name('notification-store');
    Route::resource('/notification', 'NotificationsController',['except'=>['edit']]);//,'create'
    Route::resource('/industry', 'IndustriesController');
    Route::resource('/sector', 'SectorsController');
    Route::resource('/type', 'TypesController');
});

Route::namespace('User')->prefix('user')->name('user.')->group(function(){
    //Route::resource('/admin/users', 'Admin\UsersController',['except'=>['show','create','store']]);->middleware('can:manage-users')

    //Route::resource('/users', 'UsersController',['except'=>['show','create','store']]);
});
Route::get('/clear-cache', function() {
    $run = Artisan::call('config:clear');
    $run = Artisan::call('cache:clear');
    $run = Artisan::call('config:cache');
    return 'FINISHED';
});
//Route::redirect('/logout', '/login');
