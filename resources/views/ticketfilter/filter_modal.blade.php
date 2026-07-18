<div class="modal fade" id="saveFilterModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('ticketfilter.store') }}" id="saveFilterForm">
            @csrf

            <div id="filterHiddenFields"></div>

            <!-- @foreach(request()->except('_token') as $key => $value)
                @if(is_array($value))
                    @foreach($value as $item)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach -->

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Save Filter') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">{{ __('Filter Name') }}</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="modal-footer">
                    <button type="submit"
                            class="btn btn-success">
                        {{ __('Save') }}
                    </button>

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        {{ __('Cancel') }}
                    </button>                    
                </div>
            </div>
        </form>
    </div>
</div>