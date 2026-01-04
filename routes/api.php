<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/books', [LibraryController::class, 'index']);
    Route::post('/books', [LibraryController::class, 'store']);
    Route::get('/books/{id}', [LibraryController::class, 'show']);
    Route::put('/books/{id}', [LibraryController::class, 'update']);
    Route::delete('/books/{id}', [LibraryController::class, 'destroy']);

    Route::get('/report', [ReportController::class, 'index']);        // Get all reports
    Route::post('/report', [ReportController::class, 'store']);       // Create new report
    Route::put('/report/{id}', [ReportController::class, 'update']);
    Route::delete('/report/{id}', [ReportController::class, 'destroy']); // Delete report
});

Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);


Route::get('/borrows', [BorrowController::class, 'index']);
Route::post('/borrows', [BorrowController::class, 'store']);
Route::put('/borrows/{id}', [BorrowController::class, 'update']);
Route::delete('/borrows/{id}', [BorrowController::class, 'destroy']);

Route::get('/members', [MemberController::class, 'index']);       // Get all members
Route::post('/members', [MemberController::class, 'store']);      // Create new member
Route::put('/members/{id}', [MemberController::class, 'update']); // Update member
Route::delete('/members/{id}', [MemberController::class, 'destroy']); // Delete member

Route::get('/report', [ReportController::class, 'index']);        // Get all reports
Route::post('/report', [ReportController::class, 'store']);       // Create new report
Route::put('/report/{id}', [ReportController::class, 'update']);  // Update report
Route::delete('/report/{id}', [ReportController::class, 'destroy']);

   Route::get('/contacts', [ContactController::class, 'index']);
   Route::post('/contacts', [ContactController::class, 'store']);

// 🔹 Public Routes
// Route::post('/register', [AuthController::class, 'register']);
// Route::post('/login', [AuthController::class, 'login']);

// // 🔹 Protected Routes (require token)
// Route::middleware('auth:sanctum')->group(function () {

//     // 🔸 Auth
//     Route::post('/logout', [AuthController::class, 'logout']);
//     Route::get('/me', [AuthController::class, 'me']);

//     // 🔸 Books
//     Route::get('/books', [LibraryController::class, 'index']);
//     Route::post('/books', [LibraryController::class, 'store']);
//     Route::get('/books/{id}', [LibraryController::class, 'show']);
//     Route::put('/books/{id}', [LibraryController::class, 'update']);
//     Route::delete('/books/{id}', [LibraryController::class, 'destroy']);

//     // 🔸 Borrows
//     Route::get('/borrows', [BorrowController::class, 'index']);
//     Route::post('/borrows', [BorrowController::class, 'store']);
//     Route::put('/borrows/{id}', [BorrowController::class, 'update']);
//     Route::delete('/borrows/{id}', [BorrowController::class, 'destroy']);
//     // 🔸 Members
//     Route::get('/members', [MemberController::class, 'index']);
//     Route::post('/members', [MemberController::class, 'store']);
//     Route::put('/members/{id}', [MemberController::class, 'update']);
//     Route::delete('/members/{id}', [MemberController::class, 'destroy']);
    
// // 🔸 Reports (✅ corrected to plural `/reports`)
//     Route::get('/reports', [ReportController::class, 'index']);
//     Route::post('/reports', [ReportController::class, 'store']);
//     Route::put('/reports/{id}', [ReportController::class, 'update']);
//     Route::delete('/reports/{id}', [ReportController::class, 'destroy']);

//     // 🔸 Reports (✅ corrected to plural `/reports`)
//     Route::get('/reports', [ReportController::class, 'index']);
//     Route::post('/reports', [ReportController::class, 'store']);
//     Route::put('/reports/{id}', [ReportController::class, 'update']);
//     Route::delete('/reports/{id}', [ReportController::class, 'destroy']);

//     // 🔸 Contacts
//     Route::get('/contacts', [ContactController::class, 'index']);
//     Route::post('/contacts', [ContactController::class, 'store']);
// });

// // 🔹 Categories (can be public or protected — up to your design)
// Route::get('/categories', [CategoryController::class, 'index']);
// Route::post('/categories', [CategoryController::class, 'store']);
// Route::put('/categories/{id}', [CategoryController::class, 'update']);
// Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

