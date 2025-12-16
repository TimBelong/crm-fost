<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Exceptions\Services\AuthorizationFailedException;
use App\Http\Requests\Api\Users\TokenRequest;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\OrdersRepository;
use App\Services\UsersService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class UsersController extends BaseController
{
    public function __construct(
        protected ClientBranchesRepository $branchesRepository,
        protected OrdersRepository $ordersRepository
    ) {
    }

    public function token(
        TokenRequest $request,
        UsersService $userService
    ): JsonResponse {
        try {

            if ($request->getDate() !== null) {
                $date = Carbon::make(date('Y-m-d', $request->getDate()));
            } else {
                $date = Carbon::now();
            }

            return $this->success($userService->auth($request->getPin(), $date));
        } catch (AuthorizationFailedException $e) {
            return $this->error(401, $e->getMessage());
        }
    }
}