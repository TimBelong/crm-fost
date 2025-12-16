<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Cars;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Api\Cars\ControlCreateRequest;
use App\Http\Resources\Cars\ControlResource;
use App\Http\Resources\Cars\ControlsResource;
use App\Models\CarControls;
use App\Models\Cars;
use App\Repositories\CarControlsRepository;
use App\Repositories\CarsRepository;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ControlsController extends BaseController
{
    public function __construct(
        protected CarControlsRepository $carControlsRepository,
        protected CarsRepository $carsRepository
    ) {
    }

    public function list(int $carId): JsonResponse
    {
        $carControls = $this->carControlsRepository->findByCarId($carId);

        return $this->success(new ControlsResource($carControls));
    }

    public function view(int $id): JsonResponse
    {
        $carControl = $this->carControlsRepository->find($id);

        if ($carControl instanceof CarControls === false) {
            return $this->error(404, __('Car control not found'));
        }

        return $this->success(new ControlResource($carControl));
    }

    public function create(ControlCreateRequest $request, int $carId): JsonResponse
    {
        if ($request->getDate() !== null) {
            $date = Carbon::make(date('Y-m-d', $request->getDate()));
        } else {
            $date = Carbon::now();
        }

        $car = $this->carsRepository->find($carId);

        if ($car instanceof Cars === false) {
            return $this->error(404, __('Car not found'));
        }

        $carControl = $this->carControlsRepository->findByCarIdAndDate($carId, $date);

        if ($carControl instanceof CarControls === false) {
            $carControl = $this->carControlsRepository->create(
                [
                    'car_id' => $carId,
                    'user_id' => Auth::user()->getId(),
                    'date' => $date->format('Y-m-d H:i'),
                ]
            );
        }

        return $this->success(new ControlResource($carControl));
    }
}