<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\VisitTypes;
use App\Repositories\VisitTypesRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class VisitTypeForm extends Form
{
    public ?VisitTypes $visitType = null;
    #[Validate('required|string')]
    public ?string $number = null;
    #[Validate('required|string')]
    public ?string $title = null;
    #[Validate('boolean')]
    public int $is_active = 1;

    public function setVisitType(VisitTypes $visitType): void
    {
        $this->visitType = $visitType;
        $this->setNumber($visitType->getNumber());
        $this->setTitle($visitType->getTitle());
        $this->setIsActive($visitType->getIsActive());
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): VisitTypeForm
    {
        $this->number = $number;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): VisitTypeForm
    {
        $this->title = $title;

        return $this;
    }

    public function getIsActive(): int
    {
        return $this->is_active;
    }

    public function setIsActive(int $is_active): VisitTypeForm
    {
        $this->is_active = $is_active;

        return $this;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate();

        DB::beginTransaction();

        try {
            /** @var VisitTypesRepository $visitTypeRepository */
            $visitTypeRepository = app(VisitTypesRepository::class);
            $visitTypeRepository->create([
                'number' => $this->getNumber(),
                'title' => $this->getTitle(),
                'is_active' => $this->getIsActive(),
            ]);

            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->reset();

        return true;
    }

    /**
     * @return void
     * @throws Throwable
     */
    public function update(): void
    {
        $this->validate();

        DB::beginTransaction();

        try {
            /** @var VisitTypesRepository $visitTypeRepository */
            $visitTypeRepository = app(VisitTypesRepository::class);
            $visitTypeRepository->update($this->visitType->id, [
                'number' => $this->getNumber(),
                'title' => $this->getTitle(),
                'is_active' => $this->getIsActive(),
            ]);

            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->reset();
    }
}

