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
                        <input type="text" name="imap_host" value="{{ old('imap_host') }}" id="imapHost" class="form-control" aria-label="imapHost" placeholder="imap.server.com, mail.server.com..." required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapPort">{{ __('IMAP PORT') }}</label>
                        <input type="text" name="imap_port" value="{{ old('imap_port') }}" id="imapPort" class="form-control" aria-label="imapPort" placeholder="143, 993, 995..." required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imap_encryption">{{ __('IMAP ENCRYPTION') }}</label>
                        <input type="text" name="imap_encryption" value="{{ old('imap_encryption') }}" id="imapEncryption" class="form-control" aria-label="imapEncryption" placeholder="ssl, or leave empty" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapValidateCert">{{ __('IMAP VALIDATE CERT') }}</label>
                        <input type="text" name="imap_validate_cert" value="{{ old('imap_validate_cert') }}" id="imapValidateCert" class="form-control" aria-label="imapValidateCert" placeholder="true, false" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapUsername">{{ __('IMAP USERNAME') }}</label>
                        <input type="text" name="imap_username" value="{{ old('imap_username') }}" id="imapUsername" class="form-control" aria-label="imapUsername" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapPassword">{{ __('IMAP PASSWORD') }}</label>
                        <input type="text" name="imap_password" id="imapPassword" class="form-control" aria-label="imapPassword" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="imapProtocol">{{ __('IMAP PROTOCOL') }}</label>
                        <input type="text" name="imap_protocol" value="{{ old('imap_protocol') }}" id="imapProtocol" class="form-control" aria-label="imapProtocol" placeholder="imap" required>
                    </div>
                </div>
                <div class="tab-pane fade" id="smtp-tab-pane" role="tabpanel" aria-labelledby="smtp-tab" tabindex="0">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpDriver">{{ __('SMTP MAIL DRIVER / MAILER') }}</label>
                        <input type="text" name="smtp_driver" value="{{ old('smtp_driver') }}" id="smtpDriver" class="form-control" aria-label="smtpDriver" placeholder="mysql" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpHost">{{ __('SMTP MAIL HOST') }}</label>
                        <input type="text" name="smtp_host" value="{{ old('smtp_host') }}" id="smtpHost" class="form-control" aria-label="smtpHost" placeholder="smtp.server.com..." required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpPort">{{ __('SMTP MAIL PORT') }}</label>
                        <input type="text" name="smtp_port" value="{{ old('smtp_port') }}" id="smtpPort" class="form-control" aria-label="smtpPort" placeholder="465, 587, 2525..." required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpUsername">{{ __('SMTP MAIL USERNAME') }}</label>
                        <input type="text" name="smtp_username" value="{{ old('smtp_username') }}" id="smtpUsername" class="form-control" aria-label="smtpUsername" placeholder="username@server.com..." required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpPassword">{{ __('SMTP MAIL PASSWORD') }}</label>
                        <input type="text" name="smtp_password" id="smtpPassword" class="form-control" aria-label="smtpPassword" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpFromAddress">{{ __('SMTP MAIL FROM ADDRESS') }}</label>
                        <input type="text" name="smtp_from_address" value="{{ old('smtp_from_address') }}" id="smtpFromAddress" class="form-control" aria-label="smtpFromAddress" placeholder="name@server.com..." required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="smtpFromName">{{ __('SMTP MAIL FROM NAME') }}</label>
                        <input type="text" name="smtp_from_name" value="{{ old('smtp_from_name') }}" id="smtpFromName" class="form-control" aria-label="smtpFromName" required>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>