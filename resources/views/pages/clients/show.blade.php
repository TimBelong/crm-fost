@php
    use App\Models\Company;

 /**
  * @var Company $company
  */
@endphp
<x-default-layout>

    @section('title')
        {{ $company->getName() }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('companies.show', $company) }}
    @endsection
</x-default-layout>
