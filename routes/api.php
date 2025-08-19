<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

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

Route::get('/user/{id}', function ($id) {
    return 'User '.$id;
});

Route::get('/health-check', [TestController::class, 'healthcheck']);
Route::post('/payments', [TestController::class, 'executePaymentParams']);
Route::post('/offline-payment', [TestController::class, 'executePaymentOffline']);
Route::post('/payments/travel', [TestController::class, 'executePaymentParams']);
Route::post('/payments/retail', [TestController::class, 'executePaymentParams']);
Route::post('/payments/digital-goods', [TestController::class, 'executePaymentParams']);
Route::post('/payments/ticketing', [TestController::class, 'executePaymentParams']);
Route::post('/payments/services', [TestController::class, 'executePaymentParams']);
Route::put('/payments/{id}', [TestController::class, 'confirmPaymentParams']);
Route::post('/payments/{id}/refunds', [TestController::class, 'totalAndPartialRefund']);
Route::delete('/payments/{id}/refunds/{refund_id}', [TestController::class, 'cancelTotalAndPartialRefund']);
Route::post('/tokens',[TestController::class, 'token']);
Route::post('/tokenscs',[TestController::class, 'tokenCs']);
Route::post('/batchclosure',[TestController::class, 'batchClosure']);
Route::post('/threeds/instruction', [TestController::class, 'threedsInstruction']);
Route::post('/generate/link', [TestController::class, 'generateLink']);
Route::post('/internal-token/tokens', [TestController::class, 'internalToken']);
Route::post('/internal-token/payments', [TestController::class, 'internalCryptogram']);