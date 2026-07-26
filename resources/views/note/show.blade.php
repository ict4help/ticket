@php
	use App\Services\ArticleService;
@endphp
<!-- Modal -->
<div class="modal fade" id="noteShowModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="noteShowModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="noteShowModalLabel">{{ __('Note') }} for {{ __('Article ID:') }} {{ $note->article_id }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="mb-3">
		            <label for="noteCreateName" class="form-label">{{ __('Message') }}</label>
		            @php
                        $content = ArticleService::getNoteContent($note);
                    @endphp
		            <textarea class="form-control" name="a_note" id="noteShowBody" rows="4" disabled>{{ $content }}</textarea>
		         </div>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>				
			</div>
		</div>
	</div>
</div>