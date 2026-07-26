<section id="database" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-database"></i>
                </div>

                <div>

                    <h2 class="mb-1">
                        Database
                    </h2>

                    <p class="text-muted mb-0">
                        Database structure, relationships and data organization.
                    </p>

                </div>

            </div>

            <p>
                The Database layer is the foundation of the Ticket Management System.
                It stores all operational information required for ticket processing,
                user management, email communication and system auditing.
            </p>

            <p>
                TMS uses MySQL as the primary database engine together with Laravel
                Eloquent ORM, providing structured relationships between entities and
                maintaining data consistency throughout the application.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Database Architecture
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Application Layer
        │
        ▼
Laravel Eloquent ORM
        │
        ▼
MySQL Database
        │
        ├───────────────┐
        ▼               ▼
 Core Tables       Support Tables
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Core Tables
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Table
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>users</td>
                    <td>
                        Stores application users, authentication information and
                        account data.
                    </td>
                </tr>

                <tr>
                    <td>tickets</td>
                    <td>
                        Stores customer requests, ticket status, priority,
                        ownership and lifecycle information.
                    </td>
                </tr>

                <tr>
                    <td>articles</td>
                    <td>
                        Stores ticket communication history, replies and internal
                        messages.
                    </td>
                </tr>

                <tr>
                    <td>attachments</td>
                    <td>
                        Stores information about uploaded files linked to tickets
                        and articles.
                    </td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Email Processing Tables
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Table
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>mail_queues</td>
                    <td>
                        Stores outgoing emails waiting for processing and delivery.
                    </td>
                </tr>

                <tr>
                    <td>mail_flows</td>
                    <td>
                        Tracks email processing flow and communication history.
                    </td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Administration Tables
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Table
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>settings</td>
                    <td>
                        Stores global application configuration options.
                    </td>
                </tr>

                <tr>
                    <td>roles</td>
                    <td>
                        Defines user access groups and permissions.
                    </td>
                </tr>

                <tr>
                    <td>permissions</td>
                    <td>
                        Defines available system capabilities.
                    </td>
                </tr>

                <tr>
                    <td>user_actions</td>
                    <td>
                        Stores audit records and references to detailed change
                        history files.
                    </td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Main Relationships
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
User
 │
 ├───────────────┐
 ▼               ▼
Tickets       User Actions
 │
 ├───────────────┐
 ▼               ▼
Articles     Attachments
 │
 ▼
Mail Processing
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Ticket Data Structure
            </h4>

            <p>
                The ticket table represents the central entity of the application.
                Each ticket contains information about customer communication,
                ownership, workflow status and related activity.
            </p>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th>
                        Field
                    </th>
                    <th>
                        Purpose
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>ticket_number</td>
                    <td>Unique identifier displayed to users.</td>
                </tr>

                <tr>
                    <td>status</td>
                    <td>Current workflow state.</td>
                </tr>

                <tr>
                    <td>priority</td>
                    <td>Importance level of the request.</td>
                </tr>

                <tr>
                    <td>customer</td>
                    <td>Customer email address.</td>
                </tr>

                <tr>
                    <td>owner</td>
                    <td>Assigned support agent.</td>
                </tr>

                <tr>
                    <td>last_reply_at</td>
                    <td>Latest communication timestamp.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Data Integrity
            </h4>

            <ul>

                <li>Foreign key relationships maintain data consistency.</li>

                <li>Eloquent relationships simplify data access.</li>

                <li>Validation prevents invalid records.</li>

                <li>Transactions protect critical operations.</li>

                <li>Indexes improve search performance.</li>

            </ul>

            <hr class="my-5">

            <h4 class="mb-3">
                Backup Considerations
            </h4>

            <p>
                Database backups are essential for protecting ticket history,
                customer communication and system configuration. Regular backups
                should be combined with storage backups for attachments and other
                private application files.
            </p>

            <div class="alert alert-success border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-database-check me-2"></i>
                    Database Summary
                </h5>

                <p class="mb-0">
                    The Database layer provides the structured data foundation of
                    the Ticket Management System. Through well-defined tables,
                    relationships and Laravel Eloquent integration, TMS maintains
                    reliable storage for tickets, communication history, users,
                    attachments, email processing and audit information.
                </p>

            </div>

        </div>

    </div>

</section>