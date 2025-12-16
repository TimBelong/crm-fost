<?php

declare(strict_types=1);

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Repositories\ShiftRepository;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Cache;
use App\Http\Middleware\TemporaryRoutesAccess;


class PlanningSystemController extends Controller
{
    public function index(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory
    {
        return view('pages.planning-system.index', [
            'company' => Auth::user()->activeCompany
        ]);
    }

    public function supervisorShiftInfo(int $shiftId, ShiftRepository $shiftRepository): \Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $shift = $shiftRepository->find($shiftId);

        return view('pages.shift-info.supervisor', [
            'shift' => $shift,
            'team' => $shiftRepository->getTeamMembers($shift),
        ]);
    }

    public function employeeShiftInfo(int $shiftId, ShiftRepository $shiftRepository): \Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        return view('pages.shift-info.employee', [
            'shift' => $shiftRepository->find($shiftId),
        ]);
    }

    public function employeeShiftInfoPublic(int $shiftId): \Illuminate\Http\RedirectResponse
    {
        Cache::put(TemporaryRoutesAccess::cacheKey('employee', (string) $shiftId), true, now()->addHour());
        return redirect()->route('shift.employee.info', ['shiftId' => $shiftId]);
    }

    public function supervisorShiftInfoPublic(int $shiftId): \Illuminate\Http\RedirectResponse
    {
        Cache::put(TemporaryRoutesAccess::cacheKey('supervisor', (string) $shiftId), true, now()->addHour());
        return redirect()->route('shift.supervisor.info', ['shiftId' => $shiftId]);
    }
}