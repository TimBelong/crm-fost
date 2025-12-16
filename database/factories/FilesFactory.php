<?php

namespace Database\Factories;

use App\Enums\FileRelationTypes;
use App\Enums\FileTypes;
use App\Models\Companies;
use App\Models\Files;
use App\Models\Orders;
use Illuminate\Database\Eloquent\Factories\Factory;

class FilesFactory extends Factory
{
    protected $model = Files::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'company_id' => Companies::factory(),
            'type' => $this->faker->randomElement(['image', 'pdf', 'doc']),
            'extension' => $this->faker->randomElement(['jpg', 'pdf', 'doc']),
            'uuid' => $this->faker->uuid,
        ];
    }

    public function main($relation_id)
    {
        return $this->state(
            [
                'relation_id' => $relation_id,
                'relation_type' => Orders::class,
                'type' => FileTypes::ORDER,
            ]
        );
    }

    public function visit($relation_id)
    {
        return $this->state(
            [
                'relation_id' => $relation_id,
                'relation_type' => FileRelationTypes::VISIT,
                'type' => FileTypes::VISIT,
            ]
        );
    }

    public function ticket($relation_id)
    {
        return $this->state(
            [
                'relation_id' => $relation_id,
                'relation_type' => FileRelationTypes::TICKET,
                'type' => FileTypes::TICKET,
            ]
        );
    }

    public function carControl($relation_id)
    {
        return $this->state(
            [
                'relation_id' => $relation_id,
                'relation_type' => FileRelationTypes::CAR_CONTROL,
                'type' => FileTypes::CAR_CONTROL,
            ]
        );
    }

    public function outOfOrder($relation_id)
    {
        return $this->state(
            [
                'relation_id' => $relation_id,
                'relation_type' => FileRelationTypes::VISIT,
                'type' => FileTypes::OUT_OF_ORDER,
            ]
        );
    }

    public function orderAttachment($relation_id)
    {
        return $this->state(
            [
                'relation_id' => $relation_id,
                'relation_type' => Orders::class,
                'type' => FileTypes::ORDER_ATTACHMENT,
            ]
        );
    }

    public function orderVisit($relation_id, $status)
    {
        return $this->state(
            [
                'relation_id' => $relation_id,
                'relation_type' => Orders::class,
                'type' => FileTypes::ORDER_VISIT,
                'order_status' => $status,
            ]
        );
    }


}