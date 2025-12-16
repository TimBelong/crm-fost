<?php

declare(strict_types=1);

namespace App\Factory;

use App\Enums\CommentRelationTypes;
use App\Models\Cars;
use App\Models\Files;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\CarControlsRepository;
use App\Repositories\CarsControlRepository;
use App\Repositories\CarsRepository;
use App\Repositories\FilesRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\RepositoryInterface;
use App\Repositories\VisitsScheduleRepository;
use Exception;
use Illuminate\Database\Eloquent\Model;

class CommentsFactory
{
    /**
     * @throws Exception
     */
    public function build(string $relationType): RepositoryInterface
    {
        return match ($relationType) {
            CommentRelationTypes::FILES => app(FilesRepository::class),
            CommentRelationTypes::CARS => app(CarsRepository::class),
            CommentRelationTypes::ORDERS => app(OrdersRepository::class),
            CommentRelationTypes::VISITS => app(VisitsScheduleRepository::class),
            CommentRelationTypes::CAR_CONTROLS => app(CarControlsRepository::class),
            default => throw new Exception('Unknown relation type'),
        };
    }
}