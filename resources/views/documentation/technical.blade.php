<section id="technical" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-code-slash"></i>
                </div>

                <div>

                    <h2 class="mb-1">
                        Technical
                    </h2>

                    <p class="text-muted mb-0">
                        Technical architecture, framework components and system foundation.
                    </p>

                </div>

            </div>

            <p>
                The Technical section describes the underlying technologies and
                architecture used to build and operate the Ticket Management System.
                It provides developers and administrators with an overview of the
                application's structure, dependencies and technical components.
            </p>

            <p>
                TMS is built using modern web technologies, following Laravel
                development standards and separating application logic, database
                operations, background processing and user interface components.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Technology Stack
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Component
                    </th>
                    <th>
                        Technology
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Backend Framework</td>
                    <td>Laravel 13</td>
                </tr>

                <tr>
                    <td>Programming Language</td>
                    <td>PHP 8.3+</td>
                </tr>

                <tr>
                    <td>Database</td>
                    <td>MySQL</td>
                </tr>

                <tr>
                    <td>Frontend Framework</td>
                    <td>Bootstrap 5</td>
                </tr>

                <tr>
                    <td>Template Engine</td>
                    <td>Blade</td>
                </tr>

                <tr>
                    <td>Email Protocols</td>
                    <td>IMAP / SMTP</td>
                </tr>

                <tr>
                    <td>Authentication</td>
                    <td>Laravel Fortify</td>
                </tr>

                <tr>
                    <td>Task Scheduling</td>
                    <td>Laravel Scheduler</td>
                </tr>

                <tr>
                    <td>File Storage</td>
                    <td>Laravel Storage System</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Application Architecture
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Browser
   │
   ▼
Blade Views
   │
   ▼
Controllers
   │
   ▼
Services
   │
   ▼
Models / Eloquent ORM
   │
   ▼
Database
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Core Components
            </h4>

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Controllers
                        </h5>

                        <p class="mb-0">
                            Handle user requests, validate input and coordinate
                            application operations.
                        </p>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Models
                        </h5>

                        <p class="mb-0">
                            Represent database entities and provide data access
                            through Eloquent ORM.
                        </p>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Services
                        </h5>

                        <p class="mb-0">
                            Contain reusable business logic and complex operations.
                        </p>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Jobs & Commands
                        </h5>

                        <p class="mb-0">
                            Execute background operations such as email processing
                            and scheduled tasks.
                        </p>

                    </div>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Email Architecture
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Customer Email
       │
       ▼
IMAP Service
       │
       ▼
Email Processing
       │
       ▼
Ticket / Article Creation
       │
       ▼
Mail Queue
       │
       ▼
SMTP Delivery
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Storage Architecture
            </h4>

            <p>
                TMS uses Laravel's storage system to manage uploaded files and
                internal application data. Private files such as attachments and
                audit information are stored securely and accessed only through
                authorized application processes.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
Storage
   │
   ├── Attachments
   │
   ├── User Actions JSON
   │
   └── Internal Files
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Development Principles
            </h4>

            <ul>

                <li>Separation of business logic and presentation.</li>

                <li>Reusable services for complex operations.</li>

                <li>Secure handling of files and sensitive data.</li>

                <li>Database relationships through Eloquent ORM.</li>

                <li>Automated background processing.</li>

                <li>Maintainable and scalable code structure.</li>

            </ul>

            <div class="alert alert-dark border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-terminal me-2"></i>
                    Technical Summary
                </h5>

                <p class="mb-0">
                    The Ticket Management System is built on a modern Laravel
                    architecture that combines secure authentication, structured
                    database management, automated email processing and scalable
                    application components. The technical foundation allows TMS to
                    support reliable ticket operations while remaining maintainable
                    and extensible for future development.
                </p>

            </div>

        </div>

    </div>

</section>