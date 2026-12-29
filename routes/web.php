<?php

use Illuminate\Support\Str;
use App\Http\Controllers;
use App\Models\Url;

use App\Http\Controllers\UrlController;

Route::post('/url_acortado', [UrlController::class,'storeShortUrl']);


Route::get('/form_url', function () {
    return view('form');
});

Route::get("/", function(){
    return view("form");
});

Route::get('/{codigo}', [UrlController::class,'rediccionShortUrl']);
