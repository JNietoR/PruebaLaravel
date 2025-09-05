<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProvinciaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [ProfileController::class, 'changepassword'])->name('profile.change-password');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::get('/blank-page', [App\Http\Controllers\HomeController::class, 'blank'])->name('blank');

    Route::get('/hakakses', [App\Http\Controllers\HakaksesController::class, 'index'])->name('hakakses.index')->middleware('superadmin');
    Route::get('/hakakses/edit/{id}', [App\Http\Controllers\HakaksesController::class, 'edit'])->name('hakakses.edit')->middleware('superadmin');
    Route::put('/hakakses/update/{id}', [App\Http\Controllers\HakaksesController::class, 'update'])->name('hakakses.update')->middleware('superadmin');
    Route::delete('/hakakses/delete/{id}', [App\Http\Controllers\HakaksesController::class, 'destroy'])->name('hakakses.delete')->middleware('superadmin');

    Route::get('/table-example', [App\Http\Controllers\ExampleController::class, 'table'])->name('table.example');
    Route::get('/clock-example', [App\Http\Controllers\ExampleController::class, 'clock'])->name('clock.example');
    Route::get('/chart-example', [App\Http\Controllers\ExampleController::class, 'chart'])->name('chart.example');
    Route::get('/form-example', [App\Http\Controllers\ExampleController::class, 'form'])->name('form.example');
    Route::get('/map-example', [App\Http\Controllers\ExampleController::class, 'map'])->name('map.example');
    Route::get('/calendar-example', [App\Http\Controllers\ExampleController::class, 'calendar'])->name('calendar.example');
    Route::get('/gallery-example', [App\Http\Controllers\ExampleController::class, 'gallery'])->name('gallery.example');
    Route::get('/todo-example', [App\Http\Controllers\ExampleController::class, 'todo'])->name('todo.example');
    Route::get('/contact-example', [App\Http\Controllers\ExampleController::class, 'contact'])->name('contact.example');
    Route::get('/faq-example', [App\Http\Controllers\ExampleController::class, 'faq'])->name('faq.example');
    Route::get('/news-example', [App\Http\Controllers\ExampleController::class, 'news'])->name('news.example');
    Route::get('/about-example', [App\Http\Controllers\ExampleController::class, 'about'])->name('about.example');

    //Provincias
    Route::get('/provincias', [ProvinciaController::class, 'index'])->name('provincias.index');
    Route::get('/provincias/crear', [ProvinciaController::class, 'crear'])->name('provincias.crear');
    Route::post('/provincias', [ProvinciaController::class, 'guardar'])->name('provincias.guardar');
    Route::get('/provincias/{id}', [ProvinciaController::class, 'mostrar'])->name('provincias.mostrar');
    Route::get('/provincias/{id}/editar', [ProvinciaController::class, 'editar'])->name('provincias.editar');
    Route::put('/provincias/{id}', [ProvinciaController::class, 'actualizar'])->name('provincias.actualizar');
    Route::delete('/provincias/{id}', [ProvinciaController::class, 'eliminar'])->name('provincias.eliminar');

    //Clientes
    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/crear', [ClienteController::class, 'crear'])->name('clientes.crear');
    Route::post('/clientes', [ClienteController::class, 'guardar'])->name('clientes.guardar');
    Route::get('/clientes/{id}', [ClienteController::class, 'mostrar'])->name('clientes.mostrar');
    Route::get('/clientes/{id}/editar', [ClienteController::class, 'editar'])->name('clientes.editar');
    Route::put('/clientes/{id}', [ClienteController::class, 'actualizar'])->name('clientes.actualizar');
    Route::delete('/clientes/{id}', [ClienteController::class, 'eliminar'])->name('clientes.eliminar');

    //Presupuestos
    Route::get('/presupuestos', [PresupuestoController::class, 'index'])->name('presupuestos.index');
    Route::get('/presupuestos/crear', [PresupuestoController::class, 'crear'])->name('presupuestos.crear');
    Route::post('/presupuestos', [PresupuestoController::class, 'guardar'])->name('presupuestos.guardar');
    Route::get('/presupuestos/{id}', [PresupuestoController::class, 'mostrar'])->name('presupuestos.mostrar');
    Route::get('/presupuestos/{id}/editar', [PresupuestoController::class, 'editar'])->name('presupuestos.editar');
    Route::put('/presupuestos/{id}', [PresupuestoController::class, 'actualizar'])->name('presupuestos.actualizar');
    Route::delete('/presupuestos/{id}', [PresupuestoController::class, 'eliminar'])->name('presupuestos.eliminar');
});
