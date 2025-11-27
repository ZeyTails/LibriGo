Route::middleware('auth:sanctum')->post('/favorite/toggle', [\\App\\Http\\Controllers\\FavoriteController::class, 'toggle']);
