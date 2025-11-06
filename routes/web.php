<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', function () {
    return view('index');
});

Route::get('/ayuda', function () {
    return view('ayuda');
});

Route::get('/carrito', function () {
    return view('carrito');
});

Route::get('/categoria_bolso', function () {
    return view('categoria_bolso');
});

Route::get('/favoritos', function () {
    return view('favoritos');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/logout', function () {
    return view('logout');
});

Route::get('/manejar_favoritos', function () {
    return view('manejar_favoritos');
});

Route::get('/mis pedidos', function () {
    return view('mis pedidos');
});

Route::get('/pagar', function () {
    return view('pagar');
});

Route::get('/productos', function () {
    return view('productos');
});

Route::get('/registrarse', function () {
    return view('registrarse');
});







