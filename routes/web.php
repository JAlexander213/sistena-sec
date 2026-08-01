<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Admin\GrupoController;

use App\Http\Controllers\Admin\ActivityController;

use App\Http\Controllers\Profesor\ProfesorMateriaController;

use App\Http\Controllers\Profesor\ProfesorController;

use App\Http\Controllers\Tutor\TutorController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/a', function () {
    return view('test');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| RUTAS ADMIN (solo rol admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    //ruta principal de ActivityController
    Route::get('/home', [ActivityController::class, 'index'])->name('home');


    Route::resource('usuarios', UserController::class) //usuarios es el nombre de la ruta
        ->parameters(['usuarios' => 'user']) // Cambia el nombre de la variable en la ruta
        ->names([
            'index'   => 'users.index', //index es el nombre de la ruta
            'create'  => 'users.create',
            'store'   => 'users.store',
            'edit'    => 'users.edit',
            'update'  => 'users.update', //para editar usuario
            'destroy' => 'users.destroy',
        ]);


    /*
|--------------------------------------------------------------------------
| RUTAS GRUPOS (solo rol admin) GRUPOS
|--------------------------------------------------------------------------
*/

    Route::resource('grupos', GrupoController::class)
        ->parameters(['grupos' => 'grupo'])
        ->names([
            'index'  => 'grupos.index',
            'create' => 'grupos.create',
            'store'  => 'grupos.store',
        ]);

    Route::resource('activities', ActivityController::class)
        ->parameters(['activities' => 'activity']) // Cambia el nombre de la variable en la ruta
        ->names([
            'index' => 'activities.index',
        ]);

    Route::get(
        'grupos/{grupo}/profesores', //{grupo} es el nombre de la variable en la ruta
        [GrupoController::class, 'profesores']
    )->name('grupos.profesores');


    Route::post(
        'grupos/{grupo}/profesores',
        [GrupoController::class, 'asignarProfesor']
    )->name('grupos.profesores.store');

    Route::delete(
        'grupos/{grupo}/profesores/{profesor}/{materia_id}',
        [GrupoController::class, 'quitarProfesor']
    )->name('grupos.profesores.destroy');

    // Tutores
    Route::get(
        'grupos/{grupo}/tutores',
        [GrupoController::class, 'tutores']
    )->name('grupos.tutores');

    Route::post(
        'grupos/{grupo}/tutores',
        [GrupoController::class, 'asignarTutor']
    )->name('grupos.tutores.store');

    Route::delete(
        'grupos/{grupo}/tutores',
        [GrupoController::class, 'quitarTutor']
    )->name('grupos.tutores.destroy');
});



/*
|--------------------------------------------------------------------------
| RUTAS PROFESOR (solo rol profesor)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:profesor'])
    ->prefix('profesor')
    ->name('profesor.')
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('profesor.home');
        })->name('index');

        Route::get('/home', [ProfesorController::class, 'home'])->name('home');

        Route::get('/alumnos', [ProfesorController::class, 'alumnos'])->name('alumnos');

        Route::match(['get', 'post'], '/calificaciones/{materia}/{grupo}/{alumno}', [ProfesorController::class, 'calificaciones'])->name('calificaciones');

        Route::get('materias', [ProfesorMateriaController::class, 'index'])
            ->name('materias.index');

        Route::get(
            'materias/{materia}/grupo/{grupo}',
            [ProfesorMateriaController::class, 'alumnos']
        )
            ->name('materias.alumnos');
    });

/*
|--------------------------------------------------------------------------
| RUTAS TUTOR (solo rol tutor)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:tutor'])
    ->prefix('tutor')
    ->name('tutor.')
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('tutor.home');
        })->name('index');

        Route::get('/home', [TutorController::class, 'home'])->name('home');

        Route::get('/alumnos', [TutorController::class, 'alumnos'])->name('alumnos');

        Route::get('/boleta/{alumno}', [TutorController::class, 'boleta'])->name('boleta');
    });

/*
|--------------------------------------------------------------------------
| RUTAS ALUMNO (solo rol alumno)
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Alumno\AlumnoController;

Route::middleware(['auth', 'role:alumno'])
    ->prefix('alumno')
    ->name('alumno.')
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('alumno.home');
        })->name('index');

        Route::get('/home', [AlumnoController::class, 'home'])->name('home');

        Route::get('/calificaciones', [AlumnoController::class, 'calificaciones'])->name('calificaciones');
    });


require __DIR__ . '/auth.php';
