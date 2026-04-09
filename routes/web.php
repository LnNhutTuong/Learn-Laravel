<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
// use Illuminate\Support\Facades\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/trang-chu',[HomeController::class, 'index']);
Route::get('/trang-chu1',[HomeController::class, 'index1']);
Route::get('/trang-chu2',[HomeController::class, 'index2']);

Route::controller(HomeController::class)->group(function () {
    Route::get('/trang-chu', 'index');
    Route::get('/trang-chu1', 'index1');
    Route::get('/trang-chu2', 'index2');
});

Route::prefix('admin')->name('admin.')->group(function(){

    Route::get('/dashboard',function(){
        return 'Route dashboard admin';
    });

    Route::get('/user', function (Request $request) {
        
        if($request -> isMethod('post')){
            $newName = $request -> input('name');

            session(['name' => $newName]);

            return "After update name: ". session('name');
        }
        else if ($request->isMethod('get')){

        return "User with ID: ";    
        }
        else{
            return 'Other';
        }
    });

})


?> 