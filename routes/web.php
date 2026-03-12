<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DispatcherController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\RequestController;
use App\Models\User;

// Главная — редирект на логин
Route::get('/', function () {
    return redirect('/login');
});

// Логин
Route::get('/login', function () {
    $users = User::all();
    return view('login', compact('users'));
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $user = User::find($request->user_id);
    if ($user) {
        auth()->login($user);
        return redirect('/dashboard');
    }
    return back();
});

// Выход
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/login');
})->name('logout');

// Защищённые маршруты (только для авторизованных)
Route::middleware('auth')->group(function () {
    
    // Дашборд в зависимости от роли
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'dispatcher') {
            return app(DispatcherController::class)->index();
        } else {
            return app(WorkerController::class)->index();
        }
    })->name('dashboard');

    // Создание заявки (доступно всем)
    Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');

    // Диспетчер
    Route::prefix('dispatcher')->name('dispatcher.')->group(function () {
        Route::get('/requests', [DispatcherController::class, 'index'])->name('requests')
            ->middleware('check.role:dispatcher');
        
        Route::post('/requests/{request}/assign', [DispatcherController::class, 'assign'])->name('assign')
            ->middleware('check.role:dispatcher');
        
        Route::post('/requests/{request}/cancel', [DispatcherController::class, 'cancel'])->name('cancel')
            ->middleware('check.role:dispatcher');
    });

    // Мастер
    Route::prefix('worker')->name('worker.')->group(function () {
        Route::get('/requests', [WorkerController::class, 'index'])->name('requests')
            ->middleware('check.role:worker');
        
        Route::post('/requests/{request}/take', [WorkerController::class, 'take'])->name('take')
            ->middleware('check.role:worker');
        
        Route::post('/requests/{request}/complete', [WorkerController::class, 'complete'])->name('complete')
            ->middleware('check.role:worker');
    });
});