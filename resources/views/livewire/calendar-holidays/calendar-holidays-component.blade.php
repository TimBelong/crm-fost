<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('Calendar Holidays Management') }}</h3>
    </div>
    <div class="card-body">
        <!-- Flash Messages -->
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Form -->
        <div class="row mb-5">
            <div class="col-md-12">
                <form wire:submit.prevent="save">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Holiday Date') }}</label>
                            <input type="date" class="form-control" wire:model="holiday_date">
                            @error('holiday_date') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Holiday Name') }}</label>
                            <input type="text" class="form-control" wire:model="name" placeholder="{{ __('Enter holiday name') }}">
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('Active') }}</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" wire:model="is_active">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    {{ $editingId ? __('Update') : __('Add') }}
                                </button>
                                @if($editingId)
                                    <button type="button" class="btn btn-secondary" wire:click="resetForm">
                                        {{ __('Cancel') }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Holidays List -->
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($holidays as $holiday)
                        <tr>
                            <td>{{ $holiday->holiday_date->format('Y-m-d') }}</td>
                            <td>{{ $holiday->name }}</td>
                            <td>
                                @if($holiday->is_active)
                                    <span class="badge badge-success">{{ __('Active') }}</span>
                                @else
                                    <span class="badge badge-secondary">{{ __('Inactive') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-primary" wire:click="edit({{ $holiday->id }})">
                                        <i class="fas fa-edit"></i> {{ __('Edit') }}
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="confirm('{{ __('Are you sure?') }}') || event.stopImmediatePropagation()" 
                                            wire:click="delete({{ $holiday->id }})">
                                        <i class="fas fa-trash"></i> {{ __('Delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">{{ __('No holidays found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $holidays->links() }}
        </div>
    </div>
</div>
