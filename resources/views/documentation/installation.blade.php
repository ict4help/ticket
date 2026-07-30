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
                <code>/home/USER/tms/</code><br><br>

                Document Root: setup the Apache <code>httpd</code> file to redirect to public folder:<br>
                Local: <code>DocumentRoot "${INSTALL_DIR}/www/tms/public"</code><br>
                cPanel: <code>/home/account/tms/public</code>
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
                Step 3 – Setup Process
            </h4>

            <p>
                Open de link where the application is installed <code>http://localhost/tms</code> or <code>http://yourdomain/tms</code>
                and fill up the necessary data.
            </p>

            <p>
                The most important settings include:
            </p>

            <ul>
                <li>DB_CONNECTION=mysql</li>
                <li>DB_HOST=127.0.0.1</li>
                <li>DB_PORT=3306</li>
                <li>DB_DATABASE=</li>
                <li>DB_USERNAME</li>
                <li>DB_PASSWORD</li>
            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 4 – Generate the Application Key
            </h4>

            <p>
                Generate a unique application encryption key. There will be a button under Admin->Settings->Maintenance [Generate App Key]
            </p>

            <p>
                This key is required for encrypted sessions, cookies and application security.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 5 – Configure Scheduled Tasks
            </h4>

            <p>
                Laravel Scheduler should be configured to execute scheduled commands
                automatically. This enables background processing such as email retrieval,
                email delivery, cleanup operations and other automated tasks.<br>
                There will be instructions under Admin->Settings->Maintenance [Cronjob]
            </p>

            <div class="alert alert-warning border-0">
                <strong>Important:</strong>
                Scheduled tasks should execute every minute in production environments to ensure
                timely email synchronization and queue processing.
            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 6 – Configure Queue Processing
            </h4>

            <p>
                Email delivery and other background operations are processed through App
                Queues. A queue worker should always be running in production.<br>
                There will be instructions under Admin->Settings->Maintenance [Cronjob]
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Step 7 – First Login
            </h4>

            <p>
                After completing the installation, open the application in your web browser and
                sign in using an administrator account (admin@admin.com / admin123456). Review the application settings, 
                generate the app key, configure the email IMAP & SMTP accounts and verify that scheduled tasks and queues are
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