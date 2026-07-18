<!-- Modal -->
<div class="modal fade" id="customerEditModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="customerEditModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="customerEditModalLabel">{{ __('Customer') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form enctype="multipart/form-data" method="POST" id="customerEditForm">
			    @csrf
			    @method('PUT')
				<div class="modal-body">
					<div class="mb-3">
			            <label for="customerEditName" class="form-label">{{ __('Name') }}</label>
			            <input type="text" class="form-control" name="name" id="customerEditName" required>
			         </div>
			         <div class="mb-3">
			            <label for="customerEditEmail" class="form-label">{{ __('Email') }}</label>
			            <input type="text" class="form-control" name="email" id="customerEditEmail" aria-label="customerEditEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
			         </div>	
			         <div class="mb-3">
			            <label for="customerEditCompany" class="form-label">{{ __('Company') }}</label>
	                    <select class="form-select" name="company_id" id="customerEditCompany" aria-label="customerEditCompany" required>
	                        @foreach($companies as $company)
	                            <option value="{{ $company->id }}"
	                                @if($company->id == $customer->company['id']) selected @endif>
	                                {{ $company->name }}
	                            </option>
	                        @endforeach
	                    </select>
			         </div>	
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-success">{{ __('Update') }}</button>
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>				
				</div>
			</form>
		</div>
	</div>
</div>