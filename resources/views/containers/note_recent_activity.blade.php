<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-0 fw-semibold">{{ __('Note Recent Activity') }}</h5>
                        <small class="text-muted">{{ __('Users activity notes') }}</small>
                    </div>

                    <i class="bi bi-card-list fs-3 text-success"></i>
                </div>
                @foreach($articleNotes as $note)
                    <div class="d-flex mb-3">
                        <div class="me-3" style="width:15%;">
                            <!-- <a href="" data-bs-toggle="modal" data-bs-target="#noteShowModal"><i class="bi bi-plus-circle text-primary"> {{ __('Note ID:') }} {{ $note->id }} </i></a> -->
                            <a
                                href=""
                                data-bs-toggle="modal"
                                data-bs-target="#noteShowModal"
                                data-article-id="{{ $note->article_id }}"
                                data-body="{{ App\Services\ArticleService::getNoteContent($note) }}"> 
                                <i class="bi bi-plus-circle text-primary"> {{ __('Note ID:') }} {{ $note->id }} </i>                                   
                            </a>
                        </div>

                        <div style="width:85%;">
                            @php
                                $content = App\Services\ArticleService::getNoteContent($note);
                            @endphp
                            <strong>A#{{ $note->article->id }}</strong><br>
                            <small class="text-muted">
                                by {{ $note->createdBy?->name ?? 'Unknown' }} - {{ $note->updated_at->diffForHumans() }}
                            </small>
                            <br>{{ Str::limit($content, 100, '…') }}<br>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
                