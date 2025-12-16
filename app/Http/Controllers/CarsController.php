<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\CarControlsDataTable;
use App\DataTables\CarsDataTable;
use App\Models\CarControls;
use App\Repositories\CarControlsRepository;
use App\Repositories\CarsRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CarsController extends Controller
{
    public function index(CarsDataTable $dataTable): mixed
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/cars.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function list(Request $request, CarsRepository $carsRepository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $carsRepository->search($term, $page);
    }

    public function listCheckLists(
        CarsRepository $carsRepository,
        CarControlsDataTable $dataTable,
        int $carId
    ): mixed {
        return $dataTable->setCarId($carId)
            ->with(['company' => Auth::user()->activeCompany])
            ->render('pages/cars.checklist.list', [
                'user' => Auth::user(),
                'car' => $carsRepository->find($carId),
            ]);
    }

    public function updateChecklist(
        CarsRepository $carsRepository,
        CarControlsRepository $carsChecklistRepository,
        int $checkListId
    ): View|\Illuminate\Foundation\Application|Factory|Application {
        $checkList = $carsChecklistRepository->find($checkListId);

        if ($checkList instanceof CarControls === false) {
            throw new NotFoundHttpException(__('Record not found'));
        }

        $car = $carsRepository->find($checkList->getCarId());

        return view('pages.cars.checklist.update', compact('checkList', 'car'));
    }
}
