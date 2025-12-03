<?php

use App\Http\Controllers\Client\HomepageController;
use Illuminate\Support\Facades\Route;


Route::prefix("")->controller(HomepageController::class)->group(function () {
    Route::get("","index")->name("homepage");
    Route::get("about","about")->name("about");
    Route::get("services","services")->name("services");
    Route::get("why-pathology-express-matters","why_pe")->name("why.pe");
    Route::get("partners","partners")->name("partners");
});