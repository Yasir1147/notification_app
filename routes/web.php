<?php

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

use Illuminate\Support\Facades\Route;

/*Route::group(['middleware' => ['web'], function(){
    Route::get('/', 'ShopifyController@access');
    Route::get('auth-callback', 'ShopifyController@authCallback');
}]);*/


/*Route::get('/', function () {
    return view('welcome');
});*/


\URL::forceScheme('https');
\URL::forceRootUrl(env('APP_URL'));

Route::middleware(['web', 'payment'])->group(function () {

    // ----- entry point for app

    Route::get('/', [
        'as' => 'landing-page',
        'uses' => 'ShopifyController@access'
    ])->middleware('odin');

    //Route::get('/', 'ShopifyController@dev');

    // ----- callbacks

    Route::get('/auth-callback', [
        'as' => 'shopify-auth-callback',
        'uses' => 'ShopifyController@authCallback'
    ])->middleware('odin');

    Route::get('/charge-callback', [
        'as' => 'shopify-charge-callback',
        'uses' => 'ShopifyController@chargeCallback'
    ]);
    

    // ----- uninstall hook callback

    
    Route::post('/hooks/uninstall', [
        'as' => 'hooks.uninstall',
        'uses' => 'IntegrityController@uninstall'
        
    ]);
    
    // ----- order hook callback

    Route::post('/hooks/order', [
        'as' => 'hooks.order',
        'uses'  => 'IntegrityController@order'
    ]);
    

    // ----- GDPR Customer data erasure callback

    Route::post('/hooks/erase-customers', [
        'as' => 'hooks.eraseCustomers',
        'uses' => 'IntegrityController@eraseCustomers'
    ]);
    
    // ----- GDPR Shop Data erasure callback

    Route::post('/hooks/erase-shop', [
        'as' => 'hooks.eraseShop',
        'uses' => 'IntegrityController@eraseShop'
    ]);

    Route::get('/accept-billing', [
        'as' => 'pages.requestBilling',
        'uses' => 'IntegrityController@requestBilling'
    ]);

    // ----- billing status page

    Route::get('/restart-billing', [
        'as' => 'pages.restartBilling',
        'uses' => 'ShopifyController@restartBilling'
    ]);

    // ----- affiliate intermediate page

    Route::get('/affiliate', [
        
        'as' => 'pages.affiliate',
        'uses' => 'ShopifyController@affiliate'
        
    ]);

    // ----- free pass intermediate page

    Route::get('/free-pass', [
        'as' => 'pages.freePass',
        'uses' => 'ShopifyController@freePass'
    ]);

    // ----- normal script hook route

    Route::get('/pull/lazy/js/{shop}', [
        'as' => 'lazy.js',
        'uses' => 'PullController@lazy'
    ])->middleware('cors');



    // ----- hook routes for urls injected via theme injection


    Route::get('/pull/js/{shop}/{integrity?}', [
        'as' => 'pull.js',
        'uses' => 'PullController@js'
    ])->middleware('cors');
    Route::get('/pull/css/{shop}', [
        'as' => 'pull.css',
        'uses' => 'PullController@css'
    ])->middleware('cors');


    Route::get('check-integrity.json', 'IntegrityController@check');
    Route::get('fix-integrity.json', 'IntegrityController@fix');
    Route::patch('/clean-uninstall.json', 'IntegrityController@cleanUninstall');
    


    Route::get('getOrder', 'IntegrityController@order');
    Route::get('check', 'PullController@getParams');
    Route::post('settings', 'SettingsController@get');
    Route::post('settings/save', 'SettingsController@store');
    Route::post('settings/status-update', 'SettingsController@statusUpdate');
    Route::post('settings/settings-delete', 'SettingsController@delete');
    Route::get('/hit-view','ViewsController@store')->middleware('cors');
    Route::post('/fetch-statics','ViewsController@getStatics');
    Route::get('/hit-imper','ImpressionsController@store')->middleware('cors');
    Route::get('timeConfiguration', 'ShopifyController@get');
    Route::post('time-sett/save', 'ShopifyController@store');
    Route::post('/get-popups', 'SettingsController@getPopups');


    Route::get('/get-products', 'SettingsController@getProducts')->middleware('cors');




});
Route::get('/free-pass-expired', [
    'as' => 'pages.freePassExpired',
    'uses'  => 'ShopifyController@freePassExpired'
]);
Route::view('/theme-injection', 'theme-injection');