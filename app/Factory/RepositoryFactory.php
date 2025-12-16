<?php

declare(strict_types=1);

namespace App\Factory;

use App\Models\CarControls;
use App\Models\Cars;
use App\Models\ClientBranches;
use App\Models\Clients;
use App\Models\ClientsSettings;
use App\Models\Comments;
use App\Models\Companies;
use App\Models\Departments;
use App\Models\Employees;
use App\Models\Files;
use App\Models\InvoiceItems;
use App\Models\Invoices;
use App\Models\Materials;
use App\Models\Notifications;
use App\Models\Orders;
use App\Models\Services;
use App\Models\Suppliers;
use App\Models\Tickets;
use App\Models\Transportation;
use App\Models\User;
use App\Models\VisitsSchedule;
use App\Models\WageRates;
use App\Repositories\CarControlsRepository;
use App\Repositories\CarsRepository;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\ClientsRepository;
use App\Repositories\ClientsSettingsRepository;
use App\Repositories\CommentsRepository;
use App\Repositories\CompaniesRepository;
use App\Repositories\DepartmentsRepository;
use App\Repositories\EmployeesRepository;
use App\Repositories\FilesRepository;
use App\Repositories\InvoiceItemsRepository;
use App\Repositories\InvoicesRepository;
use App\Repositories\MaterialsRepository;
use App\Repositories\NotificationsRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\RepositoryInterface;
use App\Repositories\ServicesRepository;
use App\Repositories\SuppliersRepository;
use App\Repositories\TicketsRepository;
use App\Repositories\TransportationRepository;
use App\Repositories\UsersRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Repositories\WageRatesRepository;

class RepositoryFactory
{
    private array $mapping
        = [
            Cars::class => CarsRepository::class,
            CarControls::class => CarControlsRepository::class,
            ClientBranches::class => ClientBranchesRepository::class,
            Clients::class => ClientsRepository::class,
            ClientsSettings::class => ClientsSettingsRepository::class,
            Comments::class => CommentsRepository::class,
            Companies::class => CompaniesRepository::class,
            Departments::class => DepartmentsRepository::class,
            Employees::class => EmployeesRepository::class,
            Files::class => FilesRepository::class,
            InvoiceItems::class => InvoiceItemsRepository::class,
            Invoices::class => InvoicesRepository::class,
            Materials::class => MaterialsRepository::class,
            Notifications::class => NotificationsRepository::class,
            Orders::class => OrdersRepository::class,
            Services::class => ServicesRepository::class,
            Suppliers::class => SuppliersRepository::class,
            Tickets::class => TicketsRepository::class,
            Transportation::class => TransportationRepository::class,
            User::class => UsersRepository::class,
            VisitsSchedule::class => VisitsScheduleRepository::class,
            WageRates::class => WageRatesRepository::class,
        ];

    public function build(string $instance): ?RepositoryInterface
    {
        return isset($this->mapping[$instance])
            ? app($this->mapping[$instance])
            : null;
    }
}