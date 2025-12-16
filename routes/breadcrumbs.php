<?php

use App\Enums\EmployeeRoles;
use App\Enums\OrderTypes;
use App\Models\ClientBranches;
use App\Models\Clients;
use App\Models\Employees;
use App\Models\Orders;
use App\Models\Services;
use App\Models\Suppliers;
use App\Models\Tickets;
use App\Models\User;
use App\Models\VisitAttendance;
use App\Models\VisitGroups;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;
use Spatie\Permission\Models\Role;

// Home
Breadcrumbs::for('home', function (BreadcrumbTrail $trail) {
    $trail->push(__('Home'), route('dashboard'));
});

// Home > Dashboard
Breadcrumbs::for('dashboard', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Dashboard'), route('dashboard'));
});

// Home > Dashboard > User Management
Breadcrumbs::for('user-management.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push(__('User Management'), route('user-management.users.index'));
});

// Home > Dashboard > User Management > Users
Breadcrumbs::for('user-management.users.index', function (BreadcrumbTrail $trail) {
    $trail->parent('user-management.index');
    $trail->push(__('Users'), route('user-management.users.index'));
});

// Home > Dashboard > User Management > Users > [User]
Breadcrumbs::for('user-management.users.show', function (BreadcrumbTrail $trail, User $user) {
    $trail->parent('user-management.users.index');
    $trail->push(ucwords($user->name), route('user-management.users.show', $user));
});

// Home > Dashboard > User Management > Roles
Breadcrumbs::for('user-management.roles.index', function (BreadcrumbTrail $trail) {
    $trail->parent('user-management.index');
    $trail->push(__('Roles'), route('user-management.roles.index'));
});

// Home > Dashboard > User Management > Roles > [Role]
Breadcrumbs::for('user-management.roles.show', function (BreadcrumbTrail $trail, Role $role) {
    $trail->parent('user-management.roles.index');
    $trail->push(ucwords($role->name), route('user-management.roles.show', $role));
});

// Home > Dashboard > User Management > Permission
Breadcrumbs::for('user-management.permissions.index', function (BreadcrumbTrail $trail) {
    $trail->parent('user-management.index');
    $trail->push(__('Permissions'), route('user-management.permissions.index'));
});

// Home > Clients
Breadcrumbs::for('clients.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Clients'), route('clients.index'));
});

// Home > Clients > [Client] > Services
Breadcrumbs::for('client.services.index', function (BreadcrumbTrail $trail, Clients $client) {
    $trail->parent('services.index');
    $trail->push(ucwords($client->getName()), route('services.index'));
    $trail->push(__('Services'), route('client.services.index', $client));
});

// Home > Clients > [Client] > Settings
Breadcrumbs::for('client.update', function (BreadcrumbTrail $trail, Clients $client) {
    $trail->parent('services.index');
    $trail->push(ucwords($client->getName()), route('services.index'));
    $trail->push(__('Settings'), route('client.update', $client));
});

// Home > Clients > [Client] > Branches
Breadcrumbs::for('client.branches.index', function (BreadcrumbTrail $trail, Clients $client) {
    $trail->parent('clients.index');
    $trail->push(ucwords($client->getName()), route('clients.index'));
    $trail->push(__('Branches'), route('client.branches.index', $client));
});

// Home > Clients > [Client] > Branches without cooringates
Breadcrumbs::for('branches.without-coordinates', function (BreadcrumbTrail $trail) {
    $trail->parent('clients.index');
    $trail->push(__('Branches Without Coordinates'), route('branches.without-coordinates'));
});

// Home > Clients > [Client] > Branches -> Update
Breadcrumbs::for('clients.branches.update', function (BreadcrumbTrail $trail, ClientBranches $branch) {
    $trail->parent('clients.index');
    $trail->push(ucwords($branch->getName()), route('clients.index'));
    $trail->push(__('Branches'), route('client.branches.update', $branch));
});

// Home > Orders
Breadcrumbs::for('orders.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Orders'), route('orders.index'));
});

// В file breadcrumbs.php
Breadcrumbs::for('orders.without-notification-mail', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push(__('Orders'), route('orders.index'));
    $trail->push(__('Without Notification Mail'), route('orders.without-notification-mail'));
});

// Home > Orders > Create
Breadcrumbs::for('orders.create', function (BreadcrumbTrail $trail) {
    $trail->parent('orders.index');
    $trail->push(__('Create'), route('orders.create', request()->route()->parameters()));
});

// Home > Orders > Update
Breadcrumbs::for('orders.update', function (BreadcrumbTrail $trail, Orders $order) {
    $trail->parent('orders.index');
    $trail->push(__('Update'), route('orders.update', $order));
});

// Home > Orders > View
Breadcrumbs::for('orders.show', function (BreadcrumbTrail $trail, Orders $order) {
    $trail->parent('orders.index');
    $trail->push(__('View'), route('orders.show', $order));
});

// Home > Orders > Files
Breadcrumbs::for('orders.files', function (BreadcrumbTrail $trail, Orders $order) {
    $trail->parent('orders.index');
    $trail->push(__('Files'), route('orders.files', $order));
});

// Home > Employees
Breadcrumbs::for('employees.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Employees'), route('employees.index'));
});

// Home > Subsuppliers
Breadcrumbs::for('employees.subsupplier', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Subsupplier'), route('employees.subsupplier'));
});

// Home > Employees > Create
Breadcrumbs::for('employees.create', function (BreadcrumbTrail $trail) {
    $trail->parent('employees.index');
    $trail->push(__('Create'), route('employees.create'));
});

// Home > Employees > Update
Breadcrumbs::for('employees.update', function (BreadcrumbTrail $trail, Employees $employee) {
    $trail->parent('employees.index');
    $trail->push(__('Update'), route('employees.update', $employee));
});

