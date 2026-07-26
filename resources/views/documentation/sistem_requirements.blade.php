<section id="requirements" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-pc-display"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        System Requirements
                    </h2>

                    <p class="text-muted mb-0">
                        Hardware and software requirements for running the Ticket Management System.
                    </p>
                </div>

            </div>

            <p>
                Ticket Management System (TMS) is developed using the Laravel framework and is
                designed to run on modern web servers supporting PHP and MySQL. The application
                can be deployed on shared hosting, VPS, dedicated servers or cloud environments
                that meet the following requirements.
            </p>

            <h4 class="mt-5 mb-3">
                Server Requirements
            </h4>

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                    <tr>
                        <th style="width:35%">Component</th>
                        <th>Requirement</th>
                    </tr>
                    </thead>

                    <tbody>

                    <tr>
                        <td>Operating System</td>
                        <td>Linux (recommended) or Windows Server</td>
                    </tr>

                    <tr>
                        <td>Web Server</td>
                        <td>Apache 2.4+, Nginx or LiteSpeed</td>
                    </tr>

                    <tr>
                        <td>PHP</td>
                        <td>PHP 8.3 or newer</td>
                    </tr>

                    <tr>
                        <td>Laravel Framework</td>
                        <td>Laravel 13</td>
                    </tr>

                    <tr>
                        <td>Database</td>
                        <td>MySQL 9+ or MariaDB equivalent</td>
                    </tr>

                    <tr>
                        <td>Composer</td>
                        <td>Latest stable version</td>
                    </tr>

                    <tr>
                        <td>Node.js</td>
                        <td>Required for compiling frontend assets</td>
                    </tr>

                    <tr>
                        <td>NPM</td>
                        <td>Latest stable version</td>
                    </tr>

                    </tbody>

                </table>

            </div>


            <h4 class="mt-5 mb-3">
                Required PHP Extensions
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>
                        <li>BCMath</li>
                        <li>Ctype</li>
                        <li>cURL</li>
                        <li>DOM</li>
                        <li>Fileinfo</li>
                        <li>Filter</li>
                        <li>JSON</li>
                        <li>Mbstring</li>
                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>
                        <li>OpenSSL</li>
                        <li>PDO</li>
                        <li>Session</li>
                        <li>Tokenizer</li>
                        <li>XML</li>
                        <li>ZIP</li>
                        <li>IMAP <span class="text-muted">(recommended)</span></li>
                        <li>GD or Imagick <span class="text-muted">(optional)</span></li>
                    </ul>

                </div>

            </div>


            <h4 class="mt-5 mb-3">
                Supported Browsers
            </h4>

            <p>
                The administrative interface is fully responsive and supports all modern browsers.
            </p>

            <ul>
                <li>Google Chrome (latest)</li>
                <li>Mozilla Firefox (latest)</li>
                <li>Microsoft Edge (latest)</li>
                <li>Safari (latest)</li>
            </ul>


            <h4 class="mt-5 mb-3">
                Email Services
            </h4>

            <p>
                To enable automatic email processing, the application requires access to both
                incoming and outgoing mail servers.
            </p>

            <table class="table table-bordered">

                <thead class="table-light">
                <tr>
                    <th>Service</th>
                    <th>Purpose</th>
                </tr>
                </thead>

                <tbody>

                <tr>
                    <td>IMAP</td>
                    <td>Receiving incoming customer emails.</td>
                </tr>

                <tr>
                    <td>SMTP</td>
                    <td>Sending replies and notifications.</td>
                </tr>

                </tbody>

            </table>


            <h4 class="mt-5 mb-3">
                Storage
            </h4>

            <p>
                TMS stores attachments, audit files and generated documents using Laravel's
                Storage system. A private storage disk is recommended to prevent direct public
                access to sensitive files.
            </p>


            <div class="alert alert-info border-0 mt-4">

                <h5 class="mb-3">
                    <i class="bi bi-lightbulb me-2"></i>
                    Recommendation
                </h5>

                <p class="mb-0">
                    For production environments, it is recommended to use HTTPS, scheduled
                    Laravel tasks (Cron), a queue worker for email processing and regular
                    database and storage backups to ensure maximum reliability and security.
                </p>

            </div>

        </div>

    </div>

</section>