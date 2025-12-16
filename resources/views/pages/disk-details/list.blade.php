<x-default-layout>
    @section('title')
        {{ __('Disk Details') }}
    @endsection

        @section('breadcrumbs')
            {{ Breadcrumbs::render('disk-details.list') }}
        @endsection
        <div class="card mt-5 w-100 p-10">
            <div class="disk-usage-bar">
                <div class="used-space" style="width: {{ ($usedSpace / $totalSpace) * 100 }}%;"></div>
                <div class="total-space" style="width: {{ ($totalSpace / $totalSpace) * 100 }}%;"></div>
            </div>
            <div class="disk-usage-legend">
                <div><span class="legend-box used-space" style="border-radius: 5px"></span> {{ __('Used') }}: {{ $usedSpace }} MB</div>
                <div><span class="legend-box total-space"></span> {{ __('Disk Space') }}: {{ $totalSpace }} MB</div>
            </div>
        </div>

        <div class="card mt-10 w-50">
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <thead>
                    <tr>
                        <th>{{ __('Parameter') }}</th>
                        <th>{{ __('Value') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>{{ __('Used') }}</td>
                        <td>{{ $usedSpace }} MB</td>
                    </tr>
                    <tr>
                        <td>{{ __('Free') }}</td>
                        <td>{{ $freeSpace }} MB</td>
                    </tr>
                    <tr>
                        <td>{{ __('Disk Space') }}</td>
                        <td>{{ $totalSpace}} MB</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
</x-default-layout>