// Home > Employees > Employees Without Residence Permit
Breadcrumbs::for('employees.without-residence-permit', function (BreadcrumbTrail $trail, $type = 'company') {
    if ($type === EmployeeRoles::SUBSUPPLIER) {
        $trail->parent('employees.subsupplier');
        $trail->push(__('Subsuppliers Without Residence Permit'), route('employees.without-residence-permit', ['type' => EmployeeRoles::SUBSUPPLIER]));
    } else {
        $trail->parent('employees.index');
        $trail->push(__('Employees Without Residence Permit'), route('employees.without-residence-permit'));
    }
});

// Home > Suppliers
Breadcrumbs::for('suppliers.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Suppliers'), route('suppliers.index'));
});

// Home > Suppliers > Create
Breadcrumbs::for('suppliers.create', function (BreadcrumbTrail $trail) {
    $trail->parent('suppliers.index');
    $trail->push(__('Create'), route('suppliers.create'));
});

// Home > Suppliers > Update
Breadcrumbs::for('suppliers.update', function (BreadcrumbTrail $trail, Suppliers $supplier) {
    $trail->parent('suppliers.index');
    $trail->push(__('Update'), route('suppliers.update', $supplier));
});

// Home > Cars
Breadcrumbs::for('cars.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Cars'), route('cars.index'));
});

// Home > Visits Schedule
Breadcrumbs::for('visits-schedule.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Visits Schedule'), route('visits-schedule.index'));
});

// Home > Visits Calendar
Breadcrumbs::for('visits-schedule.calendar', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Visits Calendar'), route('visits-schedule.calendar'));
});

// Home > Services
Breadcrumbs::for('services.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Services'), route('services.index'));
});

// Home > Disk Details
Breadcrumbs::for('disk-details.list', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Disk Details'), route('disk-details.list'));
});

// Home > Tickets list
Breadcrumbs::for('tickets.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Tickets list'), route('tickets.index'));
});

// Home > Tickets closed
Breadcrumbs::for('tickets.closed', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Closed Tickets'), route('tickets.closed'));
});

// Home > Recurring Tickets
Breadcrumbs::for('tickets.recurring.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Recurring tickets'), route('tickets.recurring.index'));
});

// Home > Tickets statuses
Breadcrumbs::for('tickets.statuses.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Statuses'), route('tickets.statuses.index'));
});

// Home > Departments
Breadcrumbs::for('departments.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Departments'), route('departments.index'));
});

// Home > Visit Types
Breadcrumbs::for('visit-types.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Visit Types'), route('visit-types.index'));
});

// Home > Materials
Breadcrumbs::for('materials.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Materials'), route('materials.index'));
});

// Home > Wage Rates
Breadcrumbs::for('wage-rates.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Wage rates'), route('wage-rates.index'));
});

// Home > Invoice System > Default Wage Rate Settings
Breadcrumbs::for('attendance-wage-rates.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Invoice System'), '#');
    $trail->push(__('Default wage rate settings'), route('attendance-wage-rates.default-wage-rates'));
});

// Home > Invoice System > Employee Wage Rates
Breadcrumbs::for('employee-rates.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Invoice System'), '#');
    $trail->push(__('Employee Wage Rates'), route('attendance-wage-rates.employee-rates'));
});

// Home > Transportation
Breadcrumbs::for('transportation.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Transportation'), route('transportation.index'));
});

// Home > Invoices
Breadcrumbs::for('invoices.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Invoices'), route('invoices.index'));
});

// Home > Transportation
Breadcrumbs::for('invoices.create', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Create'), route('invoices.create'));
});

// Home > Transportation
Breadcrumbs::for('invoices.update', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Update'), route('invoices.create'));
});

// Home > Tickets calendar
Breadcrumbs::for('tickets.calendar', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Tickets calendar'), route('tickets.calendar'));
});

// Home > Disk Details
Breadcrumbs::for('tickets.create', function (BreadcrumbTrail $trail) {
    $trail->parent('tickets.index');
    $trail->push(__('Tickets list'), route('tickets.index'));
    $trail->push(__('Create ticket'), route('tickets.create'));
});

// Home > Disk Details
Breadcrumbs::for('tickets.edit', function (BreadcrumbTrail $trail, Tickets $ticket) {
    $trail->parent('tickets.index');
    $trail->push(__('Tickets list'), route('tickets.index'));
    $trail->push(__('Edit ticket'), route('tickets.edit', ['ticket' => $ticket]));
});

// Home > Clients > [Client] > Services
Breadcrumbs::for('supplier.services.index', function (BreadcrumbTrail $trail, Suppliers $supplier) {
    $trail->parent('services.index');
    $trail->push(ucwords($supplier->getCompanyName()), route('services.index'));
    $trail->push(__('Services'), route('supplier.services.index', $supplier));
});

// Home > Clients
Breadcrumbs::for('clients.show', function (BreadcrumbTrail $trail, Clients $company) {
    $trail->parent('clients.index');
    $trail->push($company->getName(), route('clients.show', $company));
});

// Home > [Client] > Customers
Breadcrumbs::for('customers.index', function (BreadcrumbTrail $trail, Clients $company) {
    $trail->parent('clients.show', $company);
    $trail->push(__('Customers'), route('customers.index', $company));
});

// Home > Attendance
Breadcrumbs::for('attendance.manage', function (BreadcrumbTrail $trail, $shiftId) {
    $trail->parent('home');
    $trail->push(__('Attendance'), route('attendance.manage', ['shiftId' => $shiftId]));
});

// Planning System
Breadcrumbs::for('planning-system.index', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(__('Planning System'), route('planning-system.index'));
});





