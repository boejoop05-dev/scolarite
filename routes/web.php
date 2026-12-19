<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// Après connexion, chacun est redirigé vers son tableau de bord selon son rôle
Route::get('dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $routeName = match ($user->role) {
        'admin'      => 'admin.dashboard',
        'directeur'  => 'directeur.dashboard',
        'enseignant' => 'enseignant.dashboard',
        'parent'     => 'parent.dashboard',
        default      => 'eleve.dashboard',
    };

    return redirect()->route($routeName);
})->middleware('auth')->name('dashboard');

// Une zone protégée par rôle : le middleware "role" vérifie le rôle avant d'ouvrir la page
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'dashboards.admin')->name('dashboard');
});

Route::middleware(['auth', 'role:directeur'])->prefix('directeur')->name('directeur.')->group(function () {
    Route::get('/', function () {
        return view()->exists('dashboards.directeur')
            ? view('dashboards.directeur')
            : response('Tableau de bord directeur');
    })->name('dashboard');
     Route::view('inscriptions', 'directeur.inscriptions')->name('inscriptions');
      Route::view('resultats', 'directeur.resultats')->name('resultats');
      Route::view('absences', 'directeur.absences')->name('absences');
      Route::view('emploi-du-temps', 'directeur.emploi-du-temps')->name('emploi');
});

Route::middleware(['auth', 'role:enseignant'])->prefix('enseignant')->name('enseignant.')->group(function () {
    Route::view('/', 'dashboards.enseignant')->name('dashboard');
     Route::view('notes', 'enseignant.notes')->name('notes');
      Route::view('appel', 'enseignant.appel')->name('appel');
      Route::view('emploi-du-temps', 'enseignant.emploi-du-temps')->name('emploi');
});

Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::view('/', 'dashboards.parent')->name('dashboard');
    Route::view('inscription', 'parent.inscription')->name('inscription');
});

Route::middleware(['auth', 'role:eleve'])->prefix('eleve')->name('eleve.')->group(function () {
    Route::view('/', 'dashboards.eleve')->name('dashboard');
    Route::view('emploi-du-temps', 'eleve.emploi-du-temps')->name('emploi');
});

Route::view('profile', 'profile')->middleware('auth')->name('profile');
Route::get('bulletins/{eleve}/{trimestre}', [\App\Http\Controllers\BulletinController::class, 'pdf'])
    ->whereNumber('trimestre')
    ->middleware('auth')
    ->name('bulletins.pdf');
    Route::get('emploi-du-temps/pdf', [\App\Http\Controllers\EmploiDuTempsController::class, 'pdf'])
    ->middleware('auth')
    ->name('emploi.pdf');
    // Caisse : réservée à l'administrateur et au directeur
Route::middleware(['auth', 'role:admin,directeur'])->prefix('paiements')->name('paiements.')->group(function () {
    Route::view('/', 'paiements.index')->name('index');
});

// Reçu PDF : admin, directeur, parent ou élève concerné (vérifié dans le contrôleur)
Route::get('paiements/{paiement}/recu', [\App\Http\Controllers\PaiementController::class, 'recu'])
    ->middleware('auth')
    ->name('paiements.recu');
    // Messagerie : admin, directeur, enseignants et parents (pas les élèves)
Route::middleware(['auth', 'role:admin,directeur,enseignant,parent'])->group(function () {
    Route::view('messagerie', 'messagerie.index')->name('messagerie');
});

require __DIR__.'/auth.php';
// Ouverture d'une pièce jointe : réservée au directeur, à l'admin et au parent qui a déposé la demande
Route::get('inscriptions/{inscription}/piece/{type}', function (\App\Models\Inscription $inscription, string $type) {
    abort_unless(in_array($type, ['acte_naissance', 'dernier_bulletin', 'photo']), 404);

    $user = Auth::user();
    abort_unless(in_array($user->role, ['directeur', 'admin'], true) || $inscription->parent_id === $user->id, 403);

    $chemin = $inscription->$type;
    abort_unless($chemin && \Illuminate\Support\Facades\Storage::disk('local')->exists($chemin), 404);

    $stream = \Illuminate\Support\Facades\Storage::disk('local')->readStream($chemin);
    abort_unless($stream !== false, 404);

    return response()->stream(function () use ($stream) {
        fpassthru($stream);
        fclose($stream);
    });
})->middleware('auth')->name('inscriptions.piece');
