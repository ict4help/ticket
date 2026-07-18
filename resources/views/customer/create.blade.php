<!-- Modal -->
<div class="modal fade" id="customerCreateModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="customerCreateModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="customerCreateModalLabel">{{ __('Customer') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data">
				@csrf
				<div class="modal-body">
					<div class="mb-3">
			            <label for="customerCreateName" class="form-label">{{ __('Name') }}</label>
			            <input type="text" class="form-control" name="name" id="customerCreateName" required>
			         </div>
					<div class="mb-3">
			            <label for="customerCreateEmail" class="form-label">{{ __('Email') }}</label>
			            <input type="text" class="form-control" name="email" id="customerCreateEmail" aria-label="customerCreateEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
			         </div>					
			         <div class="mb-3">
			            <label for="customerCompany" class="form-label">{{ __('Company') }}</label>
				         <select class="form-select" name="company_id" id="customerCompany" aria-label="customerCompany" required>
	                        <option value="" disabled selected>{{ __('Select') }}</option>
	                        @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
	                    </select>
	                </div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-success">{{ __('Save') }}</button>
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>				
				</div>
			</form>
		</div>
	</div>
</div>