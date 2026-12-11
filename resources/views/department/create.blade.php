<!-- Modal -->
<div class="modal fade" id="departmentCreateModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="departmentCreateModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="departmentCreateModalLabel">{{ __('Department') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="{{ route('department.store') }}" method="POST" enctype="multipart/form-data">
				@csrf
				<div class="modal-body">
					<div class="mb-3">
			            <label for="departmentCreateName" class="form-label">{{ __('Name') }}</label>
			            <input type="text" class="form-control" name="name" id="departmentCreateName" required>
			         </div>	
			         <div class="mb-3">
			            <label for="departmentCreateEmail" class="form-label">{{ __('Email') }}</label>
			            <input type="text" class="form-control" name="email" id="departmentCreateEmail" aria-label="departmentCreateEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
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