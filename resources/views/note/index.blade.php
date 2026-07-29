<x-app-layout>
    
    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
            @include('containers.note_recent_activity')
        @endif
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <div class="text-left"><b>{{ __('My Notes')}}</b>
                    </div>
                </div>

                <div class="card-body">
                    <div class="p-4">
                        <div class="row justify-content-center p-3">
                            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($notes) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                                <thead>
                                    <tr class="text-bg-secondary">
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Article ID') }}</th>
                                        <th>{{ __('Path') }}</th>                      
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Updated By') }}</th>
                                        <th>{{__('Options') }}</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @if (count($notes) > 0)
                                        @foreach($notes as $note)
                                            <tr
                                                data-id="{{ $note->id }}" 
                                                data-article-id="{{ $note->article_id }}"
                                                data-body="{{ \App\Services\ArticleService::getNoteContent($note) }}"
                                                data-update="{{ route('note.update', $note) }}"
                                                >
                                                <td>{{ $note->id }}</td>
                                                <td><a href="{{ route('article.show', $note->article_id) }}">{{ $note->article_id }}</a></td>
                                                <td>{{ $note->a_note }}</td>
                                                <td>{!! $note->createdBy['name'] ?? ''!!}</td>
                                                <td>{!! $note->updatedBy['name'] ?? ''!!}</td>
                                                <td class="text-center">
                                                    <x-table.actions :model="$note" route="note" modal />
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('note.edit')
    @include('note.show')

    @push('scripts')
        <script>
            window.route_mass_crud_entries_destroy = "{{ route('note.massDestroy') }}";
        </script>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // Edit
                const editModal = document.getElementById('noteEditModal');

                if (editModal) {
                    editModal.addEventListener('show.bs.modal', function (event) {
                        const row = event.relatedTarget.closest('tr');
                        document.getElementById('noteEditId').textContent = row.dataset.id;
                        document.getElementById('noteEditArticleId').textContent = row.dataset.articleId;
                        document.getElementById('noteEditBody').value = row.dataset.body;
                        document.getElementById('noteEditForm').action = row.dataset.update;

                    });
                }

                // Show
                const showModal = document.getElementById('noteShowModal');

                if (showModal) {
                    showModal.addEventListener('show.bs.modal', function (event) {
                        /*const row = event.relatedTarget.closest('tr');                        
                        document.getElementById('noteShowArticleId').textContent = row.dataset.articleId;
                        document.getElementById('noteShowBody').value = row.dataset.body;*/

                        /*We don not use tr in containers.note_recent_activity because is not table there*/
                        /*const trigger = event.relatedTarget;
                        document.getElementById('noteShowArticleId').textContent = trigger.dataset.articleId;
                        document.getElementById('noteShowBody').value = trigger.dataset.body;*/

                        /*We check if we open the modal from table use row (tr) otherwise use trigger*/
                        const trigger = event.relatedTarget;
                        const row = trigger.closest('tr');
                        const data = row ? row.dataset : trigger.dataset;

                        document.getElementById('noteShowId').textContent = data.id;
                        document.getElementById('noteShowArticleId').textContent = data.articleId;
                        document.getElementById('noteShowBody').value = data.body;
                    });
                }

            });
        </script>
    @endpush

</x-app-layout>

