<?php

namespace App\Providers;

use App\Core\KTBootstrap;
use App\Livewire\Synthesizers\AttendanceWageRateSynth;
use App\Livewire\Synthesizers\EmployeeSynth;
use App\Livewire\Synthesizers\InvoiceItemSynth;
use App\Livewire\Synthesizers\MaterialItemSynth;
use App\Livewire\Synthesizers\ShiftAttendanceSynth;
use App\Livewire\Synthesizers\ShiftRouteSynth;
use App\Mail\Transports\FileTransport;
use App\Repositories\CompaniesRepository;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(CompaniesRepository $companyRepository)
    {
        if (app()->runningInConsole() === false) {
            $companies = $companyRepository->all();
            view()->share('companies', $companies);
        }

        view()->composer('partials/menus/_user-account-menu', function ($view) {
            $view->with('current_locale', app()->getLocale());
            $view->with('available_locales', config('app.available_locales'));
        });

        // Update defaultStringLength
        Builder::defaultStringLength(191);

        KTBootstrap::init();

        Livewire::propertySynthesizer(InvoiceItemSynth::class);
        Livewire::propertySynthesizer(MaterialItemSynth::class);
        Livewire::propertySynthesizer(ShiftAttendanceSynth::class);
        Livewire::propertySynthesizer(ShiftRouteSynth::class);
        Livewire::propertySynthesizer(EmployeeSynth::class);
        Livewire::propertySynthesizer(AttendanceWageRateSynth::class);


        Mail::extend('file', function () {
            $path = storage_path('framework/mails'); // Customize the directory if needed

            return new FileTransport($path);
        });
    }
}
