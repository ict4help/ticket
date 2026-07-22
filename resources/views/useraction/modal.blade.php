<div class="modal fade" id="changesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Changes') }}</h5>

                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th width="25%">{{ __('Field') }}</th>
                            <th width="37%">{{ __('Old') }}</th>
                            <th width="38%">{{ __('New') }}</th>
                        </tr>
                    </thead>

                    <tbody id="changesBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>