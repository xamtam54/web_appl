<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfileController,
    UserController,
    SolicitudController,
    GrupoController,
    MensajeController,
    DocumentoController,
    NotificacionController,
    ParticipacionChatController
};

/*
|--------------------------------------------------------------------------
| Página principal y autenticación
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'));
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Perfil de usuario (autenticado)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Administración de usuarios (solo Administrador)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Administrador'])->group(function () {
    Route::post('usuarios/generate', [UserController::class, 'generateRandom'])->name('usuarios.generate');
    Route::resource('usuarios', UserController::class)->names('usuarios');
});

/*
|--------------------------------------------------------------------------
| Grupos (Gestor o Administrador)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Gestor|Administrador'])->group(function () {
    Route::get('/grupos/{grupo}/participantes', [GrupoController::class, 'participantes'])->name('grupos.participantes');
    Route::post('/grupos/{grupo}/participantes', [GrupoController::class, 'agregarParticipante'])->name('grupos.agregarParticipante');
    Route::resource('grupos', GrupoController::class)->names('grupos');

    // Ver mis grupos (creados, administrados y en los que participo)
    Route::get('mis-grupos', [GrupoController::class, 'misgrupos'])
        ->name('grupos.misgrupos');
});

/*
|--------------------------------------------------------------------------
| Solicitudes y estadísticas (Usuario, Gestor o Administrador)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Usuario|Gestor|Administrador'])->group(function () {
    // Rutas específicas primero
    Route::get('/solicitudes/estadisticas', [SolicitudController::class, 'estadisticas'])->name('solicitudes.estadisticas');
    Route::get('/solicitudes/estadisticas/export/csv', [SolicitudController::class, 'exportCsv'])->name('solicitudes.export.csv');
    Route::get('/solicitudes/estadisticas/export/excel', [SolicitudController::class, 'exportExcel'])->name('solicitudes.export.excel');

    Route::get('solicitudes/{solicitud}/mensajes', [MensajeController::class, 'index'])->name('solicitudes.mensajes.index');
    Route::post('solicitudes/{solicitud}/mensajes', [MensajeController::class, 'store'])->name('solicitudes.mensajes.store');

    Route::prefix('solicitudes/{solicitud}/participacion')->group(function () {
        Route::get('/', [ParticipacionChatController::class, 'index'])->name('participacion.index');
        Route::post('/', [ParticipacionChatController::class, 'store'])->name('participacion.store');
        Route::delete('/{id}', [ParticipacionChatController::class, 'destroy'])->name('participacion.destroy');
    });

    // Luego el resource
    Route::resource('solicitudes', SolicitudController::class)->names('solicitudes')->parameters(['solicitudes' => 'solicitud']);

});

/*
|--------------------------------------------------------------------------
| Mensajes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Usuario|Gestor|Administrador'])->group(function () {
    Route::resource('mensajes', MensajeController::class)->only(['store', 'update', 'destroy'])->names('mensajes');
});

/*
|--------------------------------------------------------------------------
| Documentos
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Usuario|Gestor|Administrador'])->group(function () {
    Route::get('documentos/{id}/download', [DocumentoController::class, 'download'])->name('documentos.download');
    Route::resource('documentos', DocumentoController::class)->only(['store', 'destroy', 'show'])->names('documentos');
});

/*
|--------------------------------------------------------------------------
| Participaciones en chat
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Usuario|Gestor|Administrador'])->group(function () {
    Route::resource('participaciones-chat', ParticipacionChatController::class)->only(['store', 'update', 'destroy'])->names('participaciones-chat');
});

/*
|--------------------------------------------------------------------------
| Notificaciones
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Usuario|Gestor|Administrador'])->group(function () {
    Route::resource('notificaciones', NotificacionController::class)->only(['index', 'show', 'update', 'destroy'])->names('notificaciones');
});
