<?php

declare(strict_types=1);

namespace App\Livewire\Materials;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class SearchMaterials extends Component
{
    #[Url]
    public ?string $name = null;

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages/materials.livewire.search-form', [
            'action' => 'search',
        ]);
    }

    public function search(): void
    {
        $this->dispatch('materials.search', $this->all());
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->dispatch('materials.reset', $this->all());
    }

    /**
     * @return string|null
     */
    public function getMaterialName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string|null $name
     *
     * @return SearchMaterials
     */
    public function setOrderNumber(?string $name): SearchMaterials
    {
        $this->name = $name;

        return $this;
    }
}