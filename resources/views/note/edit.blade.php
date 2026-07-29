<!-- Modal -->
<div class="modal fade" id="noteEditModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="noteEditModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="noteEditModalLabel">{{ __(' | Edit | ') }} {{ __('Article ID: ') }}<span id="noteEditArticleId"></span>{{ __(' - Note ID: ') }}<span id="noteEditId"></span></h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form enctype="multipart/form-data" method="POST" id="noteEditForm">
			    @csrf
			    @method('PUT')
				<div class="modal-body">
					<div class="mb-3">
			            <label for="noteEditBody" class="form-label">{{ __('Message') }}</label>
			            <textarea class="form-control" name="a_note" id="noteEditBody" rows="4" required></textarea>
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