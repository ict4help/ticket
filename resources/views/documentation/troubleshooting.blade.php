<section id="troubleshooting" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-tools"></i>
                </div>

                <div>

                    <h2 class="mb-1">
                        Troubleshooting
                    </h2>

                    <p class="text-muted mb-0">
                        Common issues, diagnostics and resolution procedures.
                    </p>

                </div>

            </div>

            <p>
                The Troubleshooting section provides guidance for identifying and
                resolving common problems that may occur during the operation of
                the Ticket Management System.
            </p>

            <p>
                Most issues can be diagnosed by checking application logs,
                configuration settings, database connectivity, scheduled tasks and
                email processing status.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Troubleshooting Workflow
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Problem Detected
       │
       ▼
Check Application Logs
       │
       ▼
Verify Configuration
       │
       ▼
Test Component
       │
       ▼
Apply Fix
       │
       ▼
Verify System Operation
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Common Issues
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Issue
                    </th>
                    <th>
                        Possible Solution
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>
                        Cannot login
                    </td>
                    <td>
                        Verify user credentials, account status and authentication
                        configuration.
                    </td>
                </tr>

                <tr>
                    <td>
                        Emails are not received
                    </td>
                    <td>
                        Check IMAP configuration, mailbox credentials and scheduled
                        email fetching tasks.
                    </td>
                </tr>

                <tr>
                    <td>
                        Emails are not sent
                    </td>
                    <td>
                        Verify SMTP settings, mail queue status and mail server
                        availability.
                    </td>
                </tr>

                <tr>
                    <td>
                        Attachments are missing
                    </td>
                    <td>
                        Check storage permissions, file paths and attachment
                        processing logs.
                    </td>
                </tr>

                <tr>
                    <td>
                        Scheduled tasks are not running
                    </td>
                    <td>
                        Verify Laravel Scheduler configuration and server cron
                        settings.
                    </td>
                </tr>

                <tr>
                    <td>
                        Slow performance
                    </td>
                    <td>
                        Review database queries, logs, storage usage and queue
                        processing.
                    </td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Email Troubleshooting
            </h4>

            <p>
                Email processing is a critical component of TMS because tickets are
                created and updated through customer communication.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
Mailbox
   │
   ▼
IMAP Connection
   │
   ▼
Email Fetching
   │
   ▼
Ticket Processing
   │
   ▼
Article Creation
</pre>

            <h5 class="mt-4">
                IMAP Checklist
            </h5>

            <ul>

                <li>Verify mailbox username and password.</li>

                <li>Check IMAP server address and port.</li>

                <li>Confirm SSL/TLS settings.</li>

                <li>Check mailbox availability.</li>

                <li>Review application logs.</li>

            </ul>

            <h5 class="mt-4">
                SMTP Checklist
            </h5>

            <ul>

                <li>Verify SMTP credentials.</li>

                <li>Check outgoing mail server settings.</li>

                <li>Verify mail queue status.</li>

                <li>Check failed email records.</li>

                <li>Review server restrictions.</li>

            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Queue Troubleshooting
            </h4>

            <p>
                Background jobs are used for operations that should run separately
                from user requests. If queued operations fail, the queue status
                should be checked first.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
Queue Job Created
        │
        ▼
Worker Processing
        │
        ├───────────────┐
        ▼               ▼
Success             Failed Job
</pre>

            <ul class="mt-4">

                <li>Check queue worker status.</li>

                <li>Review failed jobs.</li>

                <li>Verify mail configuration.</li>

                <li>Check application logs.</li>

                <li>Restart workers if required.</li>

            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Storage Troubleshooting
            </h4>

            <p>
                File-related problems are usually caused by incorrect paths,
                permissions or unavailable storage locations.
            </p>

            <ul>

                <li>Verify storage directory permissions.</li>

                <li>Confirm file paths stored in database.</li>

                <li>Check available disk space.</li>

                <li>Verify attachment records.</li>

                <li>Review storage logs.</li>

            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Database Troubleshooting
            </h4>

            <ul>

                <li>Verify database connection settings.</li>

                <li>Check migration status.</li>

                <li>Review database errors.</li>

                <li>Optimize large tables when necessary.</li>

                <li>Confirm backup availability.</li>

            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Logs & Diagnostics
            </h4>

            <p>
                Application logs provide detailed information about errors,
                warnings and system events. They should be reviewed before making
                configuration changes.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
Storage Logs
      │
      ▼
Application Error
      │
      ▼
Identify Cause
      │
      ▼
Apply Solution
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Recommended Maintenance Actions
            </h4>

            <ul>

                <li>Keep Laravel dependencies updated.</li>

                <li>Monitor logs regularly.</li>

                <li>Verify scheduled tasks.</li>

                <li>Maintain backups.</li>

                <li>Review system performance.</li>

            </ul>

            <div class="alert alert-warning border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Troubleshooting Summary
                </h5>

                <p class="mb-0">
                    Most Ticket Management System issues can be resolved by
                    following a structured diagnostic process: checking logs,
                    validating configuration, testing individual components and
                    applying controlled fixes. Regular monitoring and maintenance
                    significantly reduce downtime and improve system reliability.
                </p>

            </div>

        </div>

    </div>

</section>