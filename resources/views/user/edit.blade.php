<!-- Modal -->
<div class="modal fade" id="userEditModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="userEditModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="userEditModalLabel">{{ __('User') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form enctype="multipart/form-data" method="POST" id="userEditForm">
			    @csrf
			    @method('PUT')
				<div class="modal-body">
					<div class="mb-3">
			            <label for="userEditName" class="form-label">{{ __('Name') }}</label>
			            <input type="text" class="form-control" name="name" id="userEditName" maxlength="45" pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" placeholder="{{ __('No numbers or special char...') }}" required>
			         </div>					
				</div>
				<div class="modal-body">
					<div class="mb-3">
			            <label for="userEditRole" class="form-label">{{ __('Role') }}</label>
			            <select class="form-select" name="role" id="userEditRole" aria-label="userEditRole">
	                        <option value="Admin" disabled>Admin</option>
						    <option value="Agent">Agent</option>
						    <option value="User">User</option>         
	                    </select>
					 </div>
				</div>
				<div class="modal-body">
					<div class="mb-3">
			            <label for="userEditStatus" class="form-label">{{ __('Status') }}</label>
                   		<select class="form-select" name="status" id="userEditStatus" aria-label="userEditStatus">
	                        @php
	                            $statuses = ['Active', 'Inactive'];
	                        @endphp
	                        @foreach ($statuses as $status)
	                            <option value="{{ $status }}" {{ $user->status === $status ? 'selected' : '' }}>{{ __($status) }}</option>
	                        @endforeach            
	                    </select>
			         </div>					
				</div>
				<div class="modal-body">
					<div class="mb-3">
		                <label for="companyId">{{ __('Company') }}</label>
	                    <select class="form-select" name="company_id" id="companyId" aria-label="companyId" required>
		                    @foreach($companies as $company)
		                        <option value="{{ $company->id }}"
		                            @if($company->id == $user->company?->id) selected @endif>
		                            {{ $company->name }}
		                        </option>
		                    @endforeach
		                </select>
		            </div>
	            </div>
	            <div class="modal-body">
	            	<div class="mb-3">
                        <label class="form-label">{{ __('Department') }}</label>
                        <select name="department_id" class="form-select">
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
			            <label for="userEditEmail" class="form-label">{{ __('Email') }}</label>
			            <input type="text" class="form-control" name="email" id="userEditEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
			         </div>					
				</div>
				<div class="modal-body">
					<div class="mb-3">
			            <label for="userEditPassword" class="form-label">{{ __('Password') }}</label>
			            <input type="password" name="password" minlength="6" maxlength="20" pattern="^\S+$" id="userEditPassword" class="form-control" autocomplete="new-password" aria-label="userEditPassword" placeholder="{{ __('6 to 20 char only...') }}">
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