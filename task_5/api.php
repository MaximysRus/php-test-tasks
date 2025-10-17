Route::middleware('auth:sanctum')->group(function () {
    Route::get('/product', [ProductController::class, 'index']);
    Route::post('/product', [ProductController::class, 'store']);
    Route::patch('/product/{id}', [TemplateController::class, 'update']);
    Route::delete('/product/{id}', [TemplateController::class, 'delete']);
});