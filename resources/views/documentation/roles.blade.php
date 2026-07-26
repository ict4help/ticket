<section id="roles" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Roles & Permissions
                    </h2>

                    <p class="text-muted mb-0">
                        Role-based access control for secure and organized system management.
                    </p>
                </div>

            </div>

            <p>
                The Roles & Permissions module controls access to every area of the
                Ticket Management System. Instead of assigning permissions individually
                to each user, permissions are grouped into roles that can be assigned
                to one or more users.
            </p>

            <p>
                This role-based access control (RBAC) model simplifies administration,
                improves security and ensures that users only have access to the
                functions required for their responsibilities.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Role-Based Access Control
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Permission
      │
      ▼
Assigned to Role
      │
      ▼
Role Assigned to User
      │
      ▼
User Access Granted
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Typical Roles
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Role
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Administrator</td>
                    <td>Full access to all application features and configuration.</td>
                </tr>

                <tr>
                    <td>Support Agent</td>
                    <td>Manage assigned tickets, articles and customer communication.</td>
                </tr>

                <tr>
                    <td>Supervisor</td>
                    <td>Monitor team activity, review tickets and generate reports.</td>
                </tr>

                <tr>
                    <td>Read-Only User</td>
                    <td>View information without permission to modify data.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Permission Categories
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Category
                    </th>
                    <th>
                        Examples
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Tickets</td>
                    <td>Create, edit, assign, close and delete tickets.</td>
                </tr>

                <tr>
                    <td>Articles</td>
                    <td>Create replies, internal notes and edit articles.</td>
                </tr>

                <tr>
                    <td>Attachments</td>
                    <td>Upload, download and remove files.</td>
                </tr>

                <tr>
                    <td>Users</td>
                    <td>Create, edit and manage user accounts.</td>
                </tr>

                <tr>
                    <td>Administration</td>
                    <td>Access settings, email configuration and maintenance tools.</td>
                </tr>

                <tr>
                    <td>Reports</td>
                    <td>View statistics and export data.</td>
                </tr>

                <tr>
                    <td>Audit Logs</td>
                    <td>View user activity and system history.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Permission Assignment
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Create Permission
        │
        ▼
Assign to Role
        │
        ▼
Assign Role to User
        │
        ▼
User Inherits Permissions
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Benefits
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>

                        <li>Centralized permission management.</li>

                        <li>Improved application security.</li>

                        <li>Simplified user administration.</li>

                        <li>Consistent access control.</li>

                        <li>Easy onboarding of new users.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>

                        <li>Scalable permission structure.</li>

                        <li>Reduced administrative effort.</li>

                        <li>Clear separation of responsibilities.</li>

                        <li>Protection of sensitive functions.</li>

                        <li>Support for organizational growth.</li>

                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Security Principles
            </h4>

            <ul>

                <li>Grant only the permissions required for each role.</li>

                <li>Separate administrative and operational responsibilities.</li>

                <li>Review assigned roles regularly.</li>

                <li>Remove unused permissions when no longer required.</li>

                <li>Audit permission changes periodically.</li>

            </ul>

            <div class="alert alert-danger border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-shield-check me-2"></i>
                    Roles & Permissions Summary
                </h5>

                <p class="mb-0">
                    The Roles & Permissions module provides a secure and scalable
                    authorization framework for the Ticket Management System. By
                    assigning permissions to roles rather than individual users, the
                    application simplifies administration, strengthens security and
                    ensures consistent access control across all system modules.
                </p>

            </div>

        </div>

    </div>

</section>