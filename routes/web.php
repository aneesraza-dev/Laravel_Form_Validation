<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;



Route::get("/", [HomeController::class, "index"]);


Route::get("/about", function () {
    return view("about");
});

Route::get("/contact", [HomeController::class, "contactinfo"]);


Route::get("/faq", function () {
    return view("faq");
});


Route::get("/student/",[HomeController::class,"studentindex"]);
Route::get("/student/create",[HomeController::class,"studentcreate"]);
Route::get("/student/edit/{id}",[HomeController::class,"studentedit"]);

Route::post("/student/create/action",[HomeController::class,"studentcreateaction"]);