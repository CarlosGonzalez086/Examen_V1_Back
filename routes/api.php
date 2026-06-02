<?php
use App\Http\Controllers\ContactoController;

Route::prefix('contactos')->group(function () {

    Route::get(
        '/',
        [ContactoController::class, 'listar']
    );

    Route::get(
        '/{id}',
        [ContactoController::class, 'obtener']
    );

    Route::post(
        '/',
        [ContactoController::class, 'crear']
    );

    Route::put(
        '/{id}',
        [ContactoController::class, 'actualizar']
    );

    Route::delete(
        '/{id}',
        [ContactoController::class, 'eliminar']
    );
});