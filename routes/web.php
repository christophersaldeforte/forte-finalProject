<?php

use App\Http\Controllers\ContestController;
use App\Http\Controllers\JudgeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ContestController::class, 'index'])->name('home');

Route::get('/contests/create', [ContestController::class, 'create'])->name('contests.create');
Route::post('/contests', [ContestController::class, 'store'])->name('contests.store');
Route::get('/contests/{contest}', [ContestController::class, 'show'])->name('contests.show');
Route::get('/contests/{contest}/tabulate', [ContestController::class, 'tabulate'])->name('contests.tabulate');
Route::post('/contests/{contest}/exposures', [ContestController::class, 'storeExposure'])->name('contests.exposures.store');
Route::post('/contests/{contest}/contestants', [ContestController::class, 'storeContestant'])->name('contests.contestants.store');
Route::post('/contests/{contest}/judges', [ContestController::class, 'storeJudge'])->name('contests.judges.store');
Route::post('/contests/{contest}/scores', [ContestController::class, 'submitScores'])->name('contests.scores.store');
Route::post('/exposures/{exposure}/criteria', [ContestController::class, 'storeCriterion'])->name('exposures.criteria.store');

Route::get('/judge', [JudgeController::class, 'loginForm'])->name('judge.login');
Route::post('/judge/login', [JudgeController::class, 'login'])->name('judge.login.submit');
Route::get('/judge/score', [JudgeController::class, 'scorePage'])->name('judge.score');
Route::post('/judge/score', [JudgeController::class, 'submitScore'])->name('judge.score.submit');
Route::get('/judge/logout', [JudgeController::class, 'logout'])->name('judge.logout');
