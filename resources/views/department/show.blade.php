<!-- Modal -->
<div class="modal fade" id="departmentShowModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="departmentShowModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="departmentShowModalLabel">{{ __('department') }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
				<div class="modal-body">
					<div class="mb-3">
			            <label for="departmentShowName" class="form-label">{{ __('Name') }}</label>
			            <input type="text" class="form-control" name="name" id="departmentShowName" disabled>
			         </div>
					<div class="mb-3">
			            <label for="departmentShowEmail" class="form-label">{{ __('Email') }}</label>
			            <input type="text" class="form-control" id="departmentShowEmail" disabled>
			         </div>					
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>				
				</div>
			</form>
		</div>
	</div>
</div>