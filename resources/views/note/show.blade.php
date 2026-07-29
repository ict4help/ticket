<!-- Modal -->
<div class="modal fade" id="noteShowModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="noteShowModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="noteShowModalLabel">{{ __(' | Show | ') }} {{ __('Article ID: ') }}<span id="noteShowArticleId"></span>{{ __(' - Note ID: ') }}<span id="noteShowId"></span></h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="mb-3">
		            <label for="noteShowBody" class="form-label">{{ __('Message') }}</label>
		            <textarea class="form-control" name="a_note" id="noteShowBody" rows="4" readonly></textarea>
		         </div>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>				
			</div>
		</div>
	</div>
</div>