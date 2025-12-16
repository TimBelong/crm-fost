@php use App\DataObjects\MaterialItemDto; @endphp
@php
    /**
     * @var MaterialItemDto $material
     */
@endphp
<tr>
    <td>{{ __($material->getName()) }} </td>
    <td>{{ $material->getPackageSize() ?? __('N/A') }}</td>
    <td>{{ $material->getPackagePrice() ?? __('N/A') }}</td>
    <td>
        <input type="text"
               wire:model="form.materials.{{ $index }}.package_price"
               name="form.materials[{{$index}}][package_price]"
               class="form-control form-control-sm form-control-solid"
               wire:change="calculateTotal"
               wire:change="calculateTotalMaterials"
               wire:change="calculatelMaterialItem({{ $index }})"
               placeholder="{{ __('Package price') }}">
        @error("{$index}.package_price")
        <span class="text-danger">{{ __($message) }}</span>
        @enderror
    </td>
    <td>
        <input type="text"
               wire:model="form.materials.{{ $index }}.quantity"
               name="form.materials[{{$index}}][quantity]"
               class="form-control form-control-sm form-control-solid"
               wire:change="calculateTotal"
               wire:change="calculateTotalMaterials"
               wire:change="calculatelMaterialItem({{ $index }})"
               placeholder="{{ __('Quantity') }}">
        @error("{$index}.quantity")
        <span class="text-danger">{{ __($message) }}</span>
        @enderror
    </td>
    <td class="text-center">{{ $this->calculatelMaterialItem($index) }}</td>
</tr>
