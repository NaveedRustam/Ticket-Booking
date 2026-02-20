<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\leagController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MatchesController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\TiketsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\WelcomeController;
use App\Models\Payments;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Auth;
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



Auth::routes();
Route::get('/', function () {
    return view('welcome');
})->middleware('check')->name('welcome');


Route::get('/home', function () {
    $countPay = Payments::sum('amount');
    $payment = Payments::all();
    return view('dashpoard' , compact('countPay' , 'payment'));
})->middleware('check')->name('home');

Route::get('/' , [WelcomeController::class , 'all'])->name('welcome');
// user all ==========================================================
Route::get('/userall', [UsersController::class, 'index'])->name('all.user');

// delete all ==========================================================
Route::get('/userdelete/{id}', [UsersController::class, 'delete'])->name('delete.user');

// create all ==========================================================
Route::get('/usercreate', [UsersController::class, 'create'])->name('create.user');
Route::post('/userstore', [UsersController::class, 'store'])->name('store.user');

// edit all ==========================================================
Route::get('/useredit/{id}', [UsersController::class, 'edit'])->name('edit.user');
Route::post('/userupdate', [UsersController::class, 'update'])->name('update.user');

// ================================================================================
// ================================================================================


// all matche =====================================================================
Route::get('/allmatche',[MatchesController::class, 'index'])->name('all.matche');

Route::get('/deletematch/{id}', [MatchesController::class, 'delete'])->name('delete.match');

Route::get('/matchecreate', [MatchesController::class, 'create'])->name('create.matche');
Route::post('/matchestore', [MatchesController::class, 'store'])->name('store.matche');


Route::get('/matchedit/{id}', [MatchesController::class, 'edit'])->name('edit.match');
Route::post('/matchupdate', [MatchesController::class, 'update'])->name('update.matche');

// ==============================================================
// ==============================================================

Route::post('/checkout' , [StripeController::class , 'check'])->name('checkout')->middleware('auth');
Route::get('/checkout/success', [StripeController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [StripeController::class, 'cancel'])->name('checkout.cancel');


// ===================================================================
//   dashboard
Route::get('/tiketall', [TiketsController::class, 'index'])->name('all.ticket');


// =======================================================================
// =======================================================================

// user
Route::get('/tiketsall', [TiketsController::class, 'all'])->name('all.tikets');


// ========================================================================
// ========================================================================

// location
Route::get('/location', [LocationController::class, 'index'])->name('all.location');


Route::post('/pay' , [PaymentsController::class , 'index'])->name('check');

Route::get('del/{id}' , [TiketsController::class, 'del'])->name('tiket.del');


Route::get('delUserTiket/{id}' , [TiketsController::class, 'delete'])->name('tiket.del.user');

