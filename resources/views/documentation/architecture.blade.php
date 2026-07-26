<section id="architecture" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-diagram-3"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        System Architecture
                    </h2>

                    <p class="text-muted mb-0">
                        High-level overview of the Ticket Management System architecture.
                    </p>
                </div>

            </div>

            <p>
                Ticket Management System (TMS) is built using the Laravel framework and follows
                a modular, layered architecture based on the MVC (Model-View-Controller)
                design pattern. The application separates presentation, business logic and
                data access into independent layers, making the system easier to maintain,
                extend and test.
            </p>

            <p>
                Every module has a clearly defined responsibility and communicates with other
                components through Laravel services, controllers, models and events. This
                architecture improves scalability while keeping the codebase organized and
                maintainable.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Architecture Overview
            </h4>

            <div class="border rounded bg-light p-4">

<pre class="mb-0 text-center">
                Users
                  │
                  ▼
           Web Browser
                  │
                  ▼
      Laravel Routing System
                  │
                  ▼
           Controllers
                  │
        ┌─────────┴─────────┐
        ▼                   ▼
   Application          Services
      Logic           (Business Logic)
        │                   │
        └─────────┬─────────┘
                  ▼
              Eloquent ORM
                  │
                  ▼
              MySQL Database
                  │
        ┌─────────┴─────────┐
        ▼                   ▼
  Private Storage      Mail Services
 (Attachments)        IMAP / SMTP
</pre>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Application Layers
            </h4>

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Presentation Layer
                        </h5>

                        <p class="mb-0">
                            The user interface is developed using Blade templates,
                            Bootstrap 5 and JavaScript components. This layer is
                            responsible for displaying data and handling user interaction.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Controller Layer
                        </h5>

                        <p class="mb-0">
                            Controllers receive incoming requests, validate user input,
                            coordinate application services and return responses to the
                            presentation layer.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Business Layer
                        </h5>

                        <p class="mb-0">
                            Business logic is encapsulated inside dedicated service
                            classes responsible for ticket processing, email handling,
                            attachments, notifications and other application features.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Data Layer
                        </h5>

                        <p class="mb-0">
                            Laravel Eloquent ORM provides communication with the MySQL
                            database through models representing the application's
                            business entities.
                        </p>

                    </div>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Main Components
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">
                <tr>
                    <th style="width:35%">Component</th>
                    <th>Responsibility</th>
                </tr>
                </thead>

                <tbody>

                <tr>
                    <td>Routes</td>
                    <td>Define application endpoints and direct requests to controllers.</td>
                </tr>

                <tr>
                    <td>Controllers</td>
                    <td>Coordinate requests, responses and business operations.</td>
                </tr>

                <tr>
                    <td>Models</td>
                    <td>Represent database entities and relationships.</td>
                </tr>

                <tr>
                    <td>Services</td>
                    <td>Implement reusable business logic independent of controllers.</td>
                </tr>

                <tr>
                    <td>Blade Views</td>
                    <td>Render the graphical user interface.</td>
                </tr>

                <tr>
                    <td>Middleware</td>
                    <td>Handle authentication, authorization and request filtering.</td>
                </tr>

                <tr>
                    <td>Observers</td>
                    <td>Monitor model events and automate background operations.</td>
                </tr>

                <tr>
                    <td>Artisan Commands</td>
                    <td>Execute scheduled tasks and background processes.</td>
                </tr>

                <tr>
                    <td>Queue Workers</td>
                    <td>Process emails and other asynchronous operations.</td>
                </tr>

            </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                External Services
            </h4>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="border rounded p-3 h-100">

                        <h5>IMAP</h5>

                        <p class="mb-0">
                            Retrieves incoming customer emails and converts them into tickets or articles.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded p-3 h-100">

                        <h5>SMTP</h5>

                        <p class="mb-0">
                            Sends replies, notifications and automated messages to customers.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded p-3 h-100">

                        <h5>Storage</h5>

                        <p class="mb-0">
                            Securely stores attachments, generated files and audit information.
                        </p>

                    </div>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Architectural Principles
            </h4>

            <ul>
                <li>Modular application structure.</li>
                <li>Clear separation of responsibilities.</li>
                <li>Reusable business services.</li>
                <li>Secure authentication and authorization.</li>
                <li>Private file storage for sensitive data.</li>
                <li>Scalable background processing using queues.</li>
                <li>Maintainable and extensible codebase.</li>
                <li>Auditability through model observers and activity logging.</li>
            </ul>

            <div class="alert alert-primary border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-diagram-3-fill me-2"></i>
                    Architecture Summary
                </h5>

                <p class="mb-0">
                    The layered architecture of TMS provides a clear separation between the user interface,
                    business logic and data storage. Combined with Laravel's ecosystem, this design ensures
                    high maintainability, security and scalability while allowing new modules and features
                    to be integrated with minimal impact on the existing system.
                </p>

            </div>

        </div>

    </div>

</section>