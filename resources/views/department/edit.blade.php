<!-- Modal -->
<div class="modal fade" id="departmentEditModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="departmentEditModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="departmentEditModalLabel">{{ __('department') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form enctype="multipart/form-data" method="POST" id="departmentEditForm">
			    @csrf
			    @method('PUT')
				<div class="modal-body">
					<div class="mb-3">
			            <label for="departmentEditName" class="form-label">{{ __('Name') }}</label>
			            <input type="text" class="form-control" name="name" id="departmentEditName" required>
			         </div>
					<div class="mb-3">
			            <label for="departmentEditEmail" class="form-label">{{ __('Email') }}</label>
			            <input type="text" class="form-control" name="email" id="departmentEditEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required>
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