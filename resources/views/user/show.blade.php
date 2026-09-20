<!-- Modal -->
<div class="modal fade" id="userShowModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="userShowModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="userShowModalLabel">{{ __('User') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body">
				<div class="mb-3">
		            <label for="userShowName" class="form-label">{{ __('Name') }}</label>
		            <input type="text" class="form-control" id="userShowName" disabled>
		         </div>					
			</div>
			<div class="modal-body">
				<div class="mb-3">
		            <label for="userShowRole" class="form-label">{{ __('Role') }}</label>
		            <select class="form-select" id="userShowRole" disabled>
					    @foreach (['Admin', 'Agent', 'User'] as $role)
					        <option value="{{ $role }}">
					            {{ __($role) }}
					        </option>
					    @endforeach
					</select>
				 </div>
			</div>
			<div class="modal-body">
				<div class="mb-3">
		            <label for="userShowStatus" class="form-label">{{ __('Status') }}</label>
               		<select class="form-select" id="userShowStatus" disabled>
                        @foreach (['Active', 'Inactive'] as $status)
					        <option value="{{ $status }}">
					            {{ __($status) }}
					        </option>
					    @endforeach            
                    </select>
		         </div>					
			</div>
			<div class="modal-body">
				<div class="mb-3">
	                <label for="companyId">{{ __('Company') }}</label>
                    <select class="form-select" name="company_id" id="companyId" aria-label="companyId" disabled>
	                    <option value="" disabled selected>{{ __('Select an option...') }}</option>
	                    @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
	                </select>
	            </div>
            </div>
            <div class="modal-body">
            	<div class="mb-3">
                    <label class="form-label">{{ __('Department') }}</label>
                    <select name="department_id" class="form-select" disabled>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                            	@if($department->id == $user->department?->id) selected @endif>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
			<div class="modal-body">
				<div class="mb-3">
		            <label for="userShowEmail" class="form-label">{{ __('Email') }}</label>
		            <input type="text" class="form-control" id="userShowEmail" disabled>
		         </div>					
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>				
			</div>
		</div>
	</div>
</div>