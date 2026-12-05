<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('/test')->group(function(){


    Route::get('/showMembers','ActivityController@showMembers');
    //or
    //Route::get('/showMembers',[MemberController::class, 'showMembers']);

    //activities
    // Route::post('activities','ActivityController@store');
    // Route::post('activities/{activity_id}/items','ActivityController@storeLists');

    // Route::get('activities','ActivityController@show');
    // Route::get('activities/{activity_id}','ActivityController@getActivityById');

    // Route::patch('activities/{activity_id}','ActivityController@activityUpdate');
    // Route::patch('activities/{activity_id}/items/{item_id}','ActivityController@itemUpdate');

    // Route::delete('activities/{activity_id}','ActivityController@activityDestroy');
    // Route::delete('activities/{activity_id}/items/{item_id}','ActivityController@itemDestroy');
    Route::resource('activities','ActivityController');

    //members

    //Route::post('/memberLogin','MembersController@memberLogin')->name('memberLogin');


    /*Route::post('/memberSignup','MembersController@memberSignup');
    Route::post('/memberUpdate','MembersController@memberUpdate');
    Route::post('/passReset','MembersController@passReset');
    //messages
    Route::post('/sendMessage','sendMessage');
    Route::post('/sendRSVP','sendRSVP');
    //cateory
    Route::post('/cate','cate');
    Route::post('/cateDetail','cateDetail');
    //notification
    Route::get('/readNote','readNote');
    */

});

Route::namespace('API')->prefix('v1')->name('v1.')->group(function(){
    // Route::resource('/admin/users', 'Admin\UsersController',['except'=>['show','create','store']]);->middleware('can:manage-users')
    Route::apiResource('business','BusinessController');
    // Route::apiResource('todo','TodoController');
    Route::get('getTodo','TodoController@index');
    Route::post('feedRead','TodoController@read');
    Route::post('feedCreate','TodoController@store');
    Route::post('feedUpdate','TodoController@update');
    Route::post('feedDelete','TodoController@remove');

    Route::post('readNote','NotificationsController@readNote');
    Route::post('sendMessage','NotificationsController@sendMessage');
    Route::post('sendRSVP','NotificationsController@sendRSVP');
    Route::post('testfcm', 'NotificationsController@testfcm')->name('testfcm');
    //Route::apiResource('notification','NotificationsController');

    Route::post('/login', 'MemberController@login')->name('login');
    Route::post('/signup', 'MemberController@signup')->name('signup');
    Route::post('/update', 'MemberController@update')->name('update');
    Route::post('/passReset', 'MemberController@passReset')->name('passReset');

    //Route::post('/sendMessage','SendController@sendMessage');
    //Route::post('/sendRSVP','SendController@sendRSVP');

    Route::post('/cate','CategoryController@cate');
    Route::post('/cateDetail','CategoryController@cateDetail');
});
