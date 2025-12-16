@php
    use App\Enums\RunTypes;
    use App\Models\Orders;
    use Carbon\Carbon;

    /**
     * @var Orders[] $orders
     */
@endphp

<table>
    <thead>
    <tr>
        <td colspan="24" class="text-uppercase text-center">
            {{ __('Přehled činností-zakázky pro období :period', [
                'period' => $period,
            ]) }}
        </td>
    </tr>
    <tr>
        <td colspan="12"></td>
        <td colspan="12">
            {{ __('Fakturace') }}
        </td>
    </tr>
    <tr>
        <th>
            {{ __('Order created at') }}
        </th>
        <th>
            {{ __('Branch') }}
        </th>
        <th>
            {{ __('Branch number') }}
        </th>
        <th>
            {{ __('Oblast/RÚN') }}
        </th>
        <th>
            {{ __('Order number') }}
        </th>
        <th>
            {{ __('Datum do') }}
        </th>
        <th>
            {{ __('HMG/ EXT') }}
        </th>
        <th>
            {{ __('Realization') }}
        </th>
        <th>
            {{ __('DPH 1/ PDP 2') }}
        </th>
        <th>
            {{ __('Order note') }}
        </th>
        <th>
            {{ __('Order') }}
        </th>
        <th>
            {{ __('Invoice Number') }}
        </th>
        <th>
            {{ __('Fault of others') }}
        </th>
        <th>
            {{ __('Fault of branch') }}
        </th>
        <th>
            {{ __('Workers Quantity') }}
        </th>
        <th>
            {{ __('Working Hours') }}
        </th>
        <th>
            {{ __('Price per Hour') }}
        </th>
        <th>
            {{ __('Total Price') }}
        </th>
        <th>
            {{ __('Warehouse') }}
        </th>
        <th>
            {{ __('Material') }}
        </th>
        <th>
            {{ __('1. nájezd') }}
        </th>
        <th>
            {{ __('2. nájezd') }}
        </th>
        <th>
            {{ __('Delivery') }} - 25%
        </th>
        <th>
            {{ __('Total') }}
        </th>
    </tr>
    </thead>
    <tbody>
    @foreach($orders as $order)
        <tr>
            <td>{{   $order->created_at?->tz('Europe/Prague')->format('d.m.Y') }}</td>
            <td>{{ $order->branch_name }}</td>
            <td>{{ $order->getBranchNumber() }}</td>
            <td>{{ RunTypes::getLabel($order->getRun()) }}</td>
            <td>{{ $order->getOrderNumber() }}</td>
            <td>{{ $order->until_date?->tz('Europe/Prague')->format('d.m.Y') }}</td>
            <td>{{ $order->getHmg() }}</td>
            <td>{{ !empty($order->getRealization()) ? Carbon::parse($order->getRealization())->tz('Europe/Prague')->format('d.m.Y') : '' }}</td>
            <td>{{ $order->getExportDph() }}</td>
            <td>
                <b>
                    {{ $order->getNote() }}
                </b>
            </td>
            <td>{{ $order->getOrder() }}</td>
            <td>{{ $order->getInvoiceNumber() }}</td>
            <td>{{ $order->getFaultOfOthers() }}</td>
            <td>{{ $order->getFaultOfBranch() }}</td>
            <td>{{ $order->getWorkersQuantity() }}</td>
            <td>{{ $order->getWorkingHours() }}</td>
            <td>{{ $order->getPricePerHour() }}</td>
            <td>{{ $order->getPriceTotal() }}</td>
            <td>{{ $order->getWarehouse() }}</td>
            <td>{{ $order->getMaterial() }}</td>
            <td>{{ $order->getDelivery() }}</td>
            <td></td>
            <td>{{ $order->getDelivery25() }}</td>
            <td>{{ $order->getTotal() }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
