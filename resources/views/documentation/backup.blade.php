<section id="backup" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-cloud-arrow-up"></i>
                </div>

                <div>

                    <h2 class="mb-1">
                        Backup, Restore & Updates
                    </h2>

                    <p class="text-muted mb-0">
                        Data protection, system recovery and continuous improvements.
                    </p>

                </div>

            </div>

            <p>
                The Backup, Restore & Updates module defines the procedures required
                to protect system data, recover from unexpected situations and keep
                the Ticket Management System updated with the latest improvements,
                fixes and security enhancements.
            </p>

            <p>
                Regular maintenance ensures that ticket history, customer
                communication, attachments and system configuration remain safe while
                allowing the application to evolve over time.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Backup Strategy
            </h4>

            <p>
                A complete backup strategy must include both database information
                and application storage files. Backing up only the database is not
                sufficient because important files such as attachments and audit
                documents are stored separately.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
Backup
  │
  ├── Database
  │     │
  │     ├── Tickets
  │     ├── Articles
  │     ├── Users
  │     ├── Settings
  │     └── Audit Records
  │
  └── Storage
        │
        ├── Attachments
        ├── User Actions JSON
        └── Internal Files
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Recommended Backup Items
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Component
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Database</td>
                    <td>
                        Complete MySQL database containing application data.
                    </td>
                </tr>

                <tr>
                    <td>Storage Files</td>
                    <td>
                        Attachments, private files and generated documents.
                    </td>
                </tr>

                <tr>
                    <td>Configuration</td>
                    <td>
                        Environment configuration and application settings.
                    </td>
                </tr>

                <tr>
                    <td>Application Code</td>
                    <td>
                        Laravel application files and custom modifications.
                    </td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Restore Process
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Backup Available
        │
        ▼
Restore Database
        │
        ▼
Restore Storage Files
        │
        ▼
Verify Configuration
        │
        ▼
Test Application
        │
        ▼
System Online
</pre>

            <p class="mt-4">
                Before restoring a backup, the current system state should be
                evaluated to prevent data loss. After restoration, all main
                functions should be tested, including ticket creation, email
                processing and user authentication.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                System Updates
            </h4>

            <p>
                The Ticket Management System is continuously improved through
                regular updates. New features, performance improvements, security
                fixes and compatibility changes may be released periodically.
            </p>

            <p>
                Keeping the application updated ensures better reliability,
                improved user experience and compatibility with newer server
                environments.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
New Version Available
          │
          ▼
Create Backup
          │
          ▼
Apply Update
          │
          ▼
Database Migration
          │
          ▼
Clear Cache
          │
          ▼
System Verification
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Update Types
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Update
                    </th>
                    <th>
                        Purpose
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Feature Updates</td>
                    <td>
                        New functionality and improvements requested by users.
                    </td>
                </tr>

                <tr>
                    <td>Security Updates</td>
                    <td>
                        Fixes and improvements related to application security.
                    </td>
                </tr>

                <tr>
                    <td>Performance Updates</td>
                    <td>
                        Optimization of speed, database queries and resources.
                    </td>
                </tr>

                <tr>
                    <td>Maintenance Updates</td>
                    <td>
                        Bug fixes and general system improvements.
                    </td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Update Best Practices
            </h4>

            <ul>

                <li>Create a complete backup before every update.</li>

                <li>Review update changes before deployment.</li>

                <li>Test updates in a development environment when possible.</li>

                <li>Run required database migrations.</li>

                <li>Verify email and ticket processing after updates.</li>

                <li>Monitor system logs after deployment.</li>

            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Maintenance Schedule
            </h4>

            <p>
                Regular maintenance activities help keep the system stable and
                secure. Updates are applied periodically as new improvements,
                fixes and enhancements become available.
            </p>

            <div class="alert alert-success border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-arrow-repeat me-2"></i>
                    Backup, Restore & Updates Summary
                </h5>

                <p class="mb-0">
                    The Ticket Management System follows a continuous improvement
                    approach. Regular backups protect valuable information, restore
                    procedures ensure business continuity, and periodic updates keep
                    the platform secure, reliable and ready for future development.
                </p>

            </div>

        </div>

    </div>

</section>