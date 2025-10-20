<?php

use App\Http\Controllers\Customer;
use Illuminate\Support\Facades\Route;

Route::get('/',[Customer::class,'index'])->name('customer.index');
Route::get('/create',[Customer::class,'create'])->name('customer.create');
Route::post('/store',[Customer::class,'store'])->name('customer.store');
Route::get('/edit/{id}',[Customer::class,'edit'])->name('customer.edit');
Route::post('/update/{id}',[Customer::class,'update'])->name('customer.update');
Route::get('/delete/{id}',[Customer::class,'delete'])->name('customer.delete');
