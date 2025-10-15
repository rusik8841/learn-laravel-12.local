<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
Route::get('/user', function (Request $request) {
    $json = [
        'surname' => 'Шмальц',
        'name' => 'Руслан',
        'age' => 18,
        'sex' => true,
    ];
    return response()->json($json) -> setStatusCode(400, 'HEHEHEHEHE');
});


/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

