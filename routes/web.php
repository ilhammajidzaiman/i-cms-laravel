<?php

use App\Enums\RoleEnum;
use App\Http\Controllers;
use App\Http\Controllers\Private;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('root');

require __DIR__ . '/auth.php';
