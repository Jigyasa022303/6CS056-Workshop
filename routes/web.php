    // Students: both admin and normal users can view
    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    // Students: only admin can manage
    Route::middleware('admin')->group(function () {
        Route::get('/students/create', [StudentController::class, 'create'])
            ->name('students.create');

        Route::post('/students', [StudentController::class, 'store'])
            ->name('students.store');

        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])
            ->name('students.edit');

        Route::put('/students/{student}', [StudentController::class, 'update'])
            ->name('students.update');

        Route::delete('/students/{student}', [StudentController::class, 'destroy'])
            ->name('students.destroy');
    });

    // Student details: both admin and normal users can view
    Route::get('/students/{student}', [StudentController::class, 'show'])
        ->name('students.show');