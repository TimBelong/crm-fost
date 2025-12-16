<?php

use App\Http\Controllers\Apps\PermissionManagementController;
use App\Http\Controllers\Apps\RoleManagementController;
use App\Http\Controllers\Apps\UserManagementController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\ClientBranchesController;
use App\Http\Controllers\ClientsController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Crm\Tickets\RecurringController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\DiskController;
use App\Http\Controllers\EmployeesController;
use App\Http\Controllers\FilesController;
use App\Http\Controllers\AttendanceWageRatesController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\MaterialsController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PlanningSystemController;
use App\Http\Controllers\PlanningSystemExportController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\TicketsController;
use App\Http\Controllers\TransportationController;
use App\Http\Controllers\VisitAttendanceController;
use App\Http\Controllers\VisitsScheduleController;
use App\Http\Controllers\VisitTypesController;
use App\Http\Controllers\WageRatesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('language/{locale}', function (\Illuminate\Http\Request $request, $locale) {
        // Проверка допустимости локали
        if (!array_key_exists($locale, config('app.available_locales', []))) {
            abort(400, 'Unsupported locale');
        }

        Cookie::queue(cookie('locale', $locale));
        app()->setLocale($locale);

        return Redirect::back();
    });

    Route::get('company/switch/{companyId}', [CompaniesController::class, 'switch'])->name('company.switch');
    Route::get('/company/list', [CompaniesController::class, 'list'])->name('companies.list');

    Route::get('/', [DashboardController::class, 'index']);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::name('user-management.')->group(function () {
        Route::resource('/user-management/users', UserManagementController::class);
        Route::resource('/user-management/roles', RoleManagementController::class);
        Route::resource('/user-management/permissions', PermissionManagementController::class);
    });

    Route::get('/services/index', [ServicesController::class, 'index'])->name('services.index');
    Route::get('/services/list', [ServicesController::class, 'list'])->name('services.list');
    Route::get('/suppliers/services/{supplier}', [SuppliersController::class, 'services'])
        ->name('supplier.services.index');
    Route::get('/suppliers/create', [SuppliersController::class, 'create'])->name('suppliers.create');
    Route::get('/suppliers/update/{supplier}', [SuppliersController::class, 'update'])->name('suppliers.update');
    Route::get('/suppliers/activities/list', [SuppliersController::class, 'activitiesList'])->name(
        'suppliers.activities.list'
    );

    Route::get('/clients/index', [ClientsController::class, 'index'])->name('clients.index');
    Route::get('/clients/list', [ClientsController::class, 'list'])->name('clients.list');
    Route::get('/clients/show/{company}', [ClientsController::class, 'show'])->name('clients.show');
    Route::get('/client/update/{client}', [ClientsController::class, 'update'])
        ->name('client.update');
    Route::get('/client/services/{client}', [ClientsController::class, 'services'])
        ->name('client.services.index');
    Route::get('/client/branches/index/{client}', [ClientsController::class, 'branches'])
        ->name('client.branches.index');
    Route::get('/branches/without-coordinates/{client?}', [ClientsController::class, 'branchesWithoutCoordinates'])
        ->name('branches.without-coordinates');
    Route::get('/client/branches/update/{branch}', [ClientBranchesController::class, 'update'])
        ->name('client.branches.update');
    Route::get('/client/branches/list', [ClientsController::class, 'branchesList'])
        ->name('client.branches.list');

    Route::get('/suppliers/index', [SuppliersController::class, 'index'])->name('suppliers.index');
    Route::get('/suppliers/list', [SuppliersController::class, 'list'])->name('suppliers.list');
    Route::get('/suppliers/show/{company}', [SuppliersController::class, 'show'])->name('suppliers.show');

    Route::get('/visits-schedule/index', [VisitsScheduleController::class, 'index'])->name('visits-schedule.index');
    Route::get('/visits-schedule/list', [VisitsScheduleController::class, 'list'])->name('visits-schedule.list');
    Route::get('/visits-schedule/calendar', [VisitsScheduleController::class, 'calendar'])->name(
        'visits-schedule.calendar'
    );
    Route::post('/visits-schedule/calendar/get-events', [VisitsScheduleController::class, 'getEvents'])->name(
        'visits-schedule.calendar.events'
    );
    Route::get('/visits-schedule/show/{visitId}', [VisitsScheduleController::class, 'show'])->name(
        'visits-schedule.show'
    );
    Route::post('/visits-schedule/approve/{visitId}', [VisitsScheduleController::class, 'approve'])->name(
        'visits-schedule.approve'
    );
    Route::post('visits-schedule/show/view-pdf/{visitId}', [VisitsScheduleController::class, 'exportPdf'])->name(
        'visits-schedule.export-pdf'
    );

    Route::get('/cars/index', [CarsController::class, 'index'])->name('cars.index');
    Route::get('/cars/list', [CarsController::class, 'list'])->name('cars.list');
    Route::get('/cars/checklist/{carId}', [CarsController::class, 'listCheckLists'])->name('cars.checklist');
    Route::get('/cars/checklist/update/{checklistId}', [CarsController::class, 'updateChecklist'])->name(
        'cars.checklist.update'
    );

    Route::get('/orders/index', [OrdersController::class, 'index'])->name('orders.index');
    Route::get('/orders/list', [OrdersController::class, 'list'])->name('orders.list');
    Route::get('/orders/cumulative', [OrdersController::class, 'cumulativeOrders'])->name('orders.cumulative');
    Route::get('/orders/regular', [OrdersController::class, 'regularOrders'])->name('orders.regular');
    Route::get('/orders/accident', [OrdersController::class, 'accidentOrders'])->name('orders.accident');
    Route::get('/orders/without-notification-mail', [OrdersController::class, 'ordersWithoutNotificationMail'])->name(
        'orders.without-notification-mail'
    );
    Route::get('/orders/show/{order}', [OrdersController::class, 'show'])->name('orders.show');
    Route::get('/orders/files/{order}', [OrdersController::class, 'showFiles'])->name('orders.files');
    Route::get('/orders/create/{type}', [OrdersController::class, 'create'])
        ->middleware('permission:orders.create')
        ->name('orders.create');
    Route::get('/orders/update/{order}', [OrdersController::class, 'update'])
        ->middleware('permission:orders.update')
        ->name('orders.update');
    Route::get('/orders/export', [OrdersController::class, 'export'])->name('orders.export');
    Route::post('/orders/update-dph', [OrdersController::class, 'updateDph'])->name('orders.update-dph');
    Route::post('/orders/update-row-order', [OrdersController::class, 'updateRowOrder'])->name(
        'orders.update-row-order'
    );
    Route::post('/files/store', [FilesController::class, 'store'])->name('files.store');
    Route::post('/files/store-photos', [FilesController::class, 'storePhotos'])->name('files.store-photos');
    Route::post('/files/rotation', [FilesController::class, 'rotation'])->name('files.rotation');
    Route::get('/files/download/{file}', [FilesController::class, 'download'])->name('files.download');
    Route::get('/files/view-merged-pdf/{filename}', [FilesController::class, 'viewMergedPdf'])->name('viewMergedPdf');
    Route::post('/record/delete', [Controller::class, 'deleteRecord'])->name('delete.record');

    Route::get('/employees/index', [EmployeesController::class, 'index'])->name('employees.index');
    Route::get('/employees/subsupplier', [EmployeesController::class, 'subsupplier'])->name('employees.subsupplier');
    Route::get('/employees/list', [EmployeesController::class, 'list'])->name('employees.list');
    Route::get('/employees/show/{company}', [EmployeesController::class, 'show'])->name('employees.show');
    Route::get('/employees/create', [EmployeesController::class, 'create'])->name('employees.create');
    Route::get('/employees/update/{employee}', [EmployeesController::class, 'update'])->name('employees.update');
    Route::get('/employees/without-residence-permit', [EmployeesController::class, 'employeesWithoutResidencePermit'])
        ->name('employees.without-residence-permit');

    Route::get('/disk-details/list', [DiskController::class, 'index'])->name('disk-details.list');

    Route::get('/departments/index', [DepartmentsController::class, 'index'])->name('departments.index');
    Route::get('/departments/list', [DepartmentsController::class, 'list'])->name('departments.list');

    Route::get('/visit-types/index', [VisitTypesController::class, 'index'])->name('visit-types.index');
    Route::get('/visit-types/list', [VisitTypesController::class, 'list'])->name('visit-types.list');

    Route::get('/wage-rates/index', [WageRatesController::class, 'index'])->name('wage-rates.index');
    Route::get('/wage-rates/list', [WageRatesController::class, 'list'])->name('wage-rates.list');

    Route::get('/transportation/index', [TransportationController::class, 'index'])->name('transportation.index');
    Route::get('/transportation/list', [TransportationController::class, 'list'])->name('transportation.list');

    Route::get('/materials/index', [MaterialsController::class, 'index'])->name('materials.index');
    Route::get('/materials/list', [MaterialsController::class, 'list'])->name('materials.list');

    Route::get('/invoices/index', [InvoicesController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoicesController::class, 'create'])->name('invoices.create');
    Route::get('/invoices/update/{invoice}', [InvoicesController::class, 'update'])->name('invoices.update');
    Route::get('/invoices/{invoice}/download-pdf', [InvoicesController::class, 'exportPdf'])->name('invoice.download.pdf');
    
    // Invoice System
    Route::get('/wage-rates/default-wage-rates', [AttendanceWageRatesController::class, 'index'])->name('attendance-wage-rates.default-wage-rates');
    Route::get('/wage-rates/default-wage-rates/list', [AttendanceWageRatesController::class, 'list'])->name('attendance-wage-rates.default-wage-rates.list');
    Route::get('/wage-rates/employee-rates', [AttendanceWageRatesController::class, 'employeeRates'])->name('attendance-wage-rates.employee-rates');

    Route::get('/tickets/index', [TicketsController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/closed', [TicketsController::class, 'closed'])->name('tickets.closed');
    Route::get('/tickets/list', [TicketsController::class, 'list'])->name('tickets.list');
    Route::get('/tickets/create', [TicketsController::class, 'create'])->name('tickets.create');
    Route::get('/tickets/edit/{ticket}', [TicketsController::class, 'edit'])->name('tickets.edit');
    Route::get('/ticket/assignees/list', [TicketsController::class, 'assigneesList'])->name('tickets.assignees.list');
    Route::get('/tickets/calendar', [TicketsController::class, 'calendar'])->name('tickets.calendar');
    Route::post('/tickets/calendar/get-events', [TicketsController::class, 'getEvents'])->name(
        'tickets.calendar.events'
    );
    Route::get('/tickets/show/{ticket}', [TicketsController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/update-status', [TicketsController::class, 'updateStatus'])->name('tickets.update-status');
    Route::get('/tickets/approve-deadline/{notification}', [TicketsController::class, 'approveDeadline'])->name(
        'tickets.approve-deadline'
    );
    Route::get('/tickets/decline-deadline/{notification}', [TicketsController::class, 'declineDeadline'])->name(
        'tickets.decline-deadline'
    );

    Route::get('/tickets/recurring/index', [RecurringController::class, 'index'])->name('tickets.recurring.index');
    Route::get('/tickets/recurring/create', [RecurringController::class, 'create'])->name('tickets.recurring.create');
    Route::get('/tickets/recurring/edit/{ticket}', [RecurringController::class, 'edit'])->name(
        'tickets.recurring.edit'
    );
    Route::get('/tickets/recurring/show/{ticket}', [RecurringController::class, 'show'])->name(
        'tickets.recurring.show'
    );

    Route::get('/attendance/edit/{shiftId}', [VisitAttendanceController::class, 'manage'])->name(
        'attendance.manage'
    );

    Route::get('/planning-system', [PlanningSystemController::class, 'index'])->name('planning-system.index');
    
    // Planning System Export Routes
    Route::get('/planning-system/export/monthly', [PlanningSystemExportController::class, 'generateMonthlyExport'])
        ->name('planning-system.export.monthly');
    Route::post('/planning-system/run-seeder', [PlanningSystemExportController::class, 'runSeeder'])
        ->name('planning-system.run-seeder');
    Route::get('/planning-system/seed-and-export', [PlanningSystemExportController::class, 'seedAndExport'])
        ->name('planning-system.seed-and-export');
});

Route::get('/error', function () {
    abort(500);
});

Route::get('/auth/redirect/{provider}', [SocialiteController::class, 'redirect']);

Route::get('/shift-info/{shiftId}/employee', [PlanningSystemController::class, 'employeeShiftInfo'])
    ->middleware('routes.temp')
    ->name('shift.employee.info');
Route::get('/shift-info/{shiftId}/supervisor', [PlanningSystemController::class, 'supervisorShiftInfo'])
    ->middleware('routes.temp')
    ->name('shift.supervisor.info');

// Public activators that open clean temporary links immediately
Route::get('/shift-info/{shiftId}/employee/public', [PlanningSystemController::class, 'employeeShiftInfoPublic'])
    ->name('shift.employee.public');
Route::get('/shift-info/{shiftId}/supervisor/public', [PlanningSystemController::class, 'supervisorShiftInfoPublic'])
    ->name('shift.supervisor.public');

require __DIR__ . '/auth.php';
