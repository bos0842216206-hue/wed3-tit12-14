<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ดึงนักเรียนทั้งหมด
Route:: get('/students',[StudentController::class, 'index' ]);
// ดึงนักเรียนคนเดียว
Route::get('/students/{id}', [StudentController:: class, 'show']);
// เพิ่มนักเรียนใหม่
Route::post('/students', [StudentController:: class, 'store']);
// แก้ไขนักเรียน
Route::put('/students/{student}',[StudentController:: class, 'update']);
// ลบนักเรียน
Route::delete('/students/{student}', [StudentController:: class, 'delete' ]);
