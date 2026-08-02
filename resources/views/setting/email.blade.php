@php
    use App\Helpers\AppSettingHelper;
    $appSettingHelper = AppSettingHelper::get();
@endphp
<div class="row g-3 p-2">
    <div class="card-body">
        <div class="row p-3">
        	<ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="emailsetup-tab" data-bs-toggle="tab" data-bs-target="#emailsetup-tab-pane" type="button" role="tab" aria-controls="emailsetup-tab-pane" aria-selected="false">Setup</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="imap-tab" data-bs-toggle="tab" data-bs-target="#imap-tab-pane" type="button" role="tab" aria-controls="imap-tab-pane" aria-selected="false">IMAP</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="smtp-tab" data-bs-toggle="tab" data-bs-target="#smtp-tab-pane" type="button" role="tab" aria-controls="smtp-tab-pane" aria-selected="false">SMTP</button>
                </li>
            </ul>
            <div class="tab-content mt-4" id="myTabContent">
                <div class="tab-pane fade show active" id="emailsetup-tab-pane" role="tabpanel" aria-labelledby="imap-tab" tabindex="0">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="fetchLimit">{{ __('EMAIL FETCH LIMIT') }}</label>
                        <input type="number" min="1" max="50" name="email_fetch_limit" value="{{ old('email_fetch_limit', $setting->email_fetch_limit) }}" id="fetchLimit" class="form-control" aria-label="fetchLimit" placeholder="min 1 - max 50">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="markSeen">{{ __('EMAIL MARK AS SEEN') }}</label>
                        <select class="form-select" name="email_mark_seen" id="markSeen" required>
                            @php
                                $markSeens = ['Enabled', 'Disabled'];
                            @endphp
                            @foreach ($markSeens as $markSeen)
                                <option value="{{ $markSeen }}" {{ $setting->email_mark_seen === $markSeen ? 'selected' : '' }}>
                                    {{ __($markSeen) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="markMoved">{{ __('EMAIL MOVED PROCCESSED') }}</label>
                        <select class="form-select" name="email_move_processed" id="markMoved" required>
                            @php
                                $markMoveds = ['Enabled', 'Disabled'];
                            @endphp
                            @foreach ($markMoveds as $markMoved)
                                <option value="{{ $markMoved }}" {{ $setting->email_move_processed === $markMoved ? 'selected' : '' }}>
                                    {{ __($markMoved) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                </div>
                <div class="tab-pane fade" id="imap-tab-pane" role="tabpanel" aria-labelledby="imap-tab" tabindex="0">
                    <button type="button" class="btn btn-primary" id="btnTestImap">
                        {{ __('Test IMAP Connection') }}
                    </button>

                    <div id="imapMessage" class="mt-3"></div>
                    <div id="imapFolders" class="mt-3"></div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('FETCH FOLDER') }}</label>
                        <input type="text" class="form-control" id="fetchFolder" name="email_fetch_folder" value="{{ old('email_fetch_folder', $setting?->email_fetch_folder) }}" placeholder="Click on Test then select the folders...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('PROCESSED FOLDER') }}</label>
                        <input type="text" class="form-control" id="processedFolder" name="email_processed_folder" value="{{ old('email_processed_folder', $setting?->email_processed_folder) }}" placeholder="Click on Test then select the folders...">
                    </div>                    

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapHost">{{ __('IMAP HOST') }}</label>
                        <input type="text" name="imap_host" id="imapHost" value="{{ old('imap_host', config('imap.accounts.default.host')) }}" class="form-control" aria-label="imapHost" placeholder="Type only if you want to update it...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapPort">{{ __('IMAP PORT') }}</label>
                        <input type="text" name="imap_port" value="{{ old('imap_port', config('imap.accounts.default.port')) }}" id="imapPort" class="form-control" aria-label="imapPort" placeholder="143, 993, 995...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapEncryption">{{ __('IMAP ENCRYPTION') }}</label>
                        <input type="text" name="imap_encryption" value="{{ old('imap_encryption', config('imap.accounts.default.encryption')) }}" id="imapEncryption" class="form-control" aria-label="imapEncryption" placeholder="ssl or leave empty">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapValidateCert">{{ __('IMAP VALIDATE CERT') }}</label>
                        <input type="text" name="imap_validate_cert" value="{{ old('imap_validate_cert', config('imap.accounts.default.validate_cert') ? 'true' : 'false') }}" id="imapValidateCert" class="form-control" aria-label="imapValidateCert" placeholder="true, false">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapUsername">{{ __('IMAP USERNAME') }}</label>
                        <input type="text" name="imap_username" id="imapUsername" class="form-control" aria-label="imapUsername" placeholder="Type only if you want to update it...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapPassword">{{ __('IMAP PASSWORD') }}</label>
                        <input type="password" name="imap_password" id="imapPassword" class="form-control" autocomplete="new-password" aria-label="imapPassword" placeholder="Type only if you want to update it...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapProtocol">{{ __('IMAP PROTOCOL') }}</label>
                        <input type="text" name="imap_protocol" value="{{ old('imap_protocol', config('imap.accounts.default.protocol')) }}" id="imapProtocol" class="form-control" aria-label="imapProtocol" placeholder="imap">
                    </div>
                </div>
                <div class="tab-pane fade" id="smtp-tab-pane" role="tabpanel" aria-labelledby="smtp-tab" tabindex="0">
                    <button type="button" class="btn btn-primary" id="btnTestSmtp">
                        {{ __('Test SMTP Connection') }}
                    </button>

                    <div id="smtpMessage" class="mt-2"></div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpDriver">{{ __('SMTP MAIL DRIVER / MAILER') }}</label>
                        <input type="text" name="smtp_driver" value="{{ old('smtp_driver', config('mail.default')) }}" id="smtpDriver" class="form-control" aria-label="smtpDriver" placeholder="mysql">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpHost">{{ __('SMTP MAIL HOST') }}</label>
                        <input type="text" name="smtp_host" value="{{ old('smtp_driver', config('mail.mailers.smtp.host')) }}" id="smtpHost" class="form-control" aria-label="smtpHost" placeholder="Type only if you want to update it...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpPort">{{ __('SMTP MAIL PORT') }}</label>
                        <input type="text" name="smtp_port" value="{{ old('smtp_port', config('mail.mailers.smtp.port')) }}" id="smtpPort" class="form-control" aria-label="smtpPort" placeholder="465, 587, 2525...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpUsername">{{ __('SMTP MAIL USERNAME') }}</label>
                        <input type="text" name="smtp_username" id="smtpUsername" class="form-control" aria-label="smtpUsername" placeholder="Type only if you want to update it...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpPassword">{{ __('SMTP MAIL PASSWORD') }}</label>
                        <input type="password" name="smtp_password" id="smtpPassword" class="form-control" autocomplete="new-password" aria-label="smtpPassword" placeholder="Type only if you want to update it...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpEncryption">{{ __('SMTP ENCRYPTION') }}</label>
                        <input type="text" name="smtp_encryption" value="{{ old('smtp_encryption', config('mail.mailers.smtp.encryption')) }}" id="smtpEncryption" class="form-control" aria-label="smtpEncryption" placeholder="ssl, tls or leave empty">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpFromAddress">{{ __('SMTP MAIL FROM ADDRESS') }}</label>
                        <input type="text" name="smtp_from_address" value="{{ old('smtp_from_address', config('mail.from.address')) }}" id="smtpFromAddress" class="form-control" aria-label="smtpFromAddress" placeholder="name@server.com...">
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <!-- Test IMAP -->
    <script>
    const btn = document.getElementById('btnTestImap'),
          msg = document.getElementById('imapMessage');

    btn.onclick = async () => {

        btn.disabled = true;
        btn.textContent = 'Connecting...';

        try {

            const res = await fetch('{{ route('setting.imapTest') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            const data = await res.json();

            msg.innerHTML = `<div class="alert alert-${data.success ? 'success' : 'danger'}">${data.message}</div>`;

            if (data.success) {

                const fetchValue = document.getElementById('fetchFolder').value;
                const processedValue = document.getElementById('processedFolder').value;

                const options = data.folders.map(folder =>
                    `<option value="${folder}">${folder}</option>`
                ).join('');

                document.getElementById('fetchFolder').outerHTML = `
                    <select class="form-select" id="fetchFolder" name="email_fetch_folder">
                        <option value="">Select folder...</option>
                        ${options}
                    </select>`;

                document.getElementById('processedFolder').outerHTML = `
                    <select class="form-select" id="processedFolder" name="email_processed_folder">
                        <option value="">Do not move emails...</option>
                        ${options}
                    </select>`;

                document.getElementById('fetchFolder').value = fetchValue;
                document.getElementById('processedFolder').value = processedValue;
            }

        } catch (e) {

            msg.innerHTML = `<div class="alert alert-danger">${e.message}</div>`;

        }

        btn.disabled = false;
        btn.textContent = 'Test IMAP Connection';

    };
    </script>

    <!-- Test SMTP -->
    <script>
        const smtpBtn = document.getElementById('btnTestSmtp'),
              smtpMsg = document.getElementById('smtpMessage');

        smtpBtn.onclick = async () => {

            smtpBtn.disabled = true;
            smtpBtn.textContent = 'Connecting...';

            try {

                const res = await fetch('{{ route('setting.smtpTest') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const data = await res.json();

                smtpMsg.innerHTML = `
                    <div class="alert alert-${data.success ? 'success' : 'danger'}">
                        ${data.message}
                    </div>`;

            } catch (e) {

                smtpMsg.innerHTML = `
                    <div class="alert alert-danger">
                        ${e.message}
                    </div>`;

            } finally {

                smtpBtn.disabled = false;
                smtpBtn.textContent = 'Test SMTP Connection';

            }

        };
    </script>
@endpush