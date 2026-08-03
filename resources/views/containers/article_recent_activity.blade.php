<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-0 fw-semibold">{{ __('Article Recent Activity') }}</h5>
                        <small class="text-muted">{{ __('Users activity articles') }}</small>
                    </div>

                    <i class="bi bi-card-list fs-3 text-success"></i>
                </div>
                @foreach($articleRecentActivities as $article)
                    <div class="d-flex mb-3">
                        <div class="me-3" style="width:25%;">
                            @if($article->status == 'Received')
                                <a href="{{ route('article.show', $article->id) }}"><i class="bi bi-folder2-open text-primary"> {{ __('Received') }}</i></a>
                            @elseif($article->status == 'Draft')
                                <a href="{{ route('article.show', $article->id) }}"><i class="bi bi-plus-circle text-warning"> {{ __('Draft') }}</i></a>                            
                            @elseif($article->status == 'Send')
                                <a href="{{ route('article.show', $article->id) }}"><i class="bi bi-x-circle text-success"> {{ __('Send') }}</i></a>
                            @endif
                        </div>

                        <div style="width:75%;">
                            <strong>A#{{ $article->id }}</strong><br>
                            <small class="text-muted">
                                Created by - {{ $article->createdBy?->name ?? 'Unknown' }} - {{ $article->updated_at->diffForHumans() }}
                            </small>
                            <br>{{ Str::limit($article->a_subject, 100, '…') }}<br>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>