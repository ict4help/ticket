<!-- Modal -->
<div class="modal fade" id="noteCreateModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="noteCreateModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="noteCreateModalLabel">{{ __('Note | Create') }} for {{ __('Article ID:') }} {{ $article->id }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="{{ route('note.store') }}" method="POST" enctype="multipart/form-data">
				@csrf
				<div class="modal-body">
					<div class="mb-3">
			            <label for="noteCreateName" class="form-label">{{ __('Body') }}</label>
			            <textarea class="form-control" name="a_note" id="noteCreateBody" rows="4" required></textarea>
			         </div>
				</div>

				<input type="number" hidden name="articleID" value="{{ $article->id }}">
				<input type="number" hidden name="ticketID" value="{{ $article->ticket->id }}">

				<div class="modal-footer">
					<button type="submit" class="btn btn-success">{{ __('Save') }}</button>
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>				
				</div>
			</form>
		</div>
	</div>
</div>