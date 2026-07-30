<section id="administration" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-gear"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Administration
                    </h2>

                    <p class="text-muted mb-0">
                        Configure, maintain and monitor the Ticket Management System.
                    </p>
                </div>

            </div>

            <p>
                The Administration module provides centralized access to all system
                configuration and maintenance functions. Administrators can manage
                application settings, monitor background processes, configure email
                services and control how the Ticket Management System operates.
            </p>

            <p>
                By grouping administrative functions into a single interface, TMS
                simplifies daily management while ensuring that only authorized users
                can modify critical system settings.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Administration Areas
            </h4>

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            System Settings
                        </h5>

                        <p class="mb-0">
                            Configure global application options, default values,
                            localization and operational preferences.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Email Configuration
                        </h5>

                        <p class="mb-0">
                            Manage IMAP and SMTP connections, mailbox settings and
                            email processing behavior.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            User Management
                        </h5>

                        <p class="mb-0">
                            Create users, assign permissions and manage access to
                            application features.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            System Monitoring
                        </h5>

                        <p class="mb-0">
                            Monitor scheduled tasks, mail queues, audit logs and
                            application activity.
                        </p>

                    </div>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Administrative Responsibilities
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Area
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Application Settings</td>
                    <td>Configure system-wide options and defaults.</td>
                </tr>

                <tr>
                    <td>Email Services</td>
                    <td>Maintain IMAP and SMTP connectivity.</td>
                </tr>

                <tr>
                    <td>User Accounts</td>
                    <td>Create, edit, activate and deactivate users.</td>
                </tr>

                <tr>
                    <td>Roles & Permissions</td>
                    <td>Control access to application modules.</td>
                </tr>

                <tr>
                    <td>Mail Queue</td>
                    <td>Monitor outgoing email processing.</td>
                </tr>

                <tr>
                    <td>Mail Flow</td>
                    <td>Review email processing history.</td>
                </tr>

                <tr>
                    <td>Audit Logs</td>
                    <td>Review recorded user activities and system events.</td>
                </tr>

                <tr>
                    <td>Maintenance</td>
                    <td>Perform routine administrative and maintenance tasks.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Security
            </h4>

            <p>
                Administrative functions are restricted to authorized users.
                Access to configuration pages is controlled through authentication
                and permission-based authorization, ensuring that sensitive settings
                cannot be modified by unauthorized personnel.
            </p>

            <div class="row g-3">

            <div class="col-lg-4">

                <div class="border rounded p-3 h-100">

                    <h5>
                        Authentication
                    </h5>

                    <p class="mb-0">
                        Only authenticated users can access the administration area using
                        secure account credentials.
                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="border rounded p-3 h-100">

                    <h5>
                        Two-Factor Authentication
                    </h5>

                    <p class="mb-0">
                        An optional second layer of security that requires a verification
                        code in addition to the user's password, helping protect accounts
                        from unauthorized access.
                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="border rounded p-3 h-100">

                    <h5>
                        Authorization
                    </h5>

                    <p class="mb-0">
                        Roles and permissions determine which modules and actions each
                        authenticated user is allowed to access.
                    </p>

                </div>

            </div>

        </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Administration Workflow
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Administrator
        │
        ▼
Authentication
        │
        ▼
Administration Panel
        │
        ├──────────────┬───────────────┬───────────────┐
        ▼              ▼               ▼
 Settings         User Management   Email Services
        │              │               │
        └──────────────┴───────────────┘
                      ▼
             System Monitoring
                      │
                      ▼
              Daily Maintenance
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Best Practices
            </h4>

            <ul>

                <li>Review system settings regularly.</li>

                <li>Monitor the Mail Queue and Mail Flow modules.</li>

                <li>Verify scheduled task execution.</li>

                <li>Maintain user permissions according to responsibilities.</li>

                <li>Audit system activity periodically.</li>

                <li>Keep backups of application data and uploaded files.</li>

                <li>Apply software updates when available.</li>

            </ul>

            <div class="alert alert-secondary border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-gear-fill me-2"></i>
                    Administration Summary
                </h5>

                <p class="mb-0">
                    The Administration module serves as the operational center of the
                    Ticket Management System. It provides administrators with the tools
                    required to configure, monitor and maintain the application while
                    ensuring secure access, reliable operation and efficient system
                    management.
                </p>

            </div>

        </div>

    </div>

</section>