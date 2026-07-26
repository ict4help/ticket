<section id="installation" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-download"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Installation
                    </h2>

                    <p class="text-muted mb-0">
                        Installing and configuring the Ticket Management System.
                    </p>
                </div>

            </div>

            <p>
                The Ticket Management System (TMS) is built on the Laravel framework and follows
                the standard Laravel installation procedure. Before starting, ensure that your
                server meets all requirements listed in the previous section.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 1 – Upload the Application
            </h4>

            <p>
                Upload the application files to your web server using FTP, SFTP or your hosting
                control panel. If using shared hosting, the <strong>public</strong> directory
                should be configured as the document root of the website or subdomain.
            </p>

            <div class="alert alert-light border">
                <strong>Example</strong><br>

                Application:<br>
                <code>/home/account/tms/</code><br><br>

                Document Root:<br>
                <code>/home/account/tms/public</code>
            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 2 – Create the Database
            </h4>

            <p>
                Create a new MySQL database together with a database user and assign all
                required privileges. Record the database credentials, as they will be needed
                when configuring the application.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 3 – Configure the Environment
            </h4>

            <p>
                Copy the <code>.env.example</code> file to <code>.env</code> and update the
                configuration values according to your hosting environment.
            </p>

            <p>
                The most important settings include:
            </p>

            <ul>
                <li>Application URL</li>
                <li>Application name</li>
                <li>Database connection</li>
                <li>Mail configuration</li>
                <li>Queue configuration</li>
                <li>Timezone</li>
                <li>Locale</li>
            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 4 – Install Dependencies
            </h4>

            <p>
                Install all required PHP dependencies using Composer and frontend dependencies
                using Node Package Manager (NPM).
            </p>

<pre><code>composer install
npm install
npm run build
</code></pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 5 – Generate the Application Key
            </h4>

            <p>
                Generate a unique application encryption key.
            </p>

<pre><code>php artisan key:generate
</code></pre>

            <p>
                This key is required for encrypted sessions, cookies and application security.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 6 – Run Database Migrations
            </h4>

            <p>
                Execute all database migrations to create the required tables.
            </p>

<pre><code>php artisan migrate
</code></pre>

            <p>
                If the application includes seeders, they may be executed after the migrations
                to populate default data.
            </p>

<pre><code>php artisan db:seed
</code></pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 7 – Create the Storage Link
            </h4>

            <p>
                If public storage is used, create the symbolic link required by Laravel.
            </p>

<pre><code>php artisan storage:link
</code></pre>

            <p>
                Private files such as ticket attachments and audit logs should remain outside
                the public directory and be accessed only through authorized application routes.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 8 – Configure Scheduled Tasks
            </h4>

            <p>
                Laravel Scheduler should be configured to execute scheduled commands
                automatically. This enables background processing such as email retrieval,
                email delivery, cleanup operations and other automated tasks.
            </p>

            <div class="alert alert-warning border-0">
                <strong>Important:</strong>
                Scheduled tasks should execute every minute in production environments to ensure
                timely email synchronization and queue processing.
            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 9 – Configure Queue Processing
            </h4>

            <p>
                Email delivery and other background operations are processed through Laravel
                Queues. A queue worker should always be running in production.
            </p>

            <pre><code>php artisan queue:work
            </code></pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 10 – First Login
            </h4>

            <p>
                After completing the installation, open the application in your web browser and
                sign in using an administrator account. Review the application settings,
                configure the email accounts and verify that scheduled tasks and queues are
                operating correctly before the system is placed into production.
            </p>

            <div class="alert alert-success border-0 mt-4">

                <h5 class="mb-3">
                    <i class="bi bi-check-circle me-2"></i>
                    Installation Complete
                </h5>

                <p class="mb-0">
                    Once these steps have been completed successfully, the Ticket Management
                    System is ready to receive customer emails, create support tickets and
                    manage the complete support workflow.
                </p>

            </div>

        </div>

    </div>

</section>