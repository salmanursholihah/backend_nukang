<?php
// Tempel ke dalam group middleware auth yang sudah ada di routes/api.php
// (middleware yang sama dengan route profil/order). Tambahkan di atas file:
// use App\Http\Controllers\Api\UserAddressController;

Route::get('/addresses', [UserAddressController::class, 'index']);
Route::post('/addresses', [UserAddressController::class, 'store']);
Route::put('/addresses/{id}', [UserAddressController::class, 'update']);
Route::put('/addresses/{id}/default', [UserAddressController::class, 'setDefault']);
Route::delete('/addresses/{id}', [UserAddressController::class, 'destroy']);
