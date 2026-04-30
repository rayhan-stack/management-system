<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function() {

    Route::post('/logout',[AuthController::class,'logout']);

    Route::middleware('checkrole:admin')->group(function() {
        Route::get("/users",[UserController::class,"index"]);
        Route::get("/users/{user}",[UserController::class,"show"]);
        Route::post("/users",[UserController::class,"store"]);
        Route::put("/users/{user}",[UserController::class,"update"]);
        Route::delete("/users/{user}",[UserController::class,"destroy"]);
    });

    Route::middleware('checkrole:pm')->group(function() {
        Route::get("/stats",[ReportController::class,"getStarted"]);
        Route::get("/filter",[ReportController::class,"filterData"]);
        Route::get("/perfomance",[ReportController::class,"timPerfomance"]);
        Route::get("/export-csv",[ReportController::class,"downloadCsv"]);
        Route::post("/projects",[ProjectController::class,"store"]);
        Route::get("/projects/{id}",[ProjectController::class,"show"]);
        Route::get("/report/{id}",[ReportController::class,"index"]);
        Route::apiResource("milestones",MilestoneController::class);
    });

    Route::middleware('checkrole:member')->group(function() {
        Route::get("/my_report",[ReportController::class,"getStarted"]);
        Route::get("/filter_report",[ReportController::class,"filterData"]);
        Route::get("/my_export_csv",[ReportController::class,"downloadCsv"]);
        Route::get("/my_task",[TaskController::class,"indexMember"]);
        Route::put("/update_status/{id}",[TaskController::class,"getStatusData"]);
    });

});
