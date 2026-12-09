<?php

use App\Http\Controllers\Internal\ToolController;
use Illuminate\Support\Facades\Route;

Route::middleware(['internal.service', 'throttle:internal'])->group(function (): void {
    Route::get('/tools', [ToolController::class, 'index'])->name('internal.tools.index');
    Route::post('/tools/{tool}/execute', [ToolController::class, 'execute'])->name('internal.tools.execute');
});
