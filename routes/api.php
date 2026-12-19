<?php

use Illuminate\Http\Request;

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

// Public Real Estate REST JSON API
Route::get('/properties', 'Api\RealEstateApiController@properties');
Route::get('/properties/{slug}', 'Api\RealEstateApiController@propertyShow');
Route::get('/cities', 'Api\RealEstateApiController@cities');
Route::get('/agents', 'Api\RealEstateApiController@agents');
Route::get('/posts', 'Api\RealEstateApiController@posts');
