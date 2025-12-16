<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Cars\ControlsController;
use App\Http\Controllers\Api\CarsController;
use App\Http\Controllers\Api\CommentsController;
use App\Http\Controllers\Api\EmployeesController;
use App\Http\Controllers\Api\FilesController;
use App\Http\Controllers\Api\MaterialsController;
use App\Http\Controllers\Api\OrdersController;
use App\Http\Controllers\Api\PhotosController;
use App\Http\Controllers\Api\PlanningSystemController;
use App\Http\Controllers\Api\UsersController;
use App\Http\Controllers\Api\VisitsController;
use App\Http\Controllers\Api\WageCalculationController;
use App\Http\Controllers\Api\WorkController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->group(function () {
    Route::post('/users/auth', [UsersController::class, 'token']);
    Route::post('/users/support/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/orders', [OrdersController::class, 'list']);
        Route::post('/orders', [OrdersController::class, 'store']);
        Route::get('/orders/{order}', [OrdersController::class, 'view']);
        Route::put('/orders/{order}', [OrdersController::class, 'update']);
        Route::put('/orders/work-status/{order}', [OrdersController::class, 'updateWorkStatus']);
        Route::post('/orders/work-time/{order}', [OrdersController::class, 'updateWorkTime']);
        Route::post('/orders/{orderId}/materials/add', [OrdersController::class, 'addMaterial']);
        Route::delete('/orders/{orderId}/materials/{materialId}', [OrdersController::class, 'removeMaterial']);
        Route::post('/work/start', [WorkController::class, 'start']);
        Route::post('/work/finish', [WorkController::class, 'finish']);
        Route::post('/work/staff-quantity', [WorkController::class, 'staffQuantity']);
        Route::get('/files', [FilesController::class, 'list']);
        Route::post('/files/send', [FilesController::class, 'send']);
        Route::delete('/files/{id}', [FilesController::class, 'delete']);
        Route::post('/files/comment', [FilesController::class, 'comment']);
        Route::post('/photo/send', [PhotosController::class, 'send']);
        Route::get('/photos', [PhotosController::class, 'list']);
        Route::delete('/photos/{id}', [PhotosController::class, 'delete']);
        Route::post('/photo/send', [PhotosController::class, 'send']);
        Route::post('/photo/comment', [PhotosController::class, 'comment']);
        Route::get('/visits', [VisitsController::class, 'list'])->middleware('visits.access');
        Route::get('/visit/{id}', [VisitsController::class, 'getVisit']);
        Route::get('/visits/types', [VisitsController::class, 'getTypes']);
        Route::post('/visits', [VisitsController::class, 'store']);
        Route::post('/visits/order', [VisitsController::class, 'order']);
        Route::post('/visits/create-order', [VisitsController::class, 'createOrder']);
        Route::get('/cars', [CarsController::class, 'index']);
        Route::put('/cars', [CarsController::class, 'update']);
        Route::post('/comments', [CommentsController::class, 'create']);
        Route::get('/cars/control/{id}', [ControlsController::class, 'view']);
        Route::get('/cars/controls/{carId}', [ControlsController::class, 'list']);
        Route::post('/cars/control/{carId}', [ControlsController::class, 'create']);

        Route::get('/planning/shift/{shift}', [PlanningSystemController::class, 'getShift']);
        Route::post('/planning/shift/{shitfId}/employee/{employeeId}', [
            PlanningSystemController::class,
            'addEmployeeToShift',
        ]);

        Route::post('/planning/shift/{shitfId}/employee/{employeeId}/absence', [
            PlanningSystemController::class,
            'employeeAbsence',
        ]);

        Route::delete(
            '/planning/shift/{shiftId}/employee/{employeeId}',
            [PlanningSystemController::class, 'removeEmployeeFromShift']
        );

        Route::post('/planning/shift/{shitfId}/route', [PlanningSystemController::class, 'storeRouteToShift']);

        Route::post(
            '/planning/shift/{shitfId}/employee/{employeeId}/hours',
            [PlanningSystemController::class, 'addEmployeeHours']
        );

        Route::delete('/planning/shift/route/{routeId}', [PlanningSystemController::class, 'removeRoute']);

        Route::post('/planning/attendance/hours ', [PlanningSystemController::class, 'updateAttendanceHours']);

        Route::post('/employees', [EmployeesController::class, 'store']);
        Route::get('/employees/list', [EmployeesController::class, 'list']);
        Route::get('/employees/shift', [EmployeesController::class, 'shift']);
        Route::post('/ping', [EmployeesController::class, 'insertPing']);

        Route::post('/materials', [MaterialsController::class, 'store']);
        Route::get('/materials/list', [MaterialsController::class, 'list']);

        // Shift work endpoints
        Route::post('/shifts/start/{shiftId}', [PlanningSystemController::class, 'startShift']);
        Route::post('/shifts/stop/{shiftId}', [PlanningSystemController::class, 'stopShift']);
        // Wage calculation endpoints
        Route::get('/wage/rates', [WageCalculationController::class, 'getWageRates']);
        Route::get('/wage/holidays', [WageCalculationController::class, 'getHolidays']);
        Route::post('/wage/calculate', [WageCalculationController::class, 'calculateForPeriod']);
        Route::get('/wage/calculate/order/{orderId}', [WageCalculationController::class, 'calculateForOrder']);
    });
});
