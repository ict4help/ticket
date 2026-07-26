<section id="security" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div>

                    <h2 class="mb-1">
                        Security
                    </h2>

                    <p class="text-muted mb-0">
                        Authentication, authorization and protection mechanisms.
                    </p>

                </div>

            </div>

            <p>
                Security is a fundamental component of the Ticket Management System.
                TMS protects customer information, internal communication, user
                accounts and system configuration through multiple security layers.
            </p>

            <p>
                The application combines Laravel security features, role-based
                permissions, secure authentication, private storage and activity
                monitoring to ensure that data remains protected and accessible
                only to authorized users.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Security Architecture
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
User
 │
 ▼
Authentication
 │
 ▼
Authorization
 │
 ▼
Application Access
 │
 ├───────────────┐
 ▼               ▼
Permissions    Audit Log
 │               │
 ▼               ▼
Protected Data  Activity History
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Authentication
            </h4>

            <p>
                User authentication is handled through Laravel authentication
                components and Laravel Fortify. Only verified users can access
                protected areas of the application.
            </p>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Feature
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Login</td>
                    <td>
                        Secure user authentication before accessing the system.
                    </td>
                </tr>

                <tr>
                    <td>Password Protection</td>
                    <td>
                        Passwords are securely hashed and never stored as plain text.
                    </td>
                </tr>

                <tr>
                    <td>Two-Factor Authentication</td>
                    <td>
                        Additional authentication layer using Laravel Fortify MFA.
                    </td>
                </tr>

                <tr>
                    <td>Session Management</td>
                    <td>
                        Secure handling of authenticated user sessions.
                    </td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Authorization
            </h4>

            <p>
                Authentication confirms the identity of a user, while authorization
                determines what actions that user is allowed to perform.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
User
 │
 ▼
Assigned Role
 │
 ▼
Permissions
 │
 ▼
Allowed Actions
</pre>

            <p class="mt-4">
                Access control is managed through roles and permissions, ensuring
                that users can only access features required for their assigned
                responsibilities.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Data Protection
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Protection
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Database Security</td>
                    <td>
                        Structured access through Laravel Eloquent and validation.
                    </td>
                </tr>

                <tr>
                    <td>Private Storage</td>
                    <td>
                        Sensitive files are stored outside public access.
                    </td>
                </tr>

                <tr>
                    <td>Input Validation</td>
                    <td>
                        User input is validated before processing.
                    </td>
                </tr>

                <tr>
                    <td>CSRF Protection</td>
                    <td>
                        Requests are protected against cross-site attacks.
                    </td>
                </tr>

                <tr>
                    <td>Password Security</td>
                    <td>
                        Credentials are encrypted using secure hashing.
                    </td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Audit & Monitoring
            </h4>

            <p>
                Security events and important user activities are tracked through
                the Audit Log system. This provides visibility into system changes
                and helps administrators investigate unexpected activity.
            </p>

            <ul>

                <li>User login and logout tracking.</li>

                <li>Record creation and modification history.</li>

                <li>Configuration change monitoring.</li>

                <li>Administrative activity tracking.</li>

                <li>Change history stored securely.</li>

            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Email Security
            </h4>

            <p>
                Email communication is handled through configured IMAP and SMTP
                services. Credentials and connection information must be protected
                and should only be accessible by authorized administrators.
            </p>

            <ul>

                <li>Secure mailbox configuration.</li>

                <li>Protected SMTP authentication.</li>

                <li>Controlled email processing.</li>

                <li>Validation of incoming messages.</li>

            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Security Best Practices
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>

                        <li>Use strong passwords.</li>

                        <li>Enable two-factor authentication.</li>

                        <li>Review permissions regularly.</li>

                        <li>Keep Laravel and dependencies updated.</li>

                        <li>Protect administrative accounts.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>

                        <li>Perform regular backups.</li>

                        <li>Monitor audit activity.</li>

                        <li>Protect environment configuration.</li>

                        <li>Restrict server access.</li>

                        <li>Review security logs.</li>

                    </ul>

                </div>

            </div>

            <div class="alert alert-danger border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-shield-check me-2"></i>
                    Security Summary
                </h5>

                <p class="mb-0">
                    Security in the Ticket Management System is implemented through
                    multiple protection layers including authentication,
                    authorization, permissions, private storage, audit tracking and
                    secure data handling. These mechanisms ensure that customer
                    information, internal communication and system resources remain
                    protected while allowing authorized users to efficiently manage
                    support operations.
                </p>

            </div>

        </div>

    </div>

</section>