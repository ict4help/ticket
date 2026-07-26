<section id="users" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Users
                    </h2>

                    <p class="text-muted mb-0">
                        User accounts, authentication and access management.
                    </p>
                </div>

            </div>

            <p>
                The Users module manages all accounts that can access the Ticket
                Management System. Each user represents a support agent,
                administrator or other authorized staff member responsible for
                processing tickets and managing system resources.
            </p>

            <p>
                Every user account is uniquely identified and authenticated before
                access is granted. User information is securely stored within the
                application database and can be maintained through the
                Administration interface.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                User Information
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Field
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Full Name</td>
                    <td>User's display name.</td>
                </tr>

                <tr>
                    <td>Email Address</td>
                    <td>Unique login and notification address.</td>
                </tr>

                <tr>
                    <td>Password</td>
                    <td>Securely encrypted authentication credential.</td>
                </tr>

                <tr>
                    <td>Role</td>
                    <td>Defines user permissions within the application.</td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>Active or inactive account.</td>
                </tr>

                <tr>
                    <td>Last Login</td>
                    <td>Date and time of the most recent authentication.</td>
                </tr>

                <tr>
                    <td>Created At</td>
                    <td>Account creation date.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                User Lifecycle
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Create User
      │
      ▼
Activate Account
      │
      ▼
User Authentication
      │
      ▼
System Access
      │
      ▼
Daily Operations
      │
      ▼
Account Maintenance
      │
      ▼
Deactivate or Delete
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Available Operations
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>

                        <li>Create new users.</li>

                        <li>Edit user information.</li>

                        <li>Activate or deactivate accounts.</li>

                        <li>Reset passwords.</li>

                        <li>Assign user roles.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>

                        <li>Update profile information.</li>

                        <li>View login history.</li>

                        <li>Manage account status.</li>

                        <li>Search and filter users.</li>

                        <li>Remove obsolete accounts.</li>

                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Authentication
            </h4>

            <p>
                Access to the application requires user authentication.
                Passwords are stored using secure hashing algorithms and are
                never saved in plain text. Only authenticated users can access
                protected application resources.
            </p>

            <div class="row g-3">

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <h5>
                            Secure Login
                        </h5>

                        <p class="mb-0">
                            Authentication verifies the identity of every user
                            before access is granted.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <h5>
                            Password Security
                        </h5>

                        <p class="mb-0">
                            Passwords are encrypted using Laravel's secure
                            password hashing mechanisms.
                        </p>

                    </div>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Best Practices
            </h4>

            <ul>

                <li>Assign one account per individual user.</li>

                <li>Use strong passwords.</li>

                <li>Deactivate unused accounts.</li>

                <li>Grant only the permissions required for each role.</li>

                <li>Review user accounts periodically.</li>

                <li>Protect administrative accounts carefully.</li>

            </ul>

            <div class="alert alert-primary border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-person-check-fill me-2"></i>
                    Users Summary
                </h5>

                <p class="mb-0">
                    The Users module provides secure authentication and centralized
                    account management for the Ticket Management System. By controlling
                    user identities, account status and permissions, it ensures that
                    authorized personnel can access the resources they need while
                    maintaining the security and integrity of the application.
                </p>

            </div>

        </div>

    </div>

</section>