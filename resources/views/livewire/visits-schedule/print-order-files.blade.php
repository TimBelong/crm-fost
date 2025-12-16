<div wire:poll.1s="checkJobStatus">
    <button wire:click="printFiles" class="btn btn-sm btn-light-primary text-nowrap py-2 me-2"
            wire:loading.attr="disabled"
            @if($jobCacheKey) disabled @endif>
        <span class="indicator-label" wire:loading.remove wire:target="printFiles">
            @if($jobCacheKey)
                <span class="spinner-border spinner-border-sm align-middle me-2"></span>
                {{__('Please wait...')}}
            @else
                <i class="fas fa-print fs-7"></i> {{__('Print')}}
            @endif
        </span>
        <span class="indicator-progress" wire:loading wire:target="printFiles">
            {{__('Please wait...')}}
            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
        </span>
    </button>
</div>