<?php

use App\Http\Controllers\PrintCheckupController;
use Illuminate\Support\Facades\Route;

Route::get('/checkups/{checkup}/print', PrintCheckupController::class)->name('checkups.print');
