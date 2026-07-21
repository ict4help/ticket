<div class="row g-3 p-2">
    <div class="card-body">
        <div class="row p-3">
        	<ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="imap-tab" data-bs-toggle="tab" data-bs-target="#imap-tab-pane" type="button" role="tab" aria-controls="imap-tab-pane" aria-selected="false">IMAP</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="smtp-tab" data-bs-toggle="tab" data-bs-target="#smtp-tab-pane" type="button" role="tab" aria-controls="smtp-tab-pane" aria-selected="false">SMTP</button>
                </li>
            </ul>
            <div class="tab-content mt-4" id="myTabContent">
                <div class="tab-pane fade show active" id="imap-tab-pane" role="tabpanel" aria-labelledby="imap-tab" tabindex="0">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapHost">{{ __('IMAP HOST') }}</label>
                        <input type="text" name="imap_host" value="{{ old('imap_host', config('imap.accounts.default.host')) }}" id="imapHost" class="form-control" aria-label="imapHost" placeholder="imap.server.com, mail.server.com...">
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
                        <input type="text" name="imap_username" value="{{ old('imap_username', config('imap.accounts.default.username')) }}" id="imapUsername" class="form-control" aria-label="imapUsername">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapPassword">{{ __('IMAP PASSWORD') }}</label>
                        <input type="text" name="imap_password" id="imapPassword" class="form-control" aria-label="imapPassword">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapProtocol">{{ __('IMAP PROTOCOL') }}</label>
                        <input type="text" name="imap_protocol" value="{{ old('imap_protocol', config('imap.accounts.default.protocol')) }}" id="imapProtocol" class="form-control" aria-label="imapProtocol" placeholder="imap">
                    </div>
                </div>
                <div class="tab-pane fade" id="smtp-tab-pane" role="tabpanel" aria-labelledby="smtp-tab" tabindex="0">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpDriver">{{ __('SMTP MAIL DRIVER / MAILER') }}</label>
                        <input type="text" name="smtp_driver" value="{{ old('smtp_driver', config('mail.default')) }}" id="smtpDriver" class="form-control" aria-label="smtpDriver" placeholder="mysql">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpHost">{{ __('SMTP MAIL HOST') }}</label>
                        <input type="text" name="smtp_host" value="{{ old('smtp_host', config('mail.mailers.smtp.host')) }}" id="smtpHost" class="form-control" aria-label="smtpHost" placeholder="smtp.server.com, 127.0.0.1...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpPort">{{ __('SMTP MAIL PORT') }}</label>
                        <input type="text" name="smtp_port" value="{{ old('smtp_port', config('mail.mailers.smtp.port')) }}" id="smtpPort" class="form-control" aria-label="smtpPort" placeholder="465, 587, 2525...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpUsername">{{ __('SMTP MAIL USERNAME') }}</label>
                        <input type="text" name="smtp_username" value="{{ old('smtp_username', config('mail.mailers.smtp.username')) }}" id="smtpUsername" class="form-control" aria-label="smtpUsername" placeholder="username@server.com...">
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpPassword">{{ __('SMTP MAIL PASSWORD') }}</label>
                        <input type="text" name="smtp_password" id="smtpPassword" class="form-control" aria-label="smtpPassword">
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