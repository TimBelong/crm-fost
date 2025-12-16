<x-default-layout>
    @section('title')
        {{ __('Ticket due date extended') }}
    @endsection

        <div class="card pt-5 px-5 col-12 col-m-6 col-xl-4">
            <div class="alert alert-success mb-5 p-5" role="alert">
                <h4 class="alert-heading">{{ __('Success!') }}</h4>
                <p>
                    {{ __('The deadline for Ticket #:ticketId has been successfully extended.', ['ticketId' => $ticket->getId()]) }}
                </p>
                <p>
                    {{ __('New deadline: :dueDate', ['dueDate' => $due_date]) }}
                </p>
                <div class="border-bottom border-white opacity-20 mb-5"></div>
                <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-primary">
                    {{ __('Ticket details') }}
                </a>
            </div>
        </div>
</x-default-layout>