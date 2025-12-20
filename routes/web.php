<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get("/login", function () {
    return view("login");
});

Route::get("/contact", function () {
    return view("contact");
});

route::get("/service", function() {
    return view("Services");
});

route::get("/login", function() {
    return view("Login");
});
