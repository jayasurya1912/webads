<?php

use App\Http\Controllers\Admincontroller;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/',[MainController::class,'index']);
Route::get('/about',[MainController::class,'about']);
Route::get('/contact',[MainController::class,'contact']);
Route::get('/clients',[MainController::class,'client']);
Route::get('/web-service',[MainController::class,'web']);
Route::get('/seo',[MainController::class,'seo']);
Route::get('/google-ads',[MainController::class,'googleads']);
Route::get('/social-media',[MainController::class,'socialmedia']);
Route::get('/lead',[MainController::class,'lead']);
Route::get('/personal',[MainController::class,'personal']);
Route::get('/brand',[MainController::class,'brand']);
Route::get('/influencer-marketing',[MainController::class,'influence']);
Route::get('/animation',[MainController::class,'animation']);
Route::get('/explainer-video',[MainController::class,'explainervideo']);
Route::get('/blog',[MainController::class,'blog']);
Route::get('/viewblog/{id}',[MainController::class,'viewblog']);
Route::get('/login',[MainController::class,'login']);
Route::get('/service',[MainController::class,'service']);

Route::post('/post-mail', [MainController::class, 'send']);

Route::post('/adminlogin',[MainController::class,'loginadmin']);
Route::get('/admin',[Admincontroller::class,'admin']);
Route::get('/adminblogs',[Admincontroller::class,'adminblogs']);
Route::get('/adminmail',[Admincontroller::class,'adminmail']);
Route::post('/upload', [Admincontroller::class, 'upload'])->name('upload');
Route::post('/store', [Admincontroller::class, 'store']);
Route::get('/fetch', [Admincontroller::class, 'fetch']);
Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
Route::delete('/delete/{id}', [Admincontroller::class, 'destroy']);


