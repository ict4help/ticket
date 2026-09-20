<!-- Modal -->
<div class="modal fade" id="userCreateModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="userCreateModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="userCreateModalLabel">{{ __('User') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
				@csrf
				<div class="modal-body">
					<div class="mb-3">
			            <label for="userCreateName" class="form-label">{{ __('Name') }}</label>
			            <input type="text" class="form-control" name="name" id="userCreateName" maxlength="45" pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" placeholder="{{ __('No numbers or special char...') }}" required>
			         </div>					
				</div>
				<div class="modal-body">
					<div class="mb-3">
			            <label for="userCreateStatus" class="form-label">{{ __('Status') }}</label>
			            <select class="form-select" name="status" value="{{ old('status') }}" id="userCreateStatus" aria-label="userCreateStatus" required>
			            	<option value="" disabled selected>{{ __('Select an option...') }}</option>
		                    <option value="Active">{{ __('Active') }}</option>
		                    <option value="Inactive">{{ __('Inactive') }}</option>
		                </select>
			         </div>					
				</div>
				<div class="modal-body">
					<div class="mb-3">
			            <label for="userCreateRole" class="form-label">{{ __('Role') }}</label>
			            <select class="form-select" name="role" value="{{ old('role') }}" id="userCreateRole" aria-label="userCreateRole" required>
			            	<option value="" disabled selected>{{ __('Select an option...') }}</option>
		                    <option value="Agent">{{ __('Agent') }}</option>
		                    <option value="User">{{ __('User') }}</option>
		                </select>
					 </div>
				</div>				
				<div class="modal-body">
					<div class="mb-3">
		                <label for="companyId" class="form-label">{{ __('Company') }}</label>
	                    <select class="form-select" name="company_id" id="companyId" aria-label="companyId" required>
		                    <option value="" disabled selected>{{ __('Select an option...') }}</option>
		                    @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
		                </select>
		            </div>
	            </div>
	            <div class="modal-body">
	            	<div class="mb-3">
                        <label class="form-label">{{ __('Department') }}</label>
                        <select name="department_id" class="form-select">
                            <option value="">{{ __('Select an option...') }}</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}"
                                    @selected(request('department_id') == $department->id)>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
				<div class="modal-body">
					<div class="mb-3">
			            <label for="userCreateEmail" class="form-label">{{ __('Email') }}</label>
			            <input type="text" class="form-control" name="email" id="userCreateEmail" aria-label="userCreateEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
			         </div>					
				</div>
				<div class="modal-body">
					<div class="mb-3">
			            <label for="userCreatePassword" class="form-label">{{ __('Password') }}</label>
			            <input type="password" name="password" minlength="6" maxlength="20" pattern="^\S+$" id="userCreatePassword" class="form-control" autocomplete="new-password" aria-label="userCreatePassword" placeholder="{{ __('6 to 20 char only...') }}" required>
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