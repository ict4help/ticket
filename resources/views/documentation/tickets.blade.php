<section id="tickets" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-ticket-perforated"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Ticket Management
                    </h2>

                    <p class="text-muted mb-0">
                        Centralized management of customer support requests throughout their entire lifecycle.
                    </p>
                </div>

            </div>

            <p>
                The Ticket Management module is the core component of the application. Every
                customer request is represented by a ticket that contains all related
                conversations, attachments, activities and history in a single location.
            </p>

            <p>
                Tickets can be created automatically from incoming emails or manually by support
                agents. Each ticket receives a unique ticket number that is used for tracking,
                searching and customer communication.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Ticket Information
            </h4>

            <p>
                Each ticket stores all information required to manage a customer request from
                creation until completion.
            </p>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-light">
                    <tr>
                        <th style="width:35%">Field</th>
                        <th>Description</th>
                    </tr>
                    </thead>

                    <tbody>

                    <tr>
                        <td>Ticket Number</td>
                        <td>Unique identifier generated for every support request.</td>
                    </tr>

                    <tr>
                        <td>Title</td>
                        <td>Short description of the customer's issue.</td>
                    </tr>

                    <tr>
                        <td>Customer</td>
                        <td>Email address of the customer associated with the ticket.</td>
                    </tr>

                    <tr>
                        <td>Owner</td>
                        <td>Support agent currently responsible for handling the ticket.</td>
                    </tr>

                    <tr>
                        <td>Status</td>
                        <td>Current processing state of the ticket.</td>
                    </tr>

                    <tr>
                        <td>Priority</td>
                        <td>Indicates the urgency of the request.</td>
                    </tr>

                    <tr>
                        <td>Created Date</td>
                        <td>Date and time when the ticket was created.</td>
                    </tr>

                    <tr>
                        <td>Last Activity</td>
                        <td>Automatically updated whenever the ticket receives a new activity.</td>
                    </tr>

                    </tbody>

                </table>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Ticket Statuses
            </h4>

            <p>
                Every ticket progresses through predefined statuses that describe its current
                state during the support process.
            </p>

            <div class="row g-3">

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">
                        <h5 class="text-primary">New</h5>
                        <p class="mb-0">
                            A newly created ticket that has not yet been processed by an agent.
                        </p>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">
                        <h5 class="text-primary">Open</h5>
                        <p class="mb-0">
                            The ticket is currently being handled by the support team.
                        </p>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">
                        <h5 class="text-primary">Pending</h5>
                        <p class="mb-0">
                            Waiting for additional information or customer response.
                        </p>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">
                        <h5 class="text-primary">Unresolved</h5>
                        <p class="mb-0">
                            The reported issue has been unresolved and is awaiting confirmation.
                        </p>
                    </div>

                </div>

                <div class="col-12">

                    <div class="border rounded p-3">
                        <h5 class="text-primary">Closed</h5>
                        <p class="mb-0">
                            The support request has been completed and no further action is required.
                        </p>
                    </div>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Ticket Priorities
            </h4>

            <p>
                Priorities help support agents identify which requests require immediate attention.
            </p>

            <table class="table table-bordered">

                <thead class="table-light">
                <tr>
                    <th>Priority</th>
                    <th>Description</th>
                </tr>
                </thead>

                <tbody>

                <tr>
                    <td>Critical</td>
                    <td>Major incidents requiring immediate intervention.</td>
                </tr>

                <tr>
                    <td>High</td>
                    <td>Important issues affecting business operations.</td>
                </tr>

                <tr>
                    <td>Medium</td>
                    <td>Standard support requests requiring normal processing.</td>
                </tr>

                <tr>
                    <td>Low</td>
                    <td>Minor requests, questions or cosmetic issues.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Ticket Lifecycle
            </h4>

            <div class="border rounded p-4 bg-light">

<pre class="mb-0">
Incoming Email
      │
      ▼
 Ticket Created
      │
      ▼
 Assigned to Agent
      │
      ▼
 Investigation
      │
      ▼
 Customer Communication
      │
      ▼
 Resolution
      │
      ▼
 Closed
</pre>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Main Capabilities
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>
                        <li>Create tickets manually.</li>
                        <li>Create tickets automatically from emails.</li>
                        <li>Assign tickets to support agents.</li>
                        <li>Manage ticket priorities.</li>
                        <li>Track ticket status.</li>
                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>
                        <li>Search and filter tickets.</li>
                        <li>Maintain complete conversation history.</li>
                        <li>Store file attachments securely.</li>
                        <li>Audit ticket modifications.</li>
                        <li>Monitor recent activity.</li>
                    </ul>

                </div>

            </div>

            <div class="alert alert-info border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Summary
                </h5>

                <p class="mb-0">
                    The Ticket Management module provides a structured and efficient workflow for
                    handling customer support requests, ensuring that every interaction is
                    documented, traceable and accessible throughout the entire support process.
                </p>

            </div>

        </div>

    </div>

</section>