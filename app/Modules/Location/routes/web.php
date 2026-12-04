<?php

declare(strict_types=1);

use App\Modules\Location\Http\Controllers\LocationInsightController;
use Illuminate\Support\Facades\Route;

Route::get('/insights/locations', LocationInsightController::class)->name('locations.insights');
