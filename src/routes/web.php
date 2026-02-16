<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\KrathongController;
use App\Http\Controllers\Admin\WishController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Route::get('/dummy', function () {
//     dd(Hash::make('123456'));
// });

Route::get('/',[WelcomeController::class,'index']);
Route::post('/api/post',[WelcomeController::class,'store']);


Route::get('/loikrathong',[WelcomeController::class,'create']);
Route::get('/loikrathong/thankyou',[WelcomeController::class,'thankyou']);




Route::get('/api/student',[StudentController::class,'index']);

Route::get('/api/student/{id}',[StudentController::class,'show']);

Route::post('/api/student',[StudentController::class,'store']);

Route::post('/api/student/{id}',[StudentController::class,'update']);

Route::delete('/api/student/{id}',[StudentController::class,'destroy']);

#middlewareตรวจบัตร
// Route::get('/admin',function(){
//     dd('admin');
// });

Route::prefix('admin')->group(function(){
    Route::get('/login',[LoginController::class,'index'])->name('login');
    Route::post('/login',[LoginController::class,'store']);
    Route::middleware(['auth'])->group(function(){

        Route::get('/logout',[LoginController::class,'logout']);

        Route::get('/',[DashBoardController::class,'index']);
        Route::get('/krathong',[KrathongController::class,'index']);
        Route::get('/krathong/create',[KrathongController::class,'create']);
        Route::post('/krathong/store',[KrathongController::class,'store']);
        Route::get('/krathong/{krathong}/edit',[KrathongController::class,'edit'])->name('admin.krathong.edit');
        Route::post('/krathong/{krathong}/update',[KrathongController::class,'update']);

        Route::delete('/krathong/{krathong}',[KrathongController::class,'destroy']);
        


        Route::get('/wish',[WishController::class,'index']);

        Route::delete('/wish/{krathongPost}',[WishController::class,'destroy']);
        
    
    });
});

