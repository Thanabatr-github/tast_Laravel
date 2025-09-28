<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;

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

Route::get('/', fn () => redirect()->route('members.index'));
Route::resource('members', MemberController::class);

Route::get('/reports/age', [MemberController::class, 'ageReport'])->name('members.age_report');

Route::fallback(function () {
    return "<center><br><br><h2>ขออภัย ไม่พบหน้าที่ค้นหา</h2><a href='/'>กลับหน้าแรก</a></center>";
});
