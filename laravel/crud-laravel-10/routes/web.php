<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controller\EtudiantController;

/*
|--------------------------------------------------------------------------
| Web Routes 
|--------------------------------------------------------------------------
| Here is where you can register web routes for yours apllication. These
| routes are located by the RouteServiceProvider and all of them will 
| be assigned to the "web middleware group.Make something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});
*/
Route::get('/etudiant', [EtudiantController::class, 'liste_etudiant']);
Route::get('/ajouter', [EtudiantController::class, 'ajouter_etudiant']);