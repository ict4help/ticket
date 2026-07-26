<section id="settings" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-sliders"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Settings
                    </h2>

                    <p class="text-muted mb-0">
                        Configure global application behavior and system preferences.
                    </p>
                </div>

            </div>

            <p>
                The Settings module provides centralized configuration for the entire
                Ticket Management System. Global options defined here affect how the
                application behaves, allowing administrators to customize operational
                parameters without modifying the application code.
            </p>

            <p>
                System settings are intended for application-wide configuration and
                should only be modified by authorized administrators.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Configuration Categories
            </h4>

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            General
                        </h5>

                        <p class="mb-0">
                            Configure application name, company information,
                            localization and default preferences.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Ticket Settings
                        </h5>

                        <p class="mb-0">
                            Configure ticket numbering, default status,
                            priorities and workflow options.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Email Settings
                        </h5>

                        <p class="mb-0">
                            Configure IMAP, SMTP, email processing
                            and notification behavior.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Security
                        </h5>

                        <p class="mb-0">
                            Configure authentication, password policies,
                            session management and access restrictions.
                        </p>

                    </div>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Common Settings
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Setting
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Application Name</td>
                    <td>Displayed throughout the user interface.</td>
                </tr>

                <tr>
                    <td>Company Name</td>
                    <td>Organization information used in emails and documentation.</td>
                </tr>

                <tr>
                    <td>Default Language</td>
                    <td>Primary language used by the application.</td>
                </tr>

                <tr>
                    <td>Time Zone</td>
                    <td>Defines the default time zone for all users.</td>
                </tr>

                <tr>
                    <td>Date & Time Format</td>
                    <td>Controls how dates and times are displayed.</td>
                </tr>

                <tr>
                    <td>Ticket Number Format</td>
                    <td>Defines how new ticket numbers are generated.</td>
                </tr>

                <tr>
                    <td>Default Ticket Status</td>
                    <td>Status assigned when a new ticket is created.</td>
                </tr>

                <tr>
                    <td>Default Priority</td>
                    <td>Priority assigned to newly created tickets.</td>
                </tr>

                <tr>
                    <td>Email Notifications</td>
                    <td>Enable or disable automatic notifications.</td>
                </tr>

                <tr>
                    <td>Audit Logging</td>
                    <td>Configure activity logging and audit options.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Configuration Workflow
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Administrator
        │
        ▼
Open Settings
        │
        ▼
Modify Configuration
        │
        ▼
Save Changes
        │
        ▼
Validation
        │
        ▼
Configuration Applied
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Best Practices
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>

                        <li>Review configuration regularly.</li>

                        <li>Test changes before production deployment.</li>

                        <li>Restrict access to administrators.</li>

                        <li>Keep email settings up to date.</li>

                        <li>Verify scheduled task configuration.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>

                        <li>Enable audit logging.</li>

                        <li>Document configuration changes.</li>

                        <li>Backup configuration before major updates.</li>

                        <li>Use secure authentication settings.</li>

                        <li>Maintain consistent system preferences.</li>

                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Security Considerations
            </h4>

            <p>
                Configuration changes can affect the entire application.
                For this reason, access to the Settings module should be
                limited to trusted administrators, and significant changes
                should be documented and reviewed when appropriate.
            </p>

            <div class="alert alert-info border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-sliders2 me-2"></i>
                    Settings Summary
                </h5>

                <p class="mb-0">
                    The Settings module centralizes the configuration of the
                    Ticket Management System, allowing administrators to manage
                    application behavior, ticket processing, email integration,
                    security and operational preferences from a single location.
                    Proper configuration ensures a secure, reliable and
                    consistent user experience across the entire platform.
                </p>

            </div>

        </div>

    </div>

</section>