<div class="row g-3 p-2">
    <div class="card-body">
        <div class="row p-3">
            <div class="card">
                <div class="card-body px-2 p-2">

                    <table class="table table-striped table-hover mb-0 align-middle">

                        <tbody>

                            <tr>
                                <th width="250">{{ __('Application') }}</th>
                                <td>{{ config('app.name') }}</td>
                            </tr>

                            <tr>
                                <th>{{ __('Version') }}</th>
                                <td>{{ config('app.version') }}</td>
                            </tr>

                            <tr>
                                <th>{{ __('Laravel Version') }}</th>
                                <td>{{ app()->version() }}</td>
                            </tr>

                            <tr>
                                <th>{{ __('PHP Version') }}</th>
                                <td>{{ PHP_VERSION }}</td>
                            </tr>

                            <tr>
                                <th>{{ __('MySQL Version') }}</th>
                                <td>{{ DB::selectOne('select version() as version')->version }}</td>
                            </tr>

                            <tr>
                                <th>{{ __('Server IP') }}</th>
                                <td>{{ request()->server('SERVER_ADDR') ?? 'N/A' }}</td>
                            </tr>

                            <tr>
                                <th>{{ __('Last Update') }}</th>
                                <td>{{ filemtime(base_path('version.txt')) ? date('Y-m-d H:i', filemtime(base_path('version.txt'))) : '-' }}</td>
                            </tr>

                            <tr>
                                <th>{{ __('License') }}</th>
                                <td>Commercial License</td>
                            </tr>

                        </tbody>

                    </table>

                </div>
            </div>
        </div>
    </div>
</div>