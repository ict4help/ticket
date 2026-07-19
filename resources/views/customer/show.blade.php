<!-- Modal -->
<div class="modal fade" id="customerShowModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="customerShowModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="customerShowModalLabel">{{ __('Customer') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
				<div class="modal-body">
					<div class="mb-3">
			            <label for="customerShowName" class="form-label">{{ __('Name') }}</label>
			            <input type="text" class="form-control" id="customerShowName" disabled>
			         </div>
			         <div class="mb-3">
			            <label for="customerShowEmail" class="form-label">{{ __('Email') }}</label>
			            <input type="text" class="form-control"id="customerShowEmail" disabled>
			         </div>
			         <div class="mb-3">
			            <label for="customerShowCompany" class="form-label">{{ __('Company') }}</label>
			            <select class="form-select" id="customerShowCompany" disabled>
	                    	@foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
	                    </select>
			         </div>	
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>				
				</div>
			</form>
		</div>
	</div>
</div>