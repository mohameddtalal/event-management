<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\AttendeeController;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::apiResource('events',EventController::class);

Route::apiResource('events.attendees',AttendeeController::class)
->scoped()->except(['update']);  //scoped method is used to tell laravel that the attendee is related to the event and it should use the event id to find the attendee

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class,'LOGOUT'])->middleware('auth:sanctum');