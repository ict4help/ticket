<section id="storage" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-hdd-stack"></i>
                </div>

                <div>

                    <h2 class="mb-1">
                        Storage
                    </h2>

                    <p class="text-muted mb-0">
                        File management, private storage and application data organization.
                    </p>

                </div>

            </div>

            <p>
                The Storage module manages all files generated or uploaded by the
                Ticket Management System. It provides a centralized and secure
                location for attachments, audit information and other internal
                application files.
            </p>

            <p>
                TMS uses Laravel Storage to separate database information from
                physical files. The database stores file references and metadata,
                while the actual content remains protected within the configured
                storage disks.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Storage Architecture
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Application
     │
     ▼
Laravel Storage
     │
 ┌───┴───────────────┐
 ▼                   ▼
Public Storage    Private Storage
                       │
                       ├── Attachments
                       │
                       ├── User Actions JSON
                       │
                       └── Internal Files
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Storage Locations
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Location
                    </th>
                    <th>
                        Purpose
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Attachments</td>
                    <td>
                        Stores files uploaded or received through ticket
                        communication.
                    </td>
                </tr>

                <tr>
                    <td>User Actions</td>
                    <td>
                        Stores detailed audit change information as JSON files.
                    </td>
                </tr>

                <tr>
                    <td>Internal Files</td>
                    <td>
                        Stores application generated files that should not be
                        publicly accessible.
                    </td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Attachment Storage
            </h4>

            <p>
                Attachments received from emails or uploaded by users are stored
                separately from the database. Only attachment metadata and file
                references are stored in database records.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
Ticket
  │
  ▼
Article
  │
  ▼
Attachment Record
  │
  ▼
Storage File
</pre>

            <p class="mt-4">
                Files are organized using structured folders based on ticket
                information, allowing easier maintenance, backup and retrieval.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
Storage
 └── Tickets
      └── YYYY
           └── MM
                └── DD
                     └── Ticket Number
                          └── Attachments
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Audit Data Storage
            </h4>

            <p>
                The Audit Log system stores detailed change information separately
                from the database. The database keeps the reference path, while
                the complete JSON content is stored securely in private storage.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
User Action
      │
      ▼
Generate JSON Changes
      │
      ▼
Private Storage
      │
      ▼
Save File Path in Database
</pre>

            <p class="mt-4">
                Example structure:
            </p>

<pre class="border rounded bg-light p-4 mb-0">
storage/app/private/

2026
 └── 07
      └── 22
           └── useraction
                └── UA2.json
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Security
            </h4>

            <p>
                Private storage is used for sensitive information to prevent
                direct public access. Files can only be accessed through
                authorized application processes.
            </p>

            <ul>

                <li>Files are not directly exposed through public URLs.</li>

                <li>Access is controlled by application permissions.</li>

                <li>Sensitive audit information remains protected.</li>

                <li>Database and files are managed separately.</li>

            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Maintenance
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>

                        <li>Regular storage backups.</li>

                        <li>Monitor disk usage.</li>

                        <li>Remove unnecessary temporary files.</li>

                        <li>Verify file permissions.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>

                        <li>Maintain folder organization.</li>

                        <li>Protect private directories.</li>

                        <li>Check attachment integrity.</li>

                        <li>Include storage in disaster recovery plans.</li>

                    </ul>

                </div>

            </div>

            <div class="alert alert-primary border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-hdd-network me-2"></i>
                    Storage Summary
                </h5>

                <p class="mb-0">
                    The Storage module provides secure and organized file
                    management for the Ticket Management System. By separating
                    database records from physical files and using Laravel's
                    storage mechanisms, TMS ensures better security, scalability
                    and easier maintenance of attachments, audit information and
                    internal application data.
                </p>

            </div>

        </div>

    </div>

</section>