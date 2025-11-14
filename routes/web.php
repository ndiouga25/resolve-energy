<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;



Route::get('/',[SaleController::class, 'getListSaleAgents'])->name('listSaleAgents');
Route::get('/addSaleTarget/{saleAgentId}',[SaleController::class, 'addSaleTarget'])->name('addTarget');
Route::post('/saveSaleTarget',[SaleController::class, 'saveSaleTarget'])->name('saveTarget');

Route::get('/editSaleTarget/{saleAgentId}',[SaleController::class, 'editSaleTarget'])->name('editTarget');
Route::post('/updateSaleTarget/{saleTargetId}',[SaleController::class, 'updateSaleTarget'])->name('updateTarget');

