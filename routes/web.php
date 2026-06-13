<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InternshipApplicationController;

// 5 URL Endpoint Alur Pengajuan Magang Mahasiswa (Soal No. 3)
Route::get('/internships', [InternshipApplicationController::class, 'index']);
Route::get('/internships/{id}', [InternshipApplicationController::class, 'show']);
Route::post('/internships/{id}/apply', [InternshipApplicationController::class, 'store']);
Route::get('/my-applications', [InternshipApplicationController::class, 'myApplications']);
Route::delete('/applications/{id}', [InternshipApplicationController::class, 'destroy']